<?php

namespace App\Policies;

use App\Models\Customer;
use App\Models\User;

class CustomerPolicy
{
    public function viewAny(User $user): bool
    {
        return true;
    }

    public function view(User $user, Customer $customer): bool
    {
        return $user->tenant_id === $customer->tenant_id;
    }

    public function create(User $user): bool
    {
        return $user->can('customers.manage');
    }

    public function update(User $user, Customer $customer): bool
    {
        return $user->can('customers.manage')
            && $user->tenant_id === $customer->tenant_id;
    }

    public function merge(User $user, Customer $customer): bool
    {
        return $user->can('customers.merge')
            && $user->tenant_id === $customer->tenant_id;
    }
}
