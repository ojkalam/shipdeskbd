<?php

namespace Database\Seeders;

use App\Actions\Billing\StartTrial;
use App\Actions\Tenancy\CreateTenant;
use App\Enums\TenantRole;
use App\Models\Tenant;
use App\Models\User;
use App\Support\Tenancy\TenantContext;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database with two demo tenants.
     */
    public function run(): void
    {
        $this->call(PlanSeeder::class);

        $createTenant = app(CreateTenant::class);
        $startTrial = app(StartTrial::class);
        $context = app(TenantContext::class);

        $demoTenants = [
            [
                'tenant' => 'Dhaka Trends',
                'owner' => ['name' => 'Ayesha Rahman', 'email' => 'owner@dhakatrends.test'],
            ],
            [
                'tenant' => 'Chattogram Bazar',
                'owner' => ['name' => 'Tanvir Ahmed', 'email' => 'owner@ctgbazar.test'],
            ],
        ];

        foreach ($demoTenants as $demo) {
            $owner = $createTenant->handle($demo['tenant'], [
                ...$demo['owner'],
                'password' => 'password',
            ]);

            $startTrial->handle($owner->tenant()->firstOrFail());

            $context->runAs($owner->tenant()->firstOrFail(), function () use ($owner): void {
                User::factory()
                    ->count(2)
                    ->create(['tenant_id' => $owner->tenant_id])
                    ->each(fn (User $user) => $user->assignRole(TenantRole::Staff->value));
            });
        }

        // Fill the first tenant with a fully navigable demo dataset.
        (new DemoTenantSeeder)->setContainer(app())->setCommand($this->command)
            ->run(Tenant::query()->where('name', 'Dhaka Trends')->firstOrFail());

        $context->set(null);
    }
}
