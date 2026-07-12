<?php

namespace App\Http\Controllers\Api\V1;

use App\Actions\Api\UpsertApiOrder;
use App\Enums\OrderChannel;
use App\Http\Controllers\Controller;
use App\Http\Requests\Api\UpsertOrderRequest;
use App\Http\Resources\OrderResource;
use App\Models\Order;
use App\Support\Tenancy\TenantContext;
use Illuminate\Http\JsonResponse;

class OrderApiController extends Controller
{
    /**
     * Upsert an order by external_ref (POST /api/v1/orders).
     */
    public function upsert(UpsertOrderRequest $request, UpsertApiOrder $upsert, TenantContext $context): JsonResponse
    {
        $result = $upsert->handle($context->get(), $request->validated(), $request->ip());

        return (new OrderResource($result['order']->load(['items', 'shipments'])))
            ->additional(['created' => $result['created']])
            ->response()
            ->setStatusCode($result['created'] ? 201 : 200);
    }

    /**
     * Fetch an order by external_ref or order number (GET /api/v1/orders/{ref}).
     */
    public function show(string $ref): OrderResource
    {
        $order = Order::query()
            ->with(['items', 'shipments'])
            ->where(function ($query) use ($ref) {
                $query->where('order_number', $ref)
                    ->orWhere(function ($query) use ($ref) {
                        $query->where('channel', OrderChannel::Api)->where('external_ref', $ref);
                    });
            })
            ->firstOrFail();

        return new OrderResource($order);
    }
}
