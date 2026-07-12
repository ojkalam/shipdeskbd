<?php

namespace App\Http\Controllers\Customers;

use App\Actions\Customers\FindOrCreateCustomer;
use App\Http\Controllers\Controller;
use App\Http\Requests\Customers\StoreCustomerRequest;
use App\Http\Requests\Customers\UpdateCustomerRequest;
use App\Models\Customer;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class CustomerController extends Controller
{
    public function index(Request $request): View
    {
        Gate::authorize('viewAny', Customer::class);

        $customers = Customer::query()
            ->when($request->filled('q'), function ($query) use ($request) {
                $term = '%'.$request->string('q')->value().'%';
                $query->where(function ($query) use ($term) {
                    $query->where('name', 'ilike', $term)
                        ->orWhere('phone', 'like', $term)
                        ->orWhere('email', 'ilike', $term);
                });
            })
            ->when($request->filled('tag'), function ($query) use ($request) {
                $query->whereJsonContains('tags', $request->string('tag')->value());
            })
            ->latest()
            ->paginate(25)
            ->withQueryString();

        return view('customers.index', ['customers' => $customers]);
    }

    public function create(): View
    {
        Gate::authorize('create', Customer::class);

        return view('customers.create');
    }

    public function store(StoreCustomerRequest $request, FindOrCreateCustomer $findOrCreate): RedirectResponse
    {
        $validated = $request->validated();

        $existing = Customer::query()->where('phone', $validated['phone'])->first();

        $customer = $findOrCreate->handle(
            $request->user()->tenant_id,
            $validated['phone'],
            $validated,
        );

        return redirect()
            ->route('customers.show', $customer)
            ->with('status', $existing !== null ? 'customer-attached' : 'customer-created');
    }

    public function show(Customer $customer): View
    {
        Gate::authorize('view', $customer);

        $orders = $customer->orders()->latest()->paginate(10);

        return view('customers.show', [
            'customer' => $customer,
            'orders' => $orders,
            'orderCount' => $customer->orders()->count(),
            'duplicateCandidates' => Customer::query()
                ->whereKeyNot($customer->id)
                ->where('name', 'ilike', $customer->name)
                ->limit(5)
                ->get(),
        ]);
    }

    public function edit(Customer $customer): View
    {
        Gate::authorize('update', $customer);

        return view('customers.edit', ['customer' => $customer]);
    }

    public function update(UpdateCustomerRequest $request, Customer $customer): RedirectResponse
    {
        $customer->update($request->validated());

        return redirect()->route('customers.show', $customer)->with('status', 'customer-updated');
    }
}
