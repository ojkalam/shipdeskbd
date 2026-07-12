<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">{{ __('Customers') }}</h2>
            @can('create', \App\Models\Customer::class)
                <a href="{{ route('customers.create') }}" class="px-4 py-2 bg-indigo-600 text-white text-sm rounded-md hover:bg-indigo-500">
                    {{ __('New Customer') }}
                </a>
            @endcan
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-sm sm:rounded-lg p-6">
                <form method="GET" class="flex gap-3 items-end mb-6">
                    <div>
                        <x-input-label for="q" :value="__('Search')" />
                        <x-text-input id="q" name="q" type="text" class="mt-1 block" :value="request('q')" placeholder="{{ __('Name, phone, or email') }}" />
                    </div>
                    <div>
                        <x-input-label for="tag" :value="__('Tag')" />
                        <x-text-input id="tag" name="tag" type="text" class="mt-1 block" :value="request('tag')" />
                    </div>
                    <x-secondary-button type="submit">{{ __('Filter') }}</x-secondary-button>
                </form>

                <table class="min-w-full divide-y divide-gray-200 text-sm">
                    <thead>
                        <tr class="text-left text-xs font-medium text-gray-500 uppercase">
                            <th class="py-2">{{ __('Name') }}</th>
                            <th class="py-2">{{ __('Phone') }}</th>
                            <th class="py-2">{{ __('Address') }}</th>
                            <th class="py-2">{{ __('Tags') }}</th>
                            <th class="py-2">{{ __('Since') }}</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        @forelse ($customers as $customer)
                            <tr>
                                <td class="py-3">
                                    <a href="{{ route('customers.show', $customer) }}" class="text-indigo-600 hover:underline font-medium">{{ $customer->name }}</a>
                                </td>
                                <td class="py-3 font-mono text-xs">{{ $customer->phone }}</td>
                                <td class="py-3">{{ $customer->fullAddress() ?: '—' }}</td>
                                <td class="py-3">
                                    @foreach ($customer->tags ?? [] as $tag)
                                        <span class="inline-block mr-1 px-2 py-0.5 text-xs bg-indigo-50 text-indigo-700 rounded">{{ $tag }}</span>
                                    @endforeach
                                </td>
                                <td class="py-3">{{ $customer->created_at->toFormattedDateString() }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="5" class="py-6 text-center text-gray-500">{{ __('No customers yet.') }}</td></tr>
                        @endforelse
                    </tbody>
                </table>
                <div class="mt-4">{{ $customers->links() }}</div>
            </div>
        </div>
    </div>
</x-app-layout>
