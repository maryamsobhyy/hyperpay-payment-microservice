<?php

namespace App\Modules\Payments\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Payment;
use App\Models\Project;
use App\Modules\Payments\Actions\CreatePaymentAction;
use App\Modules\Payments\Actions\VerifyPaymentAction;
use App\Modules\Payments\DTOs\CreatePaymentData;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class PaymentController extends Controller
{
    public function __construct(
        private readonly CreatePaymentAction $createPaymentAction,
        private readonly VerifyPaymentAction $verifyPaymentAction
    ) {
    }

    public function create(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'user_reference' => ['required', 'string', 'max:191'],
            'amount' => ['required', 'numeric', 'min:0.01'],
            'currency' => ['required', 'string', 'size:3'],
            'payment_mode' => ['required', Rule::in(['visa', 'mada'])],
            'description' => ['nullable', 'string', 'max:191'],
            'metadata' => ['nullable', 'array'],
        ]);

        /** @var Project $project */
        $project = $request->attributes->get('project');

        $payment = $this->createPaymentAction->execute(new CreatePaymentData(
            projectId: (int) $project->id,
            userReference: (string) $validated['user_reference'],
            amount: (float) $validated['amount'],
            currency: strtoupper((string) $validated['currency']),
            paymentMode: (string) $validated['payment_mode'],
            description: $validated['description'] ?? null,
            metadata: $validated['metadata'] ?? []
        ));

        return response()->json([
            'data' => $this->transformPayment($payment),
        ], 201);
    }

    public function show(Request $request, int $id): JsonResponse
    {
        /** @var Project $project */
        $project = $request->attributes->get('project');
        $payment = Payment::query()
            ->where('project_id', $project->id)
            ->findOrFail($id);

        return response()->json([
            'data' => $this->transformPayment($payment),
        ]);
    }

    public function status(Request $request, int $id): JsonResponse
    {
        /** @var Project $project */
        $project = $request->attributes->get('project');
        $payment = Payment::query()
            ->where('project_id', $project->id)
            ->findOrFail($id);

        $payment = $this->verifyPaymentAction->execute($payment);

        return response()->json([
            'data' => [
                'id' => $payment->id,
                'status' => $payment->status,
                'external_id' => $payment->external_id,
                'provider' => $payment->provider,
            ],
        ]);
    }

    private function transformPayment(Payment $payment): array
    {
        return [
            'id' => $payment->id,
            'project_id' => $payment->project_id,
            'user_reference' => $payment->user_reference,
            'amount' => $payment->amount,
            'currency' => $payment->currency,
            'status' => $payment->status,
            'provider' => $payment->provider,
            'external_id' => $payment->external_id,
            'payment_mode' => $payment->payment_mode,
            'metadata' => $payment->metadata,
            'created_at' => optional($payment->created_at)->toIso8601String(),
        ];
    }
}

