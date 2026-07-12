<?php

namespace App\Actions\Billing;

use App\Enums\InvoiceStatus;
use App\Enums\PaymentStatus;
use App\Models\Payment;
use App\Models\SubscriptionInvoice;
use App\Services\Payments\PaymentResult;
use Illuminate\Support\Facades\DB;

class CompleteInvoicePayment
{
    public function __construct(protected ActivateSubscription $activateSubscription) {}

    /**
     * Settle an invoice from a verified gateway result. Idempotent: replaying
     * the same (or another) successful callback for a paid invoice is a no-op.
     *
     * Returns true when the invoice is paid (now or previously).
     */
    public function handle(string $gateway, PaymentResult $result): bool
    {
        return DB::transaction(function () use ($gateway, $result): bool {
            $invoice = $this->resolveInvoice($gateway, $result);

            if ($invoice === null) {
                return false;
            }

            if ($invoice->isPaid()) {
                return true;
            }

            $payment = Payment::withoutGlobalScopes()
                ->where('subscription_invoice_id', $invoice->id)
                ->where('gateway', $gateway)
                ->where('status', PaymentStatus::Initiated)
                ->latest('id')
                ->first();

            if (! $result->successful) {
                $payment?->update([
                    'status' => PaymentStatus::Failed,
                    'payload' => $result->raw,
                ]);

                return false;
            }

            // Server-side amount/currency verification before activating.
            if ($result->amountPaisa !== $invoice->amount_paisa || $result->currency !== $invoice->currency) {
                $payment?->update([
                    'status' => PaymentStatus::Failed,
                    'payload' => ['reason' => 'amount_mismatch', ...$result->raw],
                ]);

                return false;
            }

            $payment?->update([
                'status' => PaymentStatus::Completed,
                'trx_id' => $result->gatewayTrxId,
                'gateway_payment_id' => $result->gatewayPaymentId ?? $payment->gateway_payment_id,
                'payload' => $result->raw,
            ]);

            $invoice->update([
                'status' => InvoiceStatus::Paid,
                'paid_at' => now(),
            ]);

            $this->activateSubscription->handle($invoice);

            return true;
        });
    }

    /**
     * Find the invoice by merchant reference, falling back to the gateway's
     * payment id (e.g. a bKash cancel callback carries only the paymentID).
     */
    protected function resolveInvoice(string $gateway, PaymentResult $result): ?SubscriptionInvoice
    {
        if ($result->invoiceNumber !== null) {
            return SubscriptionInvoice::withoutGlobalScopes()
                ->where('invoice_number', $result->invoiceNumber)
                ->lockForUpdate()
                ->first();
        }

        if ($result->gatewayPaymentId === null) {
            return null;
        }

        $payment = Payment::withoutGlobalScopes()
            ->where('gateway', $gateway)
            ->where('gateway_payment_id', $result->gatewayPaymentId)
            ->latest('id')
            ->first();

        if ($payment === null) {
            return null;
        }

        return SubscriptionInvoice::withoutGlobalScopes()
            ->whereKey($payment->subscription_invoice_id)
            ->lockForUpdate()
            ->first();
    }
}
