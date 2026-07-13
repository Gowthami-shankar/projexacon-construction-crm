<?php

namespace App\Mail;

use App\Models\Issue;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class IssueReportedMail extends Mailable
{
    use Queueable, SerializesModels;

    public Issue $issue;
    public string $roleName;

    /**
     * Create a new message instance.
     */
    public function __construct(Issue $issue, string $roleName)
    {
        $this->issue = $issue;
        $this->roleName = $roleName;
    }

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'ALERT - New Issue Reported: ' . ($this->issue->project->project_name ?? 'Project'),
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        return new Content(
            view: 'emails.issue_reported',
        );
    }
}
