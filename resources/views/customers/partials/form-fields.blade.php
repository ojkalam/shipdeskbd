<div class="grid grid-cols-2 gap-4">
    <div>
        <x-input-label for="name" :value="__('Name')" />
        <x-text-input id="name" name="name" type="text" class="mt-1 block w-full" :value="old('name', $customer->name ?? '')" required />
        <x-input-error :messages="$errors->get('name')" class="mt-2" />
    </div>
    <div>
        <x-input-label for="phone" :value="__('Phone (01XXXXXXXXX)')" />
        <x-text-input id="phone" name="phone" type="text" class="mt-1 block w-full" :value="old('phone', $customer->phone ?? '')" required />
        <x-input-error :messages="$errors->get('phone')" class="mt-2" />
    </div>
</div>

<div class="grid grid-cols-2 gap-4">
    <div>
        <x-input-label for="email" :value="__('Email')" />
        <x-text-input id="email" name="email" type="email" class="mt-1 block w-full" :value="old('email', $customer->email ?? '')" />
        <x-input-error :messages="$errors->get('email')" class="mt-2" />
    </div>
    <div>
        <x-input-label for="tags" :value="__('Tags (comma separated)')" />
        <x-text-input id="tags" name="tags" type="text" class="mt-1 block w-full" :value="old('tags', implode(', ', $customer->tags ?? []))" />
        <x-input-error :messages="$errors->get('tags')" class="mt-2" />
    </div>
</div>

<div>
    <x-input-label for="address_line" :value="__('Address')" />
    <x-text-input id="address_line" name="address_line" type="text" class="mt-1 block w-full" :value="old('address_line', $customer->address_line ?? '')" />
    <x-input-error :messages="$errors->get('address_line')" class="mt-2" />
</div>

<div class="grid grid-cols-3 gap-4">
    <div>
        <x-input-label for="city" :value="__('City')" />
        <x-text-input id="city" name="city" type="text" class="mt-1 block w-full" :value="old('city', $customer->city ?? '')" />
    </div>
    <div>
        <x-input-label for="zone" :value="__('Zone')" />
        <x-text-input id="zone" name="zone" type="text" class="mt-1 block w-full" :value="old('zone', $customer->zone ?? '')" />
    </div>
    <div>
        <x-input-label for="area" :value="__('Area')" />
        <x-text-input id="area" name="area" type="text" class="mt-1 block w-full" :value="old('area', $customer->area ?? '')" />
    </div>
</div>

<div>
    <x-input-label for="notes" :value="__('Notes')" />
    <textarea id="notes" name="notes" rows="3"
              class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm">{{ old('notes', $customer->notes ?? '') }}</textarea>
    <x-input-error :messages="$errors->get('notes')" class="mt-2" />
</div>
