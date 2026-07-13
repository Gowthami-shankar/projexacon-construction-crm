@extends('layout.app')

@section('title', 'Employee Dashboard - ProjexaCon')

@section('content')
<style>
    :root {
        --primary: #3b82f6;
        --primary-light: #eff6ff;
        --success: #10b981;
        --success-light: #ecfdf5;
        --warning: #f59e0b;
        --warning-light: #fffbeb;
        --danger: #ef4444;
        --danger-light: #fef2f2;
        --purple: #8b5cf6;
        --purple-light: #f5f3ff;
        --slate-900: #0f172a;
        --slate-800: #1e293b;
        --slate-700: #334155;
        --slate-500: #64748b;
        --border-color: #e2e8f0;
        --bg-gray: #f8fafc;
    }

    @keyframes pulse-slow {
        0%, 100% { transform: scale(1); opacity: 0.15; }
        50% { transform: scale(1.05); opacity: 0.3; }
    }

    @keyframes timeline-fade-in {
        from { opacity: 0; transform: translateY(12px); }
        to   { opacity: 1; transform: translateY(0); }
    }

    @keyframes progress-fill-in {
        from { width: 0; }
    }

    /* ── Card base ── */
    .portal-card {
        background: #ffffff;
        border: 1px solid var(--border-color);
        border-radius: 16px;
        box-shadow: 0 4px 20px rgba(0,0,0,.03);
        margin-bottom: 25px;
        display: flex;
        flex-direction: column;
        overflow: hidden;
        position: relative;
        transition: transform .22s cubic-bezier(.4,0,.2,1), box-shadow .22s cubic-bezier(.4,0,.2,1);
    }
    .portal-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 10px 30px rgba(0,0,0,.07);
    }
    .portal-card .card-header {
        border-bottom: 1px solid var(--border-color);
        padding: 16px 22px;
        font-weight: 700;
        font-size: 14px;
        color: var(--slate-900);
        background: transparent;
        display: flex;
        align-items: center;
        justify-content: space-between;
    }
    .portal-card .card-body {
        padding: 22px;
        flex: 1;
    }

    /* ── Equal height rows ── */
    .equal-height-row { display: flex; flex-wrap: wrap; }
    @media (max-width: 991px) { .equal-height-row { display: block; } }
    .equal-height-row > [class*="col-"] { display: flex; flex-direction: column; }
    .equal-height-row .portal-card { flex: 1; }

    /* ── Hero ── */
    .hero-card {
        background: linear-gradient(135deg, #1e293b 0%, #0f172a 100%);
        color: #fff;
        border-radius: 20px;
        padding: 30px;
        box-shadow: 0 12px 30px rgba(15,23,42,.15);
        margin-bottom: 28px;
        border: 1px solid rgba(255,255,255,.08);
        position: relative;
        overflow: hidden;
    }
    .hero-glow-1 {
        position: absolute; right: -80px; top: -80px;
        width: 240px; height: 240px; border-radius: 50%;
        background: radial-gradient(circle, rgba(59,130,246,.15) 0%, rgba(59,130,246,0) 70%);
        pointer-events: none; animation: pulse-slow 8s infinite ease-in-out;
    }
    .hero-glow-2 {
        position: absolute; left: 25%; bottom: -90px;
        width: 200px; height: 200px; border-radius: 50%;
        background: radial-gradient(circle, rgba(16,185,129,.12) 0%, rgba(16,185,129,0) 70%);
        pointer-events: none; animation: pulse-slow 12s infinite ease-in-out 2s;
    }
    .hero-pill {
        background: rgba(59,130,246,.15);
        color: #60a5fa;
        border-radius: 30px; padding: 5px 14px;
        font-size: 11px; font-weight: 700;
        text-transform: uppercase; letter-spacing: 1px;
        border: 1px solid rgba(59,130,246,.25);
        display: inline-flex; align-items: center; gap: 6px;
    }



    /* ── Progress bar ── */
    .prog-label { display: flex; justify-content: space-between; font-size: 11.5px; font-weight: 700; color: var(--slate-700); margin-bottom: 5px; }
    .prog-track { background: #e2e8f0; border-radius: 8px; height: 7px; overflow: hidden; box-shadow: none; margin-bottom: 0; }
    .prog-fill  { height: 100%; border-radius: 8px; animation: progress-fill-in 1s cubic-bezier(.4,0,.2,1) both; }

    /* ── Timeline ── */
    .timeline-wrap { position: relative; padding-left: 24px; margin-left: 8px; }
    .timeline-wrap::before {
        content: ""; position: absolute; left: 6px; top: 4px; bottom: 4px;
        width: 2px; background: var(--border-color);
    }
    .tl-node { position: relative; margin-bottom: 18px; animation: timeline-fade-in .4s ease-out both; }
    .tl-node:last-child { margin-bottom: 0; }
    .tl-dot {
        position: absolute; left: -24px; top: 3px;
        width: 13px; height: 13px; border-radius: 50%;
        background: #fff; border: 3px solid var(--primary); z-index: 2;
    }
    .tl-title { font-size: 12px; font-weight: 700; color: var(--slate-800); }
    .tl-text  { font-size: 11.5px; color: var(--slate-700); margin: 2px 0 0; line-height: 1.45; }
    .tl-meta  { font-size: 10px; color: var(--slate-500); font-weight: 600; }

    /* ── Notification items ── */
    .notif-item {
        border-left: 3px solid var(--primary);
        background: var(--bg-gray); border-radius: 8px;
        padding: 10px 14px; margin-bottom: 10px;
        transition: transform .2s ease;
    }
    .notif-item:hover { transform: translateX(4px); }

    /* ── Sticky table ── */
    .sticky-table th {
        position: sticky; top: 0; background: var(--bg-gray) !important;
        z-index: 5; box-shadow: 0 1px 0 var(--border-color);
    }

    /* ── Empty state ── */
    .empty-state { display: flex; flex-direction: column; align-items: center; justify-content: center; text-align: center; padding: 36px 16px; }
    .empty-state i { font-size: 26px; color: #cbd5e1; margin-bottom: 10px; display: block; }
    .empty-state p { font-size: 12.5px; color: var(--slate-500); margin: 0; }
</style>

{{-- ─────────────── HERO ─────────────── --}}
<div class="row" style="margin-top: 15px;">
    <div class="col-xs-12">
        <div class="hero-card">
            <div class="hero-glow-1"></div>
            <div class="hero-glow-2"></div>

            <div class="row">
                {{-- Left: greeting + actions --}}
                <div class="col-md-7" style="padding-right: 30px;">
                    <div style="display:flex; align-items:center; gap:10px; margin-bottom:14px; flex-wrap:wrap;">
                        <span class="hero-pill"><i class="fa fa-hard-hat"></i> Employee Portal</span>
                        <span style="color:#94a3b8; font-size:12px; font-weight:500;">
                            <i class="fa fa-calendar"></i> {{ $today }}
                        </span>
                    </div>

                    <h2 style="margin:0 0 10px; font-weight:800; font-size:26px; letter-spacing:-.5px; color:#fff; display:flex; align-items:center; gap:10px;">
                        @if($greeting === 'Good Morning')
                            <i class="fa fa-sun-o" style="color:#f59e0b;"></i>
                        @elseif($greeting === 'Good Afternoon')
                            <i class="fa fa-cloud" style="color:#60a5fa;"></i>
                        @else
                            <i class="fa fa-moon-o" style="color:#a78bfa;"></i>
                        @endif
                        {{ $greeting }}, {{ $user->name }}
                    </h2>

                    <p style="margin:0 0 24px; color:#cbd5e1; font-size:13.5px; line-height:1.6; max-width:540px;">
                        View your assigned projects, submit daily work updates, report issues, and keep track of upcoming meetings — all in one place.
                    </p>

                    <div style="display:flex; gap:10px; flex-wrap:wrap;">
                        <a href="{{ route('projects.index') }}" class="btn btn-primary"
                           style="background:var(--primary); border:none; border-radius:10px; font-weight:700; padding:10px 20px; font-size:13px; box-shadow:0 4px 14px rgba(59,130,246,.3);">
                            <i class="fa fa-folder-open" style="margin-right:6px;"></i> View Projects
                        </a>
                        <a href="{{ route('site_updates.daily') }}" class="btn btn-success"
                           style="background:var(--success); border:none; border-radius:10px; font-weight:700; padding:10px 20px; font-size:13px; box-shadow:0 4px 14px rgba(16,185,129,.25);">
                            <i class="fa fa-pencil-square-o" style="margin-right:6px;"></i> Submit Update
                        </a>
                        <a href="{{ route('meetings.index') }}" class="btn btn-default"
                           style="background:rgba(255,255,255,.08); border:1px solid rgba(255,255,255,.15); color:#fff; border-radius:10px; font-weight:700; padding:10px 20px; font-size:13px;">
                            <i class="fa fa-calendar" style="margin-right:6px;"></i> View Meetings
                        </a>
                    </div>
                </div>

                {{-- Right: quick stats strip --}}
                <div class="col-md-5" style="border-left:1px solid rgba(255,255,255,.1); padding-left:28px; margin-top:20px;">
                    <h5 style="text-transform:uppercase; color:#94a3b8; font-weight:700; font-size:10.5px; letter-spacing:1.5px; margin:0 0 14px;">Quick Overview</h5>
                    <div style="display:flex; flex-direction:column; gap:9px;">

                        @php $heroRows = [
                            ['icon'=>'fa-building',           'color'=>'59,130,246',  'label'=>'Assigned Projects',  'val'=>$assignedProjectsCount . ' Projects'],
                            ['icon'=>'fa-check-square-o',     'color'=>'16,185,129',  'label'=>'Tasks Completed',    'val'=>$completedTasksCount . ' / ' . $totalTasksCount],
                            ['icon'=>'fa-clock-o',            'color'=>'245,158,11',  'label'=>'Pending Tasks',      'val'=>$pendingTasksCount . ' Pending'],
                            ['icon'=>'fa-exclamation-circle', 'color'=>'239,68,68',   'label'=>'Open Issues',        'val'=>$openIssuesCount . ' Open'],
                            ['icon'=>'fa-calendar-check-o',   'color'=>'139,92,246',  'label'=>'Upcoming Meetings',  'val'=>$meetingsScheduledCount . ' Scheduled'],
                        ]; @endphp

                        @foreach($heroRows as $row)
                        <div style="background:rgba({{ $row['color'] }},.07); border:1px solid rgba({{ $row['color'] }},.14); border-radius:10px; padding:9px 14px; display:flex; justify-content:space-between; align-items:center; transition:all .2s;"
                             onmouseover="this.style.background='rgba({{ $row['color'] }},.13)'"
                             onmouseout="this.style.background='rgba({{ $row['color'] }},.07)'">
                            <span style="font-size:12px; color:#e2e8f0; font-weight:600;">
                                <i class="fa {{ $row['icon'] }}" style="color:rgba({{ $row['color'] }},1); margin-right:7px;"></i>{{ $row['label'] }}
                            </span>
                            <span style="font-size:12.5px; font-weight:800; color:#fff;">{{ $row['val'] }}</span>
                        </div>
                        @endforeach

                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- ─────────────── KPI CARDS ─────────────── --}}
<div class="row" style="margin-top:2px;">

    <div class="col-md-2 col-sm-4 col-xs-6">
        <div class="kpi-card">
            <div class="kpi-card-content">
                <span class="kpi-card-title">My Assigned Projects</span>
                <h3 class="kpi-card-value">{{ $assignedProjectsCount }}</h3>
                <span class="kpi-card-status">Allocated</span>
            </div>
            <div class="kpi-card-icon-box kpi-icon-blue">
                <i class="fa fa-building"></i>
            </div>
        </div>
    </div>

    <div class="col-md-2 col-sm-4 col-xs-6">
        <div class="kpi-card">
            <div class="kpi-card-content">
                <span class="kpi-card-title">Active Projects</span>
                <h3 class="kpi-card-value" style="color: #22c55e !important;">{{ $activeProjectsCount }}</h3>
                <span class="kpi-card-status">In Progress</span>
            </div>
            <div class="kpi-card-icon-box kpi-icon-green">
                <i class="fa fa-check-square-o"></i>
            </div>
        </div>
    </div>

    <div class="col-md-2 col-sm-4 col-xs-6">
        <div class="kpi-card">
            <div class="kpi-card-content">
                <span class="kpi-card-title">Pending Assignments</span>
                <h3 class="kpi-card-value" style="color: #f97316 !important;">{{ $pendingAssignmentsCount }}</h3>
                <span class="kpi-card-status">Planning / Pending</span>
            </div>
            <div class="kpi-card-icon-box kpi-icon-orange">
                <i class="fa fa-clock-o"></i>
            </div>
        </div>
    </div>

    <div class="col-md-2 col-sm-4 col-xs-6">
        <div class="kpi-card">
            <div class="kpi-card-content">
                <span class="kpi-card-title">Submitted Updates</span>
                <h3 class="kpi-card-value" style="color: #3b82f6 !important;">{{ $submittedUpdatesCount }}</h3>
                <span class="kpi-card-status">Updates Logged</span>
            </div>
            <div class="kpi-card-icon-box kpi-icon-blue">
                <i class="fa fa-send-o"></i>
            </div>
        </div>
    </div>

    <div class="col-md-2 col-sm-4 col-xs-6">
        <div class="kpi-card">
            <div class="kpi-card-content">
                <span class="kpi-card-title">Open Issues</span>
                <h3 class="kpi-card-value" style="color: #ef4444 !important;">{{ $openIssuesCount }}</h3>
                <span class="kpi-card-status">Unresolved</span>
            </div>
            <div class="kpi-card-icon-box kpi-icon-red">
                <i class="fa fa-exclamation-triangle"></i>
            </div>
        </div>
    </div>

    <div class="col-md-2 col-sm-4 col-xs-6">
        <div class="kpi-card">
            <div class="kpi-card-content">
                <span class="kpi-card-title">Meetings</span>
                <h3 class="kpi-card-value" style="color: #a855f7 !important;">{{ $meetingsScheduledCount }}</h3>
                <span class="kpi-card-status">Scheduled</span>
            </div>
            <div class="kpi-card-icon-box kpi-icon-purple">
                <i class="fa fa-calendar"></i>
            </div>
        </div>
    </div>

</div>

{{-- ─────────────── ROW 2: Chart + Assigned Projects ─────────────── --}}
<div class="row equal-height-row" style="margin-top:5px;">

    {{-- Work Updates Trend Chart --}}
    <div class="col-md-7">
        <div class="portal-card">
            <div class="card-header">
                <span><i class="fa fa-bar-chart text-primary" style="margin-right:8px;"></i> Work Updates — Last 30 Days</span>
                <span class="text-muted small" style="font-weight:500;">Daily entries submitted</span>
            </div>
            <div class="card-body">
                <div style="position:relative; height:210px; width:100%;">
                    <canvas id="updatesChart"></canvas>
                </div>
            </div>
        </div>
    </div>

    {{-- Assigned Projects --}}
    <div class="col-md-5">
        <div class="portal-card">
            <div class="card-header">
                <span><i class="fa fa-building text-primary" style="margin-right:8px;"></i> Assigned Projects</span>
                <span class="badge" style="background:var(--primary);">{{ $assignedProjectsCount }} Active</span>
            </div>
            <div class="card-body" style="max-height:350px; overflow-y:auto; padding:16px 22px;">
                @forelse($assignedProjects as $project)
                    <div style="border-bottom:1px solid #f1f5f9; padding-bottom:12px; margin-bottom:12px;">
                        <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:4px;">
                            <strong style="font-size:13.5px; color:var(--slate-800);">{{ $project->project_name }}</strong>
                            <span class="label {{ $project->status === 'Completed' ? 'label-success' : ($project->status === 'Ongoing' || $project->status === 'In Progress' ? 'label-primary' : 'label-warning') }}" style="border-radius:4px; font-weight:700; font-size:10px; padding:2px 7px;">
                                {{ $project->status }}
                            </span>
                        </div>
                        <div style="display:flex; justify-content:space-between; align-items:center; font-size:11px; margin-bottom:6px; flex-wrap:wrap; gap:4px;">
                            <span style="color:#0369a1; font-weight:700;">
                                <i class="fa fa-briefcase"></i> {{ $project->assignment_role ?? 'Employee' }}
                            </span>
                            <span class="text-muted">
                                <i class="fa fa-calendar"></i> Assigned: {{ $project->assigned_date ? $project->assigned_date->format('d-M-Y') : 'N/A' }}
                            </span>
                        </div>
                        <div class="prog-label">
                            <span class="text-muted" style="font-size:11px;">
                                <i class="fa fa-map-marker"></i> {{ $project->milestone ?: 'Setup Phase' }}
                            </span>
                            <span style="color:var(--primary); font-weight:800;">{{ $project->progress }}%</span>
                        </div>
                        <div class="prog-track">
                            <div class="prog-fill" style="width:{{ $project->progress }}%; background:var(--primary);"></div>
                        </div>
                    </div>
                @empty
                    <div class="empty-state">
                        <i class="fa fa-building-o"></i>
                        <p>No active projects assigned to you.</p>
                    </div>
                @endforelse
            </div>
        </div>
    </div>

</div>

{{-- ─────────────── ROW 3: Meetings + Activity + Notifications ─────────────── --}}
<div class="row equal-height-row" style="margin-top:5px;">

    {{-- Upcoming Meetings --}}
    <div class="col-md-4">
        <div class="portal-card">
            <div class="card-header">
                <span><i class="fa fa-calendar-check-o text-primary" style="margin-right:8px;"></i> Upcoming Meetings</span>
                <span class="label label-success" style="border-radius:4px; font-weight:700;">{{ $meetingsScheduledCount }} Scheduled</span>
            </div>
            <div class="card-body" style="max-height:295px; overflow-y:auto; padding:14px 22px;">
                @forelse($upcomingMeetings as $meeting)
                    <div style="border-bottom:1px solid #f1f5f9; padding-bottom:12px; margin-bottom:12px;">
                        <div style="display:flex; justify-content:space-between; align-items:flex-start; gap:8px;">
                            <div>
                                <strong style="font-size:12.5px; color:var(--slate-800); display:block;">{{ $meeting->topic }}</strong>
                                <span style="font-size:11px; color:var(--slate-500);">
                                    <i class="fa fa-building-o"></i> {{ $meeting->project->project_name ?? 'N/A' }}
                                    &bull; <i class="fa fa-clock-o"></i>
                                    {{ $meeting->meeting_date ? $meeting->meeting_date->format('d M, h:i A') : 'TBD' }}
                                </span>
                            </div>
                            <a href="{{ route('meetings.index') }}" class="btn btn-xs btn-default"
                               style="border-radius:4px; font-weight:700; padding:3px 8px; flex-shrink:0;">Details</a>
                        </div>
                    </div>
                @empty
                    <div class="empty-state">
                        <i class="fa fa-calendar-times-o"></i>
                        <p>No upcoming meetings scheduled.</p>
                    </div>
                @endforelse
            </div>
        </div>
    </div>

    {{-- Recent Activities Timeline --}}
    <div class="col-md-4">
        <div class="portal-card">
            <div class="card-header">
                <span><i class="fa fa-history text-primary" style="margin-right:8px;"></i> Recent Activities</span>
                <span class="text-muted small" style="font-weight:500;">Latest events</span>
            </div>
            <div class="card-body" style="max-height:295px; overflow-y:auto;">
                @if($recentActivity->count() > 0)
                    <div class="timeline-wrap">
                        @foreach($recentActivity as $act)
                            <div class="tl-node">
                                <div class="tl-dot" style="border-color:{{ $act['color'] }};"></div>
                                <div style="display:flex; justify-content:space-between; margin-bottom:2px;">
                                    <span class="tl-title">{{ $act['project'] }}</span>
                                    <span class="tl-meta"><i class="fa fa-clock-o"></i> {{ $act['time'] ? $act['time']->diffForHumans() : '' }}</span>
                                </div>
                                <p class="tl-text">{{ $act['message'] }}</p>
                                <span class="tl-meta" style="color:{{ $act['color'] }};">
                                    <i class="fa fa-tag"></i> {{ $act['label'] }}
                                </span>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="empty-state">
                        <i class="fa fa-history"></i>
                        <p>No recent activity logged yet.</p>
                    </div>
                @endif
            </div>
        </div>
    </div>

    {{-- Quick Alerts & Notifications --}}
    <div class="col-md-4">
        <div class="portal-card">
            <div class="card-header">
                <span><i class="fa fa-bell text-warning" style="margin-right:8px;"></i> Alerts & Notifications</span>
                <span class="badge" style="background:var(--danger);">{{ $notifications->count() }}</span>
            </div>
            <div class="card-body" style="max-height:295px; overflow-y:auto; padding:14px 20px;">
                @forelse($notifications as $notif)
                    <div class="notif-item" style="border-left-color:{{ $notif['color'] }};">
                        <div style="display:flex; justify-content:space-between; margin-bottom:3px;">
                            <strong style="font-size:11.5px; color:var(--slate-900);">
                                <i class="{{ $notif['icon'] }}" style="color:{{ $notif['color'] }}; margin-right:4px;"></i>
                                {{ $notif['title'] }}
                            </strong>
                            <span style="font-size:9px; color:var(--slate-500);">{{ $notif['time'] ? $notif['time']->diffForHumans() : '' }}</span>
                        </div>
                        <p style="margin:0; font-size:11px; color:var(--slate-700); line-height:1.45;">{{ $notif['message'] }}</p>
                    </div>
                @empty
                    <div class="empty-state">
                        <i class="fa fa-bell-slash-o"></i>
                        <p>No active alerts at the moment.</p>
                    </div>
                @endforelse
            </div>
        </div>
    </div>

</div>

{{-- ─────────────── ROW 4: Recent Project Updates Feed ─────────────── --}}
<div class="row" style="margin-top:5px;">
    <div class="col-xs-12">
        <div class="portal-card">
            <div class="card-header">
                <span><i class="fa fa-feed text-primary" style="margin-right:8px;"></i> Recent Project Updates</span>
                <a href="{{ route('site_updates.daily') }}" class="btn btn-xs btn-primary"
                   style="border-radius:6px; font-weight:700; padding:4px 12px;">
                    <i class="fa fa-plus" style="margin-right:4px;"></i> Add Update
                </a>
            </div>
            <div class="card-body" style="padding:0;">
                <div class="table-responsive" style="max-height:310px; overflow-y:auto;">
                    <table class="table table-hover" style="font-size:12.5px; margin-bottom:0;">
                        <thead>
                            <tr style="color:var(--slate-500);" class="sticky-table">
                                <th style="padding:12px 22px; font-weight:700; font-size:11px; text-transform:uppercase; letter-spacing:.4px;">Date</th>
                                <th style="padding:12px 14px; font-weight:700; font-size:11px; text-transform:uppercase; letter-spacing:.4px;">Project</th>
                                <th style="padding:12px 14px; font-weight:700; font-size:11px; text-transform:uppercase; letter-spacing:.4px;">Reported By</th>
                                <th style="padding:12px 14px; font-weight:700; font-size:11px; text-transform:uppercase; letter-spacing:.4px;">Work Done</th>
                                <th style="padding:12px 22px; font-weight:700; font-size:11px; text-transform:uppercase; letter-spacing:.4px; text-align:right;">Progress</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($recentProjectUpdates as $update)
                                <tr>
                                    <td style="padding:11px 22px; color:var(--slate-500); white-space:nowrap;">
                                        {{ $update->update_date ? $update->update_date->format('d M Y') : '-' }}
                                    </td>
                                    <td style="padding:11px 14px;">
                                        <strong style="color:var(--slate-800);">{{ $update->project->project_name ?? '-' }}</strong>
                                    </td>
                                    <td style="padding:11px 14px;">
                                        <span class="label label-default" style="background:#475569; border-radius:4px; font-weight:700; padding:2px 7px;">
                                            <i class="fa fa-user"></i> {{ $update->engineer ?: 'Site Engineer' }}
                                        </span>
                                    </td>
                                    <td style="padding:11px 14px; color:var(--slate-700); max-width:340px;">
                                        {{ \Illuminate\Support\Str::limit($update->work_done, 80) }}
                                    </td>
                                    <td style="padding:11px 22px; text-align:right; font-weight:800; color:var(--primary);">
                                        {{ $update->project->progress ?? 0 }}%
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" style="padding:35px; text-align:center; color:var(--slate-500);">
                                        <i class="fa fa-inbox" style="font-size:22px; display:block; margin-bottom:8px; color:#cbd5e1;"></i>
                                        No project updates have been logged yet.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {

    // Work Updates Trend — Bar Chart (30 days)
    var ctx = document.getElementById('updatesChart').getContext('2d');

    var barGrad = ctx.createLinearGradient(0, 0, 0, 180);
    barGrad.addColorStop(0, 'rgba(59,130,246,0.75)');
    barGrad.addColorStop(1, 'rgba(59,130,246,0.15)');

    new Chart(ctx, {
        type: 'bar',
        data: {
            labels: @json($activityLabels),
            datasets: [{
                label: 'Updates Submitted',
                data: @json($activityCounts),
                backgroundColor: barGrad,
                borderColor: 'rgba(59,130,246,0.9)',
                borderWidth: 1.5,
                borderRadius: 5,
                borderSkipped: false,
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            animation: { duration: 900, easing: 'easeOutQuart' },
            plugins: {
                legend: { display: false },
                tooltip: {
                    backgroundColor: '#0f172a',
                    titleColor: '#fff',
                    bodyColor: '#94a3b8',
                    cornerRadius: 8,
                    padding: 10,
                    callbacks: {
                        label: function(c) { return ' Updates: ' + c.raw; }
                    }
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: { precision: 0, color: '#64748b', font: { size: 10.5 } },
                    grid: { color: '#f1f5f9' }
                },
                x: {
                    ticks: {
                        color: '#64748b',
                        font: { size: 9.5 },
                        maxTicksLimit: 10,
                        maxRotation: 0
                    },
                    grid: { display: false }
                }
            }
        }
    });

});
</script>
@endpush
@endsection
