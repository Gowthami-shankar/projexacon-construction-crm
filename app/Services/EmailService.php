<?php

namespace App\Services;

use App\Models\EmailLog;
use Illuminate\Mail\Mailable;
use Illuminate\Support\Facades\Mail;
use Exception;

class EmailService
{
    /**
     * Send an email and log it.
     */
    public static function send(string $recipient, Mailable $mailable): bool
    {
        // 1. Render the HTML body
        $body = null;
        try {
            $body = $mailable->render();
        } catch (Exception $e) {
            logger()->error("Failed to render mailable for {$recipient}: " . $e->getMessage(), [
                'mailable' => get_class($mailable),
                'exception' => $e,
            ]);
        }

        // 2. Create the initial Pending log
        $log = EmailLog::create([
            'recipient' => $recipient,
            'subject' => $mailable->envelope()->subject ?? 'CRM Notification',
            'body' => $body,
            'status' => 'Pending',
            'mailable_class' => get_class($mailable),
            'attempts' => 1,
        ]);

        try {
            // 3. Dispatch the email
            Mail::to($recipient)->send($mailable);

            // 4. Update on success
            $log->update([
                'status' => 'Sent',
                'sent_at' => now(),
            ]);

            return true;
        } catch (Exception $e) {
            // 5. Update on failure
            $log->update([
                'status' => 'Failed',
                'failed_at' => now(),
                'error_message' => $e->getMessage() . "\n\n" . $e->getTraceAsString(),
            ]);

            logger()->error("Failed to send email to {$recipient}: " . $e->getMessage(), [
                'exception' => $e,
            ]);

            return false;
        }
    }

    /**
     * Retry a failed email log using its pre-rendered HTML body.
     */
    public static function retry(EmailLog $log): bool
    {
        $log->increment('attempts');

        try {
            Mail::html($log->body, function ($message) use ($log) {
                $message->to($log->recipient)
                        ->subject($log->subject);
            });

            $log->update([
                'status' => 'Sent',
                'sent_at' => now(),
                'failed_at' => null,
                'error_message' => null,
            ]);

            return true;
        } catch (Exception $e) {
            $log->update([
                'status' => 'Failed',
                'failed_at' => now(),
                'error_message' => $e->getMessage() . "\n\n" . $e->getTraceAsString(),
            ]);

            logger()->error("Failed to retry email log ID {$log->id} to {$log->recipient}: " . $e->getMessage());

            return false;
        }
    }
}
