<?php

namespace App\Http\Controllers\Billing;

use App\Actions\Billing\StartCheckout;
use App\Http\Controllers\Controller;
use App\Http\Requests\Billing\StartCheckoutRequest;
use App\Models\Plan;
use App\Services\Payments\PaymentGatewayException;
use Illuminate\Http\RedirectResponse;

class CheckoutController extends Controller
{
    public function store(StartCheckoutRequest $request, StartCheckout $startCheckout): RedirectResponse
    {
        $plan = Plan::query()->where('slug', $request->string('plan')->value())->firstOrFail();

        try {
            $url = $startCheckout->handle(
                $request->user()->tenant()->firstOrFail(),
                $plan,
                $request->string('gateway')->value(),
            );
        } catch (PaymentGatewayException $e) {
            report($e);

            return back()->withErrors(['checkout' => 'Could not start the payment. Please try again.']);
        }

        return redirect()->away($url);
    }
}
