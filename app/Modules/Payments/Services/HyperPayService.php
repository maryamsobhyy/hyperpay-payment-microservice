<?php

namespace App\Modules\Payments\Services;

use App\Modules\Payments\DTOs\CreatePaymentData;
use App\Modules\Payments\DTOs\PaymentGatewayResponse;
use App\Modules\Payments\Interfaces\PaymentGatewayInterface;
use Illuminate\Support\Facades\Http;
use Throwable;

class HyperPayService implements PaymentGatewayInterface
{
    public function createPayment(CreatePaymentData $data): PaymentGatewayResponse
    {
        $entityId = $this->resolveEntityId($data->paymentMode);
        $endpoint = rtrim(config('payment.hyperpay.base_url'), '/') . '/checkouts';

        $payload = [
            'entityId' => $entityId,
            'amount' => number_format($data->amount, 2, '.', ''),
            'currency' => $data->currency,
            'paymentType' => 'DB',
            'merchantTransactionId' => $this->merchantReference($data),
            'customer.email' => 'payment-service@example.com',
            'billing.country' => 'SA',
            'customer.givenName' => 'Payment',
            'customer.surname' => 'Service',
            'customParameters[project_id]' => (string) $data->projectId,
            'customParameters[user_reference]' => $data->userReference,
        ];

        if ($data->description) {
            $payload['merchantInvoiceId'] = $data->description;
        }

        if (config('payment.hyperpay.test_mode')) {
            $payload['testMode'] = 'EXTERNAL';
        }

        try {
            $response = Http::asForm()
                ->withHeaders($this->authorizationHeader())
                ->post($endpoint, $payload);
        } catch (Throwable $e) {
            return new PaymentGatewayResponse(false, 'failed', null, 'gateway_exception', $e->getMessage());
        }

        $body = $response->json() ?? [];
        $externalId = $body['id'] ?? null;
        $code = $body['result']['code'] ?? null;
        $description = $body['result']['description'] ?? 'Payment provider response';

        if ($response->failed() || ! $externalId) {
            return new PaymentGatewayResponse(false, 'failed', $externalId, $code, $description, $body);
        }

        return new PaymentGatewayResponse(true, 'pending', $externalId, $code, $description, $body);
    }

    public function verifyPayment(string $externalId, string $paymentMode): PaymentGatewayResponse
    {
        $entityId = $this->resolveEntityId($paymentMode);
        $endpoint = rtrim(config('payment.hyperpay.base_url'), '/') . '/checkouts/' . $externalId . '/payment';

        try {
            $response = Http::withHeaders($this->authorizationHeader())->get($endpoint, [
                'entityId' => $entityId,
            ]);
        } catch (Throwable $e) {
            return new PaymentGatewayResponse(false, 'failed', $externalId, 'gateway_exception', $e->getMessage());
        }

        $body = $response->json() ?? [];
        $code = $body['result']['code'] ?? null;
        $description = $body['result']['description'] ?? 'Payment provider response';
        $status = $this->mapResultCodeToStatus($code);

        return new PaymentGatewayResponse($status === 'success', $status, $externalId, $code, $description, $body);
    }

    public function refund(string $externalPaymentId, float $amount, string $currency = 'SAR'): PaymentGatewayResponse
    {
        $entityId = (string) config('payment.hyperpay.entity_ids.visa');
        $endpoint = rtrim(config('payment.hyperpay.base_url'), '/') . '/payments/' . $externalPaymentId;

        try {
            $response = Http::asForm()
                ->withHeaders($this->authorizationHeader())
                ->post($endpoint, [
                    'entityId' => $entityId,
                    'amount' => number_format($amount, 2, '.', ''),
                    'currency' => $currency,
                    'paymentType' => 'RF',
                ]);
        } catch (Throwable $e) {
            return new PaymentGatewayResponse(false, 'failed', $externalPaymentId, 'gateway_exception', $e->getMessage());
        }

        $body = $response->json() ?? [];
        $code = $body['result']['code'] ?? null;
        $description = $body['result']['description'] ?? 'Refund response';
        $status = $this->mapResultCodeToStatus($code);

        return new PaymentGatewayResponse($status === 'success', $status, $externalPaymentId, $code, $description, $body);
    }

    private function authorizationHeader(): array
    {
        return [
            'Authorization' => 'Bearer ' . config('payment.hyperpay.secret_token'),
        ];
    }

    private function resolveEntityId(string $paymentMode): string
    {
        return (string) config('payment.hyperpay.entity_ids.visa', '');
    }

    private function mapResultCodeToStatus(?string $resultCode): string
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

    private function merchantReference(CreatePaymentData $data): string
    {
        return implode('-', [
            'proj' . $data->projectId,
            'usr' . $data->userReference,
            now()->timestamp,
        ]);
    }
}

