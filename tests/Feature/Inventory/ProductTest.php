<?php

use App\Models\Plan;
use App\Models\Product;
use App\Models\ProductVariant;
use App\Models\Subscription;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

test('an admin can create a product with variants and an image', function () {
    Storage::fake('public');

    $admin = createTenantUser('admin');

    $response = $this->actingAs($admin)->post(route('products.store'), [
        'name' => 'Panjabi Premium',
        'description' => 'Eid collection',
        'image' => UploadedFile::fake()->image('panjabi.jpg'),
        'variants' => [
            ['sku' => 'PANJ-RED-M', 'name' => 'Red / M', 'cost_price' => '800', 'selling_price' => '1200', 'low_stock_threshold' => 3],
            ['sku' => 'PANJ-RED-L', 'name' => 'Red / L', 'cost_price' => '850', 'selling_price' => '1250'],
        ],
    ]);

    $response->assertRedirect(route('products.index'));

    setTenant($admin->tenant()->firstOrFail());
    $product = Product::query()->firstOrFail();

    expect($product->name)->toBe('Panjabi Premium')
        ->and($product->variants)->toHaveCount(2)
        ->and($product->image_path)->not->toBeNull();

    Storage::disk('public')->assertExists($product->image_path);

    $variant = ProductVariant::query()->where('sku', 'PANJ-RED-M')->firstOrFail();
    expect($variant->cost_price_paisa)->toBe(80000)
        ->and($variant->selling_price_paisa)->toBe(120000)
        ->and($variant->low_stock_threshold)->toBe(3);
});

test('staff cannot create products', function () {
    $staff = createTenantUser('staff');

    $this->actingAs($staff)->post(route('products.store'), [
        'name' => 'Nope',
        'variants' => [['sku' => 'X', 'selling_price' => '10']],
    ])->assertForbidden();
});

test('product creation requires at least one variant with a unique sku', function () {
    $admin = createTenantUser('admin');

    $this->actingAs($admin)->post(route('products.store'), [
        'name' => 'No variants',
        'variants' => [],
    ])->assertSessionHasErrors('variants');

    ProductVariant::factory()->create([
        'tenant_id' => $admin->tenant_id,
        'product_id' => Product::factory()->create(['tenant_id' => $admin->tenant_id])->id,
        'sku' => 'DUPE-1',
    ]);

    $this->actingAs($admin)->post(route('products.store'), [
        'name' => 'Dupe product',
        'variants' => [['sku' => 'DUPE-1', 'selling_price' => '10']],
    ])->assertSessionHasErrors('variants.0.sku');
});

test('the same sku can exist in two different tenants', function () {
    $adminA = createTenantUser('admin');
    $this->actingAs($adminA)->post(route('products.store'), [
        'name' => 'Product A',
        'variants' => [['sku' => 'SHARED-SKU', 'selling_price' => '10']],
    ])->assertRedirect(route('products.index'));

    auth()->logout();

    $adminB = createTenantUser('admin');
    $this->actingAs($adminB)->post(route('products.store'), [
        'name' => 'Product B',
        'variants' => [['sku' => 'SHARED-SKU', 'selling_price' => '10']],
    ])->assertRedirect(route('products.index'));

    expect(ProductVariant::withoutGlobalScopes()->where('sku', 'SHARED-SKU')->count())->toBe(2);
});

test('creating variants beyond the plan sku limit is blocked', function () {
    $admin = createTenantUser('admin');
    $plan = Plan::factory()->create(['sku_limit' => 2]);
    Subscription::factory()->create(['tenant_id' => $admin->tenant_id, 'plan_id' => $plan->id]);

    $response = $this->actingAs($admin)->post(route('products.store'), [
        'name' => 'Too many variants',
        'variants' => [
            ['sku' => 'A-1', 'selling_price' => '10'],
            ['sku' => 'A-2', 'selling_price' => '10'],
            ['sku' => 'A-3', 'selling_price' => '10'],
        ],
    ]);

    $response->assertSessionHasErrors('plan_limit');
    expect(Product::withoutGlobalScopes()->count())->toBe(0);
});

test('a product list is tenant isolated', function () {
    $adminA = createTenantUser('admin');
    $adminB = createTenantUser('admin');

    $productB = Product::factory()->create(['tenant_id' => $adminB->tenant_id, 'name' => 'Secret B Product']);

    $this->actingAs($adminA)->get(route('products.index'))
        ->assertOk()
        ->assertDontSee('Secret B Product');

    $this->actingAs($adminA)->get(route('products.edit', $productB))->assertNotFound();
});

test('updating a product edits variants and deactivates removed ones', function () {
    $admin = createTenantUser('admin');
    setTenant($admin->tenant()->firstOrFail());

    $product = Product::factory()->create(['tenant_id' => $admin->tenant_id]);
    $keep = ProductVariant::factory()->create(['tenant_id' => $admin->tenant_id, 'product_id' => $product->id, 'sku' => 'KEEP-1']);
    $drop = ProductVariant::factory()->create(['tenant_id' => $admin->tenant_id, 'product_id' => $product->id, 'sku' => 'DROP-1']);

    $response = $this->actingAs($admin)->patch(route('products.update', $product), [
        'name' => 'Renamed Product',
        'variants' => [
            ['id' => $keep->id, 'sku' => 'KEEP-1', 'selling_price' => '99'],
            ['sku' => 'NEW-1', 'selling_price' => '150'],
        ],
    ]);

    $response->assertRedirect(route('products.index'));

    expect($product->fresh()->name)->toBe('Renamed Product')
        ->and($keep->fresh()->selling_price_paisa)->toBe(9900)
        ->and($drop->fresh()->is_active)->toBeFalse()
        ->and(ProductVariant::query()->where('sku', 'NEW-1')->exists())->toBeTrue();
});
