<?php

namespace App\Console\Commands;

use App\Jobs\ProcessSubscriptionRenewalJob;
use App\Models\PaymentSubscription;
use Illuminate\Console\Command;

class RenewDueSubscriptionsCommand extends Command
{
    protected $signature = 'payments:renew-due-subscriptions';

    protected $description = 'Queue renewal payments for due active subscriptions';

    public function handle(): int
    {
        $dueSubscriptions = PaymentSubscription::query()
            ->where('status', 'active')
            ->whereNotNull('renewal_date')
            ->where('renewal_date', '<=', now())
            ->limit(500)
            ->get(['id']);

        foreach ($dueSubscriptions as $subscription) {
            ProcessSubscriptionRenewalJob::dispatch((int) $subscription->id);
        }

        $this->info('Queued renewals: ' . $dueSubscriptions->count());

        return self::SUCCESS;
    }
}

