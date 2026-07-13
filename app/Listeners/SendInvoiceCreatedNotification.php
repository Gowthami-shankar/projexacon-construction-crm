<?php

namespace App\Listeners;

use App\Events\InvoiceCreated;
use App\Mail\InvoiceCreatedMail;
use App\Models\NotificationSetting;
use App\Services\EmailService;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;

class SendInvoiceCreatedNotification implements ShouldQueue
{
    use InteractsWithQueue;

    /**
     * Handle the event.
     */
    public function handle(InvoiceCreated $event): void
    {
        // Check settings
        if (!NotificationSetting::isEnabled('invoice_emails')) {
            return;
        }

        $invoice = $event->invoice;
        $invoice->load(['client', 'project']);

        // Notify Client
        if ($invoice->client && $invoice->client->email) {
            EmailService::send($invoice->client->email, new InvoiceCreatedMail($invoice));
        }
    }
}
