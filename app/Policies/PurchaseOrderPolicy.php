<?php

namespace App\Policies;

use App\Models\PurchaseOrder;
use App\Models\User;

class PurchaseOrderPolicy
{
    public function viewAny(User $user): bool
    {
        return true;
    }

    public function view(User $user, PurchaseOrder $purchaseOrder): bool
    {
        return $user->tenant_id === $purchaseOrder->tenant_id;
    }

    public function create(User $user): bool
    {
        return $user->can('purchase_orders.manage');
    }

    public function receive(User $user, PurchaseOrder $purchaseOrder): bool
    {
        return $user->can('purchase_orders.manage')
            && $user->tenant_id === $purchaseOrder->tenant_id;
    }

    public function cancel(User $user, PurchaseOrder $purchaseOrder): bool
    {
        return $user->can('purchase_orders.manage')
            && $user->tenant_id === $purchaseOrder->tenant_id;
    }
}
