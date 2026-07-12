<?php

namespace App\Actions\Tenancy;

use App\Enums\TenantRole;
use App\Models\Tenant;
use App\Support\Tenancy\TenantContext;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

class SetupTenantRoles
{
    /**
     * Permission => roles that hold it. Extend as milestones add abilities.
     *
     * @var array<string, array<int, string>>
     */
    public const PERMISSIONS = [
        'members.manage' => ['owner', 'admin'],
        'billing.manage' => ['owner'],
        'products.manage' => ['owner', 'admin'],
        'inventory.manage' => ['owner', 'admin', 'staff'],
        'purchase_orders.manage' => ['owner', 'admin'],
        'customers.manage' => ['owner', 'admin', 'staff'],
        'customers.merge' => ['owner', 'admin'],
        'orders.manage' => ['owner', 'admin', 'staff'],
        'orders.approve' => ['owner', 'admin'],
        'orders.assign' => ['owner', 'admin'],
        'couriers.manage' => ['owner', 'admin'],
        'shipments.manage' => ['owner', 'admin', 'staff'],
        'channels.manage' => ['owner', 'admin'],
        'fraud.manage' => ['owner', 'admin'],
        'accounting.manage' => ['owner', 'admin'],
        'notifications.manage' => ['owner', 'admin'],
        'api.manage' => ['owner', 'admin'],
    ];

    /**
     * Create (or sync) the standard roles and permissions for a tenant.
     */
    public function handle(Tenant $tenant): void
    {
        app(TenantContext::class)->runAs($tenant, function (): void {
            $roles = [];

            foreach (TenantRole::values() as $name) {
                $roles[$name] = Role::findOrCreate($name, 'web');
            }

            foreach (self::PERMISSIONS as $permission => $holders) {
                $permissionModel = Permission::findOrCreate($permission, 'web');

                foreach ($holders as $holder) {
                    $roles[$holder]->givePermissionTo($permissionModel);
                }
            }

            app(PermissionRegistrar::class)->forgetCachedPermissions();
        });
    }
}
