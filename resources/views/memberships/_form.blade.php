<div class="space-y-6">

    <div>

        <x-input-label for="name" value="Membership Name" />

        <x-text-input id="name" name="name" class="block w-full mt-1" :value="old('name', $membership->name ?? '')" />

        <x-input-error :messages="$errors->get('name')" class="mt-2" />

    </div>

    <div>

        <x-input-label for="description" value="Description" />

        <textarea id="description" name="description" rows="4"
            class="block w-full mt-1 border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500">{{ old('description', $membership->description ?? '') }}</textarea>

        <x-input-error :messages="$errors->get('description')" class="mt-2" />

    </div>

    <div>

        <x-input-label for="monthly_price" value="Monthly Price" />

        <x-text-input id="monthly_price" type="number" name="monthly_price" class="block w-full mt-1"
            :value="old('monthly_price', $membership->monthly_price ?? '')" />

        <x-input-error :messages="$errors->get('monthly_price')" class="mt-2" />

    </div>

</div>
