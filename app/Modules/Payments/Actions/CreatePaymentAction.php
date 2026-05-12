<?php

namespace App\Modules\Payments\Actions;

use App\Models\Payment;
use App\Modules\Payments\DTOs\CreatePaymentData;
use App\Modules\Payments\Interfaces\PaymentGatewayInterface;
use Illuminate\Support\Facades\DB;

class CreatePaymentAction
{
    public function __construct(
        private readonly PaymentGatewayInterface $gateway,
        private readonly StoreTransactionAction $storeTransaction
    ) {
    }

    public function execute(CreatePaymentData $data): Payment
    {
        return DB::transaction(function () use ($data): Payment {
            $payment = Payment::create([
                'project_id' => $data->projectId,
                'user_reference' => $data->userReference,
                'amount' => $data->amount,
                'currency' => $data->currency,
                'status' => 'pending',
                'provider' => 'hyperpay',
                'payment_mode' => strtolower($data->paymentMode),
                'metadata' => $data->metadata,
            ]);

            $gatewayResponse = $this->gateway->createPayment($data);

            $payment->update([
                'status' => $gatewayResponse->status,
                'external_id' => $gatewayResponse->externalId,
            ]);

            $this->storeTransaction->execute(
                $data->projectId,
                $payment,
                'outbound',
                $gatewayResponse->status,
                $gatewayResponse->code,
                $gatewayResponse->message,
                [
                    'project_id' => $data->projectId,
                    'user_reference' => $data->userReference,
                    'amount' => $data->amount,
                    'currency' => $data->currency,
                    'payment_mode' => $data->paymentMode,
                ],
                $gatewayResponse->toArray()
            );

            return $payment->fresh();
        });
    }
}

