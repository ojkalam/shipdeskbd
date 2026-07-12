<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">{{ __('Warehouses') }}</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8 space-y-6">
            @if (session('status') === 'warehouse-created')
                <div class="p-4 bg-green-100 text-green-800 rounded-md">{{ __('Warehouse created.') }}</div>
            @endif

            <div class="bg-white shadow-sm sm:rounded-lg p-6">
                <table class="min-w-full divide-y divide-gray-200 text-sm">
                    <thead>
                        <tr class="text-left text-xs font-medium text-gray-500 uppercase">
                            <th class="py-2">{{ __('Name') }}</th>
                            <th class="py-2">{{ __('Address') }}</th>
                            <th class="py-2">{{ __('Stock lines') }}</th>
                            <th class="py-2"></th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        @foreach ($warehouses as $warehouse)
                            <tr>
                                <td class="py-3 font-medium">{{ $warehouse->name }}</td>
                                <td class="py-3">{{ $warehouse->address ?? '—' }}</td>
                                <td class="py-3">{{ $warehouse->stock_levels_count }}</td>
                                <td class="py-3">
                                    @if ($warehouse->is_default)
                                        <span class="px-2 py-1 text-xs rounded-full bg-indigo-100 text-indigo-800">{{ __('Default') }}</span>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            @can('create', \App\Models\Warehouse::class)
                <div class="bg-white shadow-sm sm:rounded-lg p-6">
                    <h3 class="text-lg font-medium text-gray-900 mb-4">{{ __('Add warehouse') }}</h3>
                    <form method="POST" action="{{ route('warehouses.store') }}" class="flex flex-wrap gap-3 items-end">
                        @csrf
                        <div class="flex-1 min-w-48">
                            <x-input-label for="name" :value="__('Name')" />
                            <x-text-input id="name" name="name" type="text" class="mt-1 block w-full" :value="old('name')" required />
                            <x-input-error :messages="$errors->get('name')" class="mt-2" />
                        </div>
                        <div class="flex-1 min-w-48">
                            <x-input-label for="address" :value="__('Address')" />
                            <x-text-input id="address" name="address" type="text" class="mt-1 block w-full" :value="old('address')" />
                        </div>
                        <x-primary-button>{{ __('Create') }}</x-primary-button>
                    </form>
                </div>
            @endcan
        </div>
    </div>
</x-app-layout>
