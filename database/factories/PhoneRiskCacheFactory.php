<?php

namespace Database\Factories;

use App\Models\PhoneRiskCache;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<PhoneRiskCache>
 */
class PhoneRiskCacheFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $total = fake()->numberBetween(5, 50);
        $delivered = fake()->numberBetween(0, $total);

        return [
            'phone' => '01'.fake()->numberBetween(3, 9).fake()->unique()->numerify('########'),
            'total_parcels' => $total,
            'delivered' => $delivered,
            'returned' => $total - $delivered,
            'fetched_at' => now(),
        ];
    }
}
