<?php

namespace Database\Factories;

use App\Models\IpBlock;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<IpBlock>
 */
class IpBlockFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'tenant_id' => null, // global block by default
            'ip' => fake()->unique()->ipv4(),
            'reason' => 'abuse',
        ];
    }
}
