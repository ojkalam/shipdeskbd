<?php

namespace App\Actions\Api;

use App\Actions\Orders\CreateOrder;
use App\Enums\OrderChannel;
use App\Enums\OrderStatus;
use App\Models\Order;
use App\Models\ProductVariant;
use App\Models\Tenant;
use App\Models\Warehouse;
use App\Services\Billing\PlanLimitExceededException;

class UpsertApiOrder
{
    public function __construct(protected CreateOrder $createOrder) {}

    /**
     * Upsert an order by external_ref on the "api" channel: an unknown ref
     * creates a pending order; a known ref patches it while still pending.
     *
     * @param  array<string, mixed>  $data
     * @return array{order: Order, created: bool}
     *
     * @throws PlanLimitExceededException
     */
    public function handle(Tenant $tenant, array $data, ?string $sourceIp = null): array
    {
        $existing = Order::query()
            ->where('channel', OrderChannel::Api)
            ->where('external_ref', $data['external_ref'])
            ->first();

        if ($existing !== null) {
            if ($existing->status === OrderStatus::Pending) {
                $existing->update([
                    'notes' => $data['notes'] ?? $existing->notes,
                    'ship_address' => $data['customer']['address_line'] ?? $existing->ship_address,
                    'ship_city' => $data['customer']['city'] ?? $existing->ship_city,
                    'ship_zone' => $data['customer']['zone'] ?? $existing->ship_zone,
                    'ship_area' => $data['customer']['area'] ?? $existing->ship_area,
                ]);
            }

            return ['order' => $existing->refresh(), 'created' => false];
        }

        $warehouseId = $data['warehouse_id']
            ?? Warehouse::query()->where('is_default', true)->value('id')
            ?? Warehouse::query()->orderBy('id')->value('id');

        $order = $this->createOrder->handle($tenant, [
            'customer' => $data['customer'],
            'items' => array_map(function (array $item) {
                $variantId = isset($item['sku'])
                    ? ProductVariant::query()->where('sku', $item['sku'])->value('id')
                    : null;

                return [
                    'name' => $item['name'] ?? ($item['sku'] ?? 'Item'),
                    'sku' => $item['sku'] ?? null,
                    'quantity' => (int) $item['quantity'],
                    ...($variantId !== null ? ['product_variant_id' => $variantId] : []),
                    ...(isset($item['unit_price'])
                        ? ['unit_price_paisa' => (int) round(((float) $item['unit_price']) * 100)]
                        : []),
                ];
            }, $data['items']),
            'warehouse_id' => (int) $warehouseId,
            'channel' => OrderChannel::Api,
            'external_ref' => (string) $data['external_ref'],
            'payment_method' => $data['payment_method'] ?? 'cod',
            'delivery_charge_paisa' => (int) round(((float) ($data['delivery_charge'] ?? 0)) * 100),
            'discount_paisa' => (int) round(((float) ($data['discount'] ?? 0)) * 100),
            'notes' => $data['notes'] ?? null,
            'source_ip' => $sourceIp,
        ]);

        return ['order' => $order, 'created' => true];
    }
}
