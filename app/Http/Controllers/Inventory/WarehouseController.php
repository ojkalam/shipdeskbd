<?php

namespace App\Http\Controllers\Inventory;

use App\Http\Controllers\Controller;
use App\Http\Requests\Inventory\StoreWarehouseRequest;
use App\Models\Warehouse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class WarehouseController extends Controller
{
    public function index(): View
    {
        Gate::authorize('viewAny', Warehouse::class);

        return view('warehouses.index', [
            'warehouses' => Warehouse::query()->withCount('stockLevels')->orderBy('name')->get(),
        ]);
    }

    public function store(StoreWarehouseRequest $request): RedirectResponse
    {
        Warehouse::create($request->validated());

        return back()->with('status', 'warehouse-created');
    }
}
