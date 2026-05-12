<?php

namespace App\Modules\Payments\Controllers;

use App\Helpers\UserReferenceParser;
use App\Http\Controllers\Controller;
use App\Jobs\ProcessSubscriptionRenewalJob;
use App\Models\PaymentSubscription;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class SubscriptionController extends Controller
{
    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'tenant_id' => ['required', 'integer', 'min:1'],
            'user_id' => ['nullable', 'integer', 'min:1'],
            'plan_id' => ['required', 'string', 'max:191'],
        ]);

        $userReference = isset($validated['user_id'])
            ? UserReferenceParser::fromTenantAndUser((int) $validated['tenant_id'], (int) $validated['user_id'])
            : UserReferenceParser::fromTenant((int) $validated['tenant_id']);

        $subscription = PaymentSubscription::create([
            'project_id' => (int) config('services.payment.local_project_id', 1),
            'user_reference' => $userReference,
            'plan_id' => $validated['plan_id'],
            'status' => 'active',
            'renewal_date' => now()->addMonth(),
        ]);

        return response()->json([
            'data' => $subscription,
        ], 201);
    }

    public function show(Request $request, int $id): JsonResponse
    {
        $subscription = PaymentSubscription::query()
            ->findOrFail($id);

        return response()->json([
            'data' => $subscription,
        ]);
    }

    public function renew(Request $request, int $id): JsonResponse
    {
        $subscription = PaymentSubscription::query()
            ->findOrFail($id);

        ProcessSubscriptionRenewalJob::dispatch($subscription->id);

        return response()->json([
            'message' => 'Renewal job queued.',
        ], 202);
    }
}

