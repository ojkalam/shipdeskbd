<?php

namespace Database\Factories;

use App\Models\Product;
use App\Models\ProductVariant;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<ProductVariant>
 */
class ProductVariantFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'product_id' => Product::factory(),
            'tenant_id' => fn (array $attributes) => Product::withoutGlobalScopes()
                ->findOrFail($attributes['product_id'])->tenant_id,
            'sku' => 'SKU-'.Str::upper(Str::random(8)),
            'name' => null,
            'cost_price_paisa' => fake()->numberBetween(100, 5000) * 100,
            'selling_price_paisa' => fake()->numberBetween(5001, 20000) * 100,
            'low_stock_threshold' => 5,
            'is_active' => true,
        ];
    }
}
