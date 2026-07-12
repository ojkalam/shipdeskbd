<?php

namespace App\Policies;

use App\Models\User;
use App\Models\Warehouse;

class WarehousePolicy
{
    public function viewAny(User $user): bool
    {
        return true;
    }

    public function create(User $user): bool
    {
        return $user->can('inventory.manage');
    }

    public function update(User $user, Warehouse $warehouse): bool
    {
        return $user->can('inventory.manage')
            && $user->tenant_id === $warehouse->tenant_id;
    }
}
