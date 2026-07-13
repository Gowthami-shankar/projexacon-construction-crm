<?php

namespace App\Console\Commands;

use App\Models\Invoice;
use App\Models\EmailLog;
use App\Events\InvoiceOverdue;
use Illuminate\Console\Command;
use Carbon\Carbon;

class CheckOverdueInvoices extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:check-overdue-invoices';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Inspect database for unpaid invoices past their due dates and trigger overdue alerts.';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('Checking for overdue invoices...');

        $today = Carbon::today();

        // 1. Fetch unpaid invoices past their due date
        $overdueInvoices = Invoice::where('payment_status', 'Pending')
            ->whereNotNull('due_date')
            ->where('due_date', '<', $today)
            ->get();

        $count = 0;

        foreach ($overdueInvoices as $invoice) {
            $invoiceId = $invoice->invoice_number ?: $invoice->id;

            // 2. Prevent duplicate notifications by inspecting log history
            $alreadyNotified = EmailLog::where('mailable_class', 'App\Mail\InvoiceOverdueMail')
                ->where('subject', 'like', "%#{$invoiceId}%")
                ->exists();

            if (!$alreadyNotified) {
                event(new InvoiceOverdue($invoice));
                $this->info("Triggered overdue notification for Invoice #{$invoiceId}");
                $count++;
            }
        }

        $this->info("Done! Dispatched {$count} overdue payment notifications.");
    }
}
