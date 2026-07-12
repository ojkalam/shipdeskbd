<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">{{ __('New Product') }}</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8 space-y-6">
            @if ($errors->has('plan_limit'))
                <div class="p-4 bg-red-100 text-red-800 rounded-md">
                    {{ $errors->first('plan_limit') }}
                    @can('billing.manage')
                        <a href="{{ route('billing.index') }}" class="underline font-medium">{{ __('Upgrade plan') }}</a>
                    @endcan
                </div>
            @endif

            <div class="bg-white shadow-sm sm:rounded-lg p-6">
                <form method="POST" action="{{ route('products.store') }}" enctype="multipart/form-data" class="space-y-4">
                    @csrf

                    <div>
                        <x-input-label for="name" :value="__('Product name')" />
                        <x-text-input id="name" name="name" type="text" class="mt-1 block w-full" :value="old('name')" required />
                        <x-input-error :messages="$errors->get('name')" class="mt-2" />
                    </div>

                    <div>
                        <x-input-label for="description" :value="__('Description')" />
                        <textarea id="description" name="description" rows="3"
                                  class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm">{{ old('description') }}</textarea>
                        <x-input-error :messages="$errors->get('description')" class="mt-2" />
                    </div>

                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <x-input-label for="category_id" :value="__('Category')" />
                            <select id="category_id" name="category_id" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm">
                                <option value="">{{ __('None') }}</option>
                                @foreach ($categories as $category)
                                    <option value="{{ $category->id }}" @selected(old('category_id') == $category->id)>{{ $category->name }}</option>
                                @endforeach
                            </select>
                            <x-input-error :messages="$errors->get('category_id')" class="mt-2" />
                        </div>
                        <div>
                            <x-input-label for="image" :value="__('Image')" />
                            <input id="image" name="image" type="file" accept="image/*" class="mt-1 block w-full text-sm" />
                            <x-input-error :messages="$errors->get('image')" class="mt-2" />
                        </div>
                    </div>

                    @include('products.partials.variant-rows', ['rows' => old('variants', [['id' => null, 'sku' => '', 'name' => '', 'cost_price' => '', 'selling_price' => '', 'low_stock_threshold' => 5]])])
                    @error('variants') <p class="text-sm text-red-600">{{ $message }}</p> @enderror
                    @foreach ($errors->get('variants.*') as $messages)
                        @foreach ($messages as $message)
                            <p class="text-sm text-red-600">{{ $message }}</p>
                        @endforeach
                    @endforeach

                    <div class="flex justify-end gap-3">
                        <a href="{{ route('products.index') }}" class="px-4 py-2 text-sm text-gray-600">{{ __('Cancel') }}</a>
                        <x-primary-button>{{ __('Create Product') }}</x-primary-button>
                    </div>
                </form>
            </div>

            <div class="bg-white shadow-sm sm:rounded-lg p-6">
                <h4 class="font-medium text-gray-900 mb-2">{{ __('Quick add category') }}</h4>
                @if (session('status') === 'category-created')
                    <p class="text-sm text-green-700 mb-2">{{ __('Category created.') }}</p>
                @endif
                <form method="POST" action="{{ route('categories.store') }}" class="flex gap-3">
                    @csrf
                    <x-text-input name="name" type="text" class="block flex-1" placeholder="{{ __('Category name') }}" required />
                    <x-secondary-button type="submit">{{ __('Add') }}</x-secondary-button>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
