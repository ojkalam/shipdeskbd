<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">{{ __('API Keys') }}</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8 space-y-6">
            @if (session('new_api_key'))
                <div class="p-4 bg-green-100 text-green-900 rounded-md">
                    <p class="font-medium">{{ __('API key created — copy it now, it will not be shown again:') }}</p>
                    <code class="block mt-2 p-2 bg-white rounded font-mono text-sm select-all">{{ session('new_api_key') }}</code>
                </div>
            @elseif (session('status') === 'api-key-revoked')
                <div class="p-4 bg-yellow-100 text-yellow-800 rounded-md">{{ __('API key revoked.') }}</div>
            @endif

            <div class="bg-white shadow-sm sm:rounded-lg p-6">
                <form method="POST" action="{{ route('api-keys.store') }}" class="flex gap-3 items-end mb-6">
                    @csrf
                    <div class="flex-1">
                        <x-input-label for="name" :value="__('Key name')" />
                        <x-text-input id="name" name="name" type="text" class="mt-1 block w-full" :value="old('name')" required placeholder="{{ __('e.g. My website integration') }}" />
                        <x-input-error :messages="$errors->get('name')" class="mt-2" />
                    </div>
                    <x-primary-button>{{ __('Create Key') }}</x-primary-button>
                </form>

                <table class="min-w-full divide-y divide-gray-200 text-sm">
                    <thead>
                        <tr class="text-left text-xs font-medium text-gray-500 uppercase">
                            <th class="py-2">{{ __('Name') }}</th>
                            <th class="py-2">{{ __('Key') }}</th>
                            <th class="py-2">{{ __('Last used') }}</th>
                            <th class="py-2">{{ __('Status') }}</th>
                            <th class="py-2"></th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        @forelse ($keys as $key)
                            <tr>
                                <td class="py-3">{{ $key->name }}</td>
                                <td class="py-3 font-mono text-xs">{{ $key->key_prefix }}…</td>
                                <td class="py-3">{{ $key->last_used_at?->diffForHumans() ?? __('Never') }}</td>
                                <td class="py-3">
                                    <span class="px-2 py-1 text-xs rounded-full {{ $key->is_active ? 'bg-green-100 text-green-800' : 'bg-gray-200 text-gray-600' }}">
                                        {{ $key->is_active ? __('Active') : __('Revoked') }}
                                    </span>
                                </td>
                                <td class="py-3 text-right">
                                    @if ($key->is_active)
                                        <form method="POST" action="{{ route('api-keys.revoke', $key) }}" class="inline">
                                            @csrf @method('PATCH')
                                            <x-danger-button type="submit">{{ __('Revoke') }}</x-danger-button>
                                        </form>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="5" class="py-6 text-center text-gray-500">{{ __('No API keys yet.') }}</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="bg-white shadow-sm sm:rounded-lg p-6 text-sm text-gray-600">
                <h3 class="text-lg font-medium text-gray-900 mb-2">{{ __('Usage') }}</h3>
                <p>{{ __('Send the key in the X-API-Key header (or as a Bearer token). Base URL:') }} <code class="bg-gray-100 px-1 rounded">{{ url('/api/v1') }}</code></p>
                <p class="mt-1">{{ __('Full endpoint reference:') }} <code class="bg-gray-100 px-1 rounded">docs/openapi.yaml</code> {{ __('in the repository.') }}</p>
            </div>
        </div>
    </div>
</x-app-layout>
