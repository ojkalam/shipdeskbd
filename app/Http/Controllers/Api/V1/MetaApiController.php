<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\CourierAccount;
use App\Models\Warehouse;
use Illuminate\Http\JsonResponse;

class MetaApiController extends Controller
{
    /**
     * Pickup locations = the tenant's warehouses (GET /api/v1/pickup-locations).
     */
    public function pickupLocations(): JsonResponse
    {
        return response()->json([
            'data' => Warehouse::query()->orderBy('name')->get()->map(fn (Warehouse $warehouse) => [
                'id' => $warehouse->id,
                'name' => $warehouse->name,
                'address' => $warehouse->address,
                'is_default' => $warehouse->is_default,
            ]),
        ]);
    }

    /**
     * Connected delivery partners (GET /api/v1/delivery-partners).
     */
    public function deliveryPartners(): JsonResponse
    {
        return response()->json([
            'data' => CourierAccount::query()
                ->where('is_active', true)
                ->orderBy('courier')
                ->get()
                ->map(fn (CourierAccount $account) => [
                    'id' => $account->id,
                    'courier' => $account->courier,
                    'label' => $account->label,
                ]),
        ]);
    }
}
