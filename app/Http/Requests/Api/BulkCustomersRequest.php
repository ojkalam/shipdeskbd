<?php

namespace App\Http\Requests\Api;

use App\Rules\BangladeshiPhone;
use Illuminate\Foundation\Http\FormRequest;

class BulkCustomersRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // authenticated by the api-key middleware
    }

    protected function prepareForValidation(): void
    {
        $customers = collect((array) $this->input('customers', []))
            ->map(function ($customer) {
                if (is_array($customer) && isset($customer['phone'])) {
                    $customer['phone'] = BangladeshiPhone::normalize((string) $customer['phone']);
                }

                return $customer;
            })
            ->all();

        $this->merge(['customers' => $customers]);
    }

    /**
     * @return array<string, array<int, mixed>>
     */
    public function rules(): array
    {
        return [
            'customers' => ['required', 'array', 'min:1', 'max:500'],
            'customers.*.name' => ['required', 'string', 'max:255'],
            'customers.*.phone' => ['required', 'string', new BangladeshiPhone, 'distinct'],
            'customers.*.email' => ['nullable', 'email', 'max:255'],
            'customers.*.address_line' => ['nullable', 'string', 'max:500'],
            'customers.*.city' => ['nullable', 'string', 'max:100'],
            'customers.*.zone' => ['nullable', 'string', 'max:100'],
            'customers.*.area' => ['nullable', 'string', 'max:100'],
        ];
    }
}
