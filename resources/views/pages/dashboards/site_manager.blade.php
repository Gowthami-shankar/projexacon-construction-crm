@extends('layout.app')

@section('title', 'Site Manager Dashboard - ProjexaCon')

@section('content')
<style>
    :root {
        --primary: #3b82f6;
        --success: #10b981;
        --warning: #f59e0b;
        --danger: #ef4444;
        --dark-slate: #1e293b;
        --neutral-gray: #f8fafc;
        --border-color: #e2e8f0;
    }

    @keyframes pulse-slow {
        0%, 100% { transform: scale(1); opacity: 0.2; }
        50% { transform: scale(1.05); opacity: 0.35; }
    }

    /* Core Portal Layout */
    .portal-card {
        background: #ffffff;
        border: 1px solid var(--border-color);
        border-radius: 16px;
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.04);
        margin-bottom: 25px;
        transition: transform 0.22s cubic-bezier(0.4, 0, 0.2, 1), box-shadow 0.22s cubic-bezier(0.4, 0, 0.2, 1);
        display: flex;
        flex-direction: column;
        overflow: hidden;
    }

    .portal-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
    }

    .portal-card .card-header {
        border-bottom: 1px solid var(--border-color);
        padding: 18px 24px;
        font-weight: 700;
        font-size: 15px;
        color: #0f172a;
        background: transparent;
        display: flex;
        align-items: center;
        justify-content: space-between;
    }

    .portal-card .card-body {
        padding: 24px;
        flex: 1;
    }

    /* Equal Card Height Utility */
    .equal-height-row {
        display: flex;
        flex-wrap: wrap;
    }
    
    @media (max-width: 991px) {
        .equal-height-row {
            display: block;
        }
    }

    .equal-height-row > [class*="col-"] {
        display: flex;
        flex-direction: column;
    }

    .equal-height-row .portal-card {
        flex: 1;
    }

    /* Hero Banner styles */
    .hero-card {
        background: linear-gradient(135deg, #1e293b 0%, #0f172a 100%);
        color: #ffffff;
        border-radius: 20px;
        padding: 30px;
        box-shadow: 0 12px 30px rgba(15, 23, 42, 0.15);
        margin-bottom: 30px;
        border: 1px solid rgba(255, 255, 255, 0.08);
        position: relative;
        overflow: hidden;
    }

    .hero-bg-glow-1 {
        position: absolute;
        right: -80px;
        top: -80px;
        width: 250px;
        height: 250px;
        border-radius: 50%;
        background: radial-gradient(circle, rgba(59, 130, 246, 0.18) 0%, rgba(59, 130, 246, 0) 70%);
        pointer-events: none;
        animation: pulse-slow 8s infinite ease-in-out;
    }

    .hero-bg-glow-2 {
        position: absolute;
        left: 20%;
        bottom: -90px;
        width: 200px;
        height: 200px;
        border-radius: 50%;
        background: radial-gradient(circle, rgba(16, 185, 129, 0.12) 0%, rgba(16, 185, 129, 0) 70%);
        pointer-events: none;
        animation: pulse-slow 12s infinite ease-in-out 2s;
    }

    .hero-pill-badge {
        background: rgba(59, 130, 246, 0.15);
        color: #60a5fa;
        border-radius: 30px;
        padding: 5px 14px;
        font-size: 11px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 1px;
        border: 1px solid rgba(59, 130, 246, 0.25);
        display: inline-flex;
        align-items: center;
        gap: 6px;
    }



    /* Progress bar styling */
    .custom-progress-container {
        margin-bottom: 15px;
    }
    
    .custom-progress-label {
        display: flex;
        justify-content: space-between;
        font-size: 12px;
        font-weight: 700;
        color: #334155;
        margin-bottom: 6px;
    }

    .custom-progress-bar {
        background-color: #e2e8f0;
        border-radius: 8px;
        height: 8px;
        overflow: hidden;
        margin-bottom: 0;
        box-shadow: none;
    }

    .custom-progress-fill {
        height: 100%;
        border-radius: 8px;
        transition: width 0.6s ease;
    }

    /* Timeline styling */
    .activity-timeline {
        position: relative;
        padding-left: 30px;
        margin-left: 10px;
    }

    .activity-timeline::before {
        content: "";
        position: absolute;
        left: 8px;
        top: 5px;
        bottom: 5px;
        width: 2px;
        background-color: var(--border-color);
    }

    .timeline-node {
        position: relative;
        margin-bottom: 25px;
    }

    .timeline-node:last-child {
        margin-bottom: 0;
    }

    .timeline-marker {
        position: absolute;
        left: -30px;
        top: 2px;
        width: 18px;
        height: 18px;
        border-radius: 50%;
        background-color: #ffffff;
        border: 3px solid var(--primary);
        display: flex;
        align-items: center;
        justify-content: center;
        z-index: 2;
    }

    .timeline-icon-inner {
        font-size: 8px;
        color: #ffffff;
    }

    .timeline-content-card {
        background: var(--neutral-gray);
        border: 1px solid var(--border-color);
        border-radius: 12px;
        padding: 15px 20px;
        transition: background-color 0.2s ease;
    }

    .timeline-content-card:hover {
        background-color: #f1f5f9;
    }

    .timeline-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 6px;
        margin-bottom: 6px;
    }

    .timeline-project {
        font-size: 12px;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .timeline-time {
        font-size: 11px;
        font-weight: 500;
        color: #64748b;
    }

    .timeline-desc {
        font-size: 13px;
        color: #334155;
        line-height: 1.5;
        margin: 0;
    }

    /* Materials Log List */
    .material-item {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 12px 0;
        border-bottom: 1px solid #f1f5f9;
    }

    .material-item:last-child {
        border-bottom: none;
        padding-bottom: 0;
    }

    .material-meta {
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .material-icon-box {
        width: 36px;
        height: 36px;
        border-radius: 8px;
        background: rgba(16, 185, 129, 0.08);
        color: var(--success);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 14px;
    }
</style>

@if(session('success'))
    <div class="alert alert-success" style="border-radius: 12px; box-shadow: 0 4px 10px rgba(16, 185, 129, 0.1); border: none; padding: 15px 20px;">
        <i class="fa fa-check-circle" style="margin-right: 8px;"></i> {{ session('success') }}
    </div>
@endif

<!-- Hero Section -->
<div class="row" style="margin-top: 15px;">
    <div class="col-xs-12">
        <div class="hero-card">
            <div class="hero-bg-glow-1"></div>
            <div class="hero-bg-glow-2"></div>
            
            <div class="row">
                <div class="col-md-7">
                    <div style="display: flex; align-items: center; gap: 10px; margin-bottom: 15px; flex-wrap: wrap;">
                        <span class="hero-pill-badge">
                            <i class="fa fa-shield"></i> Site Manager Portal
                        </span>
                        <span style="color: #94a3b8; font-size: 12px; font-weight: 500;">
                            <i class="fa fa-calendar"></i> {{ $today }}
                        </span>
                    </div>
                    <h2 style="margin: 0 0 10px 0; font-weight: 800; font-size: 28px; letter-spacing: -0.5px; color:#ffffff; display: flex; align-items: center; gap: 10px;">
                        @if($greeting == 'Good Morning')
                            <i class="fa fa-sun-o" style="color: #f59e0b;"></i>
                        @elseif($greeting == 'Good Afternoon')
                            <i class="fa fa-cloud" style="color: #60a5fa;"></i>
                        @else
                            <i class="fa fa-moon-o" style="color: #818cf8;"></i>
                        @endif
                        {{ $greeting }}, {{ $user->name }}
                    </h2>
                    <p style="margin: 0 0 25px 0; color: #94a3b8; font-size: 14px; line-height: 1.6; max-width: 580px;">
                        Welcome back to ProjexaCon. Your operational dashboards, material consumptions, issue lists, and daily logs are fully compiled in real-time. Focus today is on maintaining execution velocity.
                    </p>
                    <div style="display: flex; gap: 12px; flex-wrap: wrap;">
                        <a href="{{ route('site_updates.daily') }}" class="btn btn-primary" style="background: #3b82f6; border: none; border-radius: 10px; font-weight: 700; padding: 10px 20px; font-size: 13px; box-shadow: 0 4px 14px rgba(59, 130, 246, 0.3);"><i class="fa fa-plus-circle" style="margin-right: 6px;"></i> Add Work Update</a>
                        <a href="{{ route('site_updates.issues') }}" class="btn btn-danger" style="background: #ef4444; border: none; border-radius: 10px; font-weight: 700; padding: 10px 20px; font-size: 13px; box-shadow: 0 4px 14px rgba(239, 68, 68, 0.25);"><i class="fa fa-exclamation-triangle" style="margin-right: 6px;"></i> Report Issue</a>
                        <a href="{{ route('projects.index') }}" class="btn btn-default" style="background: rgba(255, 255, 255, 0.08); border: 1px solid rgba(255, 255, 255, 0.15); color: #ffffff; border-radius: 10px; font-weight: 700; padding: 10px 20px; font-size: 13px; transition: background 0.2s;"><i class="fa fa-folder-open" style="margin-right: 6px;"></i> View Projects</a>
                    </div>
                </div>
                <div class="col-md-5" style="border-left: 1px solid rgba(255, 255, 255, 0.1); padding-left: 30px; margin-top: 20px; margin-bottom: 5px;">
                    <h5 style="text-transform: uppercase; color: #94a3b8; font-weight: 700; font-size: 11px; letter-spacing: 1.5px; margin: 0 0 15px 0;">Execution KPI Pills</h5>
                    <div style="display: flex; flex-direction: column; gap: 10px;">
                        <!-- Active Projects -->
                        <div style="background: rgba(59, 130, 246, 0.06); border: 1px solid rgba(59, 130, 246, 0.12); border-radius: 12px; padding: 10px 15px; display: flex; justify-content: space-between; align-items: center;">
                            <span style="font-size: 12px; color: #e2e8f0; font-weight: 600;"><i class="fa fa-folder" style="color: #3b82f6; margin-right: 8px;"></i> Active Projects</span>
                            <span style="font-size: 13px; font-weight: 800; color: #ffffff;">{{ $activeProjectsCount }} Active</span>
                        </div>
                        <!-- Ongoing Tasks -->
                        <div style="background: rgba(245, 158, 11, 0.06); border: 1px solid rgba(245, 158, 11, 0.12); border-radius: 12px; padding: 10px 15px; display: flex; justify-content: space-between; align-items: center;">
                            <span style="font-size: 12px; color: #e2e8f0; font-weight: 600;"><i class="fa fa-tasks" style="color: #f59e0b; margin-right: 8px;"></i> Ongoing Tasks</span>
                            <span style="font-size: 13px; font-weight: 800; color: #ffffff;">{{ $inProgressTasksCount }} Tasks</span>
                        </div>
                        <!-- Unresolved Issues -->
                        <div style="background: rgba(239, 68, 68, 0.06); border: 1px solid rgba(239, 68, 68, 0.12); border-radius: 12px; padding: 10px 15px; display: flex; justify-content: space-between; align-items: center;">
                            <span style="font-size: 12px; color: #e2e8f0; font-weight: 600;"><i class="fa fa-exclamation-circle" style="color: #ef4444; margin-right: 8px;"></i> Unresolved Issues</span>
                            <span style="font-size: 13px; font-weight: 800; color: #ffffff;">{{ $unresolvedIssuesCount }} Issues</span>
                        </div>
                        <!-- Overall Completion -->
                        <div style="background: rgba(16, 185, 129, 0.06); border: 1px solid rgba(16, 185, 129, 0.12); border-radius: 12px; padding: 10px 15px; display: flex; justify-content: space-between; align-items: center;">
                            <span style="font-size: 12px; color: #e2e8f0; font-weight: 600;"><i class="fa fa-percent" style="color: #10b981; margin-right: 8px;"></i> Completion Rate</span>
                            <span style="font-size: 13px; font-weight: 800; color: #ffffff;">{{ $overallCompletion }}% Avg</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Compact KPI Cards -->
<div class="row" style="margin-top: 10px;">
    <!-- Active Projects -->
    <div class="col-md-2 col-sm-4 col-xs-6">
        <div class="kpi-card">
            <div class="kpi-card-content">
                <span class="kpi-card-title">Active Projs</span>
                <h3 class="kpi-card-value">{{ $activeProjectsCount }}</h3>
                <span class="kpi-card-status">Execution</span>
            </div>
            <div class="kpi-card-icon-box kpi-icon-blue">
                <i class="fa fa-folder-open"></i>
            </div>
        </div>
    </div>

    <div class="col-md-2 col-sm-4 col-xs-6">
        <div class="kpi-card">
            <div class="kpi-card-content">
                <span class="kpi-card-title">Done Tasks</span>
                <h3 class="kpi-card-value" style="color: #22c55e !important;">{{ $completedTasksCount }}</h3>
                <span class="kpi-card-status">Completed</span>
            </div>
            <div class="kpi-card-icon-box kpi-icon-green">
                <i class="fa fa-check-square"></i>
            </div>
        </div>
    </div>

    <div class="col-md-2 col-sm-4 col-xs-6">
        <div class="kpi-card">
            <div class="kpi-card-content">
                <span class="kpi-card-title">Pending Tasks</span>
                <h3 class="kpi-card-value" style="color: #f97316 !important;">{{ $pendingTasksCount }}</h3>
                <span class="kpi-card-status">In Queue</span>
            </div>
            <div class="kpi-card-icon-box kpi-icon-orange">
                <i class="fa fa-hourglass-half"></i>
            </div>
        </div>
    </div>

    <div class="col-md-2 col-sm-4 col-xs-6">
        <div class="kpi-card">
            <div class="kpi-card-content">
                <span class="kpi-card-title">Open Issues</span>
                <h3 class="kpi-card-value" style="color: #ef4444 !important;">{{ $openIssuesCount }}</h3>
                <span class="kpi-card-status">{{ $openIssuesCount > 0 ? 'Needs Attention' : 'All Clear' }}</span>
            </div>
            <div class="kpi-card-icon-box kpi-icon-red">
                <i class="fa fa-exclamation-triangle"></i>
            </div>
        </div>
    </div>

    <div class="col-md-2 col-sm-4 col-xs-6">
        <div class="kpi-card">
            <div class="kpi-card-content">
                <span class="kpi-card-title">Logs Today</span>
                <h3 class="kpi-card-value" style="color: #3b82f6 !important;">{{ $dailyUpdatesTodayCount }}</h3>
                <span class="kpi-card-status">Today's entries</span>
            </div>
            <div class="kpi-card-icon-box kpi-icon-blue">
                <i class="fa fa-pencil-square-o"></i>
            </div>
        </div>
    </div>

    <div class="col-md-2 col-sm-4 col-xs-6">
        <div class="kpi-card">
            <div class="kpi-card-content">
                <span class="kpi-card-title">Avg Progress</span>
                <h3 class="kpi-card-value" style="color: #22c55e !important;">{{ $overallCompletion }}%</h3>
                <span class="kpi-card-status">Overall avg</span>
            </div>
            <div class="kpi-card-icon-box kpi-icon-green">
                <i class="fa fa-line-chart"></i>
            </div>
        </div>
    </div>
</div>

<!-- Project Progress & Work Completion Row -->
<div class="row equal-height-row" style="margin-top: 10px;">
    <!-- Project Progress Overview (Chart + list) -->
    <div class="col-md-6">
        <div class="portal-card">
            <div class="card-header">
                <span><i class="fa fa-pie-chart text-primary" style="margin-right: 8px;"></i> Project Progress Overview</span>
                <span class="badge" style="background: var(--primary);">{{ $activeProjectsCount }} Active Projects</span>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-sm-5" style="margin-bottom: 20px;">
                        <div style="position: relative; height: 160px; width: 100%;">
                            <canvas id="projectProgressDoughnut"></canvas>
                        </div>
                    </div>
                    <div class="col-sm-7" style="max-height: 200px; overflow-y: auto;">
                        <h5 style="margin-top: 0; font-weight: 700; font-size: 12px; color: #475569; text-transform: uppercase; letter-spacing: 0.5px;">Active Projects Status</h5>
                        
                        @forelse($activeProjects as $project)
                            <div class="custom-progress-container">
                                <div class="custom-progress-label">
                                    <span>{{ $project->project_name }}</span>
                                    <span class="text-primary">{{ $project->progress }}%</span>
                                </div>
                                <div class="custom-progress-bar">
                                    <div class="custom-progress-fill" style="width: {{ $project->progress }}%; background-color: {{ $project->progress >= 80 ? 'var(--success)' : ($project->progress >= 40 ? 'var(--primary)' : 'var(--warning)') }}"></div>
                                </div>
                                <div style="display: flex; justify-content: space-between; font-size: 10px; color: #64748b; margin-top: 3px;">
                                    <span>Milestone: {{ $project->milestone ?? 'N/A' }}</span>
                                    <span class="label {{ $project->status == 'Completed' ? 'label-success' : ($project->status == 'In Progress' || $project->status == 'Ongoing' ? 'label-primary' : 'label-warning') }}" style="border-radius: 4px; padding: 2px 5px;">{{ $project->status }}</span>
                                </div>
                            </div>
                        @empty
                            <p class="text-muted small">No active projects currently in execution.</p>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Work Completion Analytics (Cards + Virtual Tasks breakdown) -->
    <div class="col-md-6">
        <div class="portal-card">
            <div class="card-header">
                <span><i class="fa fa-check-square-o text-success" style="margin-right: 8px;"></i> Work Completion Status</span>
                <span class="badge" style="background: var(--success);">{{ $taskCompletionPercentage }}% Done</span>
            </div>
            <div class="card-body" style="padding-top: 15px;">
                <div class="row" style="margin-bottom: 20px;">
                    <div class="col-xs-4">
                        <div style="background: rgba(16, 185, 129, 0.04); border: 1px solid rgba(16, 185, 129, 0.12); border-radius: 12px; padding: 12px 10px; text-align: center;">
                            <h4 style="margin:0; font-weight:800; color:var(--success);">{{ $completedTasksCount }}</h4>
                            <span style="font-size:10px; font-weight:700; color:#64748b; text-transform:uppercase;">Completed</span>
                        </div>
                    </div>
                    <div class="col-xs-4">
                        <div style="background: rgba(59, 130, 246, 0.04); border: 1px solid rgba(59, 130, 246, 0.12); border-radius: 12px; padding: 12px 10px; text-align: center;">
                            <h4 style="margin:0; font-weight:800; color:var(--primary);">{{ $inProgressTasksCount }}</h4>
                            <span style="font-size:10px; font-weight:700; color:#64748b; text-transform:uppercase;">Ongoing</span>
                        </div>
                    </div>
                    <div class="col-xs-4">
                        <div style="background: rgba(245, 158, 11, 0.04); border: 1px solid rgba(245, 158, 11, 0.12); border-radius: 12px; padding: 12px 10px; text-align: center;">
                            <h4 style="margin:0; font-weight:800; color:var(--warning);">{{ $pendingTasksCount }}</h4>
                            <span style="font-size:10px; font-weight:700; color:#64748b; text-transform:uppercase;">Pending</span>
                        </div>
                    </div>
                </div>

                <h5 style="margin-top: 0; font-weight: 700; font-size: 12px; color: #475569; text-transform: uppercase; letter-spacing: 0.5px; margin-bottom: 12px;">Standard Work Phase Progress</h5>
                <div style="max-height: 110px; overflow-y: auto;">
                    <table class="table table-condensed table-hover" style="font-size: 12px; margin-bottom: 0;">
                        <thead>
                            <tr style="color: #64748b;">
                                <th>Work Phase / Task Item</th>
                                <th style="width: 100px; text-align: center;">Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr style="border-bottom: 1px solid #f1f5f9;">
                                <td>Excavation, Site Preparation & Groundwork (0-15%)</td>
                                <td style="text-align: center;"><span class="label {{ $overallCompletion >= 15 ? 'label-success' : 'label-warning' }}">{{ $overallCompletion >= 15 ? 'Completed' : 'Pending' }}</span></td>
                            </tr>
                            <tr style="border-bottom: 1px solid #f1f5f9;">
                                <td>Foundation & Plinth Construction (16-30%)</td>
                                <td style="text-align: center;"><span class="label {{ $overallCompletion >= 30 ? 'label-success' : ($overallCompletion >= 16 ? 'label-primary' : 'label-warning') }}">{{ $overallCompletion >= 30 ? 'Completed' : ($overallCompletion >= 16 ? 'In Progress' : 'Pending') }}</span></td>
                            </tr>
                            <tr style="border-bottom: 1px solid #f1f5f9;">
                                <td>Superstructure Brickwork & Pillars (31-50%)</td>
                                <td style="text-align: center;"><span class="label {{ $overallCompletion >= 50 ? 'label-success' : ($overallCompletion >= 31 ? 'label-primary' : 'label-warning') }}">{{ $overallCompletion >= 50 ? 'Completed' : ($overallCompletion >= 31 ? 'In Progress' : 'Pending') }}</span></td>
                            </tr>
                            <tr style="border-bottom: 1px solid #f1f5f9;">
                                <td>Roofing slabs & Structural Concrete (51-65%)</td>
                                <td style="text-align: center;"><span class="label {{ $overallCompletion >= 65 ? 'label-success' : ($overallCompletion >= 51 ? 'label-primary' : 'label-warning') }}">{{ $overallCompletion >= 65 ? 'Completed' : ($overallCompletion >= 51 ? 'In Progress' : 'Pending') }}</span></td>
                            </tr>
                            <tr style="border-bottom: 1px solid #f1f5f9;">
                                <td>Plumbing & Electrical Conduit Rough-ins (66-80%)</td>
                                <td style="text-align: center;"><span class="label {{ $overallCompletion >= 80 ? 'label-success' : ($overallCompletion >= 66 ? 'label-primary' : 'label-warning') }}">{{ $overallCompletion >= 80 ? 'Completed' : ($overallCompletion >= 66 ? 'In Progress' : 'Pending') }}</span></td>
                            </tr>
                            <tr style="border-bottom: 1px solid #f1f5f9;">
                                <td>Internal Plastering & Floor Tiling (81-90%)</td>
                                <td style="text-align: center;"><span class="label {{ $overallCompletion >= 90 ? 'label-success' : ($overallCompletion >= 81 ? 'label-primary' : 'label-warning') }}">{{ $overallCompletion >= 90 ? 'Completed' : ($overallCompletion >= 81 ? 'In Progress' : 'Pending') }}</span></td>
                            </tr>
                            <tr>
                                <td>Finishing Painting & Final Sign-off (91-100%)</td>
                                <td style="text-align: center;"><span class="label {{ $overallCompletion >= 100 ? 'label-success' : ($overallCompletion >= 91 ? 'label-primary' : 'label-warning') }}">{{ $overallCompletion >= 100 ? 'Completed' : ($overallCompletion >= 91 ? 'In Progress' : 'Pending') }}</span></td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Daily Updates Trend & Tasks Pie Chart Row -->
<div class="row equal-height-row" style="margin-top: 10px;">
    <!-- Daily Work Updates Trend (Last 30 Days) -->
    <div class="col-md-8">
        <div class="portal-card">
            <div class="card-header">
                <span><i class="fa fa-line-chart text-primary" style="margin-right: 8px;"></i> Daily Work Updates Trend</span>
                <span class="text-muted small" style="font-weight: 500;">Last 30 Days Log Activity</span>
            </div>
            <div class="card-body">
                <div style="position: relative; height: 230px; width: 100%;">
                    <canvas id="dailyUpdatesTrendChart"></canvas>
                </div>
            </div>
        </div>
    </div>

    <!-- Task Status Distribution (Pie) -->
    <div class="col-md-4">
        <div class="portal-card">
            <div class="card-header">
                <span><i class="fa fa-tasks text-success" style="margin-right: 8px;"></i> Task Status Breakdown</span>
                <span class="badge" style="background: var(--success);">{{ $totalTasksCount }} Tasks Total</span>
            </div>
            <div class="card-body">
                <div style="position: relative; height: 180px; width: 100%;">
                    <canvas id="taskStatusPieChart"></canvas>
                </div>
                <div style="display: flex; justify-content: center; gap: 15px; font-size: 11px; margin-top: 15px; flex-wrap: wrap;">
                    <span><i class="fa fa-circle" style="color: var(--success);"></i> Completed</span>
                    <span><i class="fa fa-circle" style="color: var(--primary);"></i> Ongoing</span>
                    <span><i class="fa fa-circle" style="color: var(--warning);"></i> Pending</span>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Issues comparative & Material usages Summary Row -->
<div class="row equal-height-row" style="margin-top: 10px;">
    <!-- Issues Management Analytics -->
    <div class="col-md-6">
        <div class="portal-card">
            <div class="card-header">
                <span><i class="fa fa-exclamation-triangle text-danger" style="margin-right: 8px;"></i> Issues Management Analytics</span>
                <span class="badge" style="background: var(--danger);">{{ $unresolvedIssuesCount }} Unresolved</span>
            </div>
            <div class="card-body">
                <div style="position: relative; height: 220px; width: 100%;">
                    <canvas id="issuesAnalyticsChart"></canvas>
                </div>
            </div>
        </div>
    </div>

    <!-- Material Usage Summary -->
    <div class="col-md-6">
        <div class="portal-card">
            <div class="card-header">
                <span><i class="fa fa-cubes text-success" style="margin-right: 8px;"></i> Material Usage & Log Summary</span>
                <span class="text-success small" style="font-weight: 700;"><i class="fa fa-check"></i> Physical Logs</span>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-sm-5" style="margin-bottom: 20px;">
                        @if(count($materialCounts) > 0)
                            <div style="position: relative; height: 150px; width: 100%;">
                                <canvas id="materialUsageChart"></canvas>
                            </div>
                        @else
                            <div style="display: flex; align-items: center; justify-content: center; height: 150px; text-align: center; border: 1px dashed var(--border-color); border-radius: 12px; background: var(--neutral-gray);">
                                <span class="text-muted small">No material entries recorded yet. Placeholders ready for integration.</span>
                            </div>
                        @endif
                    </div>
                    <div class="col-sm-7">
                        <h5 style="margin-top: 0; font-weight: 700; font-size: 12px; color: #475569; text-transform: uppercase; letter-spacing: 0.5px; margin-bottom: 12px;">Recent Material Logs</h5>
                        <div style="max-height: 160px; overflow-y: auto;">
                            @forelse($recentMaterialUsages as $mat)
                                <div class="material-item">
                                    <div class="material-meta">
                                        <div class="material-icon-box">
                                            <i class="fa fa-cube"></i>
                                        </div>
                                        <div>
                                            <span style="font-weight: 700; font-size: 13px; color: #334155; display: block;">{{ $mat->material_name }}</span>
                                            <span style="font-size: 11px; color: #64748b;">Project: {{ $mat->project->project_name ?? 'N/A' }}</span>
                                        </div>
                                    </div>
                                    <div style="text-align: right;">
                                        <span style="font-weight: 800; font-size: 13px; color: #0f172a; display: block;">{{ $mat->quantity }}</span>
                                        <span style="font-size: 10px; color: #64748b;">{{ $mat->usage_date ? $mat->usage_date->format('d M Y') : 'N/A' }}</span>
                                    </div>
                                </div>
                            @empty
                                <div class="text-muted text-center small" style="padding: 20px 0;">
                                    <i class="fa fa-cubes" style="font-size: 24px; color: #cbd5e1; display: block; margin-bottom: 8px;"></i>
                                    No material consumption logged.
                                </div>
                            @endforelse
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Recent Site Activity Timeline (Full Width) -->
<div class="row" style="margin-top: 10px;">
    <div class="col-xs-12">
        <div class="portal-card">
            <div class="card-header">
                <span><i class="fa fa-history text-primary" style="margin-right: 8px;"></i> Recent Site Activity Timeline</span>
                <span class="text-muted small" style="font-weight: 500;">Chronological Operations Feed</span>
            </div>
            <div class="card-body">
                @if(count($recentActivity) > 0)
                    <div class="activity-timeline">
                        @foreach($recentActivity as $act)
                            <div class="timeline-node">
                                <div class="timeline-marker" style="border-color: {{ $act['color'] }};">
                                    <i class="{{ $act['icon'] }} timeline-icon-inner" style="color: {{ $act['color'] }};"></i>
                                </div>
                                <div class="timeline-content-card">
                                    <div class="timeline-header">
                                        <span class="timeline-project" style="color: {{ $act['color'] }};">{{ $act['project'] }}</span>
                                        <div style="display: inline-flex; align-items: center; gap: 8px;">
                                            <span class="label" style="background-color: {{ $act['color'] }}; border-radius: 4px; padding: 2px 6px; font-size: 10px;">{{ $act['label'] }}</span>
                                            <span class="timeline-time"><i class="fa fa-clock-o"></i> {{ $act['time'] ? $act['time']->diffForHumans() : 'N/A' }}</span>
                                        </div>
                                    </div>
                                    <p class="timeline-desc">{{ $act['message'] }}</p>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div style="padding: 40px; text-align: center; color: #64748b;">
                        <i class="fa fa-history" style="font-size: 36px; color: #cbd5e1; display: block; margin-bottom: 12px;"></i>
                        <p style="margin: 0; font-weight: 600;">No recent site activity logged yet.</p>
                        <p style="margin: 4px 0 0 0; font-size: 12px; color: #94a3b8;">Start by logging daily updates, reporting issues, or updating progress.</p>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    document.addEventListener("DOMContentLoaded", function() {
        // --- 1. Project Progress Doughnut Chart ---
        var ctxProg = document.getElementById('projectProgressDoughnut').getContext('2d');
        var overallProg = {{ $overallCompletion }};
        var remainingProg = 100 - overallProg;

        new Chart(ctxProg, {
            type: 'doughnut',
            data: {
                labels: ['Completed', 'Remaining'],
                datasets: [{
                    data: [overallProg, remainingProg],
                    backgroundColor: [
                        'rgba(59, 130, 246, 0.85)', // Brand Blue
                        'rgba(226, 232, 240, 0.7)'  // Light Slate gray
                    ],
                    borderColor: '#ffffff',
                    borderWidth: 2,
                    hoverOffset: 4
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        display: false
                    },
                    tooltip: {
                        backgroundColor: '#0f172a',
                        titleColor: '#ffffff',
                        bodyColor: '#ffffff',
                        cornerRadius: 8,
                        padding: 10,
                        callbacks: {
                            label: function(context) {
                                return ' ' + context.label + ': ' + context.raw + '%';
                            }
                        }
                    }
                },
                cutout: '75%'
            }
        });

        // --- 2. Daily Work Updates Trend (Line Chart) ---
        var ctxTrend = document.getElementById('dailyUpdatesTrendChart').getContext('2d');
        var trendLabels = @json($updateLabels);
        var trendData = @json($updatesTrend);

        var trendGradient = ctxTrend.createLinearGradient(0, 0, 0, 200);
        trendGradient.addColorStop(0, 'rgba(59, 130, 246, 0.35)');
        trendGradient.addColorStop(1, 'rgba(59, 130, 246, 0.00)');

        new Chart(ctxTrend, {
            type: 'line',
            data: {
                labels: trendLabels,
                datasets: [{
                    label: 'Updates Submitted',
                    data: trendData,
                    fill: true,
                    backgroundColor: trendGradient,
                    borderColor: 'rgb(59, 130, 246)',
                    borderWidth: 3,
                    pointBackgroundColor: 'rgb(59, 130, 246)',
                    pointBorderColor: '#ffffff',
                    pointBorderWidth: 2,
                    pointRadius: 4,
                    pointHoverRadius: 6,
                    tension: 0.38
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        display: false
                    },
                    tooltip: {
                        backgroundColor: '#0f172a',
                        titleColor: '#ffffff',
                        bodyColor: '#ffffff',
                        cornerRadius: 8,
                        padding: 10,
                        displayColors: false,
                        callbacks: {
                            label: function(context) {
                                return ' Logs Submitted: ' + context.raw;
                            }
                        }
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            precision: 0,
                            color: '#64748b',
                            font: { family: 'Inter, sans-serif', size: 11 }
                        },
                        grid: { color: '#f1f5f9' }
                    },
                    x: {
                        ticks: {
                            color: '#64748b',
                            font: { family: 'Inter, sans-serif', size: 10 }
                        },
                        grid: { display: false }
                    }
                }
            }
        });

        // --- 3. Task Status Breakdown (Pie Chart) ---
        var ctxTasks = document.getElementById('taskStatusPieChart').getContext('2d');
        var doneTasks = {{ $completedTasksCount }};
        var ongoingTasks = {{ $inProgressTasksCount }};
        var pendTasks = {{ $pendingTasksCount }};

        new Chart(ctxTasks, {
            type: 'pie',
            data: {
                labels: ['Completed', 'Ongoing', 'Pending'],
                datasets: [{
                    data: [doneTasks, ongoingTasks, pendTasks],
                    backgroundColor: [
                        'rgba(16, 185, 129, 0.85)', // Green
                        'rgba(59, 130, 246, 0.85)', // Blue
                        'rgba(245, 158, 11, 0.85)'  // Orange
                    ],
                    borderColor: '#ffffff',
                    borderWidth: 1.5
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        display: false
                    },
                    tooltip: {
                        backgroundColor: '#0f172a',
                        titleColor: '#ffffff',
                        bodyColor: '#ffffff',
                        cornerRadius: 8,
                        padding: 10,
                        callbacks: {
                            label: function(context) {
                                var total = doneTasks + ongoingTasks + pendTasks;
                                var val = context.raw;
                                var pct = total > 0 ? ((val / total) * 100).toFixed(1) + '%' : '0%';
                                return ' ' + context.label + ': ' + val + ' (' + pct + ')';
                            }
                        }
                    }
                }
            }
        });

        // --- 4. Issues Management (Grouped Bar Chart) ---
        var ctxIssues = document.getElementById('issuesAnalyticsChart').getContext('2d');
        var issueLabels = @json($issueLabels);
        var reportedTrend = @json($reportedIssuesTrend);
        var resolvedTrend = @json($resolvedIssuesTrend);

        new Chart(ctxIssues, {
            type: 'bar',
            data: {
                labels: issueLabels,
                datasets: [
                    {
                        label: 'Reported',
                        data: reportedTrend,
                        backgroundColor: 'rgba(239, 68, 68, 0.85)', // Rose Red
                        borderColor: 'rgb(239, 68, 68)',
                        borderWidth: 1.5,
                        borderRadius: 4
                    },
                    {
                        label: 'Resolved',
                        data: resolvedTrend,
                        backgroundColor: 'rgba(16, 185, 129, 0.85)', // Emerald Green
                        borderColor: 'rgb(16, 185, 129)',
                        borderWidth: 1.5,
                        borderRadius: 4
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'top',
                        labels: {
                            boxWidth: 12,
                            color: '#64748b',
                            font: { family: 'Inter, sans-serif', size: 11, weight: '600' }
                        }
                    },
                    tooltip: {
                        backgroundColor: '#0f172a',
                        titleColor: '#ffffff',
                        bodyColor: '#ffffff',
                        cornerRadius: 8,
                        padding: 10
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            precision: 0,
                            color: '#64748b',
                            font: { family: 'Inter, sans-serif', size: 11 }
                        },
                        grid: { color: '#f1f5f9' }
                    },
                    x: {
                        ticks: {
                            color: '#64748b',
                            font: { family: 'Inter, sans-serif', size: 10, weight: '600' }
                        },
                        grid: { display: false }
                    }
                }
            }
        });

        // --- 5. Material Usage summary (Doughnut Chart) ---
        var ctxMat = document.getElementById('materialUsageChart');
        if (ctxMat) {
            var matLabels = @json($materialProjectLabels);
            var matCounts = @json($materialCounts);

            new Chart(ctxMat.getContext('2d'), {
                type: 'doughnut',
                data: {
                    labels: matLabels,
                    datasets: [{
                        data: matCounts,
                        backgroundColor: [
                            'rgba(16, 185, 129, 0.8)',
                            'rgba(59, 130, 246, 0.8)',
                            'rgba(245, 158, 11, 0.8)',
                            'rgba(139, 92, 246, 0.8)',
                            'rgba(239, 68, 68, 0.8)'
                        ],
                        borderColor: '#ffffff',
                        borderWidth: 2,
                        hoverOffset: 4
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            display: false
                        },
                        tooltip: {
                            backgroundColor: '#0f172a',
                            titleColor: '#ffffff',
                            bodyColor: '#ffffff',
                            cornerRadius: 8,
                            padding: 10,
                            callbacks: {
                                label: function(context) {
                                    return ' Logs: ' + context.raw;
                                }
                            }
                        }
                    },
                    cutout: '70%'
                }
            });
        }
    });
</script>
@endpush
@endsection
