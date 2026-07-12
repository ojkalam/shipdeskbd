<?php

namespace App\Http\Requests\Inventory;

use App\Models\Warehouse;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreWarehouseRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('create', Warehouse::class) ?? false;
    }

    /**
     * @return array<string, array<int, mixed>>
     */
    public function rules(): array
    {
        return [
            'name' => [
                'required', 'string', 'max:255',
                Rule::unique(Warehouse::class, 'name')->where('tenant_id', $this->user()?->tenant_id),
            ],
            'address' => ['nullable', 'string', 'max:500'],
        ];
    }
}
