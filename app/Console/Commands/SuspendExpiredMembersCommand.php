<?php

namespace App\Console\Commands;

use App\Models\Invoice;
use Illuminate\Console\Command;

class SuspendExpiredMembersCommand extends Command
{

    protected $signature = 'members:suspend';


    protected $description = 'Suspend members whose memberships have expired';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $expiredInvoices = Invoice::with('member')
            ->where('status', 'unpaid')
            ->where('due_date', '<', now())
            ->get();

        foreach ($expiredInvoices as $invoice) {
            $invoice->update(['status' => 'overdue']);
            $invoice->member->update(['status' => 'suspended']);
        }

        $this->info('Expired members suspended successfully.');
    }
}
