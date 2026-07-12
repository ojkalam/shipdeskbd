<?php

namespace App\Jobs;

use App\Models\Order;
use App\Models\Shipment;
use App\Models\Tenant;
use App\Services\Sms\Contracts\SmsGateway;
use App\Services\Sms\SmsTemplateRenderer;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Log;

class SendOrderSms implements ShouldQueue
{
    use Queueable;

    public int $tries = 3;

    /**
     * @return array<int, int>
     */
    public function backoff(): array
    {
        return [60, 300];
    }

    public function __construct(
        public int $orderId,
        public string $event, // order_confirmed | order_shipped | order_delivered
        public ?int $shipmentId = null,
    ) {}

    public function handle(SmsGateway $gateway, SmsTemplateRenderer $renderer): void
    {
        $order = Order::withoutGlobalScopes()->findOrFail($this->orderId);
        $tenant = Tenant::query()->findOrFail($order->tenant_id);

        $setting = $tenant->smsSettingFor($this->event);

        if (! $setting['enabled']) {
            return;
        }

        // Placeholder phones (channel guest checkouts) are not real numbers.
        if (! preg_match('/^01[3-9]\d{8}$/', $order->ship_phone)) {
            return;
        }

        if ($tenant->sms_credits < 1) {
            Log::warning('SMS skipped: tenant out of credits.', [
                'tenant_id' => $tenant->id,
                'order_id' => $order->id,
                'event' => $this->event,
            ]);

            return;
        }

        $shipment = $this->shipmentId !== null
            ? Shipment::withoutGlobalScopes()->find($this->shipmentId)
            : null;

        $result = $gateway->send(
            $order->ship_phone,
            $renderer->render($setting['template'], $order, $shipment),
        );

        if ($result->successful) {
            // Atomic decrement, floored at zero.
            Tenant::query()
                ->whereKey($tenant->id)
                ->where('sms_credits', '>', 0)
                ->decrement('sms_credits');
        } else {
            Log::error('SMS send failed.', [
                'tenant_id' => $tenant->id,
                'order_id' => $order->id,
                'event' => $this->event,
                'error' => $result->message,
            ]);
        }
    }
}
