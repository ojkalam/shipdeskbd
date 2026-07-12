<?php

namespace App\Actions\Billing;

use App\Enums\SubscriptionStatus;
use App\Models\Plan;
use App\Models\Subscription;
use App\Models\Tenant;

class StartTrial
{
    /**
     * Start the standard trial for a newly registered tenant.
     *
     * Returns null when the trial plan is not present (e.g. plans not seeded
     * in a bare environment); the tenant simply has no subscription then.
     */
    public function handle(Tenant $tenant): ?Subscription
    {
        $plan = Plan::query()->where('slug', config('billing.trial_plan'))->first();

        if ($plan === null) {
            return null;
        }

        return Subscription::create([
            'tenant_id' => $tenant->id,
            'plan_id' => $plan->id,
            'status' => SubscriptionStatus::Trialing,
            'trial_ends_at' => now()->addDays((int) config('billing.trial_days')),
        ]);
    }
}
