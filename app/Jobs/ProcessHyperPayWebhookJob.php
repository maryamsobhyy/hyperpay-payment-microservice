<?php

namespace App\Jobs;

use App\Models\Payment;
use App\Models\Transaction;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class ProcessHyperPayWebhookJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public int $tries = 5;

    public array $backoff = [10, 30, 60, 120, 300];

    public function __construct(private readonly array $payload)
    {
    }

    public function handle(): void
    {
        $externalId = data_get($this->payload, 'id');
        if (! $externalId) {
            return;
        }

        $payment = Payment::query()->where('external_id', $externalId)->first();
        if (! $payment) {
            return;
        }

        $resultCode = (string) data_get($this->payload, 'result.code', '');
        $status = $this->mapResultCodeToStatus($resultCode);

        $payment->update([
            'status' => $status,
        ]);

        Transaction::create([
            'project_id' => $payment->project_id,
            'payment_id' => $payment->id,
            'direction' => 'webhook',
            'status' => $status,
            'code' => $resultCode,
            'message' => data_get($this->payload, 'result.description'),
            'request_payload' => [],
            'response_payload' => $this->payload,
        ]);

        SendProjectCallbackJob::dispatch(
            projectId: (int) $payment->project_id,
            payload: [
                'payment_id' => $payment->id,
                'external_id' => $payment->external_id,
                'status' => $payment->status,
                'provider' => $payment->provider,
                'user_reference' => $payment->user_reference,
            ]
        );
    }

    private function mapResultCodeToStatus(string $resultCode): string
    {
        if (preg_match('/^(000\.000\.|000\.100\.1|000\.[36])/', $resultCode) === 1) {
            return 'success';
        }

        if (preg_match('/^(000\.200)/', $resultCode) === 1) {
            return 'pending';
        }

        return 'failed';
    }
}

