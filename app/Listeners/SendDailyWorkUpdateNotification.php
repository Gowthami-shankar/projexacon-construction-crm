<?php

namespace App\Listeners;

use App\Events\DailyWorkUpdateSubmitted;
use App\Mail\DailyWorkUpdateMail;
use App\Models\NotificationSetting;
use App\Models\User;
use App\Services\EmailService;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;

class SendDailyWorkUpdateNotification implements ShouldQueue
{
    use InteractsWithQueue;

    /**
     * Handle the event.
     */
    public function handle(DailyWorkUpdateSubmitted $event): void
    {
        // Check settings
        if (!NotificationSetting::isEnabled('progress_emails')) {
            return;
        }

        $siteUpdate = $event->siteUpdate;
        $siteUpdate->load(['project.client']);

        // 1. Notify Admins
        $admins = User::where('role', User::ROLE_ADMIN)
            ->where('status', User::STATUS_ACTIVE)
            ->get();
        foreach ($admins as $admin) {
            EmailService::send($admin->email, new DailyWorkUpdateMail($siteUpdate, 'Admin'));
        }

        // 2. Notify assigned Project Manager if available, otherwise all active Project Managers
        $assignedManager = $siteUpdate->project->assignedManager ?? null;
        if ($assignedManager && $assignedManager->email) {
            EmailService::send($assignedManager->email, new DailyWorkUpdateMail($siteUpdate, 'Project Manager'));
        } else {
            $pms = User::where('role', User::ROLE_PROJECT_MANAGER)
                ->where('status', User::STATUS_ACTIVE)
                ->get();
            foreach ($pms as $pm) {
                EmailService::send($pm->email, new DailyWorkUpdateMail($siteUpdate, 'Project Manager'));
            }
        }

        // 3. Notify the assigned Client
        if ($siteUpdate->project && $siteUpdate->project->client && $siteUpdate->project->client->email) {
            EmailService::send($siteUpdate->project->client->email, new DailyWorkUpdateMail($siteUpdate, 'Client'));
        }
    }
}
