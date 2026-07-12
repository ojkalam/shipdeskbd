<?php

namespace App\Policies;

use App\Models\ChannelConnection;
use App\Models\User;

class ChannelConnectionPolicy
{
    public function viewAny(User $user): bool
    {
        return true;
    }

    public function create(User $user): bool
    {
        return $user->can('channels.manage');
    }

    public function update(User $user, ChannelConnection $connection): bool
    {
        return $user->can('channels.manage')
            && $user->tenant_id === $connection->tenant_id;
    }

    public function delete(User $user, ChannelConnection $connection): bool
    {
        return $user->can('channels.manage')
            && $user->tenant_id === $connection->tenant_id;
    }
}
