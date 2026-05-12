<?php

namespace App\Jobs;

use App\Models\Project;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Throwable;

class SendProjectCallbackJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public int $tries = 5;

    public array $backoff = [10, 30, 60, 120, 300];

    public function __construct(
        private readonly int $projectId,
        private readonly array $payload
    ) {
    }

    public function handle(): void
    {
        $project = Project::query()->find($this->projectId);
        if (! $project || ! $project->callback_url) {
            return;
        }

        try {
            Http::timeout((int) config('payment.callback.timeout_seconds', 10))
                ->withHeaders([
                    'X-PROJECT-ID' => (string) $project->id,
                    'X-PROJECT-SIGNATURE' => hash_hmac('sha256', json_encode($this->payload), $project->secret_key),
                ])
                ->post($project->callback_url, $this->payload)
                ->throw();
        } catch (Throwable $e) {
            Log::error('Payment callback dispatch failed', [
                'project_id' => $project->id,
                'callback_url' => $project->callback_url,
                'error' => $e->getMessage(),
            ]);

            throw $e;
        }
    }
}

