<?php

namespace App\Modules\Payments\DTOs;

class CreatePaymentData
{
    public function __construct(
        public readonly int $projectId,
        public readonly string $userReference,
        public readonly float $amount,
        public readonly string $currency,
        public readonly string $paymentMode,
        public readonly ?string $description = null,
        public readonly array $metadata = []
    ) {
    }
}

