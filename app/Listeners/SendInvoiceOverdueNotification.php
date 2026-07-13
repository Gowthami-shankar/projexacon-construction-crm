<?php

namespace App\Listeners;

use App\Events\InvoiceOverdue;
use App\Mail\InvoiceOverdueMail;
use App\Models\NotificationSetting;
use App\Models\User;
use App\Services\EmailService;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;

class SendInvoiceOverdueNotification implements ShouldQueue
{
    use InteractsWithQueue;

    /**
     * Handle the event.
     */
    public function handle(InvoiceOverdue $event): void
    {
        // Check settings
        if (!NotificationSetting::isEnabled('invoice_emails')) {
            return;
        }

        $invoice = $event->invoice;
        $invoice->load(['client', 'project']);

        // 1. Notify Client
        if ($invoice->client && $invoice->client->email) {
            EmailService::send($invoice->client->email, new InvoiceOverdueMail($invoice, 'Client'));
        }

        // 2. Notify active Accountants
        $accountants = User::where('role', User::ROLE_ACCOUNTANT)
            ->where('status', User::STATUS_ACTIVE)
            ->get();
        foreach ($accountants as $accountant) {
            EmailService::send($accountant->email, new InvoiceOverdueMail($invoice, 'Accountant'));
        }
    }
}
