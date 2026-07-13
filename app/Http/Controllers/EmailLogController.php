<?php

namespace App\Http\Controllers;

use App\Models\EmailLog;
use App\Services\EmailService;
use Illuminate\Http\Request;

class EmailLogController extends Controller
{
    /**
     * Display a listing of email history.
     */
    public function index(Request $request)
    {
        $query = EmailLog::latest();

        // 1. Apply Search
        if ($request->filled('search')) {
            $search = $request->input('search');
            $query->where(function ($q) use ($search) {
                $q->where('recipient', 'like', "%{$search}%")
                  ->orWhere('subject', 'like', "%{$search}%")
                  ->orWhere('mailable_class', 'like', "%{$search}%");
            });
        }

        // 2. Apply Status Filter
        if ($request->filled('status')) {
            $query->where('status', $request->input('status'));
        }

        // 3. Paginate
        $logs = $query->paginate(25)->withQueryString();

        return view('pages.admin.email_logs.index', compact('logs'));
    }

    /**
     * Manually retry sending a failed email.
     */
    public function retry(EmailLog $emailLog)
    {
        if (empty($emailLog->body)) {
            return redirect()->back()->with('error', 'Unable to retry: pre-rendered email content is empty.');
        }

        $success = EmailService::retry($emailLog);

        if ($success) {
            return redirect()->back()->with('success', 'Email redelivery dispatched successfully.');
        }

        return redirect()->back()->with('error', 'Email redelivery failed. Please review error traces below.');
    }
}
