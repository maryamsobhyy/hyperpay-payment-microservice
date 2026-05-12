<?php

namespace App\Modules\Payments\DTOs;

class PaymentGatewayResponse
{
    public function __construct(
        public readonly bool $success,
        public readonly string $status,
        public readonly ?string $externalId = null,
        public readonly ?string $code = null,
        public readonly ?string $message = null,
        public readonly array $payload = []
    ) {
    }

    public function toArray(): array
    {
        return [
            'success' => $this->success,
            'status' => $this->status,
            'external_id' => $this->externalId,
            'code' => $this->code,
            'message' => $this->message,
            'payload' => $this->payload,
        ];
    }
}

