<?php

namespace App\Http\Requests\Api;

use App\Rules\BangladeshiPhone;
use App\Support\Tenancy\TenantContext;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpsertOrderRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // authenticated by the api-key middleware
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
        return [
            'external_ref' => ['required', 'string', 'max:100'],
            'customer' => ['required', 'array'],
            'customer.name' => ['required', 'string', 'max:255'],
            'customer.phone' => ['required', 'string', new BangladeshiPhone],
            'customer.email' => ['nullable', 'email', 'max:255'],
            'customer.address_line' => ['nullable', 'string', 'max:500'],
            'customer.city' => ['nullable', 'string', 'max:100'],
            'customer.zone' => ['nullable', 'string', 'max:100'],
            'customer.area' => ['nullable', 'string', 'max:100'],
            'warehouse_id' => ['nullable', Rule::exists('warehouses', 'id')->where('tenant_id', $this->tenantId())],
            'payment_method' => ['nullable', Rule::in(['cod', 'prepaid'])],
            'delivery_charge' => ['nullable', 'numeric', 'min:0'],
            'discount' => ['nullable', 'numeric', 'min:0'],
            'notes' => ['nullable', 'string', 'max:2000'],
            'items' => ['required', 'array', 'min:1'],
            'items.*.sku' => ['nullable', 'string', 'max:100'],
            'items.*.name' => ['nullable', 'string', 'max:255'],
            'items.*.quantity' => ['required', 'integer', 'min:1', 'max:10000'],
            'items.*.unit_price' => ['nullable', 'numeric', 'min:0'],
        ];
    }

    protected function tenantId(): ?int
    {
        return app(TenantContext::class)->id();
    }
}
