<x-app-layout>

    <x-slot name="header">
        <h2 class="text-xl font-semibold text-gray-800">
            Invoice Detail
        </h2>
    </x-slot>

    <div class="py-12">

        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">

            <div class="bg-white rounded-lg shadow-sm">

                <div class="p-6">

                    <div class="grid grid-cols-2 gap-6">

                        <div>
                            <strong>Invoice Number</strong><br>
                            {{ $invoice->invoice_number }}
                        </div>

                        <div>
                            <strong>Status</strong><br>

                            @if ($invoice->status == 'paid')
                                <span class="px-2 py-1 text-green-700 bg-green-100 rounded">
                                    Paid
                                </span>
                            @elseif($invoice->status == 'pending')
                                <span class="px-2 py-1 text-yellow-700 bg-yellow-100 rounded">
                                    Pending
                                </span>
                            @else
                                <span class="px-2 py-1 text-red-700 bg-red-100 rounded">
                                    Expired
                                </span>
                            @endif

                        </div>

                        <div>
                            <strong>Member</strong><br>
                            {{ $invoice->member->name }}
                        </div>

                        <div>
                            <strong>Membership</strong><br>
                            {{ $invoice->member->membership->name }}
                        </div>

                        <div>
                            <strong>Membership Price</strong><br>
                            Rp {{ number_format($invoice->membership_price, 0, ',', '.') }}
                        </div>

                        <div>
                            <strong>Tax</strong><br>
                            {{ $invoice->tax }}%
                            (Rp {{ number_format($invoice->tax_amount, 0, ',', '.') }})
                        </div>

                        <div>
                            <strong>Total</strong><br>
                            Rp {{ number_format($invoice->total, 0, ',', '.') }}
                        </div>

                        <div>
                            <strong>Invoice Date</strong><br>
                            {{ $invoice->invoice_date->format('d M Y') }}
                        </div>

                        <div>
                            <strong>Due Date</strong><br>
                            {{ $invoice->due_date->format('d M Y') }}
                        </div>

                        @if ($invoice->payment)
                            <div>
                                <strong>Paid At</strong><br>
                                {{ $invoice->payment->paid_at->format('d M Y H:i') }}
                            </div>

                            <div>
                                <strong>Paid Amount</strong><br>
                                Rp {{ number_format($invoice->payment->paid_amount, 0, ',', '.') }}
                            </div>
                        @endif

                    </div>

                    <div class="flex justify-end mt-8">

                        <a href="{{ route('invoices.index') }}"
                            class="px-4 py-2 bg-gray-300 rounded hover:bg-gray-400">

                            Back

                        </a>

                    </div>

                </div>

            </div>

        </div>

    </div>

</x-app-layout>
