<?php

namespace Database\Factories;

use App\Models\CourierArea;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<CourierArea>
 */
class CourierAreaFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'courier' => 'pathao',
            'type' => 'area',
            'external_id' => (string) fake()->unique()->numberBetween(1, 99999),
            'name' => fake()->streetName(),
            'parent_external_id' => null,
        ];
    }
}
