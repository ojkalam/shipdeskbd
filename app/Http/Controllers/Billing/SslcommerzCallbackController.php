<?php

namespace App\Http\Controllers\Billing;

use App\Actions\Billing\CompleteInvoicePayment;
use App\Enums\InvoiceStatus;
use App\Enums\PaymentStatus;
use App\Http\Controllers\Controller;
use App\Models\Payment;
use App\Models\SubscriptionInvoice;
use App\Services\Payments\PaymentManager;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class SslcommerzCallbackController extends Controller
{
    public function __construct(
        protected PaymentManager $payments,
        protected CompleteInvoicePayment $completePayment,
    ) {}

    /**
     * Browser redirect target for success/fail/cancel outcomes.
     */
    public function handle(Request $request, string $outcome): RedirectResponse
    {
        abort_unless(in_array($outcome, ['success', 'fail', 'cancel'], true), 404);

        if ($outcome === 'success') {
            $result = $this->payments->gateway('sslcommerz')->verify($request);
            $paid = $this->completePayment->handle('sslcommerz', $result);

            return redirect()->route('billing.index')->with(
                $paid ? 'status' : 'error',
                $paid ? 'subscription-activated' : 'payment-not-verified',
            );
        }

        $this->markAbandoned($request->input('tran_id'), $outcome);

        return redirect()->route('billing.index')
            ->with('error', $outcome === 'fail' ? 'payment-failed' : 'payment-cancelled');
    }

    /**
     * Server-to-server IPN: validate and settle idempotently.
     */
    public function ipn(Request $request): Response
    {
        $result = $this->payments->gateway('sslcommerz')->verify($request);
        $this->completePayment->handle('sslcommerz', $result);

        return response('IPN processed');
    }

    protected function markAbandoned(mixed $tranId, string $outcome): void
    {
        if (! is_string($tranId) || $tranId === '') {
            return;
        }

        $invoice = SubscriptionInvoice::withoutGlobalScopes()
            ->where('invoice_number', $tranId)
            ->where('status', InvoiceStatus::Pending)
            ->first();

        if ($invoice === null) {
            return;
        }

        $invoice->update(['status' => $outcome === 'fail' ? InvoiceStatus::Failed : InvoiceStatus::Cancelled]);

        Payment::withoutGlobalScopes()
            ->where('subscription_invoice_id', $invoice->id)
            ->where('status', PaymentStatus::Initiated)
            ->update(['status' => PaymentStatus::Failed]);
    }
}
