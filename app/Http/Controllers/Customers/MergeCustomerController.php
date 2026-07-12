<?php

namespace App\Http\Controllers\Customers;

use App\Actions\Customers\MergeCustomers;
use App\Http\Controllers\Controller;
use App\Models\Customer;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;

class MergeCustomerController extends Controller
{
    public function __invoke(Request $request, Customer $customer, MergeCustomers $mergeCustomers): RedirectResponse
    {
        Gate::authorize('merge', $customer);

        $validated = $request->validate([
            'duplicate_id' => [
                'required', 'integer', Rule::notIn([$customer->id]),
                Rule::exists('customers', 'id')->where('tenant_id', $request->user()->tenant_id),
            ],
        ], [
            'duplicate_id.not_in' => 'A customer cannot be merged into itself.',
        ]);

        $duplicate = Customer::query()->findOrFail($validated['duplicate_id']);

        $mergeCustomers->handle($customer, $duplicate);

        return redirect()->route('customers.show', $customer)->with('status', 'customers-merged');
    }
}
