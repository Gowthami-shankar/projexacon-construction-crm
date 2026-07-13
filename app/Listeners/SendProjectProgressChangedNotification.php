<?php

namespace App\Listeners;

use App\Events\ProjectProgressChanged;
use App\Mail\ProjectProgressChangedMail;
use App\Models\NotificationSetting;
use App\Models\User;
use App\Services\EmailService;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;

class SendProjectProgressChangedNotification implements ShouldQueue
{
    use InteractsWithQueue;

    /**
     * Handle the event.
     */
    public function handle(ProjectProgressChanged $event): void
    {
        // Check settings
        if (!NotificationSetting::isEnabled('progress_emails')) {
            return;
        }

        $project = $event->project;
        $project->load(['client']);

        // 1. Notify Client
        if ($project->client && $project->client->email) {
            EmailService::send(
                $project->client->email,
                new ProjectProgressChangedMail(
                    $project,
                    $event->previousProgress,
                    $event->currentProgress,
                    $event->remarks,
                    'Client'
                )
            );
        }

        // 2. Notify assigned Project Manager if available, otherwise all active Project Managers
        $project->load('assignedManager');
        $assignedManager = $project->assignedManager ?? null;
        if ($assignedManager && $assignedManager->email) {
            EmailService::send(
                $assignedManager->email,
                new ProjectProgressChangedMail(
                    $project,
                    $event->previousProgress,
                    $event->currentProgress,
                    $event->remarks,
                    'Project Manager'
                )
            );
        } else {
            $pms = User::where('role', User::ROLE_PROJECT_MANAGER)
                ->where('status', User::STATUS_ACTIVE)
                ->get();
            foreach ($pms as $pm) {
                EmailService::send(
                    $pm->email,
                    new ProjectProgressChangedMail(
                        $project,
                        $event->previousProgress,
                        $event->currentProgress,
                        $event->remarks,
                        'Project Manager'
                    )
                );
            }
        }
    }
}
