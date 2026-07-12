<?php

namespace App\Http\Resources;

use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin Order
 */
class OrderResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'order_number' => $this->order_number,
            'external_ref' => $this->external_ref,
            'channel' => $this->channel->value,
            'status' => $this->status->value,
            'payment_method' => $this->payment_method->value,
            'customer' => [
                'name' => $this->ship_name,
                'phone' => $this->ship_phone,
                'address' => $this->shippingAddress(),
            ],
            'items' => $this->items->map(fn ($item) => [
                'sku' => $item->sku,
                'name' => $item->name,
                'quantity' => $item->quantity,
                'unit_price' => round($item->unit_price_paisa / 100, 2),
            ]),
            'subtotal' => round($this->subtotal_paisa / 100, 2),
            'delivery_charge' => round($this->delivery_charge_paisa / 100, 2),
            'discount' => round($this->discount_paisa / 100, 2),
            'total' => round($this->total_paisa / 100, 2),
            'cod_amount' => round($this->cod_amount_paisa / 100, 2),
            'shipments' => $this->shipments->map(fn ($shipment) => [
                'courier' => $shipment->courier,
                'tracking_id' => $shipment->tracking_id,
                'status' => $shipment->status->value,
            ]),
            'created_at' => $this->created_at->toIso8601String(),
        ];
    }
}
