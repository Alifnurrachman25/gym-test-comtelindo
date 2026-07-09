<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Invoice;
use App\Models\Payment;
use Illuminate\Support\Facades\DB;

class PaymentController extends Controller
{
    public function create(Invoice $invoice)
    {
        if ($invoice->status === 'paid') {
            return redirect()->route('invoices.index')->with('error', 'Invoice is already paid.');
        }
        return view('payments.create', compact('invoice'));
    }

    public function store(Invoice $invoice)
    {
        if ($invoice->status === 'paid') {
            return redirect()->route('invoices.index')->with('error', 'Invoice is already paid.');
        }

        DB::transaction(function () use ($invoice) {
            Payment::create([
                'invoice_id' => $invoice->id,
                'paid_amount' => $invoice->total,
                'paid_at' => now(),
            ]);

            $invoice->update(['status' => 'paid']);

            $member = $invoice->member;

            $subscriptionEndDate = $member->subscription_end_date;

            if (is_null($subscriptionEndDate) || $subscriptionEndDate->isPast()) {
                $subscriptionEndDate = now();
            }

            $member->update([
                'subscription_end_date' => $subscriptionEndDate->copy()->addMonth(),
                'status' => 'active',
            ]);
        });

        return redirect()->route('invoices.index')->with('success', 'Payment recorded successfully.');
    }
}
