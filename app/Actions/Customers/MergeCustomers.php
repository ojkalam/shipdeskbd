<?php

namespace App\Actions\Customers;

use App\Models\Customer;
use Illuminate\Support\Facades\DB;
use InvalidArgumentException;

class MergeCustomers
{
    /**
     * Merge a duplicate customer into the primary: union tags, concatenate
     * notes, fill blank profile fields, reassign related records, then delete
     * the duplicate.
     */
    public function handle(Customer $primary, Customer $duplicate): Customer
    {
        if ($primary->id === $duplicate->id) {
            throw new InvalidArgumentException('Cannot merge a customer into itself.');
        }

        if ($primary->tenant_id !== $duplicate->tenant_id) {
            throw new InvalidArgumentException('Cannot merge customers across tenants.');
        }

        return DB::transaction(function () use ($primary, $duplicate): Customer {
            $updates = [
                'tags' => array_values(array_unique([...($primary->tags ?? []), ...($duplicate->tags ?? [])])),
            ];

            foreach (['name', 'email', 'address_line', 'city', 'zone', 'area'] as $field) {
                if (empty($primary->{$field}) && ! empty($duplicate->{$field})) {
                    $updates[$field] = $duplicate->{$field};
                }
            }

            if (! empty($duplicate->notes)) {
                $updates['notes'] = trim(($primary->notes ? $primary->notes."\n" : '').$duplicate->notes);
            }

            $primary->update($updates);

            $this->reassignRelations($primary, $duplicate);

            $duplicate->delete();

            return $primary->refresh();
        });
    }

    /**
     * Point records owned by the duplicate at the primary. Extended as new
     * customer-owned models are added (orders reassign here since M5).
     */
    protected function reassignRelations(Customer $primary, Customer $duplicate): void
    {
        foreach ($this->customerOwnedTables() as $table) {
            DB::table($table)
                ->where('tenant_id', $primary->tenant_id)
                ->where('customer_id', $duplicate->id)
                ->update(['customer_id' => $primary->id]);
        }
    }

    /**
     * @return array<int, string>
     */
    protected function customerOwnedTables(): array
    {
        return ['orders'];
    }
}
