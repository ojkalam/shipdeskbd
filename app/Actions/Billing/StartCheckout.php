<?php

namespace App\Actions\Billing;

use App\Enums\PaymentStatus;
use App\Models\Payment;
use App\Models\Plan;
use App\Models\SubscriptionInvoice;
use App\Models\Tenant;
use App\Services\Payments\PaymentManager;
use Illuminate\Support\Str;

class StartCheckout
{
    public function __construct(protected PaymentManager $payments) {}

    /**
     * Create a pending invoice + payment for the plan and return the
     * hosted-checkout URL to redirect the user to.
     */
    public function handle(Tenant $tenant, Plan $plan, string $gateway): string
    {
        $invoice = SubscriptionInvoice::create([
            'tenant_id' => $tenant->id,
            'plan_id' => $plan->id,
            'invoice_number' => 'INV-'.Str::upper((string) Str::ulid()),
            'amount_paisa' => $plan->monthly_price_paisa,
            'currency' => 'BDT',
        ]);

        $payment = Payment::create([
            'tenant_id' => $tenant->id,
            'subscription_invoice_id' => $invoice->id,
            'gateway' => $gateway,
            'amount_paisa' => $invoice->amount_paisa,
            'status' => PaymentStatus::Initiated,
        ]);

        return $this->payments->gateway($gateway)->initiate($invoice, $payment);
    }
}
