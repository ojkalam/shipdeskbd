<?php

namespace Database\Factories;

use App\Models\ApiKey;
use App\Models\Tenant;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<ApiKey>
 */
class ApiKeyFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $generated = ApiKey::generate();

        return [
            'tenant_id' => Tenant::factory(),
            'name' => 'Key '.fake()->unique()->numerify('###'),
            'key_prefix' => $generated['key_prefix'],
            'key_hash' => $generated['key_hash'],
            'is_active' => true,
        ];
    }

    /**
     * Create with a known plaintext key for tests.
     */
    public function withPlainKey(string $plain): static
    {
        return $this->state(fn () => [
            'key_prefix' => substr($plain, 0, 12),
            'key_hash' => hash('sha256', $plain),
        ]);
    }
}
