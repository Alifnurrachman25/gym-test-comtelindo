<x-app-layout>

    <x-slot name="header">
        <h2 class="text-xl font-semibold leading-tight text-gray-800">
            Invoices
        </h2>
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

                    {{-- Search --}}
                    <form method="GET" class="mb-6">

                        <input type="text" name="search" value="{{ request('search') }}"
                            placeholder="Search member..."
                            class="w-full border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500">

                    </form>

                    <div class="overflow-x-auto">

                        <table class="min-w-full divide-y divide-gray-200">

                            <thead class="bg-gray-50">

                                <tr>

                                    <th class="px-6 py-3 text-left">Invoice No</th>

                                    <th class="px-6 py-3 text-left">Member</th>

                                    <th class="px-6 py-3 text-left">Membership</th>

                                    <th class="px-6 py-3 text-right">Price</th>

                                    <th class="px-6 py-3 text-right">Tax</th>

                                    <th class="px-6 py-3 text-right">Total</th>

                                    <th class="px-6 py-3 text-center">Invoice Date</th>

                                    <th class="px-6 py-3 text-center">Due Date</th>

                                    <th class="px-6 py-3 text-center">Status</th>

                                    <th class="px-6 py-3 text-center">Action</th>

                                </tr>

                            </thead>

                            <tbody class="bg-white divide-y divide-gray-200">

                                @forelse($invoices as $invoice)
                                    <tr>

                                        <td class="px-6 py-4 font-medium">
                                            {{ $invoice->invoice_number }}
                                        </td>

                                        <td class="px-6 py-4">
                                            {{ $invoice->member->name }}
                                        </td>

                                        <td class="px-6 py-4">
                                            {{ $invoice->member->membership->name }}
                                        </td>

                                        <td class="px-6 py-4 text-right">
                                            Rp {{ number_format($invoice->membership_price, 0, ',', '.') }}
                                        </td>

                                        <td class="px-6 py-4 text-right">
                                            Rp {{ number_format($invoice->tax_amount, 0, ',', '.') }}
                                            <br>
                                            <small class="text-gray-500">
                                                ({{ $invoice->tax }}%)
                                            </small>
                                        </td>

                                        <td class="px-6 py-4 font-semibold text-right">
                                            Rp {{ number_format($invoice->total, 0, ',', '.') }}
                                        </td>

                                        <td class="px-6 py-4 text-center">
                                            {{ $invoice->invoice_date->format('d M Y') }}
                                        </td>

                                        <td class="px-6 py-4 text-center">
                                            {{ $invoice->due_date->format('d M Y') }}
                                        </td>

                                        <td class="px-6 py-4 text-center">

                                            @if ($invoice->status == 'pending')
                                                <span
                                                    class="px-3 py-1 text-sm text-yellow-800 bg-yellow-100 rounded-full">
                                                    Pending
                                                </span>
                                            @elseif($invoice->status == 'paid')
                                                <span
                                                    class="px-3 py-1 text-sm text-green-800 bg-green-100 rounded-full">
                                                    Paid
                                                </span>
                                            @else
                                                <span class="px-3 py-1 text-sm text-red-800 bg-red-100 rounded-full">
                                                    Expired
                                                </span>
                                            @endif

                                        </td>

                                        <td class="px-6 py-4 text-center">

                                            @if ($invoice->status == 'paid')
                                                <a href="{{ route('invoices.show', $invoice) }}"
                                                    class="inline-flex items-center px-3 py-2 text-xs font-semibold text-white uppercase bg-blue-600 rounded-md hover:bg-blue-700">

                                                    View

                                                </a>
                                            @else
                                                <a href="{{ route('payments.create', $invoice) }}"
                                                    class="inline-flex items-center px-3 py-2 text-xs font-semibold text-white uppercase bg-green-600 rounded-md hover:bg-green-700">

                                                    Pay

                                                </a>
                                            @endif

                                        </td>

                                    </tr>

                                @empty

                                    <tr>

                                        <td colspan="10" class="py-8 text-center text-gray-500">

                                            No invoices found.

                                        </td>

                                    </tr>
                                @endforelse

                            </tbody>

                        </table>

                    </div>

                    <div class="mt-6">

                        {{ $invoices->links() }}

                    </div>

                </div>

            </div>

        </div>

    </div>

</x-app-layout>
