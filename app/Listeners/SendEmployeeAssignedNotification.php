<?php

namespace App\Listeners;

use App\Events\EmployeeAssigned;
use App\Mail\EmployeeAssignedMail;
use App\Services\EmailService;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;

class SendEmployeeAssignedNotification implements ShouldQueue
{
    use InteractsWithQueue;

    /**
     * Handle the event.
     */
    public function handle(EmployeeAssigned $event): void
    {
        $assignment = $event->assignment;
        if ($assignment && $assignment->employee && $assignment->employee->email) {
            EmailService::send($assignment->employee->email, new EmployeeAssignedMail($assignment));
        }
    }
}
