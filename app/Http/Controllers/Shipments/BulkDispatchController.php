<?php

namespace App\Http\Controllers\Shipments;

use App\Actions\Shipments\DispatchOrder;
use App\Http\Controllers\Controller;
use App\Models\CourierAccount;
use App\Models\Order;
use App\Models\Shipment;
use App\Services\Couriers\CourierException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;

class BulkDispatchController extends Controller
{
    /**
     * Dispatch many approved orders to one courier. Area mappings come from
     * each customer's cached courier_area_map; rows without one fail with a
     * per-row message in the result report.
     */
    public function __invoke(Request $request, DispatchOrder $dispatchOrder): RedirectResponse
    {
        Gate::authorize('create', Shipment::class);

        $validated = $request->validate([
            'order_ids' => ['required', 'array', 'min:1', 'max:100'],
            'order_ids.*' => ['integer'],
            'courier_account_id' => [
                'required',
                Rule::exists('courier_accounts', 'id')
                    ->where('tenant_id', $request->user()->tenant_id)
                    ->where('is_active', true),
            ],
        ]);

        $account = CourierAccount::query()->findOrFail($validated['courier_account_id']);
        $orders = Order::query()->whereIn('id', $validated['order_ids'])->get();

        $report = [];

        foreach ($validated['order_ids'] as $orderId) {
            $order = $orders->firstWhere('id', $orderId);

            if ($order === null) {
                $report[] = ['order' => "#{$orderId}", 'ok' => false, 'message' => 'Order not found.'];

                continue;
            }

            try {
                $dispatchOrder->handle($order, $account);
                $report[] = ['order' => $order->order_number, 'ok' => true, 'message' => 'Shipment queued.'];
            } catch (CourierException $e) {
                $report[] = ['order' => $order->order_number, 'ok' => false, 'message' => $e->getMessage()];
            }
        }

        return back()->with('bulk_dispatch_report', $report);
    }
}
