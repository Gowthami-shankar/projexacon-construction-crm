<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use App\Events\UserCreated;
use App\Listeners\SendWelcomeNotification;
use App\Events\ProjectCreated;
use App\Listeners\SendProjectCreatedNotification;
use App\Events\DailyWorkUpdateSubmitted;
use App\Listeners\SendDailyWorkUpdateNotification;
use App\Events\IssueReported;
use App\Listeners\SendIssueReportedNotification;
use App\Events\ProjectProgressChanged;
use App\Listeners\SendProjectProgressChangedNotification;
use App\Events\MeetingScheduled;
use App\Listeners\SendMeetingScheduledNotification;
use App\Events\InvoiceCreated;
use App\Listeners\SendInvoiceCreatedNotification;
use App\Events\InvoiceOverdue;
use App\Listeners\SendInvoiceOverdueNotification;
use App\Events\ChangeRequestSubmitted;
use App\Events\ChangeRequestStatusChanged;
use App\Listeners\SendChangeRequestNotification;
use App\Events\HandoverReady;
use App\Listeners\SendHandoverReadyNotification;
use Illuminate\Support\Facades\Event;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        \Illuminate\Support\Facades\Schema::defaultStringLength(191);

        Event::listen(UserCreated::class, SendWelcomeNotification::class);
        Event::listen(ProjectCreated::class, SendProjectCreatedNotification::class);
        Event::listen(DailyWorkUpdateSubmitted::class, SendDailyWorkUpdateNotification::class);
        Event::listen(IssueReported::class, SendIssueReportedNotification::class);
        Event::listen(ProjectProgressChanged::class, SendProjectProgressChangedNotification::class);
        Event::listen(MeetingScheduled::class, SendMeetingScheduledNotification::class);
        Event::listen(InvoiceCreated::class, SendInvoiceCreatedNotification::class);
        Event::listen(InvoiceOverdue::class, SendInvoiceOverdueNotification::class);
        Event::listen(ChangeRequestSubmitted::class, SendChangeRequestNotification::class);
        Event::listen(ChangeRequestStatusChanged::class, SendChangeRequestNotification::class);
        Event::listen(HandoverReady::class, SendHandoverReadyNotification::class);
        Event::listen(\App\Events\EmployeeAssigned::class, \App\Listeners\SendEmployeeAssignedNotification::class);
    }
}
