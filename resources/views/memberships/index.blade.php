<x-app-layout>

    <x-slot name="header">
        <div class="flex items-center justify-between">

            <h2 class="text-xl font-semibold leading-tight text-gray-800">
                Membership
            </h2>

            <a href="{{ route('memberships.create') }}"
                class="inline-flex items-center px-4 py-2 text-xs font-semibold tracking-widest text-white uppercase bg-indigo-600 border border-transparent rounded-md hover:bg-indigo-700">
                Add Membership
            </a>

        </div>
    </x-slot>

    <div class="py-12">

        <div class="mx-auto max-w-7xl sm:px-6 lg:px-8">

            <div class="overflow-hidden bg-white shadow-sm sm:rounded-lg">

                <div class="p-6">

                    @if (session('success'))
                        <div class="p-4 mb-4 text-green-700 bg-green-100 rounded-md">

                            {{ session('success') }}

                        </div>
                    @endif

                    <form method="GET" class="mb-6">

                        <input type="text" name="search" value="{{ request('search') }}"
                            placeholder="Search Membership..."
                            class="w-full border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500">

                    </form>

                    <div class="overflow-x-auto">

                        <table class="min-w-full divide-y divide-gray-200">

                            <thead class="bg-gray-50">

                                <tr>

                                    <th class="px-6 py-3 text-xs font-medium tracking-wider text-left uppercase">
                                        Name
                                    </th>

                                    <th class="px-6 py-3 text-xs font-medium tracking-wider text-left uppercase">
                                        Description
                                    </th>

                                    <th class="px-6 py-3 text-xs font-medium tracking-wider text-right uppercase">
                                        Monthly Price
                                    </th>

                                    <th class="px-6 py-3 text-xs font-medium tracking-wider text-center uppercase">
                                        Action
                                    </th>

                                </tr>

                            </thead>

                            <tbody class="bg-white divide-y divide-gray-200">

                                @forelse($memberships as $membership)
                                    <tr>

                                        <td class="px-6 py-4">

                                            {{ $membership->name }}

                                        </td>

                                        <td class="px-6 py-4">

                                            {{ $membership->description }}

                                        </td>

                                        <td class="px-6 py-4 text-right">

                                            Rp {{ number_format($membership->monthly_price, 0, ',', '.') }}

                                        </td>

                                        <td class="px-6 py-4">

                                            <div class="flex justify-center gap-2">

                                                <a href="{{ route('memberships.edit', $membership) }}"
                                                    class="px-3 py-1 text-white bg-yellow-400 rounded hover:bg-yellow-500">

                                                    Edit

                                                </a>

                                                <form action="{{ route('memberships.destroy', $membership) }}"
                                                    method="POST">

                                                    @csrf
                                                    @method('DELETE')

                                                    <button onclick="return confirm('Delete this membership?')"
                                                        class="px-3 py-1 text-white bg-red-600 rounded hover:bg-red-700">

                                                        Delete

                                                    </button>

                                                </form>

                                            </div>

                                        </td>

                                    </tr>

                                @empty

                                    <tr>

                                        <td colspan="4" class="py-8 text-center text-gray-500">

                                            No membership found.

                                        </td>

                                    </tr>
                                @endforelse

                            </tbody>

                        </table>

                    </div>

                    <div class="mt-6">

                        {{ $memberships->links() }}

                    </div>

                </div>

            </div>

        </div>

    </div>

</x-app-layout>
