<?php

namespace App\Policies;

use App\Enums\OrderStatus;
use App\Models\Order;
use App\Models\User;

class OrderPolicy
{
    public function viewAny(User $user): bool
    {
        return true;
    }

    public function view(User $user, Order $order): bool
    {
        return $user->tenant_id === $order->tenant_id;
    }

    public function create(User $user): bool
    {
        return $user->can('orders.manage');
    }

    public function update(User $user, Order $order): bool
    {
        return $user->can('orders.manage')
            && $user->tenant_id === $order->tenant_id;
    }

    public function transition(User $user, Order $order, OrderStatus $target): bool
    {
        if ($user->tenant_id !== $order->tenant_id) {
            return false;
        }

        if ($target === OrderStatus::Approved) {
            return $user->can('orders.approve');
        }

        return $user->can('orders.manage');
    }

    public function assign(User $user, Order $order): bool
    {
        return $user->can('orders.assign')
            && $user->tenant_id === $order->tenant_id;
    }
}
