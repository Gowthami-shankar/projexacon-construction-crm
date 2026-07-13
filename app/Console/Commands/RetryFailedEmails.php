<?php

namespace App\Console\Commands;

use App\Models\EmailLog;
use App\Services\EmailService;
use Illuminate\Console\Command;

class RetryFailedEmails extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:retry-failed-emails';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Scan failed email histories (attempts < 3) and automatically attempt redelivery.';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('Starting automated redelivery for failed emails...');

        // Fetch failed emails that haven't exceeded 3 attempts
        $failedLogs = EmailLog::where('status', 'Failed')
            ->where('attempts', '<', 3)
            ->whereNotNull('body')
            ->get();

        $total = $failedLogs->count();

        if ($total === 0) {
            $this->info('No failed emails found eligible for redelivery.');
            return;
        }

        $success = 0;

        foreach ($failedLogs as $log) {
            $this->info("Retrying email to {$log->recipient} (Subject: {$log->subject})...");
            
            $ok = EmailService::retry($log);
            if ($ok) {
                $success++;
            }
        }

        $this->info("Completed. Successfully redelivered {$success} of {$total} failed emails.");
    }
}
