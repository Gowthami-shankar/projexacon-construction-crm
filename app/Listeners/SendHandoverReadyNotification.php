<?php

namespace App\Listeners;

use App\Events\HandoverReady;
use App\Mail\HandoverReadyMail;
use App\Models\NotificationSetting;
use App\Services\EmailService;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;

class SendHandoverReadyNotification implements ShouldQueue
{
    use InteractsWithQueue;

    /**
     * Handle the event.
     */
    public function handle(HandoverReady $event): void
    {
        // Check settings
        if (!NotificationSetting::isEnabled('handover_emails')) {
            return;
        }

        $handover = $event->handover;
        $handover->load(['client', 'project']);

        // Notify Client
        if ($handover->client && $handover->client->email) {
            EmailService::send($handover->client->email, new HandoverReadyMail($handover));
        }
    }
}
