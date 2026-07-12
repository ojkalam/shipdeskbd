<?php

use App\Enums\InvoiceStatus;
use App\Enums\PaymentStatus;
use App\Enums\SubscriptionStatus;
use App\Models\Payment;
use App\Models\Plan;
use App\Models\Subscription;
use App\Models\SubscriptionInvoice;
use Illuminate\Support\Facades\Http;

function startBkashCheckout(): SubscriptionInvoice
{
    Http::fake([
        '*/tokenized/checkout/token/grant' => Http::response(['id_token' => 'ID-TOKEN', 'statusCode' => '0000']),
        '*/tokenized/checkout/create' => Http::response([
            'statusCode' => '0000',
            'paymentID' => 'BKASH-PAY-1',
            'bkashURL' => 'https://sandbox.bka.sh/checkout/BKASH-PAY-1',
        ]),
    ]);

    $owner = createTenantUser('owner');
    Plan::factory()->create(['slug' => 'basic', 'monthly_price_paisa' => 500000]);

    test()->actingAs($owner)->post(route('billing.checkout'), [
        'plan' => 'basic',
        'gateway' => 'bkash',
    ])->assertRedirect('https://sandbox.bka.sh/checkout/BKASH-PAY-1');

    auth()->logout();
    setTenant(null);

    return SubscriptionInvoice::withoutGlobalScopes()->firstOrFail();
}

test('a bkash checkout stores the paymentID and redirects to bkashURL', function () {
    $invoice = startBkashCheckout();

    $payment = Payment::withoutGlobalScopes()->firstOrFail();
    expect($payment->gateway)->toBe('bkash')
        ->and($payment->gateway_payment_id)->toBe('BKASH-PAY-1')
        ->and($invoice->status)->toBe(InvoiceStatus::Pending);
});

test('a successful bkash callback executes the payment and activates the subscription', function () {
    $invoice = startBkashCheckout();

    Http::fake([
        '*/tokenized/checkout/token/grant' => Http::response(['id_token' => 'ID-TOKEN', 'statusCode' => '0000']),
        '*/tokenized/checkout/execute' => Http::response([
            'statusCode' => '0000',
            'transactionStatus' => 'Completed',
            'trxID' => 'BK-TRX-9',
            'amount' => '5000.00',
            'currency' => 'BDT',
            'merchantInvoiceNumber' => $invoice->invoice_number,
        ]),
    ]);

    $this->get(route('billing.callbacks.bkash', [
        'paymentID' => 'BKASH-PAY-1',
        'status' => 'success',
    ]))->assertRedirect(route('billing.index'));

    expect($invoice->fresh()->status)->toBe(InvoiceStatus::Paid);
    expect(Payment::withoutGlobalScopes()->firstOrFail()->trx_id)->toBe('BK-TRX-9');
    expect(
        Subscription::withoutGlobalScopes()->where('tenant_id', $invoice->tenant_id)->firstOrFail()->status
    )->toBe(SubscriptionStatus::Active);
});

test('when execute fails the gateway falls back to the payment status query', function () {
    $invoice = startBkashCheckout();

    Http::fake([
        '*/tokenized/checkout/token/grant' => Http::response(['id_token' => 'ID-TOKEN', 'statusCode' => '0000']),
        '*/tokenized/checkout/execute' => Http::response(['statusCode' => '2062', 'statusMessage' => 'timeout']),
        '*/tokenized/checkout/payment/status' => Http::response([
            'statusCode' => '0000',
            'transactionStatus' => 'Completed',
            'trxID' => 'BK-TRX-10',
            'amount' => '5000.00',
            'currency' => 'BDT',
            'merchantInvoiceNumber' => $invoice->invoice_number,
        ]),
    ]);

    $this->get(route('billing.callbacks.bkash', [
        'paymentID' => 'BKASH-PAY-1',
        'status' => 'success',
    ]));

    expect($invoice->fresh()->status)->toBe(InvoiceStatus::Paid);
    expect(Payment::withoutGlobalScopes()->firstOrFail()->trx_id)->toBe('BK-TRX-10');
});

test('a cancelled bkash callback does not activate anything', function () {
    $invoice = startBkashCheckout();

    $this->get(route('billing.callbacks.bkash', [
        'paymentID' => 'BKASH-PAY-1',
        'status' => 'cancel',
    ]))->assertRedirect(route('billing.index'));

    expect($invoice->fresh()->status)->toBe(InvoiceStatus::Pending);
    expect(Subscription::withoutGlobalScopes()->count())->toBe(0);
    expect(Payment::withoutGlobalScopes()->firstOrFail()->status)->toBe(PaymentStatus::Failed);
});
