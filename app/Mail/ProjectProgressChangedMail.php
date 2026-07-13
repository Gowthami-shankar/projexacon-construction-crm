<?php

namespace App\Mail;

use App\Models\Project;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class ProjectProgressChangedMail extends Mailable
{
    use Queueable, SerializesModels;

    public Project $project;
    public int $previousProgress;
    public int $currentProgress;
    public ?string $remarks;
    public string $roleName;

    /**
     * Create a new message instance.
     */
    public function __construct(Project $project, int $previousProgress, int $currentProgress, ?string $remarks, string $roleName)
    {
        $this->project = $project;
        $this->previousProgress = $previousProgress;
        $this->currentProgress = $currentProgress;
        $this->remarks = $remarks;
        $this->roleName = $roleName;
    }

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Project Progress Update: ' . $this->project->project_name,
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        return new Content(
            view: 'emails.progress_changed',
        );
    }
}
