<?php

namespace Database\Factories;

use App\Models\CourierAccount;
use App\Models\Tenant;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<CourierAccount>
 */
class CourierAccountFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'tenant_id' => Tenant::factory(),
            'courier' => 'steadfast',
            'label' => 'Account '.fake()->unique()->numerify('####'),
            'credentials' => ['api_key' => 'test-api-key', 'secret_key' => 'test-secret-key'],
            'is_active' => true,
        ];
    }

    public function pathao(): static
    {
        return $this->state(fn () => [
            'courier' => 'pathao',
            'credentials' => [
                'client_id' => 'client-1',
                'client_secret' => 'secret-1',
                'username' => 'merchant@example.com',
                'password' => 'password',
                'store_id' => '4321',
                'sandbox' => true,
            ],
        ]);
    }

    public function redx(): static
    {
        return $this->state(fn () => [
            'courier' => 'redx',
            'credentials' => ['access_token' => 'redx-token', 'sandbox' => true],
        ]);
    }
}
