<?php

namespace App\Services\Sms;

use App\Models\Order;
use App\Models\Shipment;

class SmsTemplateRenderer
{
    /**
     * Replace template placeholders with order/shipment values.
     */
    public function render(string $template, Order $order, ?Shipment $shipment = null): string
    {
        $replacements = [
            '{customer_name}' => $order->ship_name,
            '{order_number}' => $order->order_number,
            '{total}' => number_format($order->total_paisa / 100, 2),
            '{shop_name}' => $order->tenant()->withoutGlobalScopes()->first()->name ?? 'our shop',
            '{tracking_id}' => $shipment->tracking_id ?? '',
            '{courier}' => $shipment ? ucfirst($shipment->courier) : '',
        ];

        return strtr($template, $replacements);
    }
}
