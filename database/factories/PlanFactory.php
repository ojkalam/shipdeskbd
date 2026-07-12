<?php

namespace Database\Factories;

use App\Models\Plan;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Plan>
 */
class PlanFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $name = fake()->unique()->words(2, true);

        return [
            'name' => Str::title($name),
            'slug' => Str::slug($name),
            'monthly_price_paisa' => fake()->numberBetween(1000, 20000) * 100,
            'monthly_order_limit' => 500,
            'user_limit' => 3,
            'monthly_po_limit' => 100,
            'sku_limit' => 500,
            'is_active' => true,
            'sort_order' => 0,
        ];
    }

    public function unlimited(): static
    {
        return $this->state(fn () => [
            'monthly_order_limit' => null,
            'user_limit' => null,
            'monthly_po_limit' => null,
            'sku_limit' => null,
        ]);
    }
}
