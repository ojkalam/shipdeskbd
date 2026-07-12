<?php

namespace App\Actions\Inventory;

use App\Models\PurchaseOrder;
use App\Models\User;
use App\Services\Billing\PlanLimitExceededException;
use App\Services\Billing\UsageMeterService;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class CreatePurchaseOrder
{
    public function __construct(protected UsageMeterService $meters) {}

    /**
     * @param  array{warehouse_id: int, supplier_name: string, notes?: ?string, items: array<int, array<string, mixed>>}  $data
     *
     * @throws PlanLimitExceededException
     */
    public function handle(User $user, array $data): PurchaseOrder
    {
        $this->meters->ensureCanAdd('purchase_orders', $user->tenant()->firstOrFail());

        return DB::transaction(function () use ($user, $data): PurchaseOrder {
            $purchaseOrder = PurchaseOrder::create([
                'tenant_id' => $user->tenant_id,
                'warehouse_id' => $data['warehouse_id'],
                'reference' => 'PO-'.Str::upper((string) Str::ulid()),
                'supplier_name' => $data['supplier_name'],
                'notes' => $data['notes'] ?? null,
                'created_by' => $user->id,
            ]);

            foreach ($data['items'] as $item) {
                $purchaseOrder->items()->create([
                    'product_variant_id' => $item['product_variant_id'],
                    'quantity' => (int) $item['quantity'],
                    'unit_cost_paisa' => (int) round(((float) ($item['unit_cost'] ?? 0)) * 100),
                ]);
            }

            return $purchaseOrder;
        });
    }
}
