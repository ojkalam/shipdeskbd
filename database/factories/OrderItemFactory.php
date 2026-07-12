<?php

namespace Database\Factories;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\ProductVariant;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<OrderItem>
 */
class OrderItemFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'order_id' => Order::factory(),
            'tenant_id' => fn (array $attributes) => Order::withoutGlobalScopes()
                ->findOrFail($attributes['order_id'])->tenant_id,
            'product_variant_id' => null,
            'name' => fake()->words(3, true),
            'sku' => 'SKU-'.fake()->unique()->numerify('######'),
            'quantity' => fake()->numberBetween(1, 5),
            'unit_price_paisa' => fake()->numberBetween(100, 3000) * 100,
        ];
    }

    public function forVariant(ProductVariant $variant): static
    {
        return $this->state(fn () => [
            'product_variant_id' => $variant->id,
            'name' => $variant->displayName(),
            'sku' => $variant->sku,
            'unit_price_paisa' => $variant->selling_price_paisa,
        ]);
    }
}
