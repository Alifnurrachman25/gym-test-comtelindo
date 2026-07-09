<?php

namespace App\Services;

use App\Models\Member;
use App\Models\Invoice;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class BillingService
{
    public function generate(): void
    {
        $today = now();

        $members = Member::with('membership')->where('status', 'active')->get();

        DB::transaction(function () use ($members, $today) {
            foreach ($members as $member) {
                $invoiceExists = Invoice::where('member_id', $member->id)
                    ->whereYear('due_date', $today->year)
                    ->whereMonth('due_date', $today->month)
                    ->exists();

                if ($invoiceExists) {
                    continue;
                }
                $membershipPrice = $member->membership->monthly_price;

                $tax = config('gym.tax');

                $taxAmount = round(($membershipPrice * $tax) / 100, 2);

                $total = $membershipPrice + $taxAmount;

                Invoice::create([
                    'member_id' => $member->id,
                    'invoice_number' => $this->generateInvoiceNumber(),
                    'membership_price' => $membershipPrice,
                    'tax' => $tax,
                    'tax_amount' => $taxAmount,
                    'total' => $total,
                    'invoice_date' => $today,
                    'due_date' => $today->copy()->addDays(config('gym.invoice_due_days')),
                    'status' => 'unpaid',


                ]);
            }
        });
    }

    private function generateInvoiceNumber(): string
    {
        $today = now();

        $lastInvoice = Invoice::whereYear('invoice_date', $today->year)
            ->whereMonth('invoice_date', $today->month)
            ->orderByDesc('invoice_number')
            ->first();

        $sequence = 1;

        if ($lastInvoice) {
            $sequence = ((int) substr($lastInvoice->invoice_number, -5)) + 1;
        }

        return sprintf('INV-%s-%s-%05d', $today->format('Y'), $today->format('m'), $sequence);
    }
}
