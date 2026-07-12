<?php

namespace App\Http\Controllers\Billing;

use App\Actions\Billing\CompleteInvoicePayment;
use App\Http\Controllers\Controller;
use App\Services\Payments\PaymentManager;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class BkashCallbackController extends Controller
{
    public function __invoke(
        Request $request,
        PaymentManager $payments,
        CompleteInvoicePayment $completePayment,
    ): RedirectResponse {
        $result = $payments->gateway('bkash')->verify($request);
        $paid = $completePayment->handle('bkash', $result);

        return redirect()->route('billing.index')->with(
            $paid ? 'status' : 'error',
            $paid ? 'subscription-activated' : 'payment-not-verified',
        );
    }
}
