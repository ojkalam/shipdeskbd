<?php

namespace App\Policies;

use App\Enums\TenantRole;
use App\Models\User;

class UserPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->can('members.manage');
    }

    public function deactivate(User $user, User $target): bool
    {
        return $user->can('members.manage')
            && $user->tenant_id === $target->tenant_id
            && $user->id !== $target->id
            && ! $target->hasRole(TenantRole::Owner->value);
    }

    public function activate(User $user, User $target): bool
    {
        return $user->can('members.manage')
            && $user->tenant_id === $target->tenant_id;
    }
}
