<?php

namespace App\Services;

use App\DTOs\PaymentRequestDTO;
use App\Exceptions\PaymentServiceException;
use Illuminate\Http\Client\Response;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Http;
use Throwable;

class PaymentService
{
    public function createPayment(PaymentRequestDTO $dto, string $paymentMode = 'visa'): array
    {
        $payload = array_merge($dto->toArray(), [
            'payment_mode' => $paymentMode,
        ]);

        Log::info('Sending payment creation request to external service', [
            'user_reference' => $dto->userReference,
            'amount' => $dto->amount,
            'currency' => $dto->currency,
            'idempotency_key' => $dto->idempotencyKey,
            'payment_mode' => $paymentMode,
        ]);

        try {
            $response = $this->request()
                ->post($this->baseUrl() . '/payments/create', $payload);

            return $this->handleResponse($response, 'create_payment');
        } catch (Throwable $e) {
            Log::error('Payment creation request failed', [
                'message' => $e->getMessage(),
                'user_reference' => $dto->userReference,
                'idempotency_key' => $dto->idempotencyKey,
            ]);

            throw new PaymentServiceException('Unable to create payment.', 502);
        }
    }

    public function getPayment(int $paymentId): array
    {
        try {
            $response = $this->request()
                ->get($this->baseUrl() . '/payments/' . $paymentId);

            return $this->handleResponse($response, 'get_payment');
        } catch (Throwable $e) {
            Log::error('Get payment request failed', [
                'payment_id' => $paymentId,
                'message' => $e->getMessage(),
            ]);

            throw new PaymentServiceException('Unable to fetch payment.', 502);
        }
    }

    public function getPaymentStatus(int $paymentId): array
    {
        try {
            $response = $this->request()
                ->get($this->baseUrl() . '/payments/' . $paymentId . '/status');

            return $this->handleResponse($response, 'get_payment_status');
        } catch (Throwable $e) {
            Log::error('Get payment status request failed', [
                'payment_id' => $paymentId,
                'message' => $e->getMessage(),
            ]);

            throw new PaymentServiceException('Unable to fetch payment status.', 502);
        }
    }

    private function request()
    {
        return Http::withHeaders([
            'X-API-KEY' => (string) config('services.payment.api_key'),
            'Accept' => 'application/json',
        ])
            ->timeout((int) config('services.payment.timeout', 10))
            ->retry(3, 200);
    }

    private function baseUrl(): string
    {
        $base = rtrim((string) config('services.payment.base_url'), '/');
        if (! str_ends_with($base, '/api')) {
            $base .= '/api';
        }

        return $base;
    }

    private function handleResponse(Response $response, string $action): array
    {
        $json = $response->json();
        $payload = is_array($json) ? $json : ['raw' => $response->body()];

        if ($response->failed()) {
            Log::error('Payment service response failed', [
                'action' => $action,
                'status_code' => $response->status(),
                'response' => $payload,
            ]);

            throw new PaymentServiceException(
                message: 'Payment service returned an error response.',
                statusCode: $response->status(),
                context: $payload
            );
        }

        Log::info('Payment service response received', [
            'action' => $action,
            'status_code' => $response->status(),
            'response_keys' => array_keys($payload),
        ]);

        return [
            'success' => true,
            'status_code' => $response->status(),
            'data' => $payload,
        ];
    }
}

