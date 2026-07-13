<?php

namespace App\Listeners;

use App\Events\ChangeRequestSubmitted;
use App\Events\ChangeRequestStatusChanged;
use App\Mail\ChangeRequestMail;
use App\Models\User;
use App\Services\EmailService;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;

class SendChangeRequestNotification implements ShouldQueue
{
    use InteractsWithQueue;

    /**
     * Handle the event.
     */
    public function handle($event): void
    {
        if ($event instanceof ChangeRequestSubmitted) {
            $changeRequest = $event->changeRequest;
            $changeRequest->load(['client', 'project']);

            // Notify assigned Project Manager when client submits, otherwise all active Project Managers
            $assignedManager = $changeRequest->project->assignedManager ?? null;
            if ($assignedManager && $assignedManager->email) {
                EmailService::send($assignedManager->email, new ChangeRequestMail($changeRequest, 'Submitted'));
            } else {
                $pms = User::where('role', User::ROLE_PROJECT_MANAGER)
                    ->where('status', User::STATUS_ACTIVE)
                    ->get();
                foreach ($pms as $pm) {
                    EmailService::send($pm->email, new ChangeRequestMail($changeRequest, 'Submitted'));
                }
            }
        } elseif ($event instanceof ChangeRequestStatusChanged) {
            $changeRequest = $event->changeRequest;
            $changeRequest->load(['client', 'project']);

            // Notify Client when request is Approved/Rejected
            if ($changeRequest->client && $changeRequest->client->email) {
                EmailService::send($changeRequest->client->email, new ChangeRequestMail($changeRequest, $event->status));
            }
        }
    }
}
