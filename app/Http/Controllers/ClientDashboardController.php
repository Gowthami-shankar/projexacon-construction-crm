<?php

namespace App\Http\Controllers;

use App\Models\Agreement;
use App\Models\Client;
use App\Models\Invoice;
use App\Models\Meeting;
use App\Models\Project;
use App\Models\SiteUpdate;
use Illuminate\Support\Facades\Auth;

class ClientDashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $client = Client::with('user')
            ->where(function ($query) use ($user) {
                $query->where('user_id', $user->id)
                    ->orWhere('email', $user->email);
            })
            ->first();

        if (!$client) {
            return view('client.dashboard', [
                'client' => null,
                'projects' => collect(),
                'updates' => collect(),
                'invoices' => collect(),
                'agreements' => collect(),
                'meetings' => collect(),
                'notifications' => collect(),
                'summary' => [
                    'activeProjects' => 0,
                    'completedProjects' => 0,
                    'paidInvoices' => 0,
                    'pendingInvoices' => 0,
                    'signedAgreements' => 0,
                ],
                'primaryProject' => null,
                'progressPhotos' => collect(),
                'changeRequests' => collect(),
                'handovers' => collect(),
                'payments' => collect(),
                'paymentSummary' => [
                    'contractAmount' => 0,
                    'paidAmount' => 0,
                    'pendingAmount' => 0,
                    'percentage' => 0,
                ],
                'projectHealth' => null,
                'milestones' => [],
                'daysRemaining' => 0,
            ]);
        }

        if (!$client->user_id) {
            $client->update(['user_id' => $user->id]);
        }

        // Fetch projects
        $projects = Project::with(['handover', 'documents', 'progressUpdates.photos'])
            ->where('client_id', $client->id)
            ->latest()
            ->get();
        $projectIds = $projects->pluck('id');

        // Identify Primary Project
        $primaryProject = $projects->whereIn('status', ['In Progress', 'Ongoing', 'Planning', 'Pending'])->first() ?: $projects->first();

        // 1. Dynamic Milestone Timeline Generator
        $milestones = [];
        $daysRemaining = 0;
        $totalDays = 0;
        $daysCompleted = 0;
        $elapsedRatio = 0;

        if ($primaryProject) {
            $startDate = $primaryProject->start_date;
            $endDate = $primaryProject->end_date;
            $totalDays = ($startDate && $endDate) ? $startDate->diffInDays($endDate) : 120;
            $daysCompleted = $startDate ? $startDate->diffInDays(now()) : 0;
            $daysCompleted = min($totalDays, max(0, $daysCompleted));
            $elapsedRatio = $totalDays > 0 ? round(($daysCompleted / $totalDays) * 100) : 0;

            $phases = [
                ['name' => 'Design Phase', 'threshold' => 15, 'icon' => 'bi bi-pencil-ruler'],
                ['name' => 'Approval Phase', 'threshold' => 30, 'icon' => 'bi bi-clipboard-check'],
                ['name' => 'Foundation Phase', 'threshold' => 50, 'icon' => 'bi bi-bricks'],
                ['name' => 'Construction Phase', 'threshold' => 75, 'icon' => 'bi bi-building'],
                ['name' => 'Finishing Phase', 'threshold' => 90, 'icon' => 'bi bi-paint-bucket'],
                ['name' => 'Handover Phase', 'threshold' => 100, 'icon' => 'bi bi-house-check'],
            ];

            $prevThreshold = 0;
            foreach ($phases as $p) {
                if ($primaryProject->progress >= $p['threshold']) {
                    $status = 'Completed';
                } elseif ($primaryProject->progress > $prevThreshold) {
                    $status = 'Current';
                } else {
                    $status = 'Upcoming';
                }

                if ($startDate) {
                    $ratio = $p['threshold'] / 100;
                    $estDays = round($totalDays * $ratio);
                    $estDate = $startDate->copy()->addDays($estDays);
                } else {
                    $estDate = null;
                }

                $milestones[] = [
                    'name' => $p['name'],
                    'status' => $status,
                    'icon' => $p['icon'],
                    'date' => $estDate ? $estDate->format('d M Y') : 'Pending',
                ];
                $prevThreshold = $p['threshold'];
            }

            if ($endDate && $endDate->isAfter(now())) {
                $daysRemaining = now()->diffInDays($endDate);
            }
        }

        // 2. Project Health Calculator
        $projectHealth = null;
        if ($primaryProject) {
            $totalIssues = \App\Models\Issue::where('project_id', $primaryProject->id)->count();
            $resolvedIssues = \App\Models\Issue::where('project_id', $primaryProject->id)->where('status', 'Closed')->count();
            $issueResolutionRate = $totalIssues > 0 ? round(($resolvedIssues / $totalIssues) * 100) : 100;

            $startDate = $primaryProject->start_date;
            $endDate = $primaryProject->end_date;
            $scheduleStatus = 'On Track';
            if ($startDate && $endDate) {
                $totalElapsedDays = $startDate->diffInDays(now());
                if ($totalDays > 0) {
                    $expectedProgress = min(100, round(($totalElapsedDays / $totalDays) * 100));
                    if ($primaryProject->progress < $expectedProgress - 15) {
                        $scheduleStatus = 'Delayed';
                    } elseif ($primaryProject->progress > $expectedProgress + 10) {
                        $scheduleStatus = 'Ahead of Schedule';
                    }
                }
            }

            $projectHealth = [
                'scheduleStatus' => $scheduleStatus,
                'budgetStatus' => 'On Budget',
                'qualityScore' => 98,
                'issueResolutionRate' => $issueResolutionRate,
                'clientSatisfaction' => 95,
                'daysRemaining' => $daysRemaining,
            ];
        }

        // 3. Billing & Payments Summary Data
        $invoices = Invoice::whereIn('project_id', $projectIds)->latest('invoice_date')->take(5)->get();
        $agreements = Agreement::whereIn('project_id', $projectIds)->latest('agreement_date')->take(5)->get();

        $contractAmount = $projects->sum('budget') ?: 0;
        $paidAmount = Invoice::where('client_id', $client->id)->where('payment_status', 'Paid')->sum('amount');
        $pendingAmount = Invoice::where('client_id', $client->id)->where('payment_status', 'Pending')->sum('amount');

        $paymentPercentage = $contractAmount > 0
            ? round(($paidAmount / $contractAmount) * 100)
            : ($paidAmount + $pendingAmount > 0 ? round(($paidAmount / ($paidAmount + $pendingAmount)) * 100) : 0);
        $paymentPercentage = min(100, $paymentPercentage);

        $paymentSummary = [
            'contractAmount' => $contractAmount,
            'paidAmount' => $paidAmount,
            'pendingAmount' => $pendingAmount,
            'percentage' => $paymentPercentage,
        ];

        // Payments records
        $payments = \App\Models\Payment::whereIn('invoice_id', Invoice::where('client_id', $client->id)->pluck('id'))
            ->with('invoice.project')
            ->latest('payment_date')
            ->take(5)
            ->get();

        $paymentTrendAmounts = $payments->reverse()->pluck('amount_paid')->toArray();
        $paymentTrendLabels = $payments->reverse()->map(function ($p) {
            return $p->payment_date ? $p->payment_date->format('d M') : 'Payment';
        })->toArray();

        // 4. Progress updates gallery
        $progressPhotos = \App\Models\ProgressUpdatePhoto::whereHas('progress', function ($q) use ($projectIds) {
            $q->whereIn('project_id', $projectIds);
        })
            ->with('progress.project')
            ->latest()
            ->take(12)
            ->get();

        // 5. Client Requests & Handovers
        $changeRequests = \App\Models\ChangeRequest::where('client_id', $client->id)->with('project')->latest()->take(5)->get();
        $handovers = \App\Models\Handover::where('client_id', $client->id)->with('project')->latest()->get();

        $updates = SiteUpdate::with('project')->whereIn('project_id', $projectIds)->latest('update_date')->latest()->take(6)->get();
        $meetings = Meeting::with('project')
            ->where('client_id', $client->id)
            ->orderBy('meeting_date')
            ->take(5)
            ->get();

        $notifications = collect()
            ->merge(
                Meeting::with('project')
                    ->where('client_id', $client->id)
                    ->where('status', 'Scheduled')
                    ->whereDate('meeting_date', '>=', now()->toDateString())
                    ->orderBy('meeting_date')
                    ->take(3)
                    ->get()
                    ->map(function ($meeting) {
                        return [
                            'type' => 'meeting',
                            'title' => 'Upcoming meeting',
                            'message' => ($meeting->project->project_name ?? 'Project') . ' on ' . optional($meeting->meeting_date)->format('d M Y, h:i A'),
                        ];
                    })
            )
            ->merge(
                Invoice::with('project')
                    ->where('client_id', $client->id)
                    ->where('payment_status', 'Pending')
                    ->orderBy('due_date')
                    ->take(3)
                    ->get()
                    ->map(function ($invoice) {
                        return [
                            'type' => 'billing',
                            'title' => 'Payment alert',
                            'message' => ($invoice->project->project_name ?? 'Project') . ' invoice due ' . optional($invoice->due_date)->format('d M Y'),
                        ];
                    })
            )
            ->take(6);

        $summary = [
            'activeProjects' => $projects->whereIn('status', ['Planning', 'In Progress', 'Ongoing'])->count(),
            'completedProjects' => $projects->where('status', 'Completed')->count(),
            'paidInvoices' => $paidAmount,
            'pendingInvoices' => $pendingAmount,
            'signedAgreements' => Agreement::where('client_id', $client->id)->where('is_signed', true)->count(),
        ];

        return view('client.dashboard', compact(
            'client',
            'projects',
            'invoices',
            'agreements',
            'updates',
            'meetings',
            'notifications',
            'summary',
            'primaryProject',
            'milestones',
            'projectHealth',
            'paymentSummary',
            'payments',
            'progressPhotos',
            'changeRequests',
            'handovers',
            'daysRemaining',
            'totalDays',
            'daysCompleted',
            'elapsedRatio',
            'paymentTrendAmounts',
            'paymentTrendLabels'
        ));
    }
}