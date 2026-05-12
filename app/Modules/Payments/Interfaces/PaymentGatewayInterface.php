<?php

namespace App\Modules\Payments\Interfaces;

use App\Modules\Payments\DTOs\CreatePaymentData;
use App\Modules\Payments\DTOs\PaymentGatewayResponse;

interface PaymentGatewayInterface
{
    public function createPayment(CreatePaymentData $data): PaymentGatewayResponse;

    public function verifyPayment(string $externalId, string $paymentMode): PaymentGatewayResponse;

    public function refund(string $externalPaymentId, float $amount, string $currency = 'SAR'): PaymentGatewayResponse;
}

