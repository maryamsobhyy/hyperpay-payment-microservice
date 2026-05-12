<?php

namespace App\Modules\Payments\Webhooks;

use App\Http\Controllers\Controller;
use App\Jobs\ProcessHyperPayWebhookJob;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class HyperPayWebhookController extends Controller
{
    public function __invoke(Request $request): JsonResponse
    {
        $signature = $request->header('X-HYPERPAY-SIGNATURE');
        $secret = (string) config('payment.hyperpay.webhook_secret');
        $payload = $request->getContent();

        if (! $this->isValidSignature($payload, $signature, $secret)) {
            Log::warning('HyperPay webhook rejected due to invalid signature.');

            return response()->json([
                'message' => 'Invalid webhook signature.',
            ], 401);
        }

        ProcessHyperPayWebhookJob::dispatch($request->all());

        return response()->json([
            'message' => 'Webhook accepted.',
        ], 202);
    }

    private function isValidSignature(string $payload, ?string $signature, string $secret): bool
    {
        if (! $signature || $secret === '') {
            return false;
        }

        $expected = hash_hmac('sha256', $payload, $secret);

        return hash_equals($expected, $signature);
    }
}

