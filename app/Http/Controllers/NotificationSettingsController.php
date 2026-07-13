<?php

namespace App\Http\Controllers;

use App\Models\NotificationSetting;
use Illuminate\Http\Request;

class NotificationSettingsController extends Controller
{
    /**
     * Display the settings page.
     */
    public function index()
    {
        $settings = NotificationSetting::firstOrCreate([], [
            'invoice_emails' => true,
            'meeting_emails' => true,
            'progress_emails' => true,
            'issue_emails' => true,
            'handover_emails' => true,
        ]);

        return view('pages.admin.settings.notifications', compact('settings'));
    }

    /**
     * Update the global notification settings.
     */
    public function update(Request $request)
    {
        $settings = NotificationSetting::first();
        if (!$settings) {
            $settings = new NotificationSetting();
        }

        $settings->fill([
            'invoice_emails' => $request->has('invoice_emails'),
            'meeting_emails' => $request->has('meeting_emails'),
            'progress_emails' => $request->has('progress_emails'),
            'issue_emails' => $request->has('issue_emails'),
            'handover_emails' => $request->has('handover_emails'),
        ])->save();

        return redirect()->back()->with('success', 'Email notification settings updated successfully.');
    }
}
