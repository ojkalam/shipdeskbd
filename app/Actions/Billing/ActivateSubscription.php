<?php

namespace App\Actions\Billing;

use App\Enums\SubscriptionStatus;
use App\Models\Subscription;
use App\Models\SubscriptionInvoice;

class ActivateSubscription
{
    /**
     * Activate the subscription paid for by the invoice: supersede any
     * current subscription and start a fresh paid period.
     */
    public function handle(SubscriptionInvoice $invoice): Subscription
    {
        Subscription::withoutGlobalScopes()
            ->where('tenant_id', $invoice->tenant_id)
            ->whereIn('status', [SubscriptionStatus::Trialing, SubscriptionStatus::Active])
            ->update([
                'status' => SubscriptionStatus::Cancelled,
                'cancelled_at' => now(),
            ]);

        return Subscription::create([
            'tenant_id' => $invoice->tenant_id,
            'plan_id' => $invoice->plan_id,
            'status' => SubscriptionStatus::Active,
            'current_period_start' => now(),
            'current_period_end' => now()->addDays((int) config('billing.period_days')),
        ]);
    }
}
