<?php

use App\Enums\InvoiceStatus;
use App\Enums\PaymentStatus;
use App\Enums\SubscriptionStatus;
use App\Models\Payment;
use App\Models\Plan;
use App\Models\Subscription;
use App\Models\SubscriptionInvoice;
use Illuminate\Support\Facades\Http;

function fakeSslcommerzInitiate(): void
{
    Http::fake([
        'sandbox.sslcommerz.com/gwprocess/v4/api.php' => Http::response([
            'status' => 'SUCCESS',
            'sessionkey' => 'SESSION-1',
            'GatewayPageURL' => 'https://sandbox.sslcommerz.com/EasyCheckOut/session-1',
        ]),
    ]);
}

function fakeSslcommerzValidator(string $tranId, string $amount = '2500.00', string $status = 'VALID'): void
{
    Http::fake([
        'sandbox.sslcommerz.com/validator/api/validationserverAPI.php*' => Http::response([
            'status' => $status,
            'tran_id' => $tranId,
            'bank_tran_id' => 'BANK-TRX-001',
            'amount' => $amount,
            'currency' => 'BDT',
        ]),
    ]);
}

test('an owner can start an sslcommerz checkout and is redirected to the gateway', function () {
    fakeSslcommerzInitiate();

    $owner = createTenantUser('owner');
    Plan::factory()->create(['slug' => 'basic', 'monthly_price_paisa' => 500000]);

    $response = $this->actingAs($owner)->post(route('billing.checkout'), [
        'plan' => 'basic',
        'gateway' => 'sslcommerz',
    ]);

    $response->assertRedirect('https://sandbox.sslcommerz.com/EasyCheckOut/session-1');

    $invoice = SubscriptionInvoice::withoutGlobalScopes()->firstOrFail();
    expect($invoice->amount_paisa)->toBe(500000)
        ->and($invoice->status)->toBe(InvoiceStatus::Pending);

    $payment = Payment::withoutGlobalScopes()->firstOrFail();
    expect($payment->gateway)->toBe('sslcommerz')
        ->and($payment->status)->toBe(PaymentStatus::Initiated)
        ->and($payment->gateway_payment_id)->toBe('SESSION-1');

    Http::assertSent(function ($request) {
        return str_contains($request->url(), 'gwprocess/v4/api.php')
            && $request['total_amount'] === '5000.00'
            && $request['currency'] === 'BDT';
    });
});

test('a valid success callback activates the subscription after server-side validation', function () {
    fakeSslcommerzInitiate();

    $owner = createTenantUser('owner');
    $plan = Plan::factory()->create(['slug' => 'lite', 'monthly_price_paisa' => 250000]);

    $this->actingAs($owner)->post(route('billing.checkout'), [
        'plan' => 'lite',
        'gateway' => 'sslcommerz',
    ]);

    $invoice = SubscriptionInvoice::withoutGlobalScopes()->firstOrFail();

    auth()->logout();
    setTenant(null);
    fakeSslcommerzValidator($invoice->invoice_number);

    $response = $this->post(route('billing.callbacks.sslcommerz', ['outcome' => 'success']), [
        'tran_id' => $invoice->invoice_number,
        'val_id' => 'VAL-123',
    ]);

    $response->assertRedirect(route('billing.index'));

    expect($invoice->fresh()->status)->toBe(InvoiceStatus::Paid);

    $subscription = Subscription::withoutGlobalScopes()->where('tenant_id', $owner->tenant_id)->firstOrFail();
    expect($subscription->status)->toBe(SubscriptionStatus::Active)
        ->and($subscription->plan_id)->toBe($plan->id);

    $payment = Payment::withoutGlobalScopes()->firstOrFail();
    expect($payment->status)->toBe(PaymentStatus::Completed)
        ->and($payment->trx_id)->toBe('BANK-TRX-001');
});

test('replaying the IPN does not double-activate the subscription', function () {
    fakeSslcommerzInitiate();

    $owner = createTenantUser('owner');
    Plan::factory()->create(['slug' => 'lite', 'monthly_price_paisa' => 250000]);

    $this->actingAs($owner)->post(route('billing.checkout'), [
        'plan' => 'lite',
        'gateway' => 'sslcommerz',
    ]);

    $invoice = SubscriptionInvoice::withoutGlobalScopes()->firstOrFail();

    auth()->logout();
    setTenant(null);
    fakeSslcommerzValidator($invoice->invoice_number);

    $payload = ['tran_id' => $invoice->invoice_number, 'val_id' => 'VAL-123'];

    $this->post(route('billing.callbacks.sslcommerz-ipn'), $payload)->assertOk();
    $this->post(route('billing.callbacks.sslcommerz-ipn'), $payload)->assertOk();
    $this->post(route('billing.callbacks.sslcommerz', ['outcome' => 'success']), $payload);

    expect(Subscription::withoutGlobalScopes()->where('tenant_id', $owner->tenant_id)->count())->toBe(1);
    expect($invoice->fresh()->status)->toBe(InvoiceStatus::Paid);
});

test('a callback whose validated amount mismatches the invoice does not activate', function () {
    fakeSslcommerzInitiate();

    $owner = createTenantUser('owner');
    Plan::factory()->create(['slug' => 'pro', 'monthly_price_paisa' => 1000000]);

    $this->actingAs($owner)->post(route('billing.checkout'), [
        'plan' => 'pro',
        'gateway' => 'sslcommerz',
    ]);

    $invoice = SubscriptionInvoice::withoutGlobalScopes()->firstOrFail();

    auth()->logout();
    setTenant(null);
    // Attacker paid 10 taka but claims the pro plan.
    fakeSslcommerzValidator($invoice->invoice_number, '10.00');

    $this->post(route('billing.callbacks.sslcommerz', ['outcome' => 'success']), [
        'tran_id' => $invoice->invoice_number,
        'val_id' => 'VAL-123',
    ]);

    expect($invoice->fresh()->status)->toBe(InvoiceStatus::Pending);
    expect(Subscription::withoutGlobalScopes()->where('tenant_id', $owner->tenant_id)->count())->toBe(0);
    expect(Payment::withoutGlobalScopes()->firstOrFail()->status)->toBe(PaymentStatus::Failed);
});

test('a failed callback marks the invoice failed without activation', function () {
    fakeSslcommerzInitiate();

    $owner = createTenantUser('owner');
    Plan::factory()->create(['slug' => 'lite', 'monthly_price_paisa' => 250000]);

    $this->actingAs($owner)->post(route('billing.checkout'), [
        'plan' => 'lite',
        'gateway' => 'sslcommerz',
    ]);

    $invoice = SubscriptionInvoice::withoutGlobalScopes()->firstOrFail();

    auth()->logout();
    setTenant(null);

    $this->post(route('billing.callbacks.sslcommerz', ['outcome' => 'fail']), [
        'tran_id' => $invoice->invoice_number,
    ]);

    expect($invoice->fresh()->status)->toBe(InvoiceStatus::Failed);
    expect(Subscription::withoutGlobalScopes()->count())->toBe(0);
});

test('staff cannot access billing or start a checkout', function () {
    $staff = createTenantUser('staff');
    Plan::factory()->create(['slug' => 'lite']);

    $this->actingAs($staff)->get(route('billing.index'))->assertForbidden();

    $this->actingAs($staff)->post(route('billing.checkout'), [
        'plan' => 'lite',
        'gateway' => 'sslcommerz',
    ])->assertForbidden();
});

test('checkout validation rejects unknown plans and gateways', function () {
    $owner = createTenantUser('owner');

    $response = $this->actingAs($owner)->post(route('billing.checkout'), [
        'plan' => 'does-not-exist',
        'gateway' => 'paypal',
    ]);

    $response->assertSessionHasErrors(['plan', 'gateway']);
});
