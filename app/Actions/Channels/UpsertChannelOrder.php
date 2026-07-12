<?php

namespace App\Actions\Channels;

use App\Actions\Orders\CreateOrder;
use App\Enums\OrderChannel;
use App\Enums\OrderStatus;
use App\Models\ChannelConnection;
use App\Models\Order;
use App\Models\ProductVariant;
use App\Models\Warehouse;
use App\Rules\BangladeshiPhone;
use App\Services\Channels\NormalizedOrder;

class UpsertChannelOrder
{
    public function __construct(protected CreateOrder $createOrder) {}

    /**
     * Create or patch a local order from a store payload, keyed by
     * (tenant, channel, external_ref). Replays and order.updated webhooks
     * for a known ref patch instead of duplicating.
     */
    public function handle(ChannelConnection $connection, NormalizedOrder $normalized): Order
    {
        $channel = OrderChannel::from($connection->type);

        $existing = Order::withoutGlobalScopes()
            ->where('tenant_id', $connection->tenant_id)
            ->where('channel', $channel)
            ->where('external_ref', $normalized->externalRef)
            ->first();

        if ($existing !== null) {
            // Patch only pre-fulfilment orders; never clobber a shipped order.
            if ($existing->status === OrderStatus::Pending) {
                $existing->update([
                    'notes' => $normalized->notes ?? $existing->notes,
                    'ship_address' => $normalized->customer['address_line'] ?? $existing->ship_address,
                    'ship_city' => $normalized->customer['city'] ?? $existing->ship_city,
                ]);
            }

            return $existing;
        }

        $warehouseId = $connection->setting('warehouse_id')
            ?? Warehouse::withoutGlobalScopes()
                ->where('tenant_id', $connection->tenant_id)
                ->where('is_default', true)
                ->value('id')
            ?? Warehouse::withoutGlobalScopes()
                ->where('tenant_id', $connection->tenant_id)
                ->orderBy('id')
                ->value('id');

        return $this->createOrder->handle($connection->tenant()->firstOrFail(), [
            'customer' => [
                ...$normalized->customer,
                'phone' => $this->resolvePhone($connection, $normalized),
            ],
            'items' => array_map(fn (array $item) => [
                ...$item,
                'product_variant_id' => $item['sku'] !== null
                    ? ProductVariant::withoutGlobalScopes()
                        ->where('tenant_id', $connection->tenant_id)
                        ->where('sku', $item['sku'])
                        ->value('id')
                    : null,
            ], $normalized->items),
            'warehouse_id' => (int) $warehouseId,
            'channel' => $channel,
            'external_ref' => $normalized->externalRef,
            'payment_method' => $normalized->paymentMethod,
            'delivery_charge_paisa' => $normalized->deliveryChargePaisa,
            'discount_paisa' => $normalized->discountPaisa,
            'notes' => $normalized->notes,
            'source_ip' => $normalized->sourceIp,
        ]);
    }

    /**
     * Store phones are free-form; guest checkouts may have none. Fall back to
     * a deterministic numeric placeholder so dedupe-by-phone still works and
     * replays hit the same customer.
     */
    protected function resolvePhone(ChannelConnection $connection, NormalizedOrder $normalized): string
    {
        $phone = BangladeshiPhone::normalize($normalized->customer['phone'] ?? null);

        if ($phone !== null && $phone !== '') {
            return $phone;
        }

        return '999'.str_pad((string) abs(crc32($connection->type.'|'.$normalized->externalRef)), 10, '0', STR_PAD_LEFT);
    }
}
