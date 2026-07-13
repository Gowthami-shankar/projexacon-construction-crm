<?php

namespace App\Listeners;

use App\Events\IssueReported;
use App\Mail\IssueReportedMail;
use App\Models\NotificationSetting;
use App\Models\User;
use App\Services\EmailService;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;

class SendIssueReportedNotification implements ShouldQueue
{
    use InteractsWithQueue;

    /**
     * Handle the event.
     */
    public function handle(IssueReported $event): void
    {
        // Check settings
        if (!NotificationSetting::isEnabled('issue_emails')) {
            return;
        }

        $issue = $event->issue;
        $issue->load(['project']);

        // 1. Notify active Admins
        $admins = User::where('role', User::ROLE_ADMIN)
            ->where('status', User::STATUS_ACTIVE)
            ->get();
        foreach ($admins as $admin) {
            EmailService::send($admin->email, new IssueReportedMail($issue, 'Admin'));
        }

        // 2. Notify assigned Project Manager if available, otherwise all active Project Managers
        $assignedManager = $issue->project->assignedManager ?? null;
        if ($assignedManager && $assignedManager->email) {
            EmailService::send($assignedManager->email, new IssueReportedMail($issue, 'Project Manager'));
        } else {
            $pms = User::where('role', User::ROLE_PROJECT_MANAGER)
                ->where('status', User::STATUS_ACTIVE)
                ->get();
            foreach ($pms as $pm) {
                EmailService::send($pm->email, new IssueReportedMail($issue, 'Project Manager'));
            }
        }
    }
}
