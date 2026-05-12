<?php

namespace App\Jobs;

use App\Models\PaymentSubscription;
use App\Modules\Payments\Actions\CreatePaymentAction;
use App\Modules\Payments\DTOs\CreatePaymentData;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class ProcessSubscriptionRenewalJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public int $tries = 3;

    public array $backoff = [30, 120, 300];

    public function __construct(private readonly int $subscriptionId)
    {
    }

    public function handle(CreatePaymentAction $createPaymentAction): void
    {
        $subscription = PaymentSubscription::query()->find($this->subscriptionId);
        if (! $subscription || $subscription->status !== 'active') {
            return;
        }

        $payment = $createPaymentAction->execute(new CreatePaymentData(
            projectId: (int) $subscription->project_id,
            userReference: (string) $subscription->user_reference,
            amount: (float) config('payment.subscription.default_amount', 1.00),
            currency: (string) config('payment.subscription.default_currency', 'SAR'),
            paymentMode: (string) config('payment.subscription.default_payment_mode', 'visa'),
            description: 'subscription-renewal-' . $subscription->id,
            metadata: [
                'subscription_id' => $subscription->id,
                'plan_id' => $subscription->plan_id,
                'renewal' => true,
            ]
        ));

        if ($payment->status === 'success') {
            $subscription->update([
                'renewal_date' => now()->addMonth(),
            ]);
        } elseif ($payment->status === 'failed') {
            $subscription->update([
                'status' => 'past_due',
            ]);
        }
    }
}

