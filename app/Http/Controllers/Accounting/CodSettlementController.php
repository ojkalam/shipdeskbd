<?php

namespace App\Http\Controllers\Accounting;

use App\Actions\Accounting\ReconcileCodSettlement;
use App\Enums\ShipmentStatus;
use App\Http\Controllers\Controller;
use App\Models\CodSettlement;
use App\Models\CourierAccount;
use App\Models\Shipment;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use InvalidArgumentException;

class CodSettlementController extends Controller
{
    public function index(): View
    {
        Gate::authorize('accounting.manage');

        return view('accounting.settlements.index', [
            'settlements' => CodSettlement::query()
                ->with('courierAccount')
                ->withCount('shipments')
                ->latest('payout_date')
                ->paginate(25),
        ]);
    }

    public function create(): View
    {
        Gate::authorize('accounting.manage');

        return view('accounting.settlements.create', [
            'shipments' => Shipment::query()
                ->with(['order', 'courierAccount'])
                ->where('status', ShipmentStatus::Delivered)
                ->where('cod_amount_paisa', '>', 0)
                ->whereDoesntHave('codSettlements')
                ->latest('last_synced_at')
                ->get(),
            'accounts' => CourierAccount::query()->orderBy('courier')->get(),
        ]);
    }

    public function store(Request $request, ReconcileCodSettlement $reconcile): RedirectResponse
    {
        Gate::authorize('accounting.manage');

        $validated = $request->validate([
            'reference' => [
                'required', 'string', 'max:100',
                Rule::unique('cod_settlements', 'reference')->where('tenant_id', $request->user()->tenant_id),
            ],
            'payout_date' => ['required', 'date'],
            'payout_amount' => ['required', 'numeric', 'min:0'],
            'courier_account_id' => [
                'nullable',
                Rule::exists('courier_accounts', 'id')->where('tenant_id', $request->user()->tenant_id),
            ],
            'notes' => ['nullable', 'string', 'max:1000'],
            'shipment_ids' => ['required', 'array', 'min:1'],
            'shipment_ids.*' => ['integer'],
        ]);

        try {
            $settlement = $reconcile->handle($request->user(), [
                'reference' => $validated['reference'],
                'payout_date' => $validated['payout_date'],
                'payout_amount_paisa' => (int) round(((float) $validated['payout_amount']) * 100),
                'courier_account_id' => $validated['courier_account_id'] ?? null,
                'notes' => $validated['notes'] ?? null,
            ], array_map('intval', $validated['shipment_ids']));
        } catch (InvalidArgumentException $e) {
            return back()->withErrors(['shipment_ids' => $e->getMessage()])->withInput();
        }

        return redirect()->route('settlements.show', $settlement)->with('status', 'settlement-created');
    }

    public function show(CodSettlement $settlement): View
    {
        Gate::authorize('accounting.manage');

        return view('accounting.settlements.show', [
            'settlement' => $settlement->load(['shipments.order', 'courierAccount']),
        ]);
    }
}
