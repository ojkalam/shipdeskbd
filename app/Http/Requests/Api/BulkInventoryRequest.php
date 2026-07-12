<?php

namespace App\Http\Requests\Api;

use App\Support\Tenancy\TenantContext;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class BulkInventoryRequest extends FormRequest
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
        $tenantId = app(TenantContext::class)->id();

        return [
            'levels' => ['required', 'array', 'min:1', 'max:500'],
            'levels.*.sku' => [
                'required', 'string',
                Rule::exists('product_variants', 'sku')->where('tenant_id', $tenantId),
            ],
            'levels.*.warehouse_id' => [
                'nullable',
                Rule::exists('warehouses', 'id')->where('tenant_id', $tenantId),
            ],
            'levels.*.quantity' => ['required', 'integer', 'min:0', 'max:1000000'],
        ];
    }
}
