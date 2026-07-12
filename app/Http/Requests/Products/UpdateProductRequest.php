<?php

namespace App\Http\Requests\Products;

use App\Models\Product;
use App\Models\ProductVariant;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

class UpdateProductRequest extends FormRequest
{
    public function authorize(): bool
    {
        $product = $this->route('product');

        return $product instanceof Product
            && ($this->user()?->can('update', $product) ?? false);
    }

    /**
     * @return array<string, array<int, mixed>>
     */
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:5000'],
            'category_id' => [
                'nullable',
                Rule::exists('categories', 'id')->where('tenant_id', $this->user()?->tenant_id),
            ],
            'image' => ['nullable', 'image', 'max:4096'],
            'is_active' => ['sometimes', 'boolean'],
            'variants' => ['required', 'array', 'min:1'],
            'variants.*.id' => [
                'nullable',
                Rule::exists(ProductVariant::class, 'id')
                    ->where('tenant_id', $this->user()?->tenant_id)
                    ->where('product_id', $this->route('product')?->id),
            ],
            'variants.*.sku' => ['required', 'string', 'max:100', 'distinct:ignore_case'],
            'variants.*.name' => ['nullable', 'string', 'max:255'],
            'variants.*.cost_price' => ['nullable', 'numeric', 'min:0', 'max:10000000'],
            'variants.*.selling_price' => ['required', 'numeric', 'min:0', 'max:10000000'],
            'variants.*.low_stock_threshold' => ['nullable', 'integer', 'min:0', 'max:100000'],
            'variants.*.is_active' => ['sometimes', 'boolean'],
        ];
    }

    public function withValidator(Validator $validator): void
    {
        $validator->after(function (Validator $validator): void {
            $product = $this->route('product');

            if (! $product instanceof Product) {
                return;
            }

            foreach ((array) $this->input('variants', []) as $index => $variant) {
                $sku = $variant['sku'] ?? null;

                if (! is_string($sku)) {
                    continue;
                }

                $clash = ProductVariant::query()
                    ->where('sku', $sku)
                    ->when(isset($variant['id']), fn ($query) => $query->whereKeyNot($variant['id']))
                    ->exists();

                if ($clash) {
                    $validator->errors()->add("variants.{$index}.sku", 'This SKU is already in use.');
                }
            }
        });
    }
}
