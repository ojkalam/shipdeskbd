<?php

namespace Database\Factories;

use App\Models\Customer;
use App\Models\Tenant;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Customer>
 */
class CustomerFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'tenant_id' => Tenant::factory(),
            'name' => fake()->name(),
            'phone' => '01'.fake()->numberBetween(3, 9).fake()->numerify('########'),
            'email' => fake()->optional()->safeEmail(),
            'address_line' => fake()->streetAddress(),
            'city' => 'Dhaka',
            'zone' => 'Dhanmondi',
            'area' => 'Road '.fake()->numberBetween(1, 32),
            'tags' => [],
        ];
    }
}
