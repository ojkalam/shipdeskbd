<?php

namespace App\Actions\Customers;

use App\Models\Customer;
use App\Rules\BangladeshiPhone;

class FindOrCreateCustomer
{
    /**
     * Find a customer by (normalized) phone within the tenant or create one.
     * When the customer already exists, provided fields fill in blanks only —
     * an existing profile is never silently overwritten.
     *
     * @param  array<string, mixed>  $attributes
     */
    public function handle(int $tenantId, string $phone, array $attributes = []): Customer
    {
        $phone = (string) BangladeshiPhone::normalize($phone);

        $customer = Customer::withoutGlobalScopes()
            ->where('tenant_id', $tenantId)
            ->where('phone', $phone)
            ->first();

        if ($customer === null) {
            return Customer::create([
                ...$attributes,
                'tenant_id' => $tenantId,
                'phone' => $phone,
                'name' => $attributes['name'] ?? 'Unknown',
            ]);
        }

        $fillable = ['name', 'email', 'address_line', 'city', 'zone', 'area', 'notes'];
        $updates = [];

        foreach ($fillable as $field) {
            if (empty($customer->{$field}) && ! empty($attributes[$field])) {
                $updates[$field] = $attributes[$field];
            }
        }

        if ($updates !== []) {
            $customer->update($updates);
        }

        return $customer;
    }
}
