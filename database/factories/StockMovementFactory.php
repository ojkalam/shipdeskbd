<?php

namespace Database\Factories;

use App\Enums\StockMovementType;
use App\Models\ProductVariant;
use App\Models\StockMovement;
use App\Models\Warehouse;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<StockMovement>
 */
class StockMovementFactory extends Factory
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
            'type' => StockMovementType::Adjustment,
            'quantity' => fake()->numberBetween(1, 20),
        ];
    }
}
