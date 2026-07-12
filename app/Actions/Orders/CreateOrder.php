<?php

namespace App\Actions\Orders;

use App\Actions\Customers\FindOrCreateCustomer;
use App\Enums\OrderChannel;
use App\Enums\OrderStatus;
use App\Enums\PaymentMethod;
use App\Models\Order;
use App\Models\ProductVariant;
use App\Models\Tenant;
use App\Services\Billing\PlanLimitExceededException;
use App\Services\Billing\UsageMeterService;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class CreateOrder
{
    public function __construct(
        protected UsageMeterService $meters,
        protected FindOrCreateCustomer $findOrCreateCustomer,
    ) {}

    /**
     * Create a pending order for a tenant. Customer is found-or-created by
     * phone. Items reference variants (price defaults to the variant's) or
     * are free-form lines (connector items without a matching SKU).
     *
     * @param array{
     *     customer: array<string, mixed>,
     *     items: array<int, array<string, mixed>>,
     *     warehouse_id: int,
     *     channel?: OrderChannel,
     *     external_ref?: ?string,
     *     assignee_id?: ?int,
     *     payment_method?: string,
     *     delivery_charge_paisa?: int,
     *     discount_paisa?: int,
     *     notes?: ?string,
     *     source_ip?: ?string,
     * } $data
     *
     * @throws PlanLimitExceededException
     */
    public function handle(Tenant $tenant, array $data): Order
    {
        $this->meters->ensureCanAdd('orders', $tenant);

        return DB::transaction(function () use ($tenant, $data): Order {
            $customer = $this->findOrCreateCustomer->handle(
                $tenant->id,
                (string) $data['customer']['phone'],
                $data['customer'],
            );

            $paymentMethod = PaymentMethod::from($data['payment_method'] ?? 'cod');

            $order = Order::create([
                'tenant_id' => $tenant->id,
                'customer_id' => $customer->id,
                'warehouse_id' => $data['warehouse_id'],
                'assignee_id' => $data['assignee_id'] ?? null,
                'order_number' => $this->uniqueOrderNumber($tenant->id),
                'channel' => $data['channel'] ?? OrderChannel::Manual,
                'external_ref' => $data['external_ref'] ?? null,
                'status' => OrderStatus::Pending,
                'payment_method' => $paymentMethod,
                'delivery_charge_paisa' => (int) ($data['delivery_charge_paisa'] ?? 0),
                'discount_paisa' => (int) ($data['discount_paisa'] ?? 0),
                'ship_name' => $data['customer']['name'] ?? $customer->name,
                'ship_phone' => $customer->phone,
                'ship_address' => $data['customer']['address_line'] ?? $customer->address_line,
                'ship_city' => $data['customer']['city'] ?? $customer->city,
                'ship_zone' => $data['customer']['zone'] ?? $customer->zone,
                'ship_area' => $data['customer']['area'] ?? $customer->area,
                'source_ip' => $data['source_ip'] ?? null,
                'notes' => $data['notes'] ?? null,
            ]);

            $subtotal = 0;

            foreach ($data['items'] as $item) {
                $variant = isset($item['product_variant_id'])
                    ? ProductVariant::withoutGlobalScopes()
                        ->where('tenant_id', $tenant->id)
                        ->findOrFail($item['product_variant_id'])
                    : null;

                $quantity = (int) $item['quantity'];
                $unitPrice = isset($item['unit_price_paisa'])
                    ? (int) $item['unit_price_paisa']
                    : ($variant->selling_price_paisa ?? 0);

                $order->items()->create([
                    'tenant_id' => $tenant->id,
                    'product_variant_id' => $variant?->id,
                    'name' => $item['name'] ?? $variant?->displayName() ?? 'Item',
                    'sku' => $variant->sku ?? $item['sku'] ?? null,
                    'quantity' => $quantity,
                    'unit_price_paisa' => $unitPrice,
                ]);

                $subtotal += $quantity * $unitPrice;
            }

            $total = max(0, $subtotal + $order->delivery_charge_paisa - $order->discount_paisa);

            $order->update([
                'subtotal_paisa' => $subtotal,
                'total_paisa' => $total,
                'cod_amount_paisa' => $paymentMethod === PaymentMethod::Cod ? $total : 0,
            ]);

            return $order->refresh();
        });
    }

    protected function uniqueOrderNumber(int $tenantId): string
    {
        do {
            $number = 'SD-'.now()->format('ymd').'-'.Str::upper(Str::random(5));

            $exists = Order::withoutGlobalScopes()
                ->where('tenant_id', $tenantId)
                ->where('order_number', $number)
                ->exists();
        } while ($exists);

        return $number;
    }
}
