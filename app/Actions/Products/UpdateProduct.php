<?php

namespace App\Actions\Products;

use App\Models\Product;
use App\Models\User;
use App\Services\Billing\PlanLimitExceededException;
use App\Services\Billing\UsageMeterService;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;

class UpdateProduct
{
    public function __construct(protected UsageMeterService $meters) {}

    /**
     * Update the product and sync variants: rows with an id are updated,
     * rows without are created (metered), and existing variants missing
     * from the payload are deactivated (never deleted — ledger history).
     *
     * @param  array<string, mixed>  $data
     *
     * @throws PlanLimitExceededException
     */
    public function handle(User $user, Product $product, array $data, ?UploadedFile $image = null): Product
    {
        $variants = $data['variants'];
        $newCount = count(array_filter($variants, fn (array $v) => empty($v['id'])));

        if ($newCount > 0) {
            $this->meters->ensureCanAdd('skus', $user->tenant()->firstOrFail(), $newCount);
        }

        return DB::transaction(function () use ($user, $product, $data, $variants, $image): Product {
            $product->update([
                'category_id' => $data['category_id'] ?? null,
                'name' => $data['name'],
                'description' => $data['description'] ?? null,
                'is_active' => (bool) ($data['is_active'] ?? $product->is_active),
                ...($image !== null ? ['image_path' => $image->store('products', 'public')] : []),
            ]);

            $keptIds = [];

            foreach ($variants as $variant) {
                $attributes = [
                    'sku' => $variant['sku'],
                    'name' => $variant['name'] ?? null,
                    'cost_price_paisa' => (int) round(((float) ($variant['cost_price'] ?? 0)) * 100),
                    'selling_price_paisa' => (int) round(((float) ($variant['selling_price'] ?? 0)) * 100),
                    'low_stock_threshold' => (int) ($variant['low_stock_threshold'] ?? 5),
                    'is_active' => (bool) ($variant['is_active'] ?? true),
                ];

                if (! empty($variant['id'])) {
                    $existing = $product->variants()->whereKey($variant['id'])->firstOrFail();
                    $existing->update($attributes);
                    $keptIds[] = $existing->id;
                } else {
                    $keptIds[] = $product->variants()->create([
                        'tenant_id' => $user->tenant_id,
                        ...$attributes,
                    ])->id;
                }
            }

            $product->variants()->whereNotIn('id', $keptIds)->update(['is_active' => false]);

            return $product;
        });
    }
}
