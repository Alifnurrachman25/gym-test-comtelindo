<div class="space-y-6">

    <div>

        <x-input-label for="name" value="Name" />

        <x-text-input id="name" name="name" class="block w-full mt-1" :value="old('name', $member->name ?? '')" />

        <x-input-error :messages="$errors->get('name')" class="mt-2" />

    </div>

    <div>

        <x-input-label for="phone" value="Phone" />

        <x-text-input id="phone" name="phone" class="block w-full mt-1" :value="old('phone', $member->phone ?? '')" />

        <x-input-error :messages="$errors->get('phone')" class="mt-2" />

    </div>

    <div>

        <x-input-label for="address" value="Address" />

        <textarea id="address" name="address" rows="3"
            class="block w-full mt-1 border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500">{{ old('address', $member->address ?? '') }}</textarea>

        <x-input-error :messages="$errors->get('address')" class="mt-2" />

    </div>

    <div>

        <x-input-label for="membership_id" value="Membership" />

        <select id="membership_id" name="membership_id" class="block w-full mt-1 border-gray-300 rounded-md shadow-sm">

            <option value="">-- Select Membership --</option>

            @foreach ($memberships as $membership)
                <option value="{{ $membership->id }}" @selected(old('membership_id', $member->membership_id ?? '') == $membership->id)>

                    {{ $membership->name }}

                </option>
            @endforeach

        </select>

        <x-input-error :messages="$errors->get('membership_id')" class="mt-2" />

    </div>

    <div>

        <x-input-label for="join_date" value="Join Date" />

        <x-text-input id="join_date" type="date" name="join_date" class="block w-full mt-1" :value="old('join_date', isset($member) ? $member->join_date->format('Y-m-d') : '')" />

        <x-input-error :messages="$errors->get('join_date')" class="mt-2" />

    </div>

    @isset($member)
        <div>

            <x-input-label for="status" value="Status" />

            <select name="status" class="block w-full mt-1 border-gray-300 rounded-md shadow-sm">

                <option value="active" @selected(old('status', $member->status) == 'active')>

                    Active

                </option>

                <option value="suspend" @selected(old('status', $member->status) == 'suspend')>

                    Suspend

                </option>

            </select>

        </div>
    @endisset

</div>
