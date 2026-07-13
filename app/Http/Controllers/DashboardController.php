<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Project;
use App\Models\Client;
use App\Models\Invoice;
use App\Models\SiteUpdate;
use App\Models\Issue;
use App\Models\Progress;
use App\Models\MaterialUsage;
use App\Models\User;
use App\Models\Meeting;
use Illuminate\Support\Facades\Schema;

class DashboardController extends Controller
{
    public function redirect()
    {
        return redirect()->route($this->dashboardRouteName(auth()->user()));
    }

    public function admin()
    {
        return $this->renderDashboard('pages.dashboards.admin', 'Admin Dashboard');
    }

    public function projectManager()
    {
        $user  = auth()->user();
        $dashboardTitle = 'Project Manager Dashboard';

        // Greeting
        $hour = now()->hour;
        $greeting = $hour < 12 ? 'Good Morning' : ($hour < 18 ? 'Good Afternoon' : 'Good Evening');
        $today    = now()->format('l, F j, Y');

        // ── Project counts ──────────────────────────────────────────────
        $allProjects       = Project::visibleTo($user)->with('client')->get();
        $projectIds        = $allProjects->pluck('id');
        $totalProjects     = $allProjects->count();
        $ongoingProjects   = $allProjects->whereIn('status', ['Ongoing', 'In Progress'])->count();
        $completedProjects = $allProjects->where('status', 'Completed')->count();
        $pendingProjects   = $allProjects->whereIn('status', ['Pending', 'Planning'])->count();

        // Delayed = ongoing/pending but end_date passed
        $delayedProjects = $allProjects->filter(fn($p) =>
            in_array($p->status, ['Ongoing', 'In Progress', 'Pending', 'Planning'])
            && $p->end_date && $p->end_date->isPast()
        )->count();

        // Completion rate
        $completionRate = $totalProjects > 0 ? round(($completedProjects / $totalProjects) * 100) : 0;

        // Avg progress across active projects
        $avgProgress = $allProjects->whereIn('status', ['Ongoing', 'In Progress'])->avg('progress') ?? 0;
        $avgProgress = round($avgProgress);

        // ── Project Health ──────────────────────────────────────────────
        $onTrack  = $allProjects->filter(fn($p) =>
            in_array($p->status, ['Ongoing', 'In Progress'])
            && (!$p->end_date || $p->end_date->isFuture())
            && $p->progress >= 30
        )->count();
        $atRisk   = $allProjects->filter(fn($p) =>
            in_array($p->status, ['Ongoing', 'In Progress'])
            && $p->end_date && $p->end_date->diffInDays(now()) <= 14
            && $p->end_date->isFuture()
        )->count();
        $delayed  = $delayedProjects;

        // ── Meetings ────────────────────────────────────────────────────
        $upcomingMeetings = Meeting::with('project')
            ->whereIn('project_id', $projectIds)
            ->where('status', 'Scheduled')
            ->orderBy('meeting_date', 'asc')
            ->take(5)
            ->get();
        $meetingsCount = Meeting::whereIn('project_id', $projectIds)->where('status', 'Scheduled')->count();

        // ── Agreements ──────────────────────────────────────────────────
        $recentAgreements   = \App\Models\Agreement::with(['project', 'client'])
            ->whereIn('project_id', $projectIds)
            ->latest()->take(5)->get();
        $pendingAgreements  = \App\Models\Agreement::whereIn('project_id', $projectIds)
            ->where('is_signed', false)
            ->where(function ($q) {
                $q->whereNull('status')->orWhere('status', 'Pending');
            })->count();

        // ── Change Requests ─────────────────────────────────────────────
        $recentChangeRequests  = \App\Models\ChangeRequest::with(['project', 'client'])
            ->whereIn('project_id', $projectIds)
            ->latest()->take(5)->get();
        $pendingChangeRequests = \App\Models\ChangeRequest::whereIn('project_id', $projectIds)->whereIn('status', [
            \App\Models\ChangeRequest::STATUS_PENDING,
            \App\Models\ChangeRequest::STATUS_UNDER_REVIEW,
        ])->count();

        // ── Open Issues ─────────────────────────────────────────────────
        $openIssues = Issue::whereIn('project_id', $projectIds)->whereNotIn('status', ['Resolved', 'Closed'])->count();

        // ── Recent Project Activity ─────────────────────────────────────
        $recentActivity = collect()
            ->merge(
                SiteUpdate::with('project')->whereIn('project_id', $projectIds)->latest()->take(4)->get()
                    ->map(fn($u) => [
                        'color'   => '#3b82f6',
                        'icon'    => 'fa-pencil-square-o',
                        'label'   => 'Work Update',
                        'project' => $u->project->project_name ?? 'Project',
                        'message' => \Illuminate\Support\Str::limit($u->work_done, 65),
                        'time'    => $u->update_date ?? $u->created_at,
                    ])
            )
            ->merge(
                Issue::with('project')->whereIn('project_id', $projectIds)->latest()->take(3)->get()
                    ->map(fn($i) => [
                        'color'   => '#ef4444',
                        'icon'    => 'fa-exclamation-triangle',
                        'label'   => 'Issue Reported',
                        'project' => $i->project->project_name ?? 'Project',
                        'message' => $i->issue_title . ' — ' . $i->status,
                        'time'    => $i->issue_date ?? $i->created_at,
                    ])
            )
            ->merge(
                \App\Models\ChangeRequest::with('project')->whereIn('project_id', $projectIds)->latest()->take(3)->get()
                    ->map(fn($c) => [
                        'color'   => '#f59e0b',
                        'icon'    => 'fa-exchange',
                        'label'   => 'Change Request',
                        'project' => $c->project->project_name ?? 'Project',
                        'message' => $c->title . ' — ' . $c->status,
                        'time'    => $c->created_at,
                    ])
            )
            ->sortByDesc('time')->take(8)->values();



        // Pending Approvals (change requests needing PM action)
        $pendingApprovals = $pendingChangeRequests;

        // Employee Assignment metrics
        $activeAssignments = \App\Models\ProjectEmployee::active()->whereIn('project_id', $projectIds)->get();
        $activeAssignmentsCount = $activeAssignments->count();
        
        $assignedEmployeeIds = $activeAssignments->pluck('employee_id')->unique();
        $totalAssignedEmployees = $assignedEmployeeIds->count();
        
        $unassignedEmployees = User::where('role', User::ROLE_EMPLOYEE)
            ->whereNotIn('id', $assignedEmployeeIds)
            ->count();

        $employeeAllocations = User::where('role', User::ROLE_EMPLOYEE)
            ->withCount(['projectAssignments as active_assignments_count' => function ($q) use ($projectIds) {
                $q->active()->whereIn('project_id', $projectIds);
            }])
            ->orderBy('active_assignments_count', 'desc')
            ->take(5)
            ->get();

        return view('pages.dashboards.project_manager', compact(
            'dashboardTitle', 'user', 'greeting', 'today',
            'totalProjects', 'ongoingProjects', 'completedProjects',
            'pendingProjects', 'delayedProjects', 'completionRate', 'avgProgress',
            'onTrack', 'atRisk', 'delayed',
            'meetingsCount', 'upcomingMeetings',
            'pendingAgreements', 'recentAgreements',
            'pendingChangeRequests', 'recentChangeRequests',
            'pendingApprovals', 'openIssues',
            'recentActivity',
            'totalAssignedEmployees', 'activeAssignmentsCount', 'unassignedEmployees', 'employeeAllocations'
        ));
    }

    public function siteManager()
    {
        $user = auth()->user();
        $dashboardTitle = 'Site Manager Dashboard';

        // 1. Dynamic local time-based welcome greeting
        $hour = now()->hour;
        if ($hour < 12) {
            $greeting = 'Good Morning';
        } elseif ($hour < 18) {
            $greeting = 'Good Afternoon';
        } else {
            $greeting = 'Good Evening';
        }

        $today = now()->format('l, F j, Y');

        // 2. Active Projects & Overall Progress
        $activeProjects = Project::visibleTo($user)
            ->where('status', '!=', 'Completed')
            ->where('status', '!=', 'Cancelled')
            ->get();
        $projectIds = $activeProjects->pluck('id');
        $activeProjectsCount = $activeProjects->count();
        $overallCompletion = $activeProjectsCount > 0 ? round($activeProjects->avg('progress')) : 0;

        // 3. Virtual Task Engine Tracker
        $virtualTasks = [
            ['name' => 'Site Preparation & Excavation', 'threshold' => 15],
            ['name' => 'Foundation & Plinth Construction', 'threshold' => 30],
            ['name' => 'Superstructure Brickwork', 'threshold' => 50],
            ['name' => 'Roofing & Concrete Slabs', 'threshold' => 65],
            ['name' => 'Plumbing & Electrical Fitting', 'threshold' => 80],
            ['name' => 'Plastering, Tiling & Flooring', 'threshold' => 90],
            ['name' => 'Final Painting & Finishing', 'threshold' => 100],
        ];

        $completedTasksCount = 0;
        $inProgressTasksCount = 0;
        $pendingTasksCount = 0;

        $projectTasksStatus = [];

        foreach ($activeProjects as $project) {
            $prevThreshold = 0;
            $projectTasks = [];
            foreach ($virtualTasks as $task) {
                if ($project->progress >= $task['threshold']) {
                    $completedTasksCount++;
                    $status = 'Completed';
                } elseif ($project->progress > $prevThreshold) {
                    $inProgressTasksCount++;
                    $status = 'In Progress';
                } else {
                    $pendingTasksCount++;
                    $status = 'Pending';
                }
                $projectTasks[] = [
                    'name' => $task['name'],
                    'status' => $status,
                ];
                $prevThreshold = $task['threshold'];
            }
            $projectTasksStatus[$project->id] = $projectTasks;
        }

        $totalTasksCount = $completedTasksCount + $inProgressTasksCount + $pendingTasksCount;
        $taskCompletionPercentage = $totalTasksCount > 0 ? round(($completedTasksCount / $totalTasksCount) * 100) : 0;

        // 4. Daily Work Updates Trend (Last 30 Days)
        $thirtyDaysAgo = now()->subDays(29)->startOfDay();
        $dailyUpdates = SiteUpdate::whereIn('project_id', $projectIds)
            ->where(function($query) use ($thirtyDaysAgo) {
                $query->where('update_date', '>=', $thirtyDaysAgo)
                      ->orWhere('created_at', '>=', $thirtyDaysAgo);
            })
            ->get();

        $updateLabels = [];
        $updatesTrend = [];

        for ($i = 29; $i >= 0; $i--) {
            $date = now()->subDays($i);
            $dateKey = $date->format('Y-m-d');
            $updateLabels[] = $date->format('d M');

            $count = 0;
            foreach ($dailyUpdates as $update) {
                $updateDate = $update->update_date ?? $update->created_at;
                if ($updateDate->format('Y-m-d') === $dateKey) {
                    $count++;
                }
            }
            $updatesTrend[] = $count;
        }

        // 5. Issues Management Analytics (Last 6 Months)
        $sixMonthsAgo = now()->subMonths(5)->startOfMonth();
        $monthlyIssues = Issue::whereIn('project_id', $projectIds)
            ->where(function($query) use ($sixMonthsAgo) {
                $query->where('issue_date', '>=', $sixMonthsAgo)
                      ->orWhere('created_at', '>=', $sixMonthsAgo);
            })
            ->get();

        $issueLabels = [];
        $reportedIssuesTrend = [];
        $resolvedIssuesTrend = [];

        for ($i = 5; $i >= 0; $i--) {
            $date = now()->subMonths($i);
            $monthKey = $date->format('Y-m');
            $issueLabels[] = $date->format('M Y');

            $reportedCount = 0;
            $resolvedCount = 0;

            foreach ($monthlyIssues as $issue) {
                $issueDate = $issue->issue_date ?? $issue->created_at;
                if ($issueDate->format('Y-m') === $monthKey) {
                    $reportedCount++;
                    if ($issue->status === 'Closed' || $issue->status === 'Resolved') {
                        $resolvedCount++;
                    }
                }
            }

            $reportedIssuesTrend[] = $reportedCount;
            $resolvedIssuesTrend[] = $resolvedCount;
        }

        // Unresolved / Open Issues count
        $unresolvedIssuesCount = Issue::whereIn('project_id', $projectIds)->where('status', '!=', 'Closed')->count();
        $openIssuesCount = Issue::whereIn('project_id', $projectIds)->where('status', 'Open')->count();

        // 6. Recent Site Activity Timeline
        $recentActivity = collect()
            ->merge(
                SiteUpdate::with('project')->whereIn('project_id', $projectIds)->latest()->take(5)->get()->map(function ($update) {
                    return [
                        'type' => 'update',
                        'icon' => 'bi bi-tools',
                        'color' => '#3b82f6',
                        'label' => 'Daily Update',
                        'project' => $update->project->project_name ?? 'Project',
                        'message' => \Illuminate\Support\Str::limit($update->work_done, 75),
                        'time' => $update->update_date ?? $update->created_at,
                    ];
                })
            )
            ->merge(
                Issue::with('project')->whereIn('project_id', $projectIds)->latest()->take(5)->get()->map(function ($issue) {
                    return [
                        'type' => 'issue',
                        'icon' => 'bi bi-exclamation-triangle',
                        'color' => '#ef4444',
                        'label' => 'Issue Report',
                        'project' => $issue->project->project_name ?? 'Project',
                        'message' => $issue->issue_title . ' (' . $issue->status . ')',
                        'time' => $issue->issue_date ?? $issue->created_at,
                    ];
                })
            )
            ->sortByDesc('time')
            ->take(6)
            ->values();

        if (Schema::hasTable('progress_updates')) {
            $recentActivity = $recentActivity
                ->merge(
                    Progress::with('project')->whereIn('project_id', $projectIds)->latest()->take(5)->get()->map(function ($progress) {
                        return [
                            'type' => 'progress',
                            'icon' => 'bi bi-graph-up',
                            'color' => '#10b981',
                            'label' => 'Work Progress',
                            'project' => $progress->project->project_name ?? 'Project',
                            'message' => $progress->progress . '% complete' . ($progress->remarks ? ' - ' . \Illuminate\Support\Str::limit($progress->remarks, 50) : ''),
                            'time' => $progress->progress_date ?? $progress->created_at,
                        ];
                    })
                )
                ->sortByDesc('time')
                ->take(6)
                ->values();
        }

        // 7. Material Usage Summary
        $materialsByProject = MaterialUsage::with('project')
            ->whereIn('project_id', $projectIds)
            ->selectRaw('project_id, COUNT(*) as count')
            ->groupBy('project_id')
            ->get();

        $materialProjectLabels = [];
        $materialCounts = [];
        foreach ($materialsByProject as $m) {
            $materialProjectLabels[] = $m->project->project_name ?? 'Project #' . $m->project_id;
            $materialCounts[] = $m->count;
        }

        $recentMaterialUsages = MaterialUsage::with(['project', 'engineer'])
            ->whereIn('project_id', $projectIds)
            ->latest('usage_date')
            ->latest()
            ->take(5)
            ->get();

        // 8. General KPI card: Daily updates submitted today
        $dailyUpdatesTodayCount = SiteUpdate::whereIn('project_id', $projectIds)->where('update_date', '>=', now()->toDateString())->count();

        return view('pages.dashboards.site_manager', compact(
            'dashboardTitle',
            'user',
            'greeting',
            'today',
            'activeProjects',
            'activeProjectsCount',
            'overallCompletion',
            'completedTasksCount',
            'inProgressTasksCount',
            'pendingTasksCount',
            'totalTasksCount',
            'taskCompletionPercentage',
            'updateLabels',
            'updatesTrend',
            'issueLabels',
            'reportedIssuesTrend',
            'resolvedIssuesTrend',
            'unresolvedIssuesCount',
            'openIssuesCount',
            'recentActivity',
            'materialProjectLabels',
            'materialCounts',
            'recentMaterialUsages',
            'dailyUpdatesTodayCount'
        ));
    }

    public function accountant()
    {
        return $this->renderDashboard('pages.dashboards.accountant', 'Accountant Dashboard');
    }

    public function employee()
    {
        $user = auth()->user();
        $dashboardTitle = 'Employee Dashboard';

        // 1. Dynamic local time-based welcome greeting
        $hour = now()->hour;
        if ($hour < 12) {
            $greeting = 'Good Morning';
        } elseif ($hour < 18) {
            $greeting = 'Good Afternoon';
        } else {
            $greeting = 'Good Evening';
        }

        $today = now()->format('l, F j, Y');

        // 2. Active Projects assigned (using active assignments via project_employee)
        $assignments = \App\Models\ProjectEmployee::with(['project'])
            ->where('employee_id', $user->id)
            ->active()
            ->get();

        $assignedProjects = $assignments->map(function ($a) {
            $p = $a->project;
            if ($p) {
                // Attach assignment details
                $p->assignment_role = $a->assignment_role;
                $p->assigned_date = $a->assigned_date;
            }
            return $p;
        })->filter()->values();

        $assignedProjectsCount = $assignedProjects->count();

        // 3. Task status summary (based on project progress thresholds)
        $virtualTasks = [
            ['threshold' => 15], ['threshold' => 30], ['threshold' => 50],
            ['threshold' => 65], ['threshold' => 80], ['threshold' => 90], ['threshold' => 100],
        ];

        $completedTasksCount = 0;
        $pendingTasksCount   = 0;
        $inProgressTasksCount = 0;
        $overdueTasksCount   = 0;

        foreach ($assignedProjects as $project) {
            $prevThreshold = 0;
            $projectIsOverdue = $project->end_date && $project->end_date->isBefore(now()->startOfDay());
            foreach ($virtualTasks as $task) {
                if ($project->progress >= $task['threshold']) {
                    $completedTasksCount++;
                } elseif ($project->progress > $prevThreshold) {
                    $inProgressTasksCount++;
                } else {
                    $projectIsOverdue ? $overdueTasksCount++ : $pendingTasksCount++;
                }
                $prevThreshold = $task['threshold'];
            }
        }

        $totalTasksCount = $completedTasksCount + $inProgressTasksCount + $pendingTasksCount + $overdueTasksCount;
        $taskCompletionPercentage = $totalTasksCount > 0 ? round(($completedTasksCount / $totalTasksCount) * 100) : 0;

        // 4. Issues & Meetings
        $projectIssues   = Issue::whereIn('project_id', $assignedProjects->pluck('id'))->get();
        $openIssuesCount = $projectIssues->where('status', '!=', 'Closed')->where('status', '!=', 'Resolved')->count();

        $upcomingMeetings = Meeting::with(['project'])
            ->whereIn('project_id', $assignedProjects->pluck('id'))
            ->where('status', 'Scheduled')
            ->orderBy('meeting_date', 'asc')
            ->take(5)
            ->get();
        $meetingsScheduledCount = Meeting::whereIn('project_id', $assignedProjects->pluck('id'))
            ->where('status', 'Scheduled')
            ->count();

        // 5. Work Updates Trend (Last 30 Days)
        $thirtyDaysAgo = now()->subDays(29)->startOfDay();
        $dailyUpdates  = SiteUpdate::whereIn('project_id', $assignedProjects->pluck('id'))
            ->where(function ($q) use ($thirtyDaysAgo) {
                $q->where('update_date', '>=', $thirtyDaysAgo)
                  ->orWhere('created_at', '>=', $thirtyDaysAgo);
            })->get();

        $activityLabels = [];
        $activityCounts = [];
        for ($i = 29; $i >= 0; $i--) {
            $date    = now()->subDays($i);
            $dateKey = $date->format('Y-m-d');
            $activityLabels[] = $date->format('d M');
            $count = 0;
            foreach ($dailyUpdates as $upd) {
                $ud = $upd->update_date ?? $upd->created_at;
                if ($ud->format('Y-m-d') === $dateKey) $count++;
            }
            $activityCounts[] = $count;
        }

        // 6. My Updates Count
        $myUpdatesCount = SiteUpdate::where('engineer_id', $user->id)->count();

        // 7. Quick Notifications (include dynamic assignment alert)
        $notifications = collect();
        foreach ($assignedProjects as $p) {
            if ($p->end_date && $p->end_date->isAfter(now()) && $p->end_date->diffInDays(now()) <= 30) {
                $notifications->push([
                    'title'   => 'Deadline Alert',
                    'message' => '"' . $p->project_name . '" is due on ' . $p->end_date->format('d M Y') . ' (' . $p->end_date->diffInDays(now()) . ' days left).',
                    'time'    => now(),
                    'icon'    => 'fa fa-clock-o',
                    'color'   => '#ef4444',
                ]);
            }
        }
        foreach ($assignments as $a) {
            if ($a->assigned_date && $a->assigned_date->diffInDays(now()) <= 14) {
                $notifications->push([
                    'title'   => 'New Project Assigned',
                    'message' => 'You have been assigned to "' . ($a->project->project_name ?? 'Project') . '" as ' . $a->assignment_role . '.',
                    'time'    => $a->created_at,
                    'icon'    => 'fa fa-folder-open',
                    'color'   => '#3b82f6',
                ]);
            }
        }
        foreach ($upcomingMeetings as $m) {
            $notifications->push([
                'title'   => 'Meeting Reminder',
                'message' => '"' . $m->topic . '" scheduled for ' . ($m->meeting_date ? $m->meeting_date->format('d M, h:i A') : 'TBD'),
                'time'    => $m->created_at,
                'icon'    => 'fa fa-calendar',
                'color'   => '#10b981',
                'meeting' => $m,
            ]);
        }
        $notifications = $notifications->sortByDesc('time')->take(6)->values();

        // 8. Recent Activity Timeline
        $recentActivity = collect()
            ->merge(
                SiteUpdate::with('project')
                    ->whereIn('project_id', $assignedProjects->pluck('id'))
                    ->latest()->take(6)->get()
                    ->map(fn($u) => [
                        'color'   => '#3b82f6',
                        'project' => $u->project->project_name ?? 'Project',
                        'message' => 'Work update: ' . \Illuminate\Support\Str::limit($u->work_done, 70),
                        'label'   => 'Work Update',
                        'time'    => $u->update_date ?? $u->created_at,
                    ])
            )
            ->merge(
                Issue::with('project')
                    ->whereIn('project_id', $assignedProjects->pluck('id'))
                    ->latest()->take(4)->get()
                    ->map(fn($i) => [
                        'color'   => '#ef4444',
                        'project' => $i->project->project_name ?? 'Project',
                        'message' => $i->issue_title . ' — ' . $i->status,
                        'label'   => 'Issue Reported',
                        'time'    => $i->issue_date ?? $i->created_at,
                    ])
            )
            ->sortByDesc('time')->take(8)->values();

        // 9. Recent Project Updates Feed
        $recentProjectUpdates = SiteUpdate::with('project')
            ->whereIn('project_id', $assignedProjects->pluck('id'))
            ->latest('update_date')->take(8)->get();

        // KPI Enhancements Metrics
        $pendingAssignmentsCount = $assignments->filter(fn($a) => optional($a->project)->status === 'Planning' || optional($a->project)->status === 'Pending')->count();
        $activeProjectsCount     = $assignedProjects->whereIn('status', ['Ongoing', 'In Progress'])->count();
        $submittedUpdatesCount   = $myUpdatesCount;

        return view('pages.dashboards.employee', compact(
            'dashboardTitle', 'user', 'greeting', 'today',
            'assignedProjects', 'assignedProjectsCount',
            'completedTasksCount', 'inProgressTasksCount',
            'pendingTasksCount', 'totalTasksCount', 'taskCompletionPercentage',
            'openIssuesCount',
            'upcomingMeetings', 'meetingsScheduledCount',
            'activityLabels', 'activityCounts',
            'myUpdatesCount',
            'notifications',
            'recentActivity',
            'recentProjectUpdates',
            'pendingAssignmentsCount',
            'activeProjectsCount',
            'submittedUpdatesCount'
        ));
    }

    private function renderDashboard(string $view, string $dashboardTitle)
    {
        $user = auth()->user();

        $totalProjects = Project::count();
        $ongoingProjects = Project::where('status', '!=', 'Completed')->count();
        $totalClients = Client::count();
        $totalInvoices = Invoice::count();
        $pendingPayments = Invoice::where('payment_status', 'Pending')->sum('amount');
        $revenue = Invoice::where('payment_status', 'Paid')->sum('amount');
        $totalIssues = Issue::count();
        $dailyUpdatesCount = SiteUpdate::count();

        $completedProjects = Project::where('status', 'Completed')->count();
        $ongoingProjectsCount = Project::whereIn('status', ['Ongoing', 'In Progress'])->count();
        $pendingProjects = Project::whereIn('status', ['Pending', 'Planning'])->count();
        $cancelledProjects = Project::where('status', 'Cancelled')->count();

        // Dynamic local time-based welcome greeting
        $hour = now()->hour;
        if ($hour < 12) {
            $greeting = 'Good Morning';
        } elseif ($hour < 18) {
            $greeting = 'Good Afternoon';
        } else {
            $greeting = 'Good Evening';
        }

        // Dynamic trend indicators comparing current month to last month
        $projectsThisMonth = Project::where('created_at', '>=', now()->startOfMonth())->count();
        $projectsLastMonth = Project::whereBetween('created_at', [now()->subMonth()->startOfMonth(), now()->subMonth()->endOfMonth()])->count();
        if ($projectsLastMonth > 0) {
            $projectsChange = (($projectsThisMonth - $projectsLastMonth) / $projectsLastMonth) * 100;
            $projectsTrendText = ($projectsChange >= 0 ? '↑ ' : '↓ ') . abs(round($projectsChange)) . '% this month';
            $projectsTrendClass = $projectsChange >= 0 ? 'text-success' : 'text-danger';
        } else {
            $projectsTrendText = '↑ ' . $projectsThisMonth . ' new this month';
            $projectsTrendClass = 'text-success';
        }

        $clientsThisMonth = Client::where('created_at', '>=', now()->startOfMonth())->count();
        $clientsLastMonth = Client::whereBetween('created_at', [now()->subMonth()->startOfMonth(), now()->subMonth()->endOfMonth()])->count();
        if ($clientsLastMonth > 0) {
            $clientsChange = (($clientsThisMonth - $clientsLastMonth) / $clientsLastMonth) * 100;
            $clientsTrendText = ($clientsChange >= 0 ? '↑ ' : '↓ ') . abs(round($clientsChange)) . '% this month';
            $clientsTrendClass = $clientsChange >= 0 ? 'text-success' : 'text-danger';
        } else {
            $clientsTrendText = '↑ ' . $clientsThisMonth . ' new this month';
            $clientsTrendClass = 'text-success';
        }

        $revenueThisMonth = Invoice::where('payment_status', 'Paid')
            ->where('invoice_date', '>=', now()->startOfMonth())
            ->sum('amount');
        $revenueLastMonth = Invoice::where('payment_status', 'Paid')
            ->whereBetween('invoice_date', [now()->subMonth()->startOfMonth(), now()->subMonth()->endOfMonth()])
            ->sum('amount');
        if ($revenueLastMonth > 0) {
            $revenueChange = (($revenueThisMonth - $revenueLastMonth) / $revenueLastMonth) * 100;
            $revenueTrendText = ($revenueChange >= 0 ? '↑ ' : '↓ ') . abs(round($revenueChange)) . '% from last month';
            $revenueTrendClass = $revenueChange >= 0 ? 'text-success' : 'text-danger';
        } else {
            $revenueTrendText = '↑ Rs ' . number_format($revenueThisMonth) . ' this month';
            $revenueTrendClass = 'text-success';
        }

        $pendingThisMonth = Invoice::where('payment_status', 'Pending')
            ->where('invoice_date', '>=', now()->startOfMonth())
            ->sum('amount');
        $pendingLastMonth = Invoice::where('payment_status', 'Pending')
            ->whereBetween('invoice_date', [now()->subMonth()->startOfMonth(), now()->subMonth()->endOfMonth()])
            ->sum('amount');
        if ($pendingLastMonth > 0) {
            $pendingChange = (($pendingThisMonth - $pendingLastMonth) / $pendingLastMonth) * 100;
            $pendingTrendText = ($pendingChange >= 0 ? '↑ ' : '↓ ') . abs(round($pendingChange)) . '% from last month';
            $pendingTrendClass = $pendingChange >= 0 ? 'text-danger' : 'text-success';
        } else {
            $pendingTrendText = 'Rs ' . number_format($pendingThisMonth) . ' added this month';
            $pendingTrendClass = 'text-warning';
        }

        $isSqlite = \Illuminate\Support\Facades\DB::getDriverName() === 'sqlite';
        $invoiceSelectRaw = $isSqlite
            ? "strftime('%Y', invoice_date) as year, CAST(strftime('%m', invoice_date) as integer) as month, SUM(amount) as total"
            : "YEAR(invoice_date) as year, MONTH(invoice_date) as month, SUM(amount) as total";

        // Calculate monthly revenue trends for the last 12 months in a single query
        $startDate = now()->subMonths(11)->startOfMonth();
        $monthlyData = Invoice::where('payment_status', 'Paid')
            ->where('invoice_date', '>=', $startDate)
            ->selectRaw($invoiceSelectRaw)
            ->groupBy('year', 'month')
            ->get()
            ->keyBy(function ($item) {
                return $item->year . '-' . (int)$item->month;
            });

        $revenueTrend = [];
        $revenueLabels = [];
        $baseDate = now()->startOfMonth();
        for ($i = 11; $i >= 0; $i--) {
            $date = $baseDate->copy()->subMonths($i);
            $key = $date->year . '-' . $date->month;
            $total = isset($monthlyData[$key]) ? (float) $monthlyData[$key]->total : 0.0;
            $revenueTrend[] = $total;
            $revenueLabels[] = $date->format('M Y');
        }

        // Calculate dynamic project status categories for clients distribution
        $clientStatuses = [
            'Completed' => Client::whereHas('projects', function ($q) { $q->where('status', 'Completed'); })->count(),
            'Ongoing' => Client::whereHas('projects', function ($q) { $q->whereIn('status', ['Ongoing', 'In Progress']); })->count(),
            'Pending' => Client::whereHas('projects', function ($q) { $q->whereIn('status', ['Pending', 'Planning']); })->count(),
            'Cancelled' => Client::whereHas('projects', function ($q) { $q->where('status', 'Cancelled'); })->count(),
        ];

        // Total paid invoices count for dynamic metrics
        $paidInvoicesCount = Invoice::where('payment_status', 'Paid')->count();

        // Calculate dynamic payment statuses for invoices
        $invoicePaid = Invoice::where('payment_status', 'Paid')->count();
        $invoiceOverdue = Invoice::where('payment_status', '!=', 'Paid')
            ->whereNotNull('due_date')
            ->where('due_date', '<', now()->toDateString())
            ->count();
        $invoicePending = Invoice::where('payment_status', '!=', 'Paid')
            ->where(function ($query) {
                $query->whereNull('due_date')
                      ->orWhere('due_date', '>=', now()->toDateString());
            })
            ->count();

        $projectSelectRaw = $isSqlite
            ? "strftime('%Y', created_at) as year, CAST(strftime('%m', created_at) as integer) as month, COUNT(*) as total"
            : "YEAR(created_at) as year, MONTH(created_at) as month, COUNT(*) as total";

        // Calculate dynamic monthly project growth over the last 12 months in a single query
        $monthlyProjects = Project::where('created_at', '>=', $startDate)
            ->selectRaw($projectSelectRaw)
            ->groupBy('year', 'month')
            ->get()
            ->keyBy(function ($item) {
                return $item->year . '-' . (int)$item->month;
            });

        $projectTrend = [];
        $projectLabels = [];
        for ($i = 11; $i >= 0; $i--) {
            $date = $baseDate->copy()->subMonths($i);
            $key = $date->year . '-' . $date->month;
            $total = isset($monthlyProjects[$key]) ? (int) $monthlyProjects[$key]->total : 0;
            $projectTrend[] = $total;
            $projectLabels[] = $date->format('M Y');
        }

        $recentActivity = collect()
            ->merge(
                SiteUpdate::with('project')->latest()->take(5)->get()->map(function ($update) {
                    return [
                        'icon' => 'bi bi-tools',
                        'label' => 'Daily Update',
                        'project' => $update->project->project_name ?? 'Project',
                        'message' => \Illuminate\Support\Str::limit($update->work_done, 50),
                        'time' => $update->created_at,
                    ];
                })
            )
            ->merge(
                Issue::with('project')->latest()->take(5)->get()->map(function ($issue) {
                    return [
                        'icon' => 'bi bi-exclamation-triangle',
                        'label' => 'Issue Report',
                        'project' => $issue->project->project_name ?? 'Project',
                        'message' => $issue->issue_title . ' (' . $issue->status . ')',
                        'time' => $issue->created_at,
                    ];
                })
            )
            ->sortByDesc('time')
            ->take(6)
            ->values();

        if (Schema::hasTable('progress_updates')) {
            $recentActivity = $recentActivity
                ->merge(
                    Progress::with('project')->latest()->take(5)->get()->map(function ($progress) {
                        return [
                            'icon' => 'bi bi-graph-up',
                            'label' => 'Work Progress',
                            'project' => $progress->project->project_name ?? 'Project',
                            'message' => $progress->progress . '% complete' . ($progress->remarks ? ' - ' . \Illuminate\Support\Str::limit($progress->remarks, 35) : ''),
                            'time' => $progress->created_at,
                        ];
                    })
                )
                ->sortByDesc('time')
                ->take(6)
                ->values();
        }

        return view($view, compact(
            'dashboardTitle',
            'user',
            'totalProjects',
            'ongoingProjects',
            'totalClients',
            'totalInvoices',
            'pendingPayments',
            'revenue',
            'totalIssues',
            'dailyUpdatesCount',
            'recentActivity',
            'completedProjects',
            'ongoingProjectsCount',
            'pendingProjects',
            'cancelledProjects',
            'revenueTrend',
            'revenueLabels',
            'clientStatuses',
            'invoicePaid',
            'invoiceOverdue',
            'invoicePending',
            'projectTrend',
            'projectLabels',
            'greeting',
            'projectsTrendText',
            'projectsTrendClass',
            'clientsTrendText',
            'clientsTrendClass',
            'revenueTrendText',
            'revenueTrendClass',
            'pendingTrendText',
            'pendingTrendClass',
            'paidInvoicesCount',
            'projectsThisMonth',
            'clientsThisMonth',
            'revenueThisMonth',
            'pendingThisMonth'
        ));
    }

    private function dashboardRouteName(User $user): string
    {
        return match ($user->role) {
            User::ROLE_ADMIN => 'dashboards.admin',
            User::ROLE_PROJECT_MANAGER => 'dashboards.project_manager',
            User::ROLE_SITE_MANAGER => 'dashboards.site_manager',
            User::ROLE_ACCOUNTANT => 'dashboards.accountant',
            User::ROLE_EMPLOYEE => 'dashboards.employee',
            User::ROLE_CLIENT => 'client.portal',
            default => 'login',
        };
    }
}
