<?php

namespace App\Mail;

use App\Models\ChangeRequest;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class ChangeRequestMail extends Mailable
{
    use Queueable, SerializesModels;

    public ChangeRequest $changeRequest;
    public string $status;

    /**
     * Create a new message instance.
     */
    public function __construct(ChangeRequest $changeRequest, string $status)
    {
        $this->changeRequest = $changeRequest;
        $this->status = $status;
    }

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        $subjectText = match($this->status) {
            'Submitted' => 'New Change Request Submitted - #' . $this->changeRequest->id,
            'Approved' => 'Change Request APPROVED - #' . $this->changeRequest->id,
            'Rejected' => 'Change Request REJECTED - #' . $this->changeRequest->id,
            default => 'Change Request Update - #' . $this->changeRequest->id
        };

        return new Envelope(
            subject: $subjectText,
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        return new Content(
            view: 'emails.change_request',
        );
    }
}
