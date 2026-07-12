<?php

namespace Database\Factories;

use App\Models\ChannelConnection;
use App\Models\Tenant;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<ChannelConnection>
 */
class ChannelConnectionFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'tenant_id' => Tenant::factory(),
            'type' => 'woocommerce',
            'label' => 'Store '.fake()->unique()->numerify('####'),
            'credentials' => [
                'store_url' => 'https://demo-store.test',
                'consumer_key' => 'ck_test',
                'consumer_secret' => 'cs_test',
                'webhook_secret' => 'woo-hook-secret',
            ],
            'settings' => ['push_stock' => false],
            'status' => 'connected',
        ];
    }

    public function shopify(): static
    {
        return $this->state(fn () => [
            'type' => 'shopify',
            'credentials' => [
                'shop_domain' => 'demo-shop.myshopify.com',
                'access_token' => 'shpat_test',
                'webhook_secret' => 'shopify-hook-secret',
            ],
        ]);
    }

    public function pushesStock(): static
    {
        return $this->state(fn (array $attributes) => [
            'settings' => [...($attributes['settings'] ?? []), 'push_stock' => true],
        ]);
    }
}
