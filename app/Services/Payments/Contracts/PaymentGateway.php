<?php

namespace App\Services\Payments\Contracts;

use App\Models\Payment;
use App\Models\SubscriptionInvoice;
use App\Services\Payments\PaymentResult;
use App\Services\Payments\RefundResult;
use Illuminate\Http\Request;

interface PaymentGateway
{
    /**
     * The gateway's identifier (e.g. "sslcommerz", "bkash").
     */
    public function name(): string;

    /**
     * Start a hosted checkout for the invoice and return the redirect URL.
     */
    public function initiate(SubscriptionInvoice $invoice, Payment $payment): string;

    /**
     * Verify a gateway callback/IPN server-side and return the outcome.
     */
    public function verify(Request $callback): PaymentResult;

    /**
     * Refund a completed payment (fully or partially).
     */
    public function refund(Payment $payment, int $amountPaisa): RefundResult;
}
