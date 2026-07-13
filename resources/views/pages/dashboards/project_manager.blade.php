@extends('layout.app')

@section('title', 'Project Manager Dashboard - ProjexaCon')

@section('content')
<style>
    :root {
        --primary:  #3b82f6;
        --success:  #10b981;
        --warning:  #f59e0b;
        --danger:   #ef4444;
        --purple:   #8b5cf6;
        --slate-900: #0f172a;
        --slate-800: #1e293b;
        --slate-700: #334155;
        --slate-500: #64748b;
        --border:   #e2e8f0;
        --bg-gray:  #f8fafc;
    }

    @keyframes pulse-glow {
        0%,100% { transform:scale(1); opacity:.14; }
        50%      { transform:scale(1.05); opacity:.28; }
    }
    @keyframes tl-in {
        from { opacity:0; transform:translateY(12px); }
        to   { opacity:1; transform:translateY(0); }
    }
    @keyframes bar-grow { from { width:0; } }

    /* ── Base card ── */
    .pc {
        background:#fff; border:1px solid var(--border);
        border-radius:16px; box-shadow:0 4px 20px rgba(0,0,0,.03);
        margin-bottom:24px; display:flex; flex-direction:column; overflow:hidden;
        transition:transform .2s cubic-bezier(.4,0,.2,1),box-shadow .2s cubic-bezier(.4,0,.2,1);
    }
    .pc:hover { transform:translateY(-3px); box-shadow:0 10px 30px rgba(0,0,0,.07); }
    .pc .ch {
        border-bottom:1px solid var(--border); padding:15px 22px;
        font-weight:700; font-size:13.5px; color:var(--slate-900);
        display:flex; align-items:center; justify-content:space-between;
    }
    .pc .cb { padding:20px 22px; flex:1; }

    /* equal height */
    .ehr { display:flex; flex-wrap:wrap; }
    @media(max-width:991px){ .ehr{display:block;} }
    .ehr>[class*="col-"]{ display:flex; flex-direction:column; }
    .ehr .pc { flex:1; }

    /* ── Hero ── */
    .hero-wrap {
        background:linear-gradient(135deg,#1e293b 0%,#0f172a 100%);
        border-radius:20px; padding:28px 30px; color:#fff;
        box-shadow:0 12px 30px rgba(15,23,42,.18);
        margin-bottom:26px; border:1px solid rgba(255,255,255,.07);
        position:relative; overflow:hidden;
    }
    .hg1 {
        position:absolute; right:-70px; top:-70px;
        width:230px; height:230px; border-radius:50%;
        background:radial-gradient(circle,rgba(59,130,246,.18) 0%,rgba(59,130,246,0) 70%);
        pointer-events:none; animation:pulse-glow 8s infinite ease-in-out;
    }
    .hg2 {
        position:absolute; left:22%; bottom:-80px;
        width:190px; height:190px; border-radius:50%;
        background:radial-gradient(circle,rgba(139,92,246,.14) 0%,rgba(139,92,246,0) 70%);
        pointer-events:none; animation:pulse-glow 11s infinite ease-in-out 2s;
    }
    .hero-pill {
        background:rgba(59,130,246,.16); color:#60a5fa;
        border:1px solid rgba(59,130,246,.28); border-radius:30px;
        padding:4px 13px; font-size:10.5px; font-weight:700;
        text-transform:uppercase; letter-spacing:1px;
        display:inline-flex; align-items:center; gap:6px;
    }



    /* ── Progress bars ── */
    .pbar-lbl { display:flex; justify-content:space-between; font-size:11.5px; font-weight:700; color:var(--slate-700); margin-bottom:5px; }
    .pbar-tr  { background:#e2e8f0; border-radius:8px; height:7px; overflow:hidden; }
    .pbar-fl  { height:100%; border-radius:8px; animation:bar-grow 1s cubic-bezier(.4,0,.2,1) both; }

    /* ── Timeline ── */
    .tl-wrap { position:relative; padding-left:22px; margin-left:6px; }
    .tl-wrap::before { content:""; position:absolute; left:5px; top:4px; bottom:4px; width:2px; background:var(--border); }
    .tl-node { position:relative; margin-bottom:16px; animation:tl-in .35s ease-out both; }
    .tl-node:last-child{ margin-bottom:0; }
    .tl-dot { position:absolute; left:-22px; top:3px; width:12px; height:12px; border-radius:50%; background:#fff; border:2.5px solid var(--primary); z-index:2; }
    .tl-hd  { display:flex; justify-content:space-between; margin-bottom:2px; }
    .tl-ttl { font-size:11.5px; font-weight:700; color:var(--slate-800); }
    .tl-ago { font-size:9.5px; color:var(--slate-500); }
    .tl-msg { font-size:11px; color:var(--slate-700); line-height:1.45; margin:0; }
    .tl-tag { font-size:9px; color:var(--slate-500); font-weight:600; }

    /* ── Health widget ── */
    .health-row { display:flex; align-items:center; justify-content:space-between; padding:9px 14px; border-radius:10px; margin-bottom:10px; }

    /* ── Notification/alert item ── */
    .notif { border-left:3px solid var(--primary); background:var(--bg-gray); border-radius:8px; padding:10px 14px; margin-bottom:9px; transition:transform .2s; }
    .notif:hover{ transform:translateX(4px); }

    /* ── Table tweaks ── */
    .sticky-th th { position:sticky; top:0; background:var(--bg-gray)!important; z-index:5; box-shadow:0 1px 0 var(--border); }

    /* ── Empty state ── */
    .empty-s { display:flex; flex-direction:column; align-items:center; text-align:center; padding:32px 16px; }
    .empty-s i { font-size:24px; color:#cbd5e1; margin-bottom:9px; display:block; }
    .empty-s p { font-size:12px; color:var(--slate-500); margin:0; }

    /* ── Status badge ── */
    .sbadge { display:inline-block; padding:2px 8px; border-radius:4px; font-size:10px; font-weight:700; }
</style>

{{-- ═══════════════════════════════════════ HERO ═══════════════════════════════════════ --}}
<div class="row" style="margin-top:14px;">
<div class="col-xs-12">
<div class="hero-wrap">
    <div class="hg1"></div>
    <div class="hg2"></div>

    <div class="row">
        {{-- Left column --}}
        <div class="col-md-7" style="padding-right:30px;">
            <div style="display:flex;align-items:center;gap:10px;margin-bottom:13px;flex-wrap:wrap;">
                <span class="hero-pill"><i class="fa fa-sitemap"></i> Project Manager</span>
                <span style="color:#94a3b8;font-size:12px;font-weight:500;">
                    <i class="fa fa-calendar"></i> {{ $today }}
                </span>
            </div>

            <h2 style="margin:0 0 10px;font-weight:800;font-size:26px;letter-spacing:-.5px;color:#fff;display:flex;align-items:center;gap:10px;">
                @if($greeting === 'Good Morning')
                    <i class="fa fa-sun-o" style="color:#f59e0b;"></i>
                @elseif($greeting === 'Good Afternoon')
                    <i class="fa fa-cloud" style="color:#60a5fa;"></i>
                @else
                    <i class="fa fa-moon-o" style="color:#a78bfa;"></i>
                @endif
                {{ $greeting }}, {{ $user->name }}
            </h2>

            <p style="margin:0 0 22px;color:#cbd5e1;font-size:13.5px;line-height:1.6;max-width:520px;">
                Oversee your project portfolio, coordinate meetings, track agreements, and manage change requests — all from one place.
            </p>

            <div style="display:flex;gap:10px;flex-wrap:wrap;">
                <a href="{{ route('projects.index') }}" class="btn btn-primary"
                   style="background:var(--primary);border:none;border-radius:10px;font-weight:700;padding:9px 18px;font-size:12.5px;box-shadow:0 4px 14px rgba(59,130,246,.3);">
                    <i class="fa fa-folder-open" style="margin-right:6px;"></i>View Projects
                </a>
                <a href="{{ route('assignments.index') }}" class="btn btn-primary"
                   style="background:var(--purple);border:none;border-radius:10px;font-weight:700;padding:9px 18px;font-size:12.5px;box-shadow:0 4px 14px rgba(139,92,246,.3);">
                    <i class="fa fa-user-plus" style="margin-right:6px;"></i>Assign Employees
                </a>
                <a href="{{ route('meetings.index') }}" class="btn btn-success"
                   style="background:var(--success);border:none;border-radius:10px;font-weight:700;padding:9px 18px;font-size:12.5px;box-shadow:0 4px 14px rgba(16,185,129,.25);">
                    <i class="fa fa-calendar-plus-o" style="margin-right:6px;"></i>Schedule Meeting
                </a>
                <a href="{{ route('agreements.index') }}" class="btn btn-default"
                   style="background:rgba(255,255,255,.09);border:1px solid rgba(255,255,255,.15);color:#fff;border-radius:10px;font-weight:700;padding:9px 18px;font-size:12.5px;">
                    <i class="fa fa-file-text-o" style="margin-right:6px;"></i>Agreements
                </a>
                <a href="{{ route('billing.index') }}" class="btn btn-default"
                   style="background:rgba(255,255,255,.09);border:1px solid rgba(255,255,255,.15);color:#fff;border-radius:10px;font-weight:700;padding:9px 18px;font-size:12.5px;">
                    <i class="fa fa-credit-card" style="margin-right:6px;"></i>Billing
                </a>
            </div>
        </div>

        {{-- Right: KPI strip --}}
        <div class="col-md-5" style="border-left:1px solid rgba(255,255,255,.1);padding-left:26px;margin-top:18px;">
            <h5 style="text-transform:uppercase;color:#94a3b8;font-weight:700;font-size:10.5px;letter-spacing:1.5px;margin:0 0 13px;">Portfolio Overview</h5>
            <div style="display:flex;flex-direction:column;gap:8px;">

                @php $heroRows = [
                    ['icon'=>'fa-building',      'rgb'=>'59,130,246',  'label'=>'Active Projects',        'val'=>$ongoingProjects . ' Ongoing'],
                    ['icon'=>'fa-calendar',       'rgb'=>'16,185,129',  'label'=>'Upcoming Meetings',      'val'=>$meetingsCount . ' Scheduled'],
                    ['icon'=>'fa-file-text-o',    'rgb'=>'245,158,11',  'label'=>'Pending Agreements',     'val'=>$pendingAgreements . ' Pending'],
                    ['icon'=>'fa-exchange',       'rgb'=>'139,92,246',  'label'=>'Pending Change Requests','val'=>$pendingChangeRequests . ' Open'],
                ]; @endphp

                @foreach($heroRows as $r)
                <div style="background:rgba({{ $r['rgb'] }},.07);border:1px solid rgba({{ $r['rgb'] }},.14);border-radius:10px;padding:9px 14px;display:flex;justify-content:space-between;align-items:center;transition:all .2s;"
                     onmouseover="this.style.background='rgba({{ $r['rgb'] }},.13)'"
                     onmouseout="this.style.background='rgba({{ $r['rgb'] }},.07)'">
                    <span style="font-size:12px;color:#e2e8f0;font-weight:600;">
                        <i class="fa {{ $r['icon'] }}" style="color:rgba({{ $r['rgb'] }},1);margin-right:7px;"></i>{{ $r['label'] }}
                    </span>
                    <span style="font-size:12.5px;font-weight:800;color:#fff;">{{ $r['val'] }}</span>
                </div>
                @endforeach

            </div>
        </div>
    </div>
</div>
</div>
</div>

{{-- ═══════════════════════════ KPI CARDS ═══════════════════════════ --}}
<div class="row" style="margin-top:2px;">

    <div class="col-md-2 col-sm-4 col-xs-6">
        <div class="kpi-card">
            <div class="kpi-card-content">
                <span class="kpi-card-title">Total Projects</span>
                <h3 class="kpi-card-value">{{ $totalProjects }}</h3>
                <span class="kpi-card-status">All time</span>
            </div>
            <div class="kpi-card-icon-box kpi-icon-blue">
                <i class="fa fa-building"></i>
            </div>
        </div>
    </div>

    <div class="col-md-2 col-sm-4 col-xs-6">
        <div class="kpi-card">
            <div class="kpi-card-content">
                <span class="kpi-card-title">Ongoing</span>
                <h3 class="kpi-card-value" style="color: #22c55e !important;">{{ $ongoingProjects }}</h3>
                <span class="kpi-card-status">In Progress</span>
            </div>
            <div class="kpi-card-icon-box kpi-icon-green">
                <i class="fa fa-spinner"></i>
            </div>
        </div>
    </div>

    <div class="col-md-2 col-sm-4 col-xs-6">
        <div class="kpi-card">
            <div class="kpi-card-content">
                <span class="kpi-card-title">Pending Meetings</span>
                <h3 class="kpi-card-value" style="color: #a855f7 !important;">{{ $meetingsCount }}</h3>
                <span class="kpi-card-status">Scheduled</span>
            </div>
            <div class="kpi-card-icon-box kpi-icon-purple">
                <i class="fa fa-calendar"></i>
            </div>
        </div>
    </div>

    <div class="col-md-2 col-sm-4 col-xs-6">
        <div class="kpi-card">
            <div class="kpi-card-content">
                <span class="kpi-card-title">Pending Approvals</span>
                <h3 class="kpi-card-value" style="color: #f97316 !important;">{{ $pendingApprovals }}</h3>
                <span class="kpi-card-status">Change Requests</span>
            </div>
            <div class="kpi-card-icon-box kpi-icon-orange">
                <i class="fa fa-exchange"></i>
            </div>
        </div>
    </div>

    <div class="col-md-2 col-sm-4 col-xs-6">
        <div class="kpi-card">
            <div class="kpi-card-content">
                <span class="kpi-card-title">Open Issues</span>
                <h3 class="kpi-card-value" style="color: #ef4444 !important;">{{ $openIssues }}</h3>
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
                <span class="kpi-card-title">Completion Rate</span>
                <h3 class="kpi-card-value" style="color: #22c55e !important;">{{ $completionRate }}%</h3>
                <span class="kpi-card-status">Overall</span>
            </div>
            <div class="kpi-card-icon-box kpi-icon-green">
                <i class="fa fa-line-chart"></i>
            </div>
        </div>
    </div>

</div>

{{-- ═══════════════════════════ ASSIGNMENT KPI CARDS ═══════════════════════════ --}}
<div class="row" style="margin-top:-10px; margin-bottom: 10px; clear: both;">

    <div class="col-md-3 col-sm-6">
        <div class="kpi-card">
            <div class="kpi-card-content">
                <span class="kpi-card-title">Assigned Employees</span>
                <h3 class="kpi-card-value" style="font-size: 18px !important;">{{ $totalAssignedEmployees }} Assigned</h3>
                <span class="kpi-card-status">Allocated to projects</span>
            </div>
            <div class="kpi-card-icon-box kpi-icon-blue">
                <i class="fa fa-users"></i>
            </div>
        </div>
    </div>

    <div class="col-md-3 col-sm-6">
        <div class="kpi-card">
            <div class="kpi-card-content">
                <span class="kpi-card-title">Active Assignments</span>
                <h3 class="kpi-card-value" style="font-size: 18px !important; color:#22c55e !important;">{{ $activeAssignmentsCount }} Active</h3>
                <span class="kpi-card-status">On-site allocations</span>
            </div>
            <div class="kpi-card-icon-box kpi-icon-green">
                <i class="fa fa-briefcase"></i>
            </div>
        </div>
    </div>

    <div class="col-md-3 col-sm-6">
        <div class="kpi-card">
            <div class="kpi-card-content">
                <span class="kpi-card-title">Unassigned Employees</span>
                <h3 class="kpi-card-value" style="font-size: 18px !important; color:#ef4444 !important;">{{ $unassignedEmployees }} Bench</h3>
                <span class="kpi-card-status">No active assignments</span>
            </div>
            <div class="kpi-card-icon-box kpi-icon-red">
                <i class="fa fa-user-times"></i>
            </div>
        </div>
    </div>

    <div class="col-md-3 col-sm-6">
        <div class="kpi-card">
            <div class="kpi-card-content">
                <span class="kpi-card-title">Employee Allocation</span>
                <h3 class="kpi-card-value" style="font-size: 18px !important; color:#a855f7 !important;">
                    {{ ($totalAssignedEmployees + $unassignedEmployees) > 0 ? round(($totalAssignedEmployees / ($totalAssignedEmployees + $unassignedEmployees)) * 100) : 0 }}%
                </h3>
                <span class="kpi-card-status">Staff Utilization</span>
            </div>
            <div class="kpi-card-icon-box kpi-icon-purple">
                <i class="fa fa-line-chart"></i>
            </div>
        </div>
    </div>

</div>

{{-- ═══════════════════════════ CHARTS ROW ═══════════════════════════ --}}
<div class="row ehr" style="margin-top:5px;">

    {{-- A. Project Status Overview — Bar Chart --}}
    <div class="col-md-8">
        <div class="pc">
            <div class="ch">
                <span><i class="fa fa-bar-chart text-primary" style="margin-right:8px;"></i>Project Status Overview</span>
                <span class="text-muted small" style="font-weight:500;">By stage</span>
            </div>
            <div class="cb">
                <div style="position:relative;height:205px;width:100%;"><canvas id="statusChart"></canvas></div>
            </div>
        </div>
    </div>

    {{-- B. Project Progress — Doughnut --}}
    <div class="col-md-4">
        <div class="pc">
            <div class="ch">
                <span><i class="fa fa-pie-chart text-primary" style="margin-right:8px;"></i>Progress Overview</span>
                <span class="badge" style="background:var(--primary);">Avg {{ $avgProgress }}%</span>
            </div>
            <div class="cb" style="display:flex;flex-direction:column;align-items:center;justify-content:space-between;">
                <div style="position:relative;height:155px;width:100%;"><canvas id="progressChart"></canvas></div>
                <div style="display:flex;gap:14px;font-size:10px;margin-top:12px;flex-wrap:wrap;justify-content:center;">
                    <span><i class="fa fa-circle" style="color:var(--primary);"></i> Completed</span>
                    <span><i class="fa fa-circle" style="color:#e2e8f0;"></i> Remaining</span>
                </div>
            </div>
        </div>
    </div>

</div>

{{-- ═══════════════════════════ OPERATIONAL PANELS ═══════════════════════════ --}}
<div class="row ehr" style="margin-top:5px;">

    {{-- Upcoming Meetings --}}
    <div class="col-md-4">
        <div class="pc">
            <div class="ch">
                <span><i class="fa fa-calendar-check-o text-primary" style="margin-right:8px;"></i>Upcoming Meetings</span>
                <a href="{{ route('meetings.index') }}" class="btn btn-xs btn-default" style="border-radius:5px;font-weight:700;">View All</a>
            </div>
            <div class="cb" style="padding:14px 20px;max-height:270px;overflow-y:auto;">
                @forelse($upcomingMeetings as $m)
                    <div style="border-bottom:1px solid #f1f5f9;padding-bottom:11px;margin-bottom:11px;">
                        <div style="display:flex;justify-content:space-between;align-items:flex-start;gap:8px;">
                            <div>
                                <strong style="font-size:12.5px;color:var(--slate-800);display:block;">{{ $m->topic }}</strong>
                                <span style="font-size:11px;color:var(--slate-500);">
                                    <i class="fa fa-building-o"></i> {{ $m->project->project_name ?? 'N/A' }}
                                    &bull; <i class="fa fa-clock-o"></i>
                                    {{ $m->meeting_date ? $m->meeting_date->format('d M, h:i A') : 'TBD' }}
                                </span>
                            </div>
                            <span class="sbadge" style="background:rgba(16,185,129,.12);color:var(--success);">Scheduled</span>
                        </div>
                    </div>
                @empty
                    <div class="empty-s"><i class="fa fa-calendar-times-o"></i><p>No upcoming meetings scheduled.</p></div>
                @endforelse
            </div>
        </div>
    </div>

    {{-- Project Health Widget --}}
    <div class="col-md-4">
        <div class="pc">
            <div class="ch">
                <span><i class="fa fa-heartbeat text-primary" style="margin-right:8px;"></i>Project Health</span>
                <span class="text-muted small" style="font-weight:500;">Live status</span>
            </div>
            <div class="cb">

                {{-- On Track --}}
                <div class="health-row" style="background:rgba(16,185,129,.07);border:1px solid rgba(16,185,129,.15);margin-bottom:12px;">
                    <div style="display:flex;align-items:center;gap:10px;">
                        <div style="width:36px;height:36px;border-radius:9px;background:rgba(16,185,129,.12);color:var(--success);display:flex;align-items:center;justify-content:center;font-size:15px;">
                            <i class="fa fa-check-circle"></i>
                        </div>
                        <div>
                            <strong style="font-size:13px;color:var(--slate-800);display:block;">On Track</strong>
                            <span style="font-size:11px;color:var(--slate-500);">Active & progressing well</span>
                        </div>
                    </div>
                    <span style="font-size:24px;font-weight:800;color:var(--success);">{{ $onTrack }}</span>
                </div>

                {{-- At Risk --}}
                <div class="health-row" style="background:rgba(245,158,11,.07);border:1px solid rgba(245,158,11,.15);margin-bottom:12px;">
                    <div style="display:flex;align-items:center;gap:10px;">
                        <div style="width:36px;height:36px;border-radius:9px;background:rgba(245,158,11,.12);color:var(--warning);display:flex;align-items:center;justify-content:center;font-size:15px;">
                            <i class="fa fa-exclamation-circle"></i>
                        </div>
                        <div>
                            <strong style="font-size:13px;color:var(--slate-800);display:block;">At Risk</strong>
                            <span style="font-size:11px;color:var(--slate-500);">Deadline within 14 days</span>
                        </div>
                    </div>
                    <span style="font-size:24px;font-weight:800;color:var(--warning);">{{ $atRisk }}</span>
                </div>

                {{-- Delayed --}}
                <div class="health-row" style="background:rgba(239,68,68,.07);border:1px solid rgba(239,68,68,.15);">
                    <div style="display:flex;align-items:center;gap:10px;">
                        <div style="width:36px;height:36px;border-radius:9px;background:rgba(239,68,68,.12);color:var(--danger);display:flex;align-items:center;justify-content:center;font-size:15px;">
                            <i class="fa fa-times-circle"></i>
                        </div>
                        <div>
                            <strong style="font-size:13px;color:var(--slate-800);display:block;">Delayed</strong>
                            <span style="font-size:11px;color:var(--slate-500);">Past deadline, not completed</span>
                        </div>
                    </div>
                    <span style="font-size:24px;font-weight:800;color:var(--danger);">{{ $delayed }}</span>
                </div>

            </div>
        </div>
    </div>

    {{-- Recent Activity Timeline --}}
    <div class="col-md-4">
        <div class="pc">
            <div class="ch">
                <span><i class="fa fa-history text-primary" style="margin-right:8px;"></i>Recent Activities</span>
                <span class="text-muted small" style="font-weight:500;">All sources</span>
            </div>
            <div class="cb" style="max-height:270px;overflow-y:auto;">
                @if($recentActivity->count() > 0)
                <div class="tl-wrap">
                    @foreach($recentActivity as $act)
                    <div class="tl-node">
                        <div class="tl-dot" style="border-color:{{ $act['color'] }};"></div>
                        <div class="tl-hd">
                            <span class="tl-ttl">{{ $act['project'] }}</span>
                            <span class="tl-ago"><i class="fa fa-clock-o"></i> {{ $act['time'] ? $act['time']->diffForHumans() : '' }}</span>
                        </div>
                        <p class="tl-msg">{{ $act['message'] }}</p>
                        <span class="tl-tag" style="color:{{ $act['color'] }};"><i class="fa {{ $act['icon'] }}"></i> {{ $act['label'] }}</span>
                    </div>
                    @endforeach
                </div>
                @else
                    <div class="empty-s"><i class="fa fa-history"></i><p>No recent activity.</p></div>
                @endif
            </div>
        </div>
    </div>

</div>

{{-- ═══════════════════════════ BOTTOM PANELS ═══════════════════════════ --}}
<div class="row ehr" style="margin-top:5px;">

    {{-- Recent Change Requests --}}
    <div class="col-md-6">
        <div class="pc">
            <div class="ch">
                <span><i class="fa fa-exchange text-warning" style="margin-right:8px;"></i>Recent Change Requests</span>
                <a href="{{ route('change_requests.index') }}" class="btn btn-xs btn-default" style="border-radius:5px;font-weight:700;">View All</a>
            </div>
            <div class="cb" style="padding:0;">
                <div class="table-responsive" style="max-height:280px;overflow-y:auto;">
                    <table class="table table-hover sticky-th" style="font-size:12px;margin-bottom:0;">
                        <thead>
                            <tr style="color:var(--slate-500);">
                                <th style="padding:11px 20px;font-weight:700;font-size:10.5px;text-transform:uppercase;letter-spacing:.4px;">Title</th>
                                <th style="padding:11px 14px;font-weight:700;font-size:10.5px;text-transform:uppercase;letter-spacing:.4px;">Project</th>
                                <th style="padding:11px 14px;font-weight:700;font-size:10.5px;text-transform:uppercase;letter-spacing:.4px;">Priority</th>
                                <th style="padding:11px 20px;font-weight:700;font-size:10.5px;text-transform:uppercase;letter-spacing:.4px;text-align:right;">Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($recentChangeRequests as $cr)
                            <tr>
                                <td style="padding:10px 20px;color:var(--slate-800);font-weight:600;max-width:160px;">
                                    {{ \Illuminate\Support\Str::limit($cr->title, 35) }}
                                </td>
                                <td style="padding:10px 14px;color:var(--slate-600);font-size:11.5px;">
                                    {{ $cr->project->project_name ?? '-' }}
                                </td>
                                <td style="padding:10px 14px;">
                                    @php
                                        $pColor = match(strtolower($cr->priority ?? '')) {
                                            'high'   => ['bg'=>'rgba(239,68,68,.1)','txt'=>'#ef4444'],
                                            'medium' => ['bg'=>'rgba(245,158,11,.1)','txt'=>'#f59e0b'],
                                            default  => ['bg'=>'rgba(59,130,246,.1)','txt'=>'#3b82f6'],
                                        };
                                    @endphp
                                    <span class="sbadge" style="background:{{ $pColor['bg'] }};color:{{ $pColor['txt'] }};">
                                        {{ ucfirst($cr->priority ?? 'Normal') }}
                                    </span>
                                </td>
                                <td style="padding:10px 20px;text-align:right;">
                                    @php
                                        $sColor = match($cr->status) {
                                            'Approved','Completed' => ['bg'=>'rgba(16,185,129,.1)','txt'=>'#10b981'],
                                            'Rejected'             => ['bg'=>'rgba(239,68,68,.1)', 'txt'=>'#ef4444'],
                                            'Under Review'         => ['bg'=>'rgba(59,130,246,.1)','txt'=>'#3b82f6'],
                                            default                => ['bg'=>'rgba(245,158,11,.1)','txt'=>'#f59e0b'],
                                        };
                                    @endphp
                                    <span class="sbadge" style="background:{{ $sColor['bg'] }};color:{{ $sColor['txt'] }};">
                                        {{ $cr->status }}
                                    </span>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="4" style="padding:30px;text-align:center;color:var(--slate-500);">
                                    <i class="fa fa-inbox" style="font-size:20px;display:block;margin-bottom:7px;color:#cbd5e1;"></i>
                                    No change requests yet.
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    {{-- Recent Agreements --}}
    <div class="col-md-6">
        <div class="pc">
            <div class="ch">
                <span><i class="fa fa-file-text-o text-primary" style="margin-right:8px;"></i>Recent Agreements</span>
                <a href="{{ route('agreements.index') }}" class="btn btn-xs btn-default" style="border-radius:5px;font-weight:700;">View All</a>
            </div>
            <div class="cb" style="padding:0;">
                <div class="table-responsive" style="max-height:280px;overflow-y:auto;">
                    <table class="table table-hover sticky-th" style="font-size:12px;margin-bottom:0;">
                        <thead>
                            <tr style="color:var(--slate-500);">
                                <th style="padding:11px 20px;font-weight:700;font-size:10.5px;text-transform:uppercase;letter-spacing:.4px;">Agreement</th>
                                <th style="padding:11px 14px;font-weight:700;font-size:10.5px;text-transform:uppercase;letter-spacing:.4px;">Project</th>
                                <th style="padding:11px 14px;font-weight:700;font-size:10.5px;text-transform:uppercase;letter-spacing:.4px;">Type</th>
                                <th style="padding:11px 20px;font-weight:700;font-size:10.5px;text-transform:uppercase;letter-spacing:.4px;text-align:right;">Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($recentAgreements as $ag)
                            <tr>
                                <td style="padding:10px 20px;color:var(--slate-800);font-weight:600;max-width:160px;">
                                    {{ \Illuminate\Support\Str::limit($ag->displayTitle(), 35) }}
                                </td>
                                <td style="padding:10px 14px;color:var(--slate-600);font-size:11.5px;">
                                    {{ $ag->project->project_name ?? '-' }}
                                </td>
                                <td style="padding:10px 14px;color:var(--slate-500);font-size:11px;">
                                    {{ $ag->agreement_type ?: '-' }}
                                </td>
                                <td style="padding:10px 20px;text-align:right;">
                                    @php
                                        $agStatus = $ag->resolvedStatus();
                                        $agColor  = match($agStatus) {
                                            'Signed'  => ['bg'=>'rgba(16,185,129,.1)', 'txt'=>'#10b981'],
                                            'Expired' => ['bg'=>'rgba(239,68,68,.1)',  'txt'=>'#ef4444'],
                                            default   => ['bg'=>'rgba(245,158,11,.1)', 'txt'=>'#f59e0b'],
                                        };
                                    @endphp
                                    <span class="sbadge" style="background:{{ $agColor['bg'] }};color:{{ $agColor['txt'] }};">
                                        {{ $agStatus }}
                                    </span>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="4" style="padding:30px;text-align:center;color:var(--slate-500);">
                                    <i class="fa fa-inbox" style="font-size:20px;display:block;margin-bottom:7px;color:#cbd5e1;"></i>
                                    No agreements on record.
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

    const tooltipDefaults = {
        backgroundColor: '#0f172a',
        titleColor: '#fff',
        bodyColor: '#94a3b8',
        cornerRadius: 8,
        padding: 10,
    };

    // ── A. Project Status Overview — Horizontal Bar ──────────────────
    new Chart(document.getElementById('statusChart').getContext('2d'), {
        type: 'bar',
        data: {
            labels: ['Planning', 'Ongoing', 'Completed', 'Delayed'],
            datasets: [{
                label: 'Projects',
                data: [{{ $pendingProjects }}, {{ $ongoingProjects }}, {{ $completedProjects }}, {{ $delayedProjects }}],
                backgroundColor: [
                    'rgba(59,130,246,0.80)',
                    'rgba(16,185,129,0.80)',
                    'rgba(139,92,246,0.80)',
                    'rgba(239,68,68,0.80)',
                ],
                borderColor: [
                    'rgba(59,130,246,1)',
                    'rgba(16,185,129,1)',
                    'rgba(139,92,246,1)',
                    'rgba(239,68,68,1)',
                ],
                borderWidth: 1.5,
                borderRadius: 6,
                borderSkipped: false,
            }]
        },
        options: {
            indexAxis: 'y',
            responsive: true,
            maintainAspectRatio: false,
            animation: { duration: 900, easing: 'easeOutQuart' },
            plugins: {
                legend: { display: false },
                tooltip: { ...tooltipDefaults }
            },
            scales: {
                x: {
                    beginAtZero: true,
                    ticks: { precision: 0, color: '#64748b', font: { size: 10.5 } },
                    grid: { color: '#f1f5f9' }
                },
                y: {
                    ticks: { color: '#334155', font: { size: 11.5, weight: '600' } },
                    grid: { display: false }
                }
            }
        }
    });

    // ── B. Project Progress — Doughnut ──────────────────────────────
    var avgProg = {{ $avgProgress }};
    new Chart(document.getElementById('progressChart').getContext('2d'), {
        type: 'doughnut',
        data: {
            labels: ['Completed Work', 'Remaining'],
            datasets: [{
                data: [avgProg, 100 - avgProg],
                backgroundColor: ['rgba(59,130,246,0.85)', 'rgba(226,232,240,0.55)'],
                borderColor: '#ffffff',
                borderWidth: 2.5,
                hoverOffset: 4,
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            cutout: '74%',
            animation: { duration: 900, easing: 'easeOutQuart' },
            plugins: {
                legend: { display: false },
                tooltip: {
                    ...tooltipDefaults,
                    callbacks: { label: c => ' ' + c.label + ': ' + c.raw + '%' }
                }
            }
        }
    });

});
</script>
@endpush
@endsection
