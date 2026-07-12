<?php

namespace App\Policies;

use App\Models\CourierAccount;
use App\Models\User;

class CourierAccountPolicy
{
    public function viewAny(User $user): bool
    {
        return true;
    }

    public function create(User $user): bool
    {
        return $user->can('couriers.manage');
    }

    public function update(User $user, CourierAccount $account): bool
    {
        return $user->can('couriers.manage')
            && $user->tenant_id === $account->tenant_id;
    }

    public function syncAreas(User $user, CourierAccount $account): bool
    {
        return $user->can('couriers.manage')
            && $user->tenant_id === $account->tenant_id;
    }
}
