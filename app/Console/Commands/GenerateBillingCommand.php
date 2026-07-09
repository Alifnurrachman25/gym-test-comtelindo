<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Services\BillingService;

class GenerateBillingCommand extends Command
{

    protected $signature = 'billing:generate';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Generate billing invoices for active members';

    /**
     * Execute the console command.
     */
    public function handle(BillingService $billingService): int
    {
        $billingService->generate();
        $this->info('Billing invoices generated successfully.');

        return self::SUCCESS;
    }
}
