<?php

namespace App\Policies;

use App\Models\TenantInvitation;
use App\Models\User;

class TenantInvitationPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->can('members.manage');
    }

    public function create(User $user): bool
    {
        return $user->can('members.manage');
    }

    public function delete(User $user, TenantInvitation $invitation): bool
    {
        return $user->can('members.manage')
            && $user->tenant_id === $invitation->tenant_id;
    }
}
