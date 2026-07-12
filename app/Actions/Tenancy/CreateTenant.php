<?php

namespace App\Actions\Tenancy;

use App\Enums\TenantRole;
use App\Models\Tenant;
use App\Models\User;
use App\Models\Warehouse;
use App\Support\Tenancy\TenantContext;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class CreateTenant
{
    public function __construct(
        protected SetupTenantRoles $setupTenantRoles,
    ) {}

    /**
     * Create a tenant with its standard roles and an owner user.
     *
     * @param  array{name: string, email: string, password: string}  $owner
     */
    public function handle(string $tenantName, array $owner): User
    {
        return DB::transaction(function () use ($tenantName, $owner): User {
            $tenant = Tenant::create([
                'name' => $tenantName,
                'slug' => $this->uniqueSlug($tenantName),
                'sms_credits' => (int) config('sms.initial_credits'),
            ]);

            $this->setupTenantRoles->handle($tenant);

            return app(TenantContext::class)->runAs($tenant, function () use ($tenant, $owner): User {
                Warehouse::create([
                    'tenant_id' => $tenant->id,
                    'name' => 'Main Warehouse',
                    'is_default' => true,
                ]);

                $user = User::create([
                    'tenant_id' => $tenant->id,
                    'name' => $owner['name'],
                    'email' => $owner['email'],
                    'password' => Hash::make($owner['password']),
                ]);

                $user->assignRole(TenantRole::Owner->value);

                return $user;
            });
        });
    }

    protected function uniqueSlug(string $name): string
    {
        $base = Str::slug($name) ?: 'tenant';
        $slug = $base;

        while (Tenant::query()->where('slug', $slug)->exists()) {
            $slug = $base.'-'.Str::lower(Str::random(4));
        }

        return $slug;
    }
}
