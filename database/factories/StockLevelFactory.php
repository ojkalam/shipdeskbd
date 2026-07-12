<?php

namespace Database\Factories;

use App\Models\ProductVariant;
use App\Models\StockLevel;
use App\Models\Warehouse;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<StockLevel>
 */
class StockLevelFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'warehouse_id' => Warehouse::factory(),
            'tenant_id' => fn (array $attributes) => Warehouse::withoutGlobalScopes()
                ->findOrFail($attributes['warehouse_id'])->tenant_id,
            'product_variant_id' => ProductVariant::factory(),
            'quantity' => 0,
        ];
    }
}
