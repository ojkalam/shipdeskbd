<?php

namespace Database\Factories;

use App\Enums\PurchaseOrderStatus;
use App\Models\PurchaseOrder;
use App\Models\Tenant;
use App\Models\Warehouse;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<PurchaseOrder>
 */
class PurchaseOrderFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'tenant_id' => Tenant::factory(),
            'warehouse_id' => fn (array $attributes) => Warehouse::factory()->create([
                'tenant_id' => $attributes['tenant_id'],
            ])->id,
            'reference' => 'PO-'.Str::upper(Str::random(8)),
            'supplier_name' => fake()->company(),
            'status' => PurchaseOrderStatus::Ordered,
        ];
    }
}
