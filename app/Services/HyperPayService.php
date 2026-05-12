<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use RuntimeException;
use Throwable;

class HyperPayService
{
    /**
     * Create server-side checkout session (POST /v1/checkouts).
     *
     * @param  int  $amountSarInteger  Whole riyals only (e.g. 100), no decimals
     * @param  string  $channel  visa|mada — must match test card / widget brand
     *
     * @return array{checkout_id: string, merchant_transaction_id: string, raw: array}
     */
    public function createCheckout(int $amountSarInteger, string $channel): array
    {
        $channel = strtolower($channel);
        $entityId = $this->entityIdForChannel($channel);

        $merchantTransactionId = 'WEB-' . Str::uuid()->toString();
        $billing = config('hyperpay_checkout.billing', []);
        $customer = config('hyperpay_checkout.customer', []);

        // COPYandPAY shopper return URL is wired via Blade <form action>; duplicating it on POST /checkouts
        // triggers HyperPay errors on GET …/payment?entityId= (“shopperResultUrl … cannot be overwritten”).
        $payload = [
            'entityId' => $entityId,
            'amount' => (string) max(1, $amountSarInteger),
            'currency' => (string) config('hyperpay_checkout.currency', 'SAR'),
            'paymentType' => (string) config('hyperpay_checkout.payment_type', 'DB'),
            'merchantTransactionId' => $merchantTransactionId,
            'customer.email' => (string) ($customer['email'] ?? 'shopper@example.com'),
            'customer.givenName' => (string) ($customer['given_name'] ?? 'Sara'),
            'customer.surname' => (string) ($customer['surname'] ?? 'AlQahtani'),
            'billing.street1' => (string) ($billing['street'] ?? ''),
            'billing.city' => (string) ($billing['city'] ?? ''),
            'billing.state' => (string) ($billing['state'] ?? ''),
            'billing.country' => (string) ($billing['country'] ?? 'SA'),
            'billing.postcode' => (string) ($billing['postcode'] ?? ''),
        ];

        $testMode = trim((string) config('hyperpay_checkout.test_mode', 'EXTERNAL'));
        if ($testMode !== '') {
            $payload['testMode'] = $testMode;
        }

        if (config('hyperpay_checkout.prepare_send_shopper_result_url', false)) {
            $payload['shopperResultUrl'] = $this->shopperResultUrl();
        }

        if (config('hyperpay_checkout.send_three_ds2_enrolled', false)) {
            $payload['customParameters[3DS2_enrolled]'] = 'true';
            $payload['customParameters[3DS2_flow]'] = 'challenge';
        }

        $endpoint = $this->checkoutEndpoint();

        try {
            $response = Http::asForm()
                ->timeout(30)
                ->withHeaders($this->bearerHeaders())
                ->post($endpoint, $payload);
        } catch (Throwable $e) {
            Log::error('HyperPay createCheckout HTTP failure', [
                'message' => $e->getMessage(),
            ]);
            throw new RuntimeException('HyperPay checkout request failed: ' . $e->getMessage(), 0, $e);
        }

        $body = $response->json() ?? [];
        Log::info('HyperPay createCheckout response', [
            'http_status' => $response->status(),
            'result' => $body['result'] ?? null,
            'has_id' => isset($body['id']),
            'prepare_sent_shopper_result_url' => (bool) config(
                'hyperpay_checkout.prepare_send_shopper_result_url',
                false
            ),
        ]);

        if ($response->failed()) {
            throw new RuntimeException(
                'HyperPay rejected checkout: '
                . ($body['result']['description'] ?? $response->body() ?? 'unknown'),
                $response->status()
            );
        }

        $checkoutId = isset($body['id']) ? (string) $body['id'] : '';
        if ($checkoutId === '') {
            throw new RuntimeException(
                'HyperPay checkout missing id: ' . ($body['result']['description'] ?? json_encode($body))
            );
        }

        return [
            'checkout_id' => $checkoutId,
            'merchant_transaction_id' => $merchantTransactionId,
            'entity_id' => $entityId,
            'channel' => $channel,
            'raw' => $body,
        ];
    }

    /**
     * Query final payment status for a checkout (GET /v1/checkouts/{id}/payment).
     *
     * @param  string|null  $resourcePathRaw  Exactly as redirect (?resourcePath=...), URL-decoded; COPYandPAY uses this verbatim with base URL.
     *
     * @return array{raw: array, result_code: ?string, mapped: string}
     */
    public function getPaymentStatus(string $checkoutId, string $entityId, ?string $resourcePathRaw = null): array
    {
        $preferEntityQuery = (bool) config('hyperpay_checkout.payment_status_include_entity_id', true);
        $builtCheckoutUrl = $this->checkoutEndpoint() . '/' . rawurlencode($checkoutId) . '/payment';
        $resourceUrl = $this->absolutePaymentStatusUrlFromResourcePath($resourcePathRaw);

        $candidates = [];
        if ($entityId !== '') {
            if ($preferEntityQuery) {
                $candidates[] = ['name' => 'GET built URL ?entityId', 'url' => $builtCheckoutUrl, 'query' => ['entityId' => $entityId]];
                $candidates[] = ['name' => 'GET built URL bearer-only', 'url' => $builtCheckoutUrl, 'query' => []];
            } else {
                $candidates[] = ['name' => 'GET built URL bearer-only', 'url' => $builtCheckoutUrl, 'query' => []];
                $candidates[] = ['name' => 'GET built URL ?entityId', 'url' => $builtCheckoutUrl, 'query' => ['entityId' => $entityId]];
            }
        } else {
            $candidates[] = ['name' => 'GET built URL bearer-only', 'url' => $builtCheckoutUrl, 'query' => []];
        }

        if ($resourceUrl !== null && $resourceUrl !== $builtCheckoutUrl) {
            $candidates[] = ['name' => 'GET shopper resourcePath canonical', 'url' => $resourceUrl, 'query' => []];
        }

        $seen = [];
        $strategies = [];
        foreach ($candidates as $row) {
            $sig = $row['url'] . "\x00" . http_build_query($row['query']);
            if (isset($seen[$sig])) {
                continue;
            }
            $seen[$sig] = true;
            $strategies[] = $row;
        }

        $diagnostics = [];

        foreach ($strategies as $index => $strategy) {
            try {
                $http = Http::timeout(30)->withHeaders($this->paymentStatusHeaders());
                $response = $strategy['query'] === []
                    ? $http->get($strategy['url'])
                    : $http->get($strategy['url'], $strategy['query']);
            } catch (Throwable $e) {
                Log::error('HyperPay getPaymentStatus transport failure', [
                    'strategy' => $strategy['name'],
                    'url' => $strategy['url'],
                    'checkout_id' => $checkoutId,
                    'exception' => $e->getMessage(),
                ]);
                throw new RuntimeException('HyperPay status request failed: ' . $e->getMessage(), 0, $e);
            }

            $diag = $this->diagnosePaymentStatusResponse(
                $strategy['name'],
                $strategy['url'],
                $strategy['query'],
                $checkoutId,
                $entityId,
                $response
            );
            $diagnostics[] = $diag;

            Log::warning('HyperPay getPaymentStatus attempt', $diag);

            if (! $response->successful()) {
                if ($index < count($strategies) - 1) {
                    continue;
                }
                Log::alert('HyperPay getPaymentStatus all strategies exhausted', [
                    'checkout_id_preview' => substr($checkoutId, 0, 16) . '…',
                    'entity_id_sha1' => $entityId !== '' ? sha1($entityId) : null,
                    'strategies_trace' => $diagnostics,
                    'hypothesis_hint' =>
                        'If opp_parameterErrors mention shopperResultUrl "cannot be overwritten", '
                        . 'disable sending shopperResultUrl on POST /checkouts (use WPWL form action only). '
                        . 'Else: token/environment mismatch, expired checkout, or double status GET calls.',
                ]);
                throw new RuntimeException($this->formatPaymentStatusFailures($checkoutId, $diagnostics), 502);
            }

            $body = $response->json();
            $bodyArr = is_array($body) ? $body : [];
            $code = isset($bodyArr['result']['code']) ? (string) $bodyArr['result']['code'] : null;

            if ($code === '200.300.404' && $index < count($strategies) - 1) {
                Log::notice('HyperPay getPaymentStatus OPP 200.300.404 — rotating strategy', [
                    'strategy' => $strategy['name'],
                    'attempt' => $index + 1,
                ]);

                continue;
            }

            return [
                'raw' => $bodyArr,
                'result_code' => $code,
                'mapped' => $this->mapResultCodeToBucket($code),
            ];
        }

        Log::alert('HyperPay getPaymentStatus no strategies produced a response', ['checkout_id' => $checkoutId]);

        throw new RuntimeException($this->formatPaymentStatusFailures($checkoutId, $diagnostics), 502);
    }

    /** @return array<string, mixed> */
    private function diagnosePaymentStatusResponse(
        string $strategyName,
        string $urlWithoutSecrets,
        array $query,
        string $checkoutId,
        string $entityId,
        \Illuminate\Http\Client\Response $response
    ): array {
        $rawBody = $response->body();
        $json = $response->json();
        $decoded = is_array($json) ? $json : null;

        $result = isset($decoded['result']) && is_array($decoded['result']) ? $decoded['result'] : [];
        $paramErrors = $result['parameterErrors'] ?? null;

        return [
            'strategy' => $strategyName,
            'request_method' => 'GET',
            'request_url_redacted' => $urlWithoutSecrets,
            'query_keys' => array_keys($query),
            'query_entity_id_prefix' => isset($query['entityId'])
                ? (substr((string) $query['entityId'], 0, 8) . '…')
                : null,
            'checkout_id_preview' => substr($checkoutId, 0, 12) . '…',
            'stored_entity_matches_checkout_placeholder' => $entityId !== '',
            'http_status' => $response->status(),
            'successful' => $response->successful(),
            'opp_result_code' => $result['code'] ?? null,
            'opp_description' => $result['description'] ?? null,
            'opp_ndc' => $decoded['ndc'] ?? null,
            'opp_parameter_errors' => $paramErrors,
            // keep payload readable without flooding default log drivers
            'response_body_truncated' => substr($rawBody, 0, 4000),
        ];
    }

    /**
     * @param  array<int, array<string, mixed>>  $attemptsDiag
     */
    private function formatPaymentStatusFailures(string $checkoutId, array $attemptsDiag): string
    {
        $lines = [];
        $lines[] = 'HyperPay could not retrieve payment status for checkout.';
        $lines[] = 'checkout_id_preview=' . substr($checkoutId, 0, 16) . '…';
        $lines[] = 'See log channel key "HyperPay getPaymentStatus attempt" and "HyperPay getPaymentStatus all strategies exhausted".';

        foreach ($attemptsDiag as $diag) {
            $code = isset($diag['opp_result_code']) ? (string) $diag['opp_result_code'] : '—';
            $lines[] = sprintf(
                '• [%s] HTTP %s opp_code=%s %s',
                $diag['strategy'] ?? '?',
                (string) ($diag['http_status'] ?? ''),
                $code,
                isset($diag['opp_description']) ? ('— ' . (string) $diag['opp_description']) : ''
            );
        }

        return implode("\n", $lines);
    }

    private function paymentStatusHeaders(): array
    {
        return array_merge($this->bearerHeaders(), [
            'Accept' => 'application/json',
        ]);
    }

    /** COPYandPAY: base URL host + decoded resource path from shopper redirect */
    private function absolutePaymentStatusUrlFromResourcePath(?string $resourcePathRaw): ?string
    {
        $path = trim((string) $resourcePathRaw);
        if ($path === '') {
            return null;
        }

        try {
            $path = rawurldecode($path);
        } catch (\Throwable $e) {
            // Ignore — use raw path
        }

        if ($path === '') {
            return null;
        }

        if ($path[0] !== '/') {
            $path = '/' . $path;
        }

        if (strpos($path, '/v1/checkouts') !== 0) {
            Log::notice('HyperPay resourcePath normalized with /v1 prefix', ['path_head' => substr($path, 0, 64)]);

            if (strpos($path, '/checkouts/') === 0) {
                $path = '/v1' . $path;
            }
        }

        return $this->oppwaSchemeHostOrigin() . $path;
    }

    /** e.g. https://eu-test.oppwa.com from https://eu-test.oppwa.com/v1 */
    private function oppwaSchemeHostOrigin(): string
    {
        $configured = rtrim((string) config('hyperpay_checkout.base_url', ''), '/');
        $parts = parse_url($configured !== '' ? $configured : 'https://eu-test.oppwa.com/v1');

        $scheme = $parts['scheme'] ?? 'https';
        $host = $parts['host'] ?? 'eu-test.oppwa.com';

        return $scheme . '://' . $host;
    }

    public function checkoutWidgetsScriptUrl(string $checkoutId): string
    {
        $widgetBase = rtrim((string) config('hyperpay_checkout.widget_base', ''), '/');

        return $widgetBase . '/paymentWidgets.js?checkoutId=' . rawurlencode($checkoutId);
    }

    /**
     * Absolute return URL registered with HyperPay prepare-checkout (COPYandPAY shopperResultUrl).
     */
    public function shopperResultUrl(): string
    {
        $base = rtrim((string) config('hyperpay_checkout.public_url', ''), '/');
        $path = (string) config('hyperpay_checkout.shopper_result_path', '/payment/result');

        if ($path === '') {
            $path = '/payment/result';
        }

        if (strpos($path, '/') !== 0) {
            $path = '/' . $path;
        }

        if ($base !== '') {
            return $base . $path;
        }

        throw new RuntimeException(
            'HYPERPAY_CHECKOUT_PUBLIC_URL (or APP_URL) must be set to an absolute public base so shopperResultUrl is valid.'
        );
    }

    private function checkoutEndpoint(): string
    {
        return rtrim((string) config('hyperpay_checkout.base_url', ''), '/') . '/checkouts';
    }

    private function bearerHeaders(): array
    {
        $token = (string) config('hyperpay_checkout.access_token', '');
        if ($token === '') {
            throw new RuntimeException('HYPERPAY_CHECKOUT_ACCESS_TOKEN is not configured.');
        }

        return [
            'Authorization' => 'Bearer ' . $token,
        ];
    }

    private function entityIdForChannel(string $channel): string
    {
        $map = config('hyperpay_checkout.entity_ids', []);
        if ($channel === 'mada') {
            $id = (string) ($map['mada'] ?? $map['visa'] ?? '');
            if ($id === '') {
                throw new RuntimeException('HyperPay Mada entity id is not configured.');
            }

            return $id;
        }

        $id = (string) ($map['visa'] ?? '');
        if ($id === '') {
            throw new RuntimeException('HyperPay Visa entity id is not configured.');
        }

        return $id;
    }

    /**
     * Mirrors production-style mapping (align with payment module).
     */
    private function mapResultCodeToBucket(?string $resultCode): string
    {
        if (! $resultCode) {
            return 'failed';
        }

        if (preg_match('/^(000\.000\.|000\.100\.1|000\.[36])/', $resultCode) === 1) {
            return 'success';
        }

        if (preg_match('/^(000\.200)/', $resultCode) === 1) {
            return 'pending';
        }

        return 'failed';
    }
}
