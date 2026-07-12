<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">{{ __('Courier Accounts') }}</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-5xl mx-auto sm:px-6 lg:px-8 space-y-6">
            @if (session('status') === 'courier-account-created')
                <div class="p-4 bg-green-100 text-green-800 rounded-md">{{ __('Courier account added.') }}</div>
            @elseif (session('status') === 'area-sync-queued')
                <div class="p-4 bg-blue-100 text-blue-800 rounded-md">{{ __('Coverage area sync queued — areas appear within a few minutes.') }}</div>
            @elseif (session('status') === 'courier-account-updated')
                <div class="p-4 bg-green-100 text-green-800 rounded-md">{{ __('Courier account updated.') }}</div>
            @endif

            <div class="bg-white shadow-sm sm:rounded-lg p-6">
                <table class="min-w-full divide-y divide-gray-200 text-sm">
                    <thead>
                        <tr class="text-left text-xs font-medium text-gray-500 uppercase">
                            <th class="py-2">{{ __('Courier') }}</th>
                            <th class="py-2">{{ __('Label') }}</th>
                            <th class="py-2">{{ __('Shipments') }}</th>
                            <th class="py-2">{{ __('Cached areas') }}</th>
                            <th class="py-2">{{ __('Status') }}</th>
                            <th class="py-2"></th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        @forelse ($accounts as $account)
                            <tr>
                                <td class="py-3 font-medium">{{ $couriers[$account->courier] ?? ucfirst($account->courier) }}</td>
                                <td class="py-3">{{ $account->label }}</td>
                                <td class="py-3">{{ $account->shipments_count }}</td>
                                <td class="py-3">{{ number_format($areaCounts[$account->courier] ?? 0) }}</td>
                                <td class="py-3">
                                    <span class="px-2 py-1 text-xs rounded-full {{ $account->is_active ? 'bg-green-100 text-green-800' : 'bg-gray-200 text-gray-600' }}">
                                        {{ $account->is_active ? __('Active') : __('Disabled') }}
                                    </span>
                                </td>
                                <td class="py-3 text-right space-x-2 whitespace-nowrap">
                                    @can('syncAreas', $account)
                                        <form method="POST" action="{{ route('couriers.sync-areas', $account) }}" class="inline">
                                            @csrf
                                            <x-secondary-button type="submit">{{ __('Sync areas') }}</x-secondary-button>
                                        </form>
                                    @endcan
                                    @can('update', $account)
                                        <form method="POST" action="{{ route('couriers.toggle', $account) }}" class="inline">
                                            @csrf @method('PATCH')
                                            <x-secondary-button type="submit">{{ $account->is_active ? __('Disable') : __('Enable') }}</x-secondary-button>
                                        </form>
                                    @endcan
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="6" class="py-6 text-center text-gray-500">{{ __('No courier accounts yet.') }}</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @can('create', \App\Models\CourierAccount::class)
                <div class="bg-white shadow-sm sm:rounded-lg p-6" x-data="{ courier: '{{ old('courier', 'steadfast') }}' }">
                    <h3 class="text-lg font-medium text-gray-900 mb-4">{{ __('Connect a courier') }}</h3>
                    <form method="POST" action="{{ route('couriers.store') }}" class="space-y-4">
                        @csrf
                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <x-input-label for="courier" :value="__('Courier')" />
                                <select id="courier" name="courier" x-model="courier" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm">
                                    @foreach ($couriers as $key => $label)
                                        <option value="{{ $key }}">{{ $label }}</option>
                                    @endforeach
                                </select>
                                <x-input-error :messages="$errors->get('courier')" class="mt-2" />
                            </div>
                            <div>
                                <x-input-label for="label" :value="__('Label')" />
                                <x-text-input id="label" name="label" type="text" class="mt-1 block w-full" :value="old('label', 'Default')" required />
                                <x-input-error :messages="$errors->get('label')" class="mt-2" />
                            </div>
                        </div>

                        @foreach ($credentialFields as $courier => $fields)
                            <div x-show="courier === '{{ $courier }}'" class="grid grid-cols-2 gap-4">
                                @foreach ($fields as $field)
                                    <div>
                                        <x-input-label :for="$courier.'_'.$field" :value="\Illuminate\Support\Str::of($field)->replace('_', ' ')->title()" />
                                        <x-text-input :id="$courier.'_'.$field" :name="'credentials['.$field.']'"
                                                      :type="str_contains($field, 'password') || str_contains($field, 'secret') || str_contains($field, 'token') ? 'password' : 'text'"
                                                      class="mt-1 block w-full" x-bind:required="courier === '{{ $courier }}'" />
                                        <x-input-error :messages="$errors->get('credentials.'.$field)" class="mt-2" />
                                    </div>
                                @endforeach
                            </div>
                        @endforeach

                        <div>
                            <x-input-label for="webhook_secret" :value="__('Webhook secret (optional)')" />
                            <x-text-input id="webhook_secret" name="credentials[webhook_secret]" type="text" class="mt-1 block w-full" />
                            <p class="text-xs text-gray-500 mt-1">{{ __('Used to verify status webhooks posted to /webhooks/couriers/{account-id}.') }}</p>
                        </div>

                        <label class="inline-flex items-center">
                            <input type="checkbox" name="sandbox" value="1" class="rounded border-gray-300" @checked(old('sandbox'))>
                            <span class="ms-2 text-sm text-gray-600">{{ __('Sandbox mode') }}</span>
                        </label>

                        <div class="flex justify-end">
                            <x-primary-button>{{ __('Connect') }}</x-primary-button>
                        </div>
                    </form>
                </div>
            @endcan
        </div>
    </div>
</x-app-layout>
