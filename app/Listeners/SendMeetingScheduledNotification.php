<?php

namespace App\Listeners;

use App\Events\MeetingScheduled;
use App\Mail\MeetingScheduledMail;
use App\Models\NotificationSetting;
use App\Models\User;
use App\Services\EmailService;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;

class SendMeetingScheduledNotification implements ShouldQueue
{
    use InteractsWithQueue;

    /**
     * Handle the event.
     */
    public function handle(MeetingScheduled $event): void
    {
        // Check settings
        if (!NotificationSetting::isEnabled('meeting_emails')) {
            return;
        }

        $meeting = $event->meeting;
        $meeting->load(['client', 'project']);

        // 1. Notify Client
        if ($meeting->client && $meeting->client->email) {
            EmailService::send($meeting->client->email, new MeetingScheduledMail($meeting, 'Client'));
        }

        // 2. Notify assigned Project Manager if available, otherwise all active Project Managers
        $assignedManager = $meeting->project->assignedManager ?? null;
        if ($assignedManager && $assignedManager->email) {
            EmailService::send($assignedManager->email, new MeetingScheduledMail($meeting, 'Project Manager'));
        } else {
            $pms = User::where('role', User::ROLE_PROJECT_MANAGER)
                ->where('status', User::STATUS_ACTIVE)
                ->get();
            foreach ($pms as $pm) {
                EmailService::send($pm->email, new MeetingScheduledMail($meeting, 'Project Manager'));
            }
        }

        // 3. Notify active Site Managers
        $sms = User::where('role', User::ROLE_SITE_MANAGER)
            ->where('status', User::STATUS_ACTIVE)
            ->get();
        foreach ($sms as $sm) {
            EmailService::send($sm->email, new MeetingScheduledMail($meeting, 'Site Manager'));
        }
    }
}
