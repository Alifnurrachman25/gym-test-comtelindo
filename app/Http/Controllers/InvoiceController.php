<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Invoice;

class InvoiceController extends Controller
{
    public function index(Request $request)
    {
        $invoices = Invoice::with(['member', 'member.membership'])
            ->when($request->filled('search'), function ($query) use ($request) {
                $query->whereHas('member', function ($member) use ($request) {
                    $member->where('name', 'like', "%{$request->search}%");
                });
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('invoices.index', compact('invoices'));
    }

    public function show(Invoice $invoice)
    {
        $invoice->load(['member', 'member.membership,payment']);
        return view('invoices.show', compact('invoice'));
    }
}
