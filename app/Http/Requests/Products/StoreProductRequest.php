<?php

namespace App\Http\Requests\Products;

use App\Models\Product;
use App\Models\ProductVariant;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreProductRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('create', Product::class) ?? false;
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
            'variants' => ['required', 'array', 'min:1'],
            'variants.*.sku' => [
                'required', 'string', 'max:100', 'distinct:ignore_case',
                Rule::unique(ProductVariant::class, 'sku')->where('tenant_id', $this->user()?->tenant_id),
            ],
            'variants.*.name' => ['nullable', 'string', 'max:255'],
            'variants.*.cost_price' => ['nullable', 'numeric', 'min:0', 'max:10000000'],
            'variants.*.selling_price' => ['required', 'numeric', 'min:0', 'max:10000000'],
            'variants.*.low_stock_threshold' => ['nullable', 'integer', 'min:0', 'max:100000'],
        ];
    }
}
