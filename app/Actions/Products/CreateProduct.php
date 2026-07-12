<?php

namespace App\Actions\Products;

use App\Models\Product;
use App\Models\User;
use App\Services\Billing\PlanLimitExceededException;
use App\Services\Billing\UsageMeterService;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;

class CreateProduct
{
    public function __construct(protected UsageMeterService $meters) {}

    /**
     * @param  array{name: string, description?: ?string, category_id?: ?int, variants: array<int, array<string, mixed>>}  $data
     *
     * @throws PlanLimitExceededException
     */
    public function handle(User $user, array $data, ?UploadedFile $image = null): Product
    {
        $tenant = $user->tenant()->firstOrFail();

        $this->meters->ensureCanAdd('skus', $tenant, count($data['variants']));

        return DB::transaction(function () use ($user, $data, $image): Product {
            $product = Product::create([
                'tenant_id' => $user->tenant_id,
                'category_id' => $data['category_id'] ?? null,
                'name' => $data['name'],
                'description' => $data['description'] ?? null,
                'image_path' => $image?->store('products', 'public'),
            ]);

            foreach ($data['variants'] as $variant) {
                $product->variants()->create([
                    'tenant_id' => $user->tenant_id,
                    'sku' => $variant['sku'],
                    'name' => $variant['name'] ?? null,
                    'cost_price_paisa' => (int) round(((float) ($variant['cost_price'] ?? 0)) * 100),
                    'selling_price_paisa' => (int) round(((float) ($variant['selling_price'] ?? 0)) * 100),
                    'low_stock_threshold' => (int) ($variant['low_stock_threshold'] ?? 5),
                ]);
            }

            return $product;
        });
    }
}
