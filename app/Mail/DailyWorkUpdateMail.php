<?php

namespace App\Mail;

use App\Models\SiteUpdate;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class DailyWorkUpdateMail extends Mailable
{
    use Queueable, SerializesModels;

    public SiteUpdate $siteUpdate;
    public string $roleName;

    /**
     * Create a new message instance.
     */
    public function __construct(SiteUpdate $siteUpdate, string $roleName)
    {
        $this->siteUpdate = $siteUpdate;
        $this->roleName = $roleName;
    }

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Daily Work Update: ' . ($this->siteUpdate->project->project_name ?? 'Project'),
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        return new Content(
            view: 'emails.daily_work_update',
        );
    }
}
