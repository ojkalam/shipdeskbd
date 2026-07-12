<?php

namespace App\Http\Requests\Shipments;

use App\Models\Shipment;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class DispatchOrderRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('create', Shipment::class) ?? false;
    }

    /**
     * @return array<string, array<int, mixed>>
     */
    public function rules(): array
    {
        return [
            'courier_account_id' => [
                'required',
                Rule::exists('courier_accounts', 'id')
                    ->where('tenant_id', $this->user()?->tenant_id)
                    ->where('is_active', true),
            ],
            'pathao_city_id' => ['nullable', 'integer'],
            'pathao_zone_id' => ['nullable', 'integer'],
            'pathao_area_id' => ['nullable', 'integer'],
            'redx_area_id' => ['nullable', 'integer'],
            'redx_area_name' => ['nullable', 'string', 'max:255'],
            'weight' => ['nullable', 'numeric', 'min:0.1', 'max:100'],
        ];
    }
}
