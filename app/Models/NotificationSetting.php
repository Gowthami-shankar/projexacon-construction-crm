<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class NotificationSetting extends Model
{
    use HasFactory;

    protected $fillable = [
        'invoice_emails',
        'meeting_emails',
        'progress_emails',
        'issue_emails',
        'handover_emails',
    ];

    protected $casts = [
        'invoice_emails' => 'boolean',
        'meeting_emails' => 'boolean',
        'progress_emails' => 'boolean',
        'issue_emails' => 'boolean',
        'handover_emails' => 'boolean',
    ];

    /**
     * Check if a specific notification type is globally enabled.
     */
    public static function isEnabled(string $type): bool
    {
        $setting = self::first();
        if (!$setting) {
            // Seed defaults or return true by default
            return true;
        }

        return (bool) ($setting->{$type} ?? true);
    }
}
