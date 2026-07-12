<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\BulkProductsRequest;
use App\Models\Product;
use App\Models\ProductVariant;
use App\Services\Billing\PlanLimitExceededException;
use App\Services\Billing\UsageMeterService;
use App\Support\Tenancy\TenantContext;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ProductApiController extends Controller
{
    /**
     * Paginated product/variant list (GET /api/v1/products).
     */
    public function index(Request $request): JsonResponse
    {
        $variants = ProductVariant::query()
            ->with('product:id,name')
            ->where('is_active', true)
            ->when($request->filled('sku'), fn ($q) => $q->where('sku', $request->string('sku')->value()))
            ->orderBy('id')
            ->paginate(min(100, max(1, $request->integer('per_page', 50))));

        return response()->json([
            'data' => collect($variants->items())->map(fn (ProductVariant $variant) => [
                'sku' => $variant->sku,
                'name' => $variant->product?->name,
                'variant_name' => $variant->name,
                'price' => round($variant->selling_price_paisa / 100, 2),
                'cost_price' => round($variant->cost_price_paisa / 100, 2),
            ]),
            'meta' => [
                'current_page' => $variants->currentPage(),
                'last_page' => $variants->lastPage(),
                'total' => $variants->total(),
            ],
        ]);
    }

    /**
     * Bulk upsert products by SKU (POST /api/v1/products/bulk).
     *
     * @throws PlanLimitExceededException
     */
    public function bulk(BulkProductsRequest $request, TenantContext $context, UsageMeterService $meters): JsonResponse
    {
        $rows = $request->validated('products');

        $existingSkus = ProductVariant::query()
            ->whereIn('sku', array_column($rows, 'sku'))
            ->pluck('sku')
            ->map(fn ($sku) => strtolower($sku))
            ->all();

        $newCount = count(array_filter($rows, fn (array $row) => ! in_array(strtolower($row['sku']), $existingSkus, true)));

        if ($newCount > 0) {
            $meters->ensureCanAdd('skus', $context->get(), $newCount);
        }

        $created = 0;
        $updated = 0;

        DB::transaction(function () use ($rows, $context, &$created, &$updated): void {
            foreach ($rows as $row) {
                $variant = ProductVariant::query()->whereRaw('LOWER(sku) = ?', [strtolower($row['sku'])])->first();

                $attributes = [
                    'selling_price_paisa' => (int) round(((float) $row['price']) * 100),
                    ...(isset($row['cost_price']) ? ['cost_price_paisa' => (int) round(((float) $row['cost_price']) * 100)] : []),
                    'name' => $row['variant_name'] ?? null,
                ];

                if ($variant !== null) {
                    $variant->update($attributes);
                    $variant->product()->update(['name' => $row['name']]);
                    $updated++;

                    continue;
                }

                $product = Product::create([
                    'tenant_id' => $context->id(),
                    'name' => $row['name'],
                ]);

                $product->variants()->create([
                    'tenant_id' => $context->id(),
                    'sku' => $row['sku'],
                    ...$attributes,
                ]);

                $created++;
            }
        });

        return response()->json(['created' => $created, 'updated' => $updated]);
    }
}
