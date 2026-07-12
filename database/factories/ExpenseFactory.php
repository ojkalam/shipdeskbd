<?php

namespace Database\Factories;

use App\Models\Expense;
use App\Models\Tenant;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Expense>
 */
class ExpenseFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'tenant_id' => Tenant::factory(),
            'category' => fake()->randomElement(['ads', 'packaging', 'rent', 'salary']),
            'channel' => null,
            'amount_paisa' => fake()->numberBetween(100, 20000) * 100,
            'spent_on' => now()->toDateString(),
        ];
    }
}
