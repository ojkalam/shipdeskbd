<?php

namespace Database\Seeders;

use App\Actions\Billing\StartTrial;
use App\Actions\Tenancy\CreateTenant;
use App\Enums\TenantRole;
use App\Models\Tenant;
use App\Models\User;
use App\Support\Tenancy\TenantContext;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database with two demo tenants and all role users.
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
                'owner' => ['name' => 'Ayesha Rahman (Owner)', 'email' => 'owner@dhakatrends.test'],
                'admin' => ['name' => 'Farhan Kabir (Admin)', 'email' => 'admin@dhakatrends.test'],
                'staff' => ['name' => 'Sadia Islam (Staff)', 'email' => 'staff@dhakatrends.test'],
            ],
            [
                'tenant' => 'Chattogram Bazar',
                'owner' => ['name' => 'Tanvir Ahmed (Owner)', 'email' => 'owner@ctgbazar.test'],
                'admin' => ['name' => 'Nusrat Jahan (Admin)', 'email' => 'admin@ctgbazar.test'],
                'staff' => ['name' => 'Mahmud Hasan (Staff)', 'email' => 'staff@ctgbazar.test'],
            ],
        ];

        foreach ($demoTenants as $demo) {
            $owner = $createTenant->handle($demo['tenant'], [
                ...$demo['owner'],
                'password' => 'password',
            ]);

            $startTrial->handle($owner->tenant()->firstOrFail());

            $context->runAs($owner->tenant()->firstOrFail(), function () use ($owner, $demo): void {
                // Seed Admin user
                $admin = User::firstOrCreate(
                    ['tenant_id' => $owner->tenant_id, 'email' => $demo['admin']['email']],
                    [
                        'name' => $demo['admin']['name'],
                        'password' => Hash::make('password'),
                        'is_active' => true,
                        'email_verified_at' => now(),
                    ]
                );
                $admin->assignRole(TenantRole::Admin->value);

                // Seed Staff user
                $staff = User::firstOrCreate(
                    ['tenant_id' => $owner->tenant_id, 'email' => $demo['staff']['email']],
                    [
                        'name' => $demo['staff']['name'],
                        'password' => Hash::make('password'),
                        'is_active' => true,
                        'email_verified_at' => now(),
                    ]
                );
                $staff->assignRole(TenantRole::Staff->value);
            });
        }

        // Fill the first tenant with a fully navigable demo dataset.
        (new DemoTenantSeeder)->setContainer(app())->setCommand($this->command)
            ->run(Tenant::query()->where('name', 'Dhaka Trends')->firstOrFail());

        $context->set(null);
    }
}
