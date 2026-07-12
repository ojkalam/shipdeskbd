<?php

namespace App\Http\Requests\Api;

use Illuminate\Foundation\Http\FormRequest;

class BulkProductsRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // authenticated by the api-key middleware
    }

    /**
     * @return array<string, array<int, mixed>>
     */
    public function rules(): array
    {
        return [
            'products' => ['required', 'array', 'min:1', 'max:200'],
            'products.*.sku' => ['required', 'string', 'max:100', 'distinct:ignore_case'],
            'products.*.name' => ['required', 'string', 'max:255'],
            'products.*.price' => ['required', 'numeric', 'min:0'],
            'products.*.cost_price' => ['nullable', 'numeric', 'min:0'],
            'products.*.variant_name' => ['nullable', 'string', 'max:255'],
        ];
    }
}
