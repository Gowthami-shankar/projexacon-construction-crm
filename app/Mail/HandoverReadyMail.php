<?php

namespace App\Mail;

use App\Models\Handover;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class HandoverReadyMail extends Mailable
{
    use Queueable, SerializesModels;

    public Handover $handover;

    /**
     * Create a new message instance.
     */
    public function __construct(Handover $handover)
    {
        $this->handover = $handover;
    }

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Project Handover Ready: ' . ($this->handover->project->project_name ?? 'Your Project'),
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        return new Content(
            view: 'emails.handover_ready',
        );
    }
}
