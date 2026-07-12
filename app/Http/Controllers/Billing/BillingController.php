<?php

namespace App\Http\Controllers\Billing;

use App\Http\Controllers\Controller;
use App\Models\Plan;
use App\Models\SubscriptionInvoice;
use App\Services\Billing\UsageMeterService;
use App\Services\Payments\PaymentManager;
use App\Support\Tenancy\TenantContext;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class BillingController extends Controller
{
    public function index(
        TenantContext $context,
        UsageMeterService $meters,
        PaymentManager $payments,
    ): View {
        Gate::authorize('billing.manage');

        $tenant = $context->get();
        abort_if($tenant === null, 404);

        $subscription = $tenant->currentSubscription();
        $plan = $subscription?->plan()->first();

        $usage = [];
        foreach ($meters->metrics() as $metric) {
            $usage[$metric] = [
                'used' => $meters->usage($metric, $tenant),
                'limit' => $plan?->limitFor($metric),
            ];
        }

        return view('billing.index', [
            'subscription' => $subscription,
            'currentPlan' => $plan,
            'plans' => Plan::query()->where('is_active', true)->orderBy('sort_order')->get(),
            'usage' => $usage,
            'gateways' => $payments->available(),
            'invoices' => SubscriptionInvoice::query()->with('plan')->latest()->limit(24)->get(),
        ]);
    }
}
