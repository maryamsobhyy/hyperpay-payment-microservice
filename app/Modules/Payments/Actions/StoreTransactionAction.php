<?php

namespace App\Modules\Payments\Actions;

use App\Models\Payment;
use App\Models\Transaction;

class StoreTransactionAction
{
    public function execute(
        int $projectId,
        ?Payment $payment,
        string $direction,
        string $status,
        ?string $code,
        ?string $message,
        array $requestPayload = [],
        array $responsePayload = []
    ): Transaction {
        return Transaction::create([
            'project_id' => $projectId,
            'payment_id' => $payment?->id,
            'direction' => $direction,
            'status' => $status,
            'code' => $code,
            'message' => $message,
            'request_payload' => $requestPayload,
            'response_payload' => $responsePayload,
        ]);
    }
}

