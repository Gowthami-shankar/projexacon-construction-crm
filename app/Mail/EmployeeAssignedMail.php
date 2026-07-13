<?php

namespace App\Mail;

use App\Models\ProjectEmployee;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class EmployeeAssignedMail extends Mailable
{
    use Queueable, SerializesModels;

    public ProjectEmployee $assignment;

    /**
     * Create a new message instance.
     */
    public function __construct(ProjectEmployee $assignment)
    {
        $this->assignment = $assignment;
    }

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'New Project Assignment: ' . ($this->assignment->project->project_name ?? 'Project'),
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        return new Content(
            view: 'emails.employee_assigned',
        );
    }
}
