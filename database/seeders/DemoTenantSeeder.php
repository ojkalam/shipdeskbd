<?php

namespace Database\Seeders;

use App\Actions\Inventory\AdjustStock;
use App\Actions\Orders\CreateOrder;
use App\Actions\Orders\TransitionOrderStatus;
use App\Enums\OrderStatus;
use App\Enums\ShipmentStatus;
use App\Enums\StockMovementType;
use App\Models\ApiKey;
use App\Models\Category;
use App\Models\CodSettlement;
use App\Models\CourierAccount;
use App\Models\Customer;
use App\Models\Expense;
use App\Models\Order;
use App\Models\Product;
use App\Models\Shipment;
use App\Models\Tenant;
use App\Models\Warehouse;
use App\Support\Tenancy\TenantContext;
use Illuminate\Database\Seeder;

/**
 * Fills a tenant with a fully navigable demo: catalog, stock, customers,
 * orders in every state, shipments, a reconciled COD settlement, expenses,
 * and an API key (logged to the seeder output).
 */
class DemoTenantSeeder extends Seeder
{
    public function run(?Tenant $tenant = null): void
    {
        $tenant ??= Tenant::query()->firstOrFail();

        app(TenantContext::class)->runAs($tenant, function () use ($tenant): void {
            $this->seedTenant($tenant);
        });
    }

    protected function seedTenant(Tenant $tenant): void
    {
        $adjustStock = app(AdjustStock::class);
        $createOrder = app(CreateOrder::class);
        $transition = app(TransitionOrderStatus::class);

        $warehouse = Warehouse::query()->where('is_default', true)->firstOrFail();
        $returnsWarehouse = Warehouse::query()->firstOrCreate(
            ['tenant_id' => $tenant->id, 'name' => 'Returns Depot'],
            ['address' => 'Tejgaon I/A, Dhaka'],
        );

        // --- Catalog: 3 categories, 6 products, 10 variants with stock.
        $categories = collect(['Sarees', 'Panjabis', 'Accessories'])
            ->map(fn (string $name) => Category::query()->firstOrCreate(['tenant_id' => $tenant->id, 'name' => $name]));

        $catalog = [
            ['Jamdani Saree', 'Sarees', [['JAM-RED', 'Red', 4500, 2800], ['JAM-BLUE', 'Blue', 4500, 2800]]],
            ['Katan Saree', 'Sarees', [['KAT-GREEN', 'Green', 6200, 4100]]],
            ['Eid Panjabi', 'Panjabis', [['PANJ-M', 'M', 1850, 1100], ['PANJ-L', 'L', 1850, 1100], ['PANJ-XL', 'XL', 1950, 1150]]],
            ['Casual Panjabi', 'Panjabis', [['CPANJ-M', 'M', 1200, 750]]],
            ['Leather Belt', 'Accessories', [['BELT-1', null, 650, 320]]],
            ['Silk Scarf', 'Accessories', [['SCARF-1', null, 850, 400], ['SCARF-2', 'Printed', 950, 450]]],
        ];

        $variants = collect();

        foreach ($catalog as [$productName, $categoryName, $rows]) {
            $product = Product::query()->firstOrCreate([
                'tenant_id' => $tenant->id,
                'name' => $productName,
            ], [
                'category_id' => $categories->firstWhere('name', $categoryName)?->id,
                'description' => $productName.' — demo catalog item.',
            ]);

            foreach ($rows as [$sku, $variantName, $priceBdt, $costBdt]) {
                $variant = $product->variants()->firstOrCreate([
                    'sku' => $sku,
                ], [
                    'tenant_id' => $tenant->id,
                    'name' => $variantName,
                    'selling_price_paisa' => $priceBdt * 100,
                    'cost_price_paisa' => $costBdt * 100,
                    'low_stock_threshold' => 5,
                ]);

                $adjustStock->handle($variant, $product->variants()->count() % 2 === 0 ? $warehouse : $warehouse, 40, StockMovementType::Adjustment, note: 'Demo opening stock');
                $variants->push($variant);
            }
        }

        // --- Customers with varied risk data.
        $customers = collect([
            ['Nasrin Akter', '01711000001', 'Dhanmondi, Dhaka', ['vip']],
            ['Rahim Uddin', '01812000002', 'Uttara, Dhaka', []],
            ['Shafiq Islam', '01913000003', 'Agrabad, Chattogram', ['repeat']],
            ['Farhana Yasmin', '01614000004', 'Banani, Dhaka', ['vip', 'wholesale']],
            ['Kamal Hossain', '01715000005', 'Khulna Sadar', []],
        ])->map(fn (array $row) => Customer::query()->firstOrCreate([
            'tenant_id' => $tenant->id,
            'phone' => $row[1],
        ], [
            'name' => $row[0],
            'address_line' => $row[2],
            'city' => explode(', ', $row[2])[1] ?? 'Dhaka',
            'tags' => $row[3],
        ]));

        // --- Courier account (demo credentials).
        $courierAccount = CourierAccount::query()->firstOrCreate([
            'tenant_id' => $tenant->id,
            'courier' => 'steadfast',
            'label' => 'Demo Account',
        ], [
            'credentials' => ['api_key' => 'demo-key', 'secret_key' => 'demo-secret'],
        ]);

        // --- Orders across every state.
        $makeOrder = function (Customer $customer, array $skus, string $paymentMethod = 'cod') use ($createOrder, $tenant, $warehouse, $variants): Order {
            return $createOrder->handle($tenant, [
                'customer' => ['name' => $customer->name, 'phone' => $customer->phone, 'address_line' => $customer->address_line, 'city' => $customer->city],
                'items' => collect($skus)->map(fn (string $sku) => [
                    'product_variant_id' => $variants->firstWhere('sku', $sku)?->id,
                    'quantity' => 1,
                ])->all(),
                'warehouse_id' => $warehouse->id,
                'payment_method' => $paymentMethod,
                'delivery_charge_paisa' => 6000,
            ]);
        };

        // 2 pending
        $makeOrder($customers[0], ['JAM-RED']);
        $makeOrder($customers[1], ['PANJ-M', 'BELT-1']);

        // 1 approved
        $approved = $makeOrder($customers[2], ['KAT-GREEN']);
        $transition->handle($approved, OrderStatus::Approved);

        // 1 packed
        $packed = $makeOrder($customers[3], ['PANJ-L']);
        $transition->handle($packed, OrderStatus::Approved);
        $transition->handle($packed, OrderStatus::Packed);

        // 1 shipped with a booked shipment
        $shipped = $makeOrder($customers[4], ['SCARF-1']);
        $transition->handle($shipped, OrderStatus::Approved);
        $transition->handle($shipped, OrderStatus::Packed);
        $transition->handle($shipped, OrderStatus::Shipped);
        Shipment::query()->firstOrCreate([
            'tenant_id' => $tenant->id,
            'order_id' => $shipped->id,
        ], [
            'courier_account_id' => $courierAccount->id,
            'courier' => 'steadfast',
            'status' => ShipmentStatus::InTransit,
            'consignment_id' => '900001',
            'tracking_id' => 'DEMO-TRK-1',
            'cod_amount_paisa' => $shipped->cod_amount_paisa,
            'last_synced_at' => now(),
        ]);

        // 3 delivered with delivered COD shipments (feeds settlement + P&L)
        $deliveredShipments = collect();
        foreach ([['JAM-BLUE'], ['PANJ-XL'], ['SCARF-2', 'BELT-1']] as $index => $skus) {
            $order = $makeOrder($customers[$index], $skus);
            $transition->handle($order, OrderStatus::Approved);
            $transition->handle($order, OrderStatus::Packed);
            $transition->handle($order, OrderStatus::Shipped);
            $transition->handle($order, OrderStatus::Delivered);

            $deliveredShipments->push(Shipment::query()->firstOrCreate([
                'tenant_id' => $tenant->id,
                'order_id' => $order->id,
            ], [
                'courier_account_id' => $courierAccount->id,
                'courier' => 'steadfast',
                'status' => ShipmentStatus::Delivered,
                'consignment_id' => (string) (900100 + $index),
                'tracking_id' => 'DEMO-DLV-'.($index + 1),
                'cod_amount_paisa' => $order->cod_amount_paisa,
                'delivery_fee_paisa' => 6000,
                'cod_collected_at' => now()->subDays(2),
                'last_synced_at' => now(),
            ]));
        }

        // 1 returned (restocked to the returns depot)
        $returned = $makeOrder($customers[3], ['CPANJ-M']);
        $transition->handle($returned, OrderStatus::Approved);
        $transition->handle($returned, OrderStatus::Packed);
        $transition->handle($returned, OrderStatus::Shipped);
        $transition->handle($returned, OrderStatus::Returned, $returnsWarehouse);

        // 1 cancelled
        $cancelled = $makeOrder($customers[1], ['SCARF-1']);
        $transition->handle($cancelled, OrderStatus::Cancelled);

        // --- COD settlement over the delivered shipments (small planted variance).
        if (CodSettlement::query()->where('reference', 'DEMO-PAYOUT-1')->doesntExist()) {
            $expected = $deliveredShipments->sum(fn (Shipment $shipment) => CodSettlement::expectedForShipment($shipment));

            $settlement = CodSettlement::create([
                'tenant_id' => $tenant->id,
                'courier_account_id' => $courierAccount->id,
                'reference' => 'DEMO-PAYOUT-1',
                'payout_date' => now()->subDay()->toDateString(),
                'payout_amount_paisa' => $expected - 5000, // −৳50 planted variance
                'expected_amount_paisa' => $expected,
                'variance_paisa' => -5000,
            ]);

            $settlement->shipments()->attach($deliveredShipments->pluck('id'));
        }

        // --- Expenses.
        Expense::query()->firstOrCreate([
            'tenant_id' => $tenant->id,
            'category' => 'Facebook Ads',
        ], ['channel' => 'manual', 'amount_paisa' => 350000, 'spent_on' => now()->subDays(3)->toDateString()]);

        Expense::query()->firstOrCreate([
            'tenant_id' => $tenant->id,
            'category' => 'Packaging',
        ], ['channel' => null, 'amount_paisa' => 80000, 'spent_on' => now()->subDays(5)->toDateString()]);

        // --- API key for instant API demos.
        if (ApiKey::query()->where('name', 'Demo Key')->doesntExist()) {
            $generated = ApiKey::generate();

            ApiKey::create([
                'tenant_id' => $tenant->id,
                'name' => 'Demo Key',
                'key_prefix' => $generated['key_prefix'],
                'key_hash' => $generated['key_hash'],
            ]);

            $this->command?->warn('Demo API key for "'.$tenant->name.'": '.$generated['plain']);
        }
    }
}
