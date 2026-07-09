<x-app-layout>

    <x-slot name="header">
        <h2 class="text-xl font-semibold leading-tight text-gray-800">
            Payment Confirmation
        </h2>
    </x-slot>

    <div class="py-12">

        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">

            <div class="overflow-hidden bg-white shadow-sm sm:rounded-lg">

                <div class="p-6">

                    @if (session('error'))
                        <div class="p-4 mb-6 text-red-700 bg-red-100 rounded-md">
                            {{ session('error') }}
                        </div>
                    @endif

                    <form action="{{ route('payments.store', $invoice) }}" method="POST">

                        @csrf

                        <div class="grid grid-cols-1 gap-6">

                            {{-- Invoice Number --}}
                            <div>
                                <x-input-label for="invoice_number" value="Invoice Number" />

                                <x-text-input id="invoice_number" class="block w-full mt-1" :value="$invoice->invoice_number"
                                    readonly />
                            </div>

                            {{-- Member --}}
                            <div>
                                <x-input-label for="member" value="Member" />

                                <x-text-input id="member" class="block w-full mt-1" :value="$invoice->member->name" readonly />
                            </div>

                            {{-- Membership --}}
                            <div>
                                <x-input-label for="membership" value="Membership" />

                                <x-text-input id="membership" class="block w-full mt-1" :value="$invoice->member->membership->name" readonly />
                            </div>

                            {{-- Membership Price --}}
                            <div>
                                <x-input-label value="Membership Price" />

                                <x-text-input class="block w-full mt-1" :value="'Rp ' . number_format($invoice->membership_price, 0, ',', '.')" readonly />
                            </div>

                            {{-- Tax --}}
                            <div>
                                <x-input-label value="Tax" />

                                <x-text-input class="block w-full mt-1" :value="$invoice->tax .
                                    '% (Rp ' .
                                    number_format($invoice->tax_amount, 0, ',', '.') .
                                    ')'" readonly />
                            </div>

                            {{-- Total --}}
                            <div>
                                <x-input-label value="Total Payment" />

                                <x-text-input class="block w-full mt-1 font-bold" :value="'Rp ' . number_format($invoice->total, 0, ',', '.')" readonly />
                            </div>

                            {{-- Invoice Date --}}
                            <div>
                                <x-input-label value="Invoice Date" />

                                <x-text-input class="block w-full mt-1" :value="$invoice->invoice_date->format('d F Y')" readonly />
                            </div>

                            {{-- Due Date --}}
                            <div>
                                <x-input-label value="Due Date" />

                                <x-text-input class="block w-full mt-1" :value="$invoice->due_date->format('d F Y')" readonly />
                            </div>

                        </div>

                        <div class="flex justify-end gap-3 mt-8">

                            <a href="{{ route('invoices.index') }}"
                                class="inline-flex items-center px-4 py-2 text-sm font-semibold text-gray-700 uppercase bg-gray-200 rounded-md hover:bg-gray-300">

                                Cancel

                            </a>

                            <x-primary-button>

                                Confirm Payment

                            </x-primary-button>

                        </div>

                    </form>

                </div>

            </div>

        </div>

    </div>

</x-app-layout>
