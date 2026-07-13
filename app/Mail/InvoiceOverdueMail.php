<?php

namespace App\Mail;

use App\Models\Invoice;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class InvoiceOverdueMail extends Mailable
{
    use Queueable, SerializesModels;

    public Invoice $invoice;
    public string $roleName;

    /**
     * Create a new message instance.
     */
    public function __construct(Invoice $invoice, string $roleName)
    {
        $this->invoice = $invoice;
        $this->roleName = $roleName;
    }

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'URGENT: Overdue Payment Reminder - Invoice #' . ($this->invoice->invoice_number ?? $this->invoice->id),
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        return new Content(
            view: 'emails.invoice_overdue',
        );
    }
}
