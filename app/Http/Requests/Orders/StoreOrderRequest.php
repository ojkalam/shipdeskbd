<?php

namespace App\Http\Requests\Orders;

use App\Enums\PaymentMethod;
use App\Models\Order;
use App\Rules\BangladeshiPhone;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreOrderRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('create', Order::class) ?? false;
    }

    protected function prepareForValidation(): void
    {
        if ($this->has('customer.phone')) {
            $customer = (array) $this->input('customer');
            $customer['phone'] = BangladeshiPhone::normalize((string) $customer['phone']);
            $this->merge(['customer' => $customer]);
        }
    }

    /**
     * @return array<string, array<int, mixed>>
     */
    public function rules(): array
    {
        $tenantId = $this->user()?->tenant_id;

        return [
            'customer' => ['required', 'array'],
            'customer.name' => ['required', 'string', 'max:255'],
            'customer.phone' => ['required', 'string', new BangladeshiPhone],
            'customer.address_line' => ['nullable', 'string', 'max:500'],
            'customer.city' => ['nullable', 'string', 'max:100'],
            'customer.zone' => ['nullable', 'string', 'max:100'],
            'customer.area' => ['nullable', 'string', 'max:100'],
            'warehouse_id' => [
                'required',
                Rule::exists('warehouses', 'id')->where('tenant_id', $tenantId),
            ],
            'assignee_id' => [
                'nullable',
                Rule::exists('users', 'id')->where('tenant_id', $tenantId)->where('is_active', true),
            ],
            'payment_method' => ['required', Rule::enum(PaymentMethod::class)],
            'delivery_charge' => ['nullable', 'numeric', 'min:0', 'max:100000'],
            'discount' => ['nullable', 'numeric', 'min:0', 'max:10000000'],
            'notes' => ['nullable', 'string', 'max:2000'],
            'items' => ['required', 'array', 'min:1'],
            'items.*.product_variant_id' => [
                'required',
                Rule::exists('product_variants', 'id')->where('tenant_id', $tenantId)->where('is_active', true),
            ],
            'items.*.quantity' => ['required', 'integer', 'min:1', 'max:10000'],
            'items.*.unit_price' => ['nullable', 'numeric', 'min:0', 'max:10000000'],
        ];
    }
}
