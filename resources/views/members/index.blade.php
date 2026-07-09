<x-app-layout>

    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="text-xl font-semibold leading-tight text-gray-800">
                Members
            </h2>

            <a href="{{ route('members.create') }}"
                class="inline-flex items-center px-4 py-2 text-sm font-semibold tracking-widest text-white uppercase transition bg-indigo-600 border border-transparent rounded-md hover:bg-indigo-700">

                Add Member

            </a>
        </div>
    </x-slot>

    <div class="py-12">

        <div class="mx-auto max-w-7xl sm:px-6 lg:px-8">

            <div class="overflow-hidden bg-white shadow-sm sm:rounded-lg">

                <div class="p-6">

                    @if (session('success'))
                        <div class="p-4 mb-6 text-green-700 bg-green-100 rounded-md">
                            {{ session('success') }}
                        </div>
                    @endif

                    <form method="GET" class="mb-6">

                        <input type="text" name="search" value="{{ request('search') }}"
                            placeholder="Search name or phone..."
                            class="w-full border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500">

                    </form>

                    <div class="overflow-x-auto">

                        <table class="min-w-full divide-y divide-gray-200">

                            <thead class="bg-gray-50">

                                <tr>

                                    <th class="px-6 py-3 text-left">Name</th>

                                    <th class="px-6 py-3 text-left">Phone</th>

                                    <th class="px-6 py-3 text-left">Membership</th>

                                    <th class="px-6 py-3 text-left">Join Date</th>

                                    <th class="px-6 py-3 text-left">Expired</th>

                                    <th class="px-6 py-3 text-center">Status</th>

                                    <th class="px-6 py-3 text-center">Action</th>

                                </tr>

                            </thead>

                            <tbody class="bg-white divide-y divide-gray-200">

                                @forelse($members as $member)
                                    <tr>

                                        <td class="px-6 py-4">

                                            {{ $member->name }}

                                        </td>

                                        <td class="px-6 py-4">

                                            {{ $member->phone }}

                                        </td>

                                        <td class="px-6 py-4">

                                            {{ $member->membership->name }}

                                        </td>

                                        <td class="px-6 py-4">

                                            {{ $member->join_date->format('d M Y') }}

                                        </td>

                                        <td class="px-6 py-4">

                                            {{ $member->subscription_end_date->format('d M Y') }}

                                        </td>

                                        <td class="px-6 py-4 text-center">

                                            @if ($member->status == 'active')
                                                <span class="px-2 py-1 text-green-700 bg-green-100 rounded">

                                                    Active

                                                </span>
                                            @else
                                                <span class="px-2 py-1 text-red-700 bg-red-100 rounded">

                                                    Suspend

                                                </span>
                                            @endif

                                        </td>

                                        <td class="px-6 py-4">

                                            <div class="flex justify-center gap-2">

                                                <a href="{{ route('members.edit', $member) }}"
                                                    class="px-3 py-1 text-white bg-yellow-500 rounded hover:bg-yellow-600">

                                                    Edit

                                                </a>

                                                <form method="POST" action="{{ route('members.destroy', $member) }}">

                                                    @csrf
                                                    @method('DELETE')

                                                    <button onclick="return confirm('Delete this member?')"
                                                        class="px-3 py-1 text-white bg-red-600 rounded hover:bg-red-700">

                                                        Delete

                                                    </button>

                                                </form>

                                            </div>

                                        </td>

                                    </tr>

                                @empty

                                    <tr>

                                        <td colspan="7" class="py-8 text-center text-gray-500">

                                            No member found.

                                        </td>

                                    </tr>
                                @endforelse

                            </tbody>

                        </table>

                    </div>

                    <div class="mt-6">

                        {{ $members->links() }}

                    </div>

                </div>

            </div>

        </div>

    </div>

</x-app-layout>
