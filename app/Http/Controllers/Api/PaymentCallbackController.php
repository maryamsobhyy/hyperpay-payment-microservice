<?php

namespace App\Http\Controllers\Api;

use App\Helpers\UserReferenceParser;
use App\Http\Controllers\Controller;
use App\Jobs\HandlePaymentCallbackJob;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class PaymentCallbackController extends Controller
{
    public function __invoke(Request $request): JsonResponse
    {
        if ($request->header('X-API-KEY') !== (string) config('services.payment.api_key')) {
            return response()->json([
                'message' => 'Forbidden.',
            ], 403);
        }

        $validated = $request->validate([
            'payment_id' => ['required'],
            'status' => ['required', 'string'],
            'user_reference' => ['required', 'string'],
            'external_id' => ['nullable', 'string'],
        ]);

        Log::info('Payment callback received', [
            'payment_id' => $validated['payment_id'],
            'external_id' => $validated['external_id'] ?? null,
            'status' => $validated['status'],
            'user_reference' => $validated['user_reference'],
        ]);

        $tenantId = UserReferenceParser::extractTenantId($validated['user_reference']);
        $userId = UserReferenceParser::extractUserId($validated['user_reference']);

        dispatch(new HandlePaymentCallbackJob($validated));

        return response()->json([
            'message' => 'Callback queued successfully.',
            'tenant_id' => $tenantId,
            'user_id' => $userId,
        ], 202);
    }
}

