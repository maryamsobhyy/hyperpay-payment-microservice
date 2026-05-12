<?php

namespace App\Modules\Payments\Actions;

use App\Models\Payment;
use App\Modules\Payments\Interfaces\PaymentGatewayInterface;

class VerifyPaymentAction
{
    public function __construct(
        private readonly PaymentGatewayInterface $gateway,
        private readonly StoreTransactionAction $storeTransaction
    ) {
    }

    public function execute(Payment $payment): Payment
    {
        $verification = $this->gateway->verifyPayment((string) $payment->external_id, (string) $payment->payment_mode);

        $payment->update([
            'status' => $verification->status,
        ]);

        $this->storeTransaction->execute(
            (int) $payment->project_id,
            $payment,
            'inbound',
            $verification->status,
            $verification->code,
            $verification->message,
            [
                'external_id' => $payment->external_id,
                'payment_mode' => $payment->payment_mode,
            ],
            $verification->toArray()
        );

        return $payment->fresh();
    }
}

