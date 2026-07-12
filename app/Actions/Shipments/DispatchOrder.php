<?php

namespace App\Actions\Shipments;

use App\Enums\OrderStatus;
use App\Enums\ShipmentStatus;
use App\Jobs\CreateConsignment;
use App\Models\CourierAccount;
use App\Models\Order;
use App\Models\Shipment;
use App\Services\Couriers\CourierException;
use Illuminate\Support\Facades\DB;

class DispatchOrder
{
    /**
     * Meta keys a courier needs before a shipment can be booked.
     */
    protected const REQUIRED_META = [
        'pathao' => ['pathao_city_id', 'pathao_zone_id', 'pathao_area_id'],
        'redx' => ['redx_area_id', 'redx_area_name'],
        'steadfast' => [],
    ];

    /**
     * Create a pending shipment for an approved/packed order and queue the
     * consignment booking. Area mappings fall back to (and are cached on)
     * the customer's courier_area_map.
     *
     * @param  array<string, mixed>  $meta
     *
     * @throws CourierException
     */
    public function handle(Order $order, CourierAccount $account, array $meta = []): Shipment
    {
        if (! in_array($order->status, [OrderStatus::Approved, OrderStatus::Packed], true)) {
            throw new CourierException('Only approved or packed orders can be dispatched.');
        }

        if ($order->shipments()->whereNotIn('status', [ShipmentStatus::Failed, ShipmentStatus::Cancelled])->exists()) {
            throw new CourierException('This order already has an active shipment.');
        }

        $customer = $order->customer()->firstOrFail();
        $cachedMap = $customer->courier_area_map[$account->courier] ?? [];
        $meta = array_filter($meta, fn ($value) => $value !== null && $value !== '') + $cachedMap;

        foreach (self::REQUIRED_META[$account->courier] ?? [] as $key) {
            if (empty($meta[$key])) {
                throw new CourierException(
                    'Missing courier area mapping ('.str_replace('_', ' ', $key).') for this customer.'
                );
            }
        }

        return DB::transaction(function () use ($order, $account, $meta, $customer, $cachedMap): Shipment {
            $shipment = Shipment::create([
                'tenant_id' => $order->tenant_id,
                'order_id' => $order->id,
                'courier_account_id' => $account->id,
                'courier' => $account->courier,
                'status' => ShipmentStatus::Pending,
                'cod_amount_paisa' => $order->cod_amount_paisa,
                'meta' => $meta,
            ]);

            // Remember the mapping for one-click / bulk dispatch next time.
            if ($meta !== $cachedMap) {
                $customer->update([
                    'courier_area_map' => [
                        ...($customer->courier_area_map ?? []),
                        $account->courier => $meta,
                    ],
                ]);
            }

            CreateConsignment::dispatch($shipment->id);

            return $shipment;
        });
    }
}
