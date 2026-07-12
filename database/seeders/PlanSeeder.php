<?php

namespace Database\Seeders;

use App\Models\Plan;
use Illuminate\Database\Seeder;

class PlanSeeder extends Seeder
{
    /**
     * Plans mirror Nuport's public tiers (prices in BDT paisa).
     */
    public function run(): void
    {
        $plans = [
            [
                'name' => 'Lite',
                'slug' => 'lite',
                'monthly_price_paisa' => 2500 * 100,
                'monthly_order_limit' => 300,
                'user_limit' => 2,
                'monthly_po_limit' => 30,
                'sku_limit' => 200,
                'sort_order' => 1,
            ],
            [
                'name' => 'Basic',
                'slug' => 'basic',
                'monthly_price_paisa' => 5000 * 100,
                'monthly_order_limit' => 1000,
                'user_limit' => 5,
                'monthly_po_limit' => 100,
                'sku_limit' => 1000,
                'sort_order' => 2,
            ],
            [
                'name' => 'Pro',
                'slug' => 'pro',
                'monthly_price_paisa' => 10000 * 100,
                'monthly_order_limit' => 3000,
                'user_limit' => 12,
                'monthly_po_limit' => 300,
                'sku_limit' => 5000,
                'sort_order' => 3,
            ],
            [
                'name' => 'Advanced',
                'slug' => 'advanced',
                'monthly_price_paisa' => 15000 * 100,
                'monthly_order_limit' => null,
                'user_limit' => null,
                'monthly_po_limit' => null,
                'sku_limit' => null,
                'sort_order' => 4,
            ],
        ];

        foreach ($plans as $plan) {
            Plan::query()->updateOrCreate(['slug' => $plan['slug']], $plan);
        }
    }
}
