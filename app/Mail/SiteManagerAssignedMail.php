<?php

namespace App\Mail;

use App\Models\Project;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Address;
use Illuminate\Mail\Mailables\Attachment;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class SiteManagerAssignedMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public Project $project)
    {
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Assigned as Site Manager: ' . $this->project->project_name,
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.site_manager_assigned',
        );
    }

    public function attachments(): array
    {
        return [];
    }
}
