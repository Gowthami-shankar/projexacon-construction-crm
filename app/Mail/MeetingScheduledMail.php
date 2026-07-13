<?php

namespace App\Mail;

use App\Models\Meeting;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class MeetingScheduledMail extends Mailable
{
    use Queueable, SerializesModels;

    public Meeting $meeting;
    public string $roleName;

    /**
     * Create a new message instance.
     */
    public function __construct(Meeting $meeting, string $roleName)
    {
        $this->meeting = $meeting;
        $this->roleName = $roleName;
    }

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Meeting Scheduled: ' . ($this->meeting->topic ?? 'Project Discussion'),
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        return new Content(
            view: 'emails.meeting_scheduled',
        );
    }
}
