<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">{{ __('Store Channels') }}</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-5xl mx-auto sm:px-6 lg:px-8 space-y-6">
            @if (session('status') === 'channel-connected')
                <div class="p-4 bg-green-100 text-green-800 rounded-md">{{ __('Store connected and webhooks registered.') }}</div>
            @elseif (session('status') === 'channel-connected-webhook-failed')
                <div class="p-4 bg-yellow-100 text-yellow-800 rounded-md">{{ __('Store connected, but webhook registration failed — check the error below and re-sync.') }}</div>
            @elseif (session('status') === 'channel-sync-queued')
                <div class="p-4 bg-blue-100 text-blue-800 rounded-md">{{ __('Re-sync queued — recent orders will be ingested shortly.') }}</div>
            @elseif (session('status') === 'channel-updated')
                <div class="p-4 bg-green-100 text-green-800 rounded-md">{{ __('Channel updated.') }}</div>
            @elseif (session('status') === 'channel-disconnected')
                <div class="p-4 bg-yellow-100 text-yellow-800 rounded-md">{{ __('Channel disconnected.') }}</div>
            @endif

            <div class="bg-white shadow-sm sm:rounded-lg p-6">
                <h3 class="text-lg font-medium text-gray-900 mb-4">{{ __('Connections') }}</h3>
                @if ($connections->isEmpty())
                    <p class="text-sm text-gray-500">{{ __('No stores connected yet.') }}</p>
                @else
                    <table class="min-w-full divide-y divide-gray-200 text-sm">
                        <thead>
                            <tr class="text-left text-xs font-medium text-gray-500 uppercase">
                                <th class="py-2">{{ __('Store') }}</th>
                                <th class="py-2">{{ __('Health') }}</th>
                                <th class="py-2">{{ __('Last sync') }}</th>
                                <th class="py-2">{{ __('Stock push') }}</th>
                                <th class="py-2"></th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200">
                            @foreach ($connections as $connection)
                                <tr>
                                    <td class="py-3">
                                        <span class="font-medium">{{ $channels[$connection->type] ?? ucfirst($connection->type) }}</span>
                                        — {{ $connection->label }}
                                        <p class="text-xs text-gray-500 font-mono mt-1">{{ __('Webhook URL') }}: {{ route('webhooks.channels', $connection) }}</p>
                                    </td>
                                    <td class="py-3">
                                        <span class="px-2 py-1 text-xs rounded-full {{ $connection->status === 'connected' ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                                            {{ ucfirst($connection->status) }}
                                        </span>
                                        @if ($connection->last_error)
                                            <p class="text-xs text-red-600 mt-1 max-w-sm">{{ $connection->last_error }}</p>
                                        @endif
                                    </td>
                                    <td class="py-3">{{ $connection->last_synced_at?->diffForHumans() ?? __('Never') }}</td>
                                    <td class="py-3">
                                        @can('update', $connection)
                                            <form method="POST" action="{{ route('channels.push-stock', $connection) }}">
                                                @csrf @method('PATCH')
                                                <button type="submit" class="px-2 py-1 text-xs rounded-full {{ $connection->setting('push_stock') ? 'bg-indigo-100 text-indigo-800' : 'bg-gray-200 text-gray-600' }}">
                                                    {{ $connection->setting('push_stock') ? __('On') : __('Off') }}
                                                </button>
                                            </form>
                                        @endcan
                                    </td>
                                    <td class="py-3 text-right space-x-2 whitespace-nowrap">
                                        @can('update', $connection)
                                            <form method="POST" action="{{ route('channels.resync', $connection) }}" class="inline">
                                                @csrf
                                                <x-secondary-button type="submit">{{ __('Re-sync') }}</x-secondary-button>
                                            </form>
                                        @endcan
                                        @can('delete', $connection)
                                            <form method="POST" action="{{ route('channels.destroy', $connection) }}" class="inline">
                                                @csrf @method('DELETE')
                                                <x-danger-button type="submit">{{ __('Disconnect') }}</x-danger-button>
                                            </form>
                                        @endcan
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                @endif
            </div>

            @can('create', \App\Models\ChannelConnection::class)
                <div class="bg-white shadow-sm sm:rounded-lg p-6" x-data="{ type: '{{ old('type', 'woocommerce') }}' }">
                    <h3 class="text-lg font-medium text-gray-900 mb-4">{{ __('Connect a store') }}</h3>
                    <form method="POST" action="{{ route('channels.store') }}" class="space-y-4">
                        @csrf
                        <div class="grid grid-cols-3 gap-4">
                            <div>
                                <x-input-label for="type" :value="__('Platform')" />
                                <select id="type" name="type" x-model="type" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm">
                                    @foreach ($channels as $key => $label)
                                        <option value="{{ $key }}">{{ $label }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div>
                                <x-input-label for="label" :value="__('Label')" />
                                <x-text-input id="label" name="label" type="text" class="mt-1 block w-full" :value="old('label', 'My Store')" required />
                                <x-input-error :messages="$errors->get('label')" class="mt-2" />
                            </div>
                            <div>
                                <x-input-label for="warehouse_id" :value="__('Ingest orders into')" />
                                <select id="warehouse_id" name="warehouse_id" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm">
                                    <option value="">{{ __('Default warehouse') }}</option>
                                    @foreach ($warehouses as $warehouse)
                                        <option value="{{ $warehouse->id }}">{{ $warehouse->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        @foreach ($credentialFields as $type => $fields)
                            <div x-show="type === '{{ $type }}'" class="grid grid-cols-2 gap-4">
                                @foreach ($fields as $field)
                                    <div>
                                        <x-input-label :for="$type.'_'.$field" :value="\Illuminate\Support\Str::of($field)->replace('_', ' ')->title()" />
                                        <x-text-input :id="$type.'_'.$field" :name="'credentials['.$field.']'"
                                                      :type="str_contains($field, 'secret') || str_contains($field, 'token') ? 'password' : 'text'"
                                                      class="mt-1 block w-full" x-bind:required="type === '{{ $type }}'" />
                                        <x-input-error :messages="$errors->get('credentials.'.$field)" class="mt-2" />
                                    </div>
                                @endforeach
                            </div>
                        @endforeach

                        <div>
                            <x-input-label for="webhook_secret" :value="__('Webhook secret (Shopify: app signing secret; Woo: auto-generated if blank)')" />
                            <x-text-input id="webhook_secret" name="credentials[webhook_secret]" type="text" class="mt-1 block w-full" />
                        </div>

                        <label class="inline-flex items-center">
                            <input type="checkbox" name="push_stock" value="1" class="rounded border-gray-300" @checked(old('push_stock'))>
                            <span class="ms-2 text-sm text-gray-600">{{ __('Push stock level changes back to the store') }}</span>
                        </label>

                        <div class="flex justify-end">
                            <x-primary-button>{{ __('Connect Store') }}</x-primary-button>
                        </div>
                    </form>
                </div>
            @endcan
        </div>
    </div>
</x-app-layout>
