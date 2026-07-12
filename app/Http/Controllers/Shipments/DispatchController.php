<?php

namespace App\Http\Controllers\Shipments;

use App\Actions\Shipments\DispatchOrder;
use App\Enums\OrderStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\Shipments\DispatchOrderRequest;
use App\Models\CourierAccount;
use App\Models\CourierArea;
use App\Models\Order;
use App\Models\Shipment;
use App\Services\Couriers\CourierException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class DispatchController extends Controller
{
    /**
     * Dispatch form. Area selects cascade via GET params (no JS required):
     * choosing a courier account / city / zone reloads with narrower options.
     */
    public function create(Request $request, Order $order): View
    {
        Gate::authorize('create', Shipment::class);
        abort_unless(in_array($order->status, [OrderStatus::Approved, OrderStatus::Packed], true), 404);

        $accounts = CourierAccount::query()->where('is_active', true)->orderBy('courier')->get();

        $account = $request->filled('courier_account')
            ? $accounts->firstWhere('id', $request->integer('courier_account'))
            : null;

        $cachedMap = $account
            ? ($order->customer()->firstOrFail()->courier_area_map[$account->courier] ?? [])
            : [];

        $cityId = $request->input('city', $cachedMap['pathao_city_id'] ?? null);
        $zoneId = $request->input('zone', $cachedMap['pathao_zone_id'] ?? null);

        return view('shipments.dispatch', [
            'order' => $order,
            'accounts' => $accounts,
            'account' => $account,
            'cachedMap' => $cachedMap,
            'cityId' => $cityId,
            'zoneId' => $zoneId,
            'cities' => $account?->courier === 'pathao'
                ? CourierArea::query()->where('courier', 'pathao')->where('type', 'city')->orderBy('name')->get()
                : collect(),
            'zones' => $account?->courier === 'pathao' && $cityId
                ? CourierArea::query()->where('courier', 'pathao')->where('type', 'zone')->where('parent_external_id', (string) $cityId)->orderBy('name')->get()
                : collect(),
            'areas' => $account?->courier === 'pathao' && $zoneId
                ? CourierArea::query()->where('courier', 'pathao')->where('type', 'area')->where('parent_external_id', (string) $zoneId)->orderBy('name')->get()
                : collect(),
            'redxAreas' => $account?->courier === 'redx'
                ? CourierArea::query()->where('courier', 'redx')->where('type', 'area')
                    ->when($request->filled('area_q'), fn ($q) => $q->where('name', 'ilike', '%'.$request->string('area_q')->value().'%'))
                    ->orderBy('name')->limit(100)->get()
                : collect(),
        ]);
    }

    public function store(DispatchOrderRequest $request, Order $order, DispatchOrder $dispatchOrder): RedirectResponse
    {
        $account = CourierAccount::query()->findOrFail($request->integer('courier_account_id'));

        try {
            $dispatchOrder->handle($order, $account, [
                'pathao_city_id' => $request->input('pathao_city_id'),
                'pathao_zone_id' => $request->input('pathao_zone_id'),
                'pathao_area_id' => $request->input('pathao_area_id'),
                'redx_area_id' => $request->input('redx_area_id'),
                'redx_area_name' => $request->input('redx_area_name'),
                'weight' => $request->input('weight'),
            ]);
        } catch (CourierException $e) {
            return back()->withErrors(['dispatch' => $e->getMessage()])->withInput();
        }

        return redirect()->route('orders.show', $order)->with('status', 'shipment-queued');
    }
}
