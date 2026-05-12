<?php

namespace App\Http\Controllers\Api;

use App\DTOs\PaymentRequestDTO;
use App\Enums\PaymentStatus;
use App\Exceptions\PaymentServiceException;
use App\Helpers\UserReferenceParser;
use App\Http\Controllers\Controller;
use App\Models\Payment;
use App\Models\Project;
use App\Services\PaymentService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class PaymentController extends Controller
{
    public function __construct(private readonly PaymentService $paymentService)
    {
    }

    public function create(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'tenant_id' => ['required', 'integer', 'min:1'],
            'user_id' => ['nullable', 'integer', 'min:1'],
            'amount' => ['required', 'numeric', 'min:1'],
            'currency' => ['required', 'string', 'size:3'],
            'payment_mode' => ['required', Rule::in(['visa', 'mada'])],
            'idempotency_key' => ['nullable', 'string', 'max:191'],
            'metadata' => ['nullable', 'array'],
        ]);

        $idempotencyKey = (string) ($validated['idempotency_key'] ?? Str::uuid()->toString());

        $userReference = isset($validated['user_id'])
            ? UserReferenceParser::fromTenantAndUser((int) $validated['tenant_id'], (int) $validated['user_id'])
            : UserReferenceParser::fromTenant((int) $validated['tenant_id']);
        $configuredProjectId = (int) config('services.payment.local_project_id', 1);
        $project = Project::query()->find($configuredProjectId);
        if (! $project) {
            $project = Project::query()->create([
                'name' => 'local-project',
                'api_key' => 'local-project-key-' . $configuredProjectId,
                'secret_key' => 'local-project-secret-' . $configuredProjectId,
                'is_active' => true,
            ]);
        }
        $localProjectId = (int) $project->id;

        try {
            $payment = Payment::query()->firstOrCreate(
                ['idempotency_key' => $idempotencyKey],
                [
                    'project_id' => $localProjectId,
                    'user_reference' => $userReference,
                    'amount' => (float) $validated['amount'],
                    'currency' => strtoupper((string) $validated['currency']),
                    'status' => PaymentStatus::PENDING->value,
                    'provider' => 'payment_microservice',
                    'external_id' => null,
                    'payment_mode' => (string) $validated['payment_mode'],
                    'metadata' => $validated['metadata'] ?? [],
                ]
            );
        } catch (QueryException) {
            $payment = Payment::query()->where('idempotency_key', $idempotencyKey)->firstOrFail();
        }

        if (! $payment->wasRecentlyCreated) {
            Log::info('Duplicate payment request detected by idempotency key', [
                'idempotency_key' => $idempotencyKey,
                'payment_id' => $payment->id,
            ]);

            return response()->json([
                'data' => $payment->toArray(),
                'idempotent_replay' => true,
            ], 200);
        }

        $dto = new PaymentRequestDTO(
            amount: (float) $validated['amount'],
            currency: strtoupper((string) $validated['currency']),
            userReference: $userReference,
            idempotencyKey: $idempotencyKey,
            metadata: $validated['metadata'] ?? []
        );

        try {
            $response = $this->paymentService->createPayment($dto, (string) $validated['payment_mode']);
        } catch (PaymentServiceException $e) {
            return response()->json([
                'message' => $e->getMessage(),
                'context' => $e->getContext(),
            ], $e->getStatusCode());
        }

        $remoteData = $response['data']['data'] ?? [];
        $payment->update([
            'status' => $this->resolveStatus($remoteData['status'] ?? null)->value,
            'external_id' => isset($remoteData['id']) ? (string) $remoteData['id'] : null,
        ]);

        return response()->json([
            'data' => $response['data'],
            'local_payment' => $payment->toArray(),
        ], $response['status_code']);
    }

    public function show(int $id): JsonResponse
    {
        $response = $this->paymentService->getPayment($id);

        return response()->json($response['data'], $response['status_code']);
    }

    public function status(int $id): JsonResponse
    {
        $response = $this->paymentService->getPaymentStatus($id);

        return response()->json($response['data'], $response['status_code']);
    }

    private function resolveStatus(?string $status): PaymentStatus
    {
        return match ($status) {
            PaymentStatus::SUCCESS->value => PaymentStatus::SUCCESS,
            PaymentStatus::FAILED->value => PaymentStatus::FAILED,
            default => PaymentStatus::PENDING,
        };
    }
}

