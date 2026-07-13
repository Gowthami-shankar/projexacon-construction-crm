<?php

namespace App\Listeners;

use App\Events\ProjectCreated;
use App\Mail\ProjectCreatedMail;
use App\Models\User;
use App\Services\EmailService;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;

class SendProjectCreatedNotification implements ShouldQueue
{
    use InteractsWithQueue;

    /**
     * Handle the event.
     */
    public function handle(ProjectCreated $event): void
    {
        $project = $event->project;

        // 1. Notify Client
        $project->load(['client.user']);
        if ($project->client && $project->client->email) {
            EmailService::send($project->client->email, new ProjectCreatedMail($project, 'Client'));
        }

        // 2. Notify assigned Project Manager if available, otherwise all active Project Managers
        $project->load('assignedManager');
        $assignedManager = $project->assignedManager ?? null;
        if ($assignedManager && $assignedManager->email) {
            EmailService::send($assignedManager->email, new ProjectCreatedMail($project, 'Project Manager'));
        } else {
            $pms = User::where('role', User::ROLE_PROJECT_MANAGER)
                ->where('status', User::STATUS_ACTIVE)
                ->get();
            foreach ($pms as $pm) {
                EmailService::send($pm->email, new ProjectCreatedMail($project, 'Project Manager'));
            }
        }

        // 3. Notify active Site Managers
        $sms = User::where('role', User::ROLE_SITE_MANAGER)
            ->where('status', User::STATUS_ACTIVE)
            ->get();
        foreach ($sms as $sm) {
            EmailService::send($sm->email, new ProjectCreatedMail($project, 'Site Manager'));
        }
    }
}
