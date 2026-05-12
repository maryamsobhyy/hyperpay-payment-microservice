<?php

namespace App\Jobs;

use App\Enums\PaymentStatus;
use App\Helpers\UserReferenceParser;
use App\Models\Payment;
use App\Models\PaymentSubscription;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;

class HandlePaymentCallbackJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public int $tries = 5;

    public array $backoff = [10, 30, 60, 120, 300];

    public function __construct(private readonly array $payload)
    {
    }

    public function handle(): void
    {
        $userReference = (string) ($this->payload['user_reference'] ?? '');
        $status = $this->resolveStatus((string) ($this->payload['status'] ?? ''));

        Payment::query()
            ->when(isset($this->payload['external_id']), function ($query) {
                $query->where('external_id', $this->payload['external_id']);
            }, function ($query) {
                $query->where('id', $this->payload['payment_id']);
            })
            ->where('user_reference', $userReference)
            ->update([
                'status' => $status->value,
            ]);

        if ($status === PaymentStatus::SUCCESS) {
            PaymentSubscription::query()
                ->where('user_reference', $userReference)
                ->update([
                    'status' => 'active',
                ]);
        }

        Log::info('Payment callback processed in queue job', [
            'payment_id' => $this->payload['payment_id'] ?? null,
            'external_id' => $this->payload['external_id'] ?? null,
            'tenant_id' => UserReferenceParser::extractTenantId($userReference),
            'user_id' => UserReferenceParser::extractUserId($userReference),
            'status' => $status->value,
        ]);
    }

    private function resolveStatus(string $status): PaymentStatus
    {
        return match ($status) {
            PaymentStatus::SUCCESS->value => PaymentStatus::SUCCESS,
            PaymentStatus::FAILED->value => PaymentStatus::FAILED,
            default => PaymentStatus::PENDING,
        };
    }
}

