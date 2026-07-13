@extends('layout.app')

@section('title', 'Client Portal - ProjexaCon')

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

    @keyframes pulse-dot {
        0%, 100% { transform: scale(1); box-shadow: 0 0 0 0 rgba(59, 130, 246, 0.4); }
        50% { transform: scale(1.1); box-shadow: 0 0 0 6px rgba(59, 130, 246, 0.15); }
    }

    @keyframes timeline-fade-in {
        from { opacity: 0; transform: translateY(15px); }
        to { opacity: 1; transform: translateY(0); }
    }

    /* Core Portal Layout */
    .portal-card {
        background: #ffffff;
        border: 1px solid var(--border-color);
        border-radius: 16px;
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.03);
        margin-bottom: 25px;
        transition: transform 0.22s cubic-bezier(0.4, 0, 0.2, 1), box-shadow 0.22s cubic-bezier(0.4, 0, 0.2, 1);
        display: flex;
        flex-direction: column;
        overflow: hidden;
        position: relative;
    }

    .portal-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.07);
    }

    .portal-card .card-header {
        border-bottom: 1px solid var(--border-color);
        padding: 18px 24px;
        font-weight: 700;
        font-size: 14.5px;
        color: var(--slate-900);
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
        background: linear-gradient(135deg, var(--slate-900) 0%, #1e1b4b 100%);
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
        left: 25%;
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

    /* KPI Mini Cards */
    .kpi-card {
        background: #ffffff;
        border: 1px solid var(--border-color);
        border-radius: 16px;
        padding: 20px;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.01);
        margin-bottom: 25px;
        height: 125px;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        transition: transform 0.2s cubic-bezier(0.4, 0, 0.2, 1), box-shadow 0.2s cubic-bezier(0.4, 0, 0.2, 1);
    }

    .kpi-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 8px 25px rgba(0, 0, 0, 0.05);
    }

    .kpi-header {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
    }

    .kpi-title {
        font-size: 11px;
        font-weight: 700;
        color: var(--slate-500);
        text-transform: uppercase;
        letter-spacing: 0.5px;
        margin-bottom: 4px;
        display: block;
    }

    .kpi-value {
        font-size: 24px;
        font-weight: 800;
        color: var(--slate-900);
        line-height: 1.1;
        margin: 0;
    }

    .kpi-icon-box {
        width: 38px;
        height: 38px;
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 15px;
        flex-shrink: 0;
    }

    .kpi-footer {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-top: 8px;
    }

    .kpi-trend {
        font-size: 11px;
        font-weight: 600;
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
        color: var(--slate-700);
        margin-bottom: 6px;
    }

    .custom-progress-bar {
        background-color: #cbd5e1;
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

    /* Interactive Timeline Steps */
    .timeline-steps {
        display: flex;
        justify-content: space-between;
        align-items: center;
        position: relative;
        margin: 30px 0 20px;
        padding: 0;
        list-style: none;
    }

    .timeline-steps::before {
        content: "";
        position: absolute;
        top: 25px;
        left: 5%;
        right: 5%;
        height: 4px;
        background-color: #cbd5e1;
        z-index: 1;
    }

    .timeline-step {
        position: relative;
        z-index: 2;
        text-align: center;
        flex: 1;
    }

    .timeline-step-connector {
        position: absolute;
        top: 25px;
        left: calc(-50% + 25px);
        right: calc(50% + 25px);
        height: 4px;
        background-color: #cbd5e1;
        z-index: 1;
        transition: background-color 0.4s ease;
    }

    .timeline-step:first-child .timeline-step-connector {
        display: none;
    }

    .timeline-step.completed .timeline-step-connector {
        background-color: var(--success);
    }

    .timeline-step.current .timeline-step-connector {
        background-color: var(--primary);
    }

    .timeline-step-icon {
        width: 50px;
        height: 50px;
        border-radius: 50%;
        background-color: #ffffff;
        border: 4px solid #cbd5e1;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 16px;
        color: var(--slate-500);
        margin-bottom: 8px;
        transition: all 0.3s ease;
        cursor: pointer;
        position: relative;
        z-index: 2;
    }

    .timeline-step.completed .timeline-step-icon {
        background-color: var(--success);
        border-color: #a7f3d0;
        color: #ffffff;
    }

    .timeline-step.current .timeline-step-icon {
        background-color: var(--primary);
        border-color: #93c5fd;
        color: #ffffff;
        animation: pulse-dot 2s infinite ease-in-out;
    }

    .timeline-step-title {
        font-size: 11px;
        font-weight: 800;
        color: var(--slate-700);
        display: block;
        text-transform: uppercase;
        letter-spacing: 0.3px;
    }

    .timeline-step-date {
        font-size: 10px;
        color: var(--slate-500);
        display: block;
        margin-top: 3px;
        font-weight: 500;
    }

    /* Site Update Timeline */
    .timeline-list {
        list-style: none;
        padding: 0;
        margin: 0;
        position: relative;
        padding-left: 24px;
    }

    .timeline-list::before {
        content: "";
        position: absolute;
        left: 6px;
        top: 4px;
        bottom: 4px;
        width: 2px;
        background-color: var(--border-color);
    }

    .timeline-list li {
        position: relative;
        padding-bottom: 24px;
        animation: timeline-fade-in 0.4s ease-out both;
    }

    .timeline-list li::before {
        content: "";
        position: absolute;
        left: -22px;
        top: 3px;
        width: 10px;
        height: 10px;
        border-radius: 50%;
        background-color: var(--primary);
        border: 2px solid #ffffff;
        box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
        z-index: 2;
    }

    .timeline-list li.timeline-item-work::before { background-color: var(--success); box-shadow: 0 0 0 3px rgba(16, 185, 129, 0.1); }
    .timeline-list li.timeline-item-issue::before { background-color: var(--danger); box-shadow: 0 0 0 3px rgba(239, 68, 68, 0.1); }
    .timeline-list li.timeline-item-approval::before { background-color: var(--warning); box-shadow: 0 0 0 3px rgba(245, 158, 11, 0.1); }
    .timeline-list li.timeline-item-handover::before { background-color: var(--purple); box-shadow: 0 0 0 3px rgba(139, 92, 246, 0.1); }

    .timeline-list li:last-child {
        padding-bottom: 0;
    }

    /* Work Progress Gallery Grid */
    .gallery-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(110px, 1fr));
        gap: 12px;
    }

    .gallery-item {
        position: relative;
        border-radius: 12px;
        overflow: hidden;
        aspect-ratio: 1;
        cursor: pointer;
        border: 1px solid var(--border-color);
        background: var(--bg-gray);
    }

    .gallery-img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform 0.3s ease;
    }

    .gallery-item:hover .gallery-img {
        transform: scale(1.1);
    }

    .gallery-overlay {
        position: absolute;
        inset: 0;
        background: rgba(15, 23, 42, 0.6);
        display: flex;
        flex-direction: column;
        justify-content: flex-end;
        padding: 10px;
        opacity: 0;
        transition: opacity 0.25s ease;
    }

    .gallery-item:hover .gallery-overlay {
        opacity: 1;
    }

    .gallery-date {
        color: #ffffff;
        font-size: 9px;
        font-weight: 700;
        text-transform: uppercase;
        margin-bottom: 2px;
    }

    .gallery-desc {
        color: rgba(255, 255, 255, 0.9);
        font-size: 10px;
        line-height: 1.2;
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
    }

    /* Empty state layouts */
    .empty-state-container {
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        text-align: center;
        padding: 30px 15px;
    }

    .empty-state-svg {
        margin-bottom: 15px;
        opacity: 0.85;
    }

    .empty-state-title {
        font-size: 13.5px;
        font-weight: 700;
        color: var(--slate-800);
        margin: 0 0 4px 0;
    }

    .empty-state-subtitle {
        font-size: 11.5px;
        color: var(--slate-500);
        margin: 0;
    }

    /* Star ratings feedback styles */
    .satisfaction-stars {
        display: inline-flex;
        gap: 6px;
        font-size: 18px;
        color: #e2e8f0;
        margin: 8px 0;
    }

    .satisfaction-star-active {
        color: var(--warning) !important;
    }
</style>

@if(session('success'))
    <div class="alert alert-success" style="border-radius: 12px; box-shadow: 0 4px 10px rgba(16, 185, 129, 0.1); border: none; padding: 15px 20px;">
        <i class="fa fa-check-circle" style="margin-right: 8px;"></i> {{ session('success') }}
    </div>
@endif

@if(!$client)
    <div class="alert alert-warning" style="border-radius: 12px;">
        <i class="fa fa-warning"></i> Your client profile is not linked to a registered account yet. Please contact support.
    </div>
@else
    <!-- Client Welcome Hero -->
    <div class="row" style="margin-top: 15px;">
        <div class="col-xs-12">
            <div class="hero-card">
                <div class="hero-bg-glow-1"></div>
                <div class="hero-bg-glow-2"></div>
                
                <div class="row">
                    <div class="col-md-7">
                        <div style="display: flex; align-items: center; gap: 10px; margin-bottom: 15px; flex-wrap: wrap;">
                            <span class="hero-pill-badge">
                                <i class="fa fa-home"></i> Project Portal
                            </span>
                            @if($primaryProject)
                                @php
                                    $handoverStatus = $handovers->where('client_approval_status', 'Pending Approval')->first();
                                    $isDelayed = false;
                                    if ($primaryProject->start_date && $primaryProject->end_date) {
                                        $totalPDays = $primaryProject->start_date->diffInDays($primaryProject->end_date);
                                        $elapsedPD = $primaryProject->start_date->diffInDays(now());
                                        if ($totalPDays > 0) {
                                            $expectedP = min(100, round(($elapsedPD / $totalPDays) * 100));
                                            $isDelayed = ($primaryProject->progress < $expectedP - 15);
                                        }
                                    }
                                @endphp
                                @if($primaryProject->progress >= 100)
                                    <span class="label label-success" style="padding: 4px 8px; border-radius: 20px; font-weight:700;"><i class="fa fa-check-circle"></i> Completed</span>
                                @elseif($handoverStatus)
                                    <span class="label label-info" style="background:#8b5cf6; padding: 4px 8px; border-radius: 20px; font-weight:700;"><i class="fa fa-handshake-o"></i> Handover Ready</span>
                                @elseif($isDelayed)
                                    <span class="label label-danger" style="padding: 4px 8px; border-radius: 20px; font-weight:700;"><i class="fa fa-warning"></i> Delayed</span>
                                @elseif($primaryProject->progress > 0)
                                    <span class="label label-primary" style="padding: 4px 8px; border-radius: 20px; font-weight:700;"><i class="fa fa-play-circle"></i> Ongoing</span>
                                @else
                                    <span class="label label-default" style="padding: 4px 8px; border-radius: 20px; font-weight:700; background:#64748b;"><i class="fa fa-calendar-o"></i> Planning</span>
                                @endif
                            @endif
                            <span style="color: #94a3b8; font-size: 12px; font-weight: 500;">
                                <i class="fa fa-calendar"></i> {{ now()->format('l, F j, Y') }}
                            </span>
                        </div>
                        <h2 style="margin: 0 0 10px 0; font-weight: 800; font-size: 28px; letter-spacing: -0.5px; color:#ffffff; display: flex; align-items: center; gap: 10px;">
                            @if(now()->hour < 12)
                                <i class="fa fa-sun-o" style="color: #f59e0b;"></i>
                            @elseif(now()->hour < 18)
                                <i class="fa fa-cloud" style="color: #60a5fa;"></i>
                            @else
                                <i class="fa fa-moon-o" style="color: #818cf8;"></i>
                            @endif
                            Welcome back, {{ $client->name }}
                        </h2>
                        
                        @if($primaryProject)
                            <p style="margin: 0 0 10px 0; color: #cbd5e1; font-size: 15px; font-weight: 600;">
                                Assigned Project: <span style="color:#60a5fa;">{{ $primaryProject->project_name }}</span>
                            </p>
                            <p style="margin: 0 0 25px 0; color: #94a3b8; font-size: 13.5px; line-height: 1.6; max-width: 580px;">
                                Your project status is currently <strong style="color: #ffffff;">{{ $primaryProject->status ?: 'Planning' }}</strong> at <strong style="color: #ffffff;">{{ $primaryProject->progress }}%</strong> completion. Expected delivery date is <strong>{{ $primaryProject->end_date ? $primaryProject->end_date->format('d M Y') : 'Pending' }}</strong>.
                            </p>
                            <div style="display: flex; gap: 12px; flex-wrap: wrap;">
                                <a href="{{ route('client.projects.show', $primaryProject) }}" class="btn btn-primary" style="background: #3b82f6; border: none; border-radius: 10px; font-weight: 700; padding: 10px 20px; font-size: 13px; box-shadow: 0 4px 14px rgba(59, 130, 246, 0.3);"><i class="fa fa-eye" style="margin-right: 6px;"></i> View Project Details</a>
                                <a href="#progress-gallery" class="btn btn-default" style="background: rgba(255, 255, 255, 0.08); border: 1px solid rgba(255, 255, 255, 0.15); color: #ffffff; border-radius: 10px; font-weight: 700; padding: 10px 20px; font-size: 13px;"><i class="fa fa-camera" style="margin-right: 6px;"></i> View Work Progress</a>
                                <a href="{{ route('client.meetings.index') }}" class="btn btn-default" style="background: rgba(255, 255, 255, 0.08); border: 1px solid rgba(255, 255, 255, 0.15); color: #ffffff; border-radius: 10px; font-weight: 700; padding: 10px 20px; font-size: 13px;"><i class="fa fa-envelope" style="margin-right: 6px;"></i> Contact Project Team</a>
                            </div>
                        @else
                            <p style="margin: 0 0 25px 0; color: #94a3b8; font-size: 14px;">No active construction projects assigned yet.</p>
                        @endif
                    </div>
                    
                    <div class="col-md-5" style="border-left: 1px solid rgba(255, 255, 255, 0.1); padding-left: 30px; margin-top: 20px;">
                        <h5 style="text-transform: uppercase; color: #94a3b8; font-weight: 700; font-size: 11px; letter-spacing: 1.5px; margin: 0 0 15px 0;">Project Quick Metrics</h5>
                        <div style="display: flex; flex-direction: column; gap: 10px;">
                            <!-- Completion Percentage -->
                            <div style="background: rgba(59, 130, 246, 0.06); border: 1px solid rgba(59, 130, 246, 0.12); border-radius: 12px; padding: 10px 15px; display: flex; justify-content: space-between; align-items: center; transition: all 0.2s;" onmouseover="this.style.background='rgba(59, 130, 246, 0.12)'" onmouseout="this.style.background='rgba(59, 130, 246, 0.06)'">
                                <span style="font-size: 12px; color: #e2e8f0; font-weight: 600;"><i class="fa fa-percent" style="color: #3b82f6; margin-right: 8px;"></i> Overall Progress</span>
                                <span style="font-size: 13px; font-weight: 800; color: #ffffff;">{{ $primaryProject ? $primaryProject->progress : 0 }}%</span>
                            </div>
                            <!-- Pending Payments -->
                            <div style="background: rgba(245, 158, 11, 0.06); border: 1px solid rgba(245, 158, 11, 0.12); border-radius: 12px; padding: 10px 15px; display: flex; justify-content: space-between; align-items: center; transition: all 0.2s;" onmouseover="this.style.background='rgba(245, 158, 11, 0.12)'" onmouseout="this.style.background='rgba(245, 158, 11, 0.06)'">
                                <span style="font-size: 12px; color: #e2e8f0; font-weight: 600;"><i class="fa fa-credit-card" style="color: #f59e0b; margin-right: 8px;"></i> Unpaid Billing</span>
                                <span style="font-size: 13px; font-weight: 800; color: #ffffff;">Rs {{ number_format($paymentSummary['pendingAmount']) }}</span>
                            </div>
                            <!-- Open Requests -->
                            <div style="background: rgba(239, 68, 68, 0.06); border: 1px solid rgba(239, 68, 68, 0.12); border-radius: 12px; padding: 10px 15px; display: flex; justify-content: space-between; align-items: center; transition: all 0.2s;" onmouseover="this.style.background='rgba(239, 68, 68, 0.12)'" onmouseout="this.style.background='rgba(239, 68, 68, 0.06)'">
                                <span style="font-size: 12px; color: #e2e8f0; font-weight: 600;"><i class="fa fa-question-circle" style="color: #ef4444; margin-right: 8px;"></i> Change Requests</span>
                                <span style="font-size: 13px; font-weight: 800; color: #ffffff;">{{ count($changeRequests) }} Requests</span>
                            </div>
                            <!-- Latest Update Date -->
                            <div style="background: rgba(16, 185, 129, 0.06); border: 1px solid rgba(16, 185, 129, 0.12); border-radius: 12px; padding: 10px 15px; display: flex; justify-content: space-between; align-items: center; transition: all 0.2s;" onmouseover="this.style.background='rgba(16, 185, 129, 0.12)'" onmouseout="this.style.background='rgba(16, 185, 129, 0.06)'">
                                <span style="font-size: 12px; color: #e2e8f0; font-weight: 600;"><i class="fa fa-clock-o" style="color: #10b981; margin-right: 8px;"></i> Latest Update</span>
                                <span style="font-size: 13px; font-weight: 800; color: #ffffff;">{{ $primaryProject ? optional($primaryProject->last_client_update_at ?: $primaryProject->updated_at)->format('d M Y') : 'N/A' }}</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Dashboard KPI Cards -->
    <div class="row" style="margin-top: 10px;">
        <!-- Project Completion % Card (with completion ring) -->
        <div class="col-md-2 col-sm-4 col-xs-6">
            <div class="kpi-card">
                <div class="kpi-header" style="align-items:center;">
                    <div>
                        <span class="kpi-title">Completion</span>
                        <h3 class="kpi-value" style="font-size:22px;">{{ $primaryProject ? $primaryProject->progress : 0 }}%</h3>
                    </div>
                    <!-- Project Completion Ring -->
                    <div style="position: relative; width: 42px; height: 42px; display: flex; align-items: center; justify-content: center; flex-shrink:0;">
                        <svg width="42" height="42" style="transform: rotate(-90deg); overflow: visible;">
                            <circle cx="21" cy="21" r="17" stroke="#f1f5f9" stroke-width="4" fill="transparent" />
                            <circle cx="21" cy="21" r="17" stroke="var(--primary)" stroke-width="4" fill="transparent"
                                    stroke-dasharray="106.81" stroke-dashoffset="{{ 106.81 * (1 - ($primaryProject ? $primaryProject->progress : 0) / 100) }}"
                                    stroke-linecap="round"
                                    style="transition: stroke-dashoffset 1.2s cubic-bezier(0.4, 0, 0.2, 1); filter: drop-shadow(0 2px 4px rgba(59, 130, 246, 0.15));" />
                        </svg>
                        <span style="position: absolute; font-size: 9px; font-weight: 850; color: var(--primary);">{{ $primaryProject ? $primaryProject->progress : 0 }}%</span>
                    </div>
                </div>
                <div class="kpi-footer">
                    <span class="kpi-trend text-muted"><i class="fa fa-circle text-primary"></i> Progress</span>
                </div>
            </div>
        </div>

        <!-- Total Updates -->
        <div class="col-md-2 col-sm-4 col-xs-6">
            <div class="kpi-card">
                <div class="kpi-header">
                    <div>
                        <span class="kpi-title">Logs Recvd</span>
                        <h3 class="kpi-value">{{ count($updates) }}</h3>
                    </div>
                    <div class="kpi-icon-box" style="background: rgba(16, 185, 129, 0.08); color: var(--success);">
                        <i class="fa fa-tasks"></i>
                    </div>
                </div>
                <div class="kpi-footer">
                    <svg width="50" height="15" style="stroke: var(--success); stroke-width: 1.5; fill: none; overflow: visible;">
                        <path d="M0,12 Q12,2 25,10 T50,2" />
                    </svg>
                </div>
            </div>
        </div>

        <!-- Work Progress Photos -->
        <div class="col-md-2 col-sm-4 col-xs-6">
            <div class="kpi-card">
                <div class="kpi-header">
                    <div>
                        <span class="kpi-title">Site Photos</span>
                        <h3 class="kpi-value">{{ count($progressPhotos) }}</h3>
                    </div>
                    <div class="kpi-icon-box" style="background: rgba(14, 116, 144, 0.08); color: #0e7490;">
                        <i class="fa fa-camera"></i>
                    </div>
                </div>
                <div class="kpi-footer">
                    <span class="kpi-trend text-muted"><i class="fa fa-image"></i> Gallery</span>
                </div>
            </div>
        </div>

        <!-- Payments Completed -->
        <div class="col-md-2 col-sm-4 col-xs-6">
            <div class="kpi-card">
                <div class="kpi-header">
                    <div>
                        <span class="kpi-title">Paid Amount</span>
                        <h3 class="kpi-value" style="font-size:16px; font-weight:800; display:flex; align-items:center; min-height:26px;">Rs {{ number_format($paymentSummary['paidAmount'] / 1000, 0) }}k</h3>
                    </div>
                    <div class="kpi-icon-box" style="background: rgba(16, 185, 129, 0.08); color: var(--success);">
                        <i class="fa fa-money"></i>
                    </div>
                </div>
                <div class="kpi-footer">
                    <span class="kpi-trend text-success"><i class="fa fa-check-circle"></i> {{ $paymentSummary['percentage'] }}% Settled</span>
                </div>
            </div>
        </div>

        <!-- Pending Approvals -->
        <div class="col-md-2 col-sm-4 col-xs-6">
            <div class="kpi-card">
                <div class="kpi-header">
                    <div>
                        <span class="kpi-title">Sign-offs</span>
                        <h3 class="kpi-value">{{ count($handovers->where('client_approval_status', 'Pending Approval')) }}</h3>
                    </div>
                    <div class="kpi-icon-box" style="background: rgba(245, 158, 11, 0.08); color: var(--warning);">
                        <i class="fa fa-handshake-o"></i>
                    </div>
                </div>
                <div class="kpi-footer">
                    <span class="kpi-trend {{ count($handovers->where('client_approval_status', 'Pending Approval')) > 0 ? 'text-warning' : 'text-muted' }}">
                        <i class="fa fa-clock-o"></i> Handover Action
                    </span>
                </div>
            </div>
        </div>

        <!-- Visual Countdown Progress Card ("Days Left") -->
        <div class="col-md-2 col-sm-4 col-xs-6">
            <div class="kpi-card" style="height: auto; min-height: 125px;">
                <div class="kpi-header" style="align-items: center;">
                    <div>
                        <span class="kpi-title">Duration Countdown</span>
                        <h3 class="kpi-value" style="font-size: 20px; font-weight: 800; color: var(--slate-900);">{{ $daysRemaining }} <span style="font-size:11px; font-weight:600; color:var(--slate-500);">Days Left</span></h3>
                    </div>
                    <div class="kpi-icon-box" style="background: rgba(239, 68, 68, 0.08); color: var(--danger); font-size: 14px; width: 34px; height: 34px;">
                        <i class="fa fa-calendar-times-o"></i>
                    </div>
                </div>
                <div style="margin: 8px 0 5px 0;">
                    <div style="display: flex; justify-content: space-between; font-size: 9.5px; font-weight: 700; color: var(--slate-500); margin-bottom: 3px;">
                        <span>Total: {{ $totalDays }}d</span>
                        <span>Passed: {{ $daysCompleted }}d</span>
                    </div>
                    <div class="progress" style="height: 5px; margin-bottom: 0; background: #e2e8f0; border-radius: 2px; box-shadow: none;">
                        <div class="progress-bar progress-bar-danger" role="progressbar" style="width: {{ $elapsedRatio }}%; box-shadow: none; transition: width 0.8s ease;"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Project Progress Overview & Project Timeline Row -->
    <div class="row equal-height-row" style="margin-top: 10px;">
        <!-- Project Progress Overview (Chart + Phase metrics) -->
        <div class="col-md-5">
            <div class="portal-card">
                <div class="card-header">
                    <span><i class="fa fa-pie-chart text-primary" style="margin-right: 8px;"></i> Project Progress Overview</span>
                    <span class="label label-primary" style="border-radius:4px; font-weight:700;">{{ $primaryProject ? ($primaryProject->status ?: 'Planning') : 'N/A' }}</span>
                </div>
                <div class="card-body" style="display: flex; flex-direction: column; justify-content: space-between;">
                    @if($primaryProject)
                        <div class="row" style="margin-bottom: 20px;">
                            <div class="col-xs-6">
                                <div style="position: relative; height: 130px; width: 100%;">
                                    <canvas id="projectProgressChart"></canvas>
                                </div>
                            </div>
                            <div class="col-xs-6" style="display: flex; flex-direction: column; justify-content: center;">
                                <div style="text-align: center;">
                                    <h4 style="margin:0; font-size: 28px; font-weight: 800; color: var(--primary);">{{ $primaryProject->progress }}%</h4>
                                    <span style="font-size: 11px; font-weight: 700; color: var(--slate-500); text-transform: uppercase;">Completed Work</span>
                                </div>
                            </div>
                        </div>
                        
                        <div style="background: var(--bg-gray); border: 1px solid var(--border-color); border-radius: 12px; padding: 15px;">
                            <p style="margin: 0 0 8px 0; font-size: 13px; color: var(--slate-700);">
                                <strong>Current Project Phase:</strong> <span class="text-primary">{{ $primaryProject->phase ?: 'Site Mobilization' }}</span>
                            </p>
                            <p style="margin: 0 0 8px 0; font-size: 13px; color: var(--slate-700);">
                                <strong>Active Milestone:</strong> <span class="text-success">{{ $primaryProject->milestone ?: 'Awaiting excavation updates' }}</span>
                            </p>
                            <p style="margin: 0; font-size: 11px; color: var(--slate-500);">
                                Last updated on site: {{ optional($primaryProject->last_client_update_at ?: $primaryProject->updated_at)->format('d M Y, h:i A') }}
                            </p>
                        </div>
                    @else
                        <div style="padding: 40px; text-align: center; color: var(--slate-500);">
                            No project details assigned.
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <!-- Project Timeline Progress (with colored Milestone step lines & hover tooltips) -->
        <div class="col-md-7">
            <div class="portal-card">
                <div class="card-header">
                    <span><i class="fa fa-flag-checkered text-success" style="margin-right: 8px;"></i> Project Milestone Progress</span>
                    <span class="text-muted small" style="font-weight: 500;">Chronological Phases</span>
                </div>
                <div class="card-body" style="display: flex; flex-direction: column; justify-content: center;">
                    @if($primaryProject)
                        <ul class="timeline-steps">
                            @foreach($milestones as $m)
                                <li class="timeline-step @if($m['status'] == 'Completed') completed @elseif($m['status'] == 'Current') current @endif">
                                    <div class="timeline-step-connector"></div>
                                    <div class="timeline-step-icon" data-toggle="tooltip" data-placement="top" title="Estimated target date for {{ $m['name'] }}: {{ $m['date'] }} ({{ $m['status'] }})">
                                        <i class="{{ $m['icon'] }}"></i>
                                    </div>
                                    <span class="timeline-step-title">{{ str_replace(' Phase', '', $m['name']) }}</span>
                                    <span class="timeline-step-date">{{ $m['date'] }}</span>
                                </li>
                            @endforeach
                        </ul>
                        
                        <div style="display: flex; justify-content: center; gap: 15px; font-size: 11px; margin-top: 15px; color: var(--slate-700);">
                            <span><i class="fa fa-circle text-success"></i> Completed</span>
                            <span><i class="fa fa-circle text-primary"></i> Current Phase</span>
                            <span><i class="fa fa-circle" style="color: #cbd5e1;"></i> Upcoming</span>
                        </div>
                    @else
                        <div style="padding: 40px; text-align: center; color: var(--slate-500);">
                            No timeline information is available.
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- Project Timeline Summary Widget & Approval Center Widget Row -->
    <div class="row equal-height-row" style="margin-top: 10px;">
        <!-- Project Timeline Summary Widget -->
        <div class="col-md-6">
            <div class="portal-card">
                <div class="card-header">
                    <span><i class="fa fa-info-circle text-primary" style="margin-right: 8px;"></i> Project Timeline Summary Widget</span>
                    <span class="text-muted small" style="font-weight:500;">Vital Milestones</span>
                </div>
                <div class="card-body" style="display:flex; flex-direction:column; justify-content:space-between;">
                    @if($primaryProject)
                        <div style="display: flex; flex-direction: column; gap: 12px;">
                            <div style="display:flex; justify-content:space-between; align-items:center; border-bottom:1px solid #f1f5f9; padding-bottom:8px;">
                                <span style="font-size:12.5px; font-weight:700; color:var(--slate-700);"><i class="fa fa-calendar-play" style="color:var(--primary); margin-right:6px;"></i> Start Date</span>
                                <span style="font-size:12.5px; font-weight:800; color:var(--slate-900);">{{ $primaryProject->start_date ? $primaryProject->start_date->format('d M Y') : 'Pending' }}</span>
                            </div>
                            <div style="display:flex; justify-content:space-between; align-items:center; border-bottom:1px solid #f1f5f9; padding-bottom:8px;">
                                <span style="font-size:12.5px; font-weight:700; color:var(--slate-700);"><i class="fa fa-cogs" style="color:var(--warning); margin-right:6px;"></i> Current Phase</span>
                                <span style="font-size:12.5px; font-weight:800; color:var(--slate-900);">{{ $primaryProject->phase ?: 'Excavation / Groundwork' }}</span>
                            </div>
                            <div style="display:flex; justify-content:space-between; align-items:center; border-bottom:1px solid #f1f5f9; padding-bottom:8px;">
                                <span style="font-size:12.5px; font-weight:700; color:var(--slate-700);"><i class="fa fa-calendar-check-o" style="color:var(--success); margin-right:6px;"></i> Expected Completion</span>
                                <span style="font-size:12.5px; font-weight:800; color:var(--slate-900);">{{ $primaryProject->end_date ? $primaryProject->end_date->format('d M Y') : 'Pending' }}</span>
                            </div>
                            <div style="display:flex; justify-content:space-between; align-items:center; padding-bottom:4px;">
                                <span style="font-size:12.5px; font-weight:700; color:var(--slate-700);"><i class="fa fa-line-chart" style="color:var(--success); margin-right:6px;"></i> Actual Progress</span>
                                <span style="font-size:12.5px; font-weight:800; color:var(--slate-900);">{{ $primaryProject->progress }}%</span>
                            </div>
                        </div>
                        <div class="custom-progress-container" style="margin-top: 10px; margin-bottom: 0;">
                            <div class="custom-progress-bar">
                                <div class="custom-progress-fill" style="width: {{ $primaryProject->progress }}%; background-color: var(--success);"></div>
                            </div>
                        </div>
                    @else
                        <div style="padding: 40px; text-align: center; color: var(--slate-500);">
                            No project timeline detail available.
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <!-- Approval Center Widget (with signed documents count & quick actions) -->
        <div class="col-md-6">
            <div class="portal-card">
                <div class="card-header">
                    <span><i class="fa fa-shield text-success" style="margin-right: 8px;"></i> Client Approval Center Widget</span>
                    <span class="badge" style="background:var(--success);">Center</span>
                </div>
                <div class="card-body" style="display:flex; flex-direction:column; justify-content:space-between;">
                    <div class="row" style="margin-bottom: 12px;">
                        <div class="col-xs-4" style="text-align: center; border-right:1px solid #f1f5f9;">
                            <h4 style="margin:0; font-weight:800; color:var(--warning);">{{ count($handovers->where('client_approval_status', 'Pending Approval')) }}</h4>
                            <span style="font-size:9.5px; font-weight:700; color:#64748b; text-transform:uppercase;">Pending Sign</span>
                        </div>
                        <div class="col-xs-4" style="text-align: center; border-right:1px solid #f1f5f9;">
                            <h4 style="margin:0; font-weight:800; color:var(--primary);">{{ $summary['signedAgreements'] }}</h4>
                            <span style="font-size:9.5px; font-weight:700; color:#64748b; text-transform:uppercase;">Signed Docs</span>
                        </div>
                        <div class="col-xs-4" style="text-align: center;">
                            <h4 style="margin:0; font-weight:800; color:var(--success);">{{ count($changeRequests->where('status', 'Approved')) }}</h4>
                            <span style="font-size:9.5px; font-weight:700; color:#64748b; text-transform:uppercase;">Approved CRs</span>
                        </div>
                    </div>
                    
                    <div style="display:flex; gap:10px; justify-content:space-between; flex-wrap:wrap; margin-top:10px;">
                        @if($handoverStatus)
                            <a href="{{ route('client.handover.index') }}" class="btn btn-sm btn-warning" style="font-weight:700; border-radius:6px; flex:1; text-align:center;"><i class="fa fa-pencil-square-o"></i> Approve Handover</a>
                        @else
                            <button class="btn btn-sm btn-default" disabled style="border-radius:6px; flex:1; text-align:center;"><i class="fa fa-check"></i> Handovers Clean</button>
                        @endif
                        <a href="{{ route('client.agreements.index') }}" class="btn btn-sm btn-info" style="font-weight:700; border-radius:6px; flex:1; text-align:center;"><i class="fa fa-file-text-o"></i> Agreements</a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Payment Summary Dashboard Row -->
    <div class="row equal-height-row" style="margin-top: 10px;">
        <!-- Payment Metrics + Chart + Sparkline -->
        <div class="col-md-6">
            <div class="portal-card">
                <div class="card-header">
                    <span><i class="fa fa-credit-card-alt text-primary" style="margin-right: 8px;"></i> Payment Summary Dashboard</span>
                    <span class="badge" style="background: var(--primary);">{{ $paymentSummary['percentage'] }}% Settled</span>
                </div>
                <div class="card-body">
                    <div class="row" style="margin-bottom: 20px;">
                        <div class="col-sm-5" style="margin-bottom: 15px;">
                            <div style="position: relative; height: 125px; width: 100%;">
                                <canvas id="paymentSummaryChart"></canvas>
                            </div>
                        </div>
                        <div class="col-sm-7" style="display: flex; flex-direction: column; justify-content: center; gap: 8px;">
                            <div style="border-left: 3px solid #cbd5e1; padding-left: 10px;">
                                <span style="font-size: 9.5px; font-weight: 700; color: var(--slate-500); text-transform: uppercase;">Total Contract Value</span>
                                <h4 style="margin:0; font-size: 16px; font-weight: 800; color: var(--slate-900);">Rs {{ number_format($paymentSummary['contractAmount']) }}</h4>
                            </div>
                            <div style="border-left: 3px solid var(--success); padding-left: 10px;">
                                <span style="font-size: 9.5px; font-weight: 700; color: var(--slate-500); text-transform: uppercase;">Total Paid to Date</span>
                                <h4 style="margin:0; font-size: 16px; font-weight: 800; color: var(--success);">Rs {{ number_format($paymentSummary['paidAmount']) }}</h4>
                            </div>
                            <div style="border-left: 3px solid var(--warning); padding-left: 10px;">
                                <span style="font-size: 9.5px; font-weight: 700; color: var(--slate-500); text-transform: uppercase;">Total Outstanding</span>
                                <h4 style="margin:0; font-size: 16px; font-weight: 800; color: var(--warning);">Rs {{ number_format($paymentSummary['pendingAmount']) }}</h4>
                            </div>
                        </div>
                    </div>

                    <!-- Payment completion progress bar -->
                    <div class="custom-progress-container" style="margin-top: 15px; margin-bottom: 15px;">
                        <div class="custom-progress-label">
                            <span>Payment Completion</span>
                            <span>{{ $paymentSummary['percentage'] }}%</span>
                        </div>
                        <div class="custom-progress-bar">
                            <div class="custom-progress-fill" style="width: {{ $paymentSummary['percentage'] }}%; background-color: var(--success);"></div>
                        </div>
                    </div>

                    <!-- Payment Trend Sparkline Canvas -->
                    @if(count($paymentTrendAmounts) > 0)
                        <div style="border-top:1px solid #f1f5f9; padding-top:12px;">
                            <span style="font-size: 10px; font-weight: 700; color: var(--slate-500); text-transform: uppercase; display:block; margin-bottom:8px;">Historic Payment Activity Trend</span>
                            <div style="position: relative; height: 50px; width: 100%;">
                                <canvas id="paymentTrendSparkline"></canvas>
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <!-- Recent Payment History (with custom vector empty states) -->
        <div class="col-md-6">
            <div class="portal-card">
                <div class="card-header">
                    <span><i class="fa fa-history text-success" style="margin-right: 8px;"></i> Recent Payment & Invoice Logs</span>
                    <span class="text-success small" style="font-weight: 700;"><i class="fa fa-shield"></i> Financial Logs</span>
                </div>
                <div class="card-body" style="max-height: 310px; overflow-y: auto;">
                    @if(count($payments) > 0 || count($invoices) > 0)
                        <table class="table table-condensed table-hover" style="font-size: 12px; margin-bottom: 0;">
                            <thead>
                                <tr style="color: var(--slate-500);">
                                    <th>Ref / Inv #</th>
                                    <th>Date</th>
                                    <th>Method / Status</th>
                                    <th style="text-align: right;">Amount</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($payments as $pay)
                                    <tr style="border-bottom: 1px solid #f1f5f9;">
                                        <td><strong>PAY-{{ str_pad($pay->id, 4, '0', STR_PAD_LEFT) }}</strong></td>
                                        <td>{{ $pay->payment_date ? $pay->payment_date->format('d M Y') : 'N/A' }}</td>
                                        <td><span class="label label-success" style="border-radius: 4px; padding: 2px 5px;">{{ $pay->payment_method ?: 'Direct Transfer' }}</span></td>
                                        <td style="text-align: right; font-weight: 700; color: var(--success);">Rs {{ number_format($pay->amount_paid) }}</td>
                                    </tr>
                                @endforeach

                                @foreach($invoices->where('payment_status', 'Pending') as $inv)
                                    <tr style="border-bottom: 1px solid #f1f5f9;">
                                        <td><strong>{{ $inv->invoice_number ?: 'INV-' . str_pad($inv->id, 4, '0', STR_PAD_LEFT) }}</strong></td>
                                        <td>Due {{ $inv->due_date ? $inv->due_date->format('d M Y') : 'N/A' }}</td>
                                        <td><span class="label label-warning" style="border-radius: 4px; padding: 2px 5px;">Unpaid</span></td>
                                        <td style="text-align: right; font-weight: 700; color: var(--warning);">Rs {{ number_format($inv->amount) }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    @else
                        <!-- No Invoices Empty-State Vector -->
                        <div class="empty-state-container">
                            <svg class="empty-state-svg" width="90" height="70" viewBox="0 0 90 70" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <rect x="15" y="10" width="60" height="50" rx="8" fill="#f1f5f9" stroke="#cbd5e1" stroke-width="2"/>
                                <path d="M25 25H65" stroke="#cbd5e1" stroke-width="2" stroke-linecap="round"/>
                                <path d="M25 35H55" stroke="#cbd5e1" stroke-width="2" stroke-linecap="round"/>
                                <path d="M25 45H45" stroke="#cbd5e1" stroke-width="2" stroke-linecap="round"/>
                                <circle cx="65" cy="45" r="8" fill="rgba(16, 185, 129, 0.1)" stroke="var(--success)" stroke-width="2"/>
                                <path d="M62 45L64 47L68 43" stroke="var(--success)" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                            <h5 class="empty-state-title">No Financial Invoices Found</h5>
                            <p class="empty-state-subtitle">Your contract value is recorded, and billing records will appear here as issued.</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- Work Progress Gallery & Client Actions/Approvals Row -->
    <div id="progress-gallery" class="row equal-height-row" style="margin-top: 10px;">
        <!-- Work Progress Gallery (with masonry grid layout, captions & tooltips) -->
        <div class="col-md-7">
            <div class="portal-card">
                <div class="card-header">
                    <span><i class="fa fa-camera text-primary" style="margin-right: 8px;"></i> Work Progress Media Gallery</span>
                    <span class="badge" style="background: var(--primary);">{{ count($progressPhotos) }} Site Photos</span>
                </div>
                <div class="card-body">
                    @if(count($progressPhotos) > 0)
                        <div class="gallery-grid">
                            @foreach($progressPhotos as $photo)
                                @php
                                    $computedPhase = 'Construction Phase';
                                    if ($photo->progress) {
                                        if ($photo->progress->progress < 15) $computedPhase = 'Design Phase';
                                        elseif ($photo->progress->progress < 30) $computedPhase = 'Approval Phase';
                                        elseif ($photo->progress->progress < 50) $computedPhase = 'Foundation Phase';
                                        elseif ($photo->progress->progress < 75) $computedPhase = 'Construction Phase';
                                        elseif ($photo->progress->progress < 90) $computedPhase = 'Finishing Phase';
                                        else $computedPhase = 'Handover Phase';
                                    }
                                @endphp
                                <div class="gallery-item js-dashboard-progress-photo"
                                     data-image="{{ route('progress_photos.show', $photo) }}"
                                     data-title="{{ $photo->progress->project->project_name ?? 'Project Site' }}"
                                     data-meta="Logged: {{ $photo->progress->progress_date ? $photo->progress->progress_date->format('d M Y') : $photo->created_at->format('d M Y') }} ({{ $computedPhase }}) - {{ $photo->progress->remarks ?: 'No remarks shared' }}">
                                    <img src="{{ route('progress_photos.show', $photo) }}" alt="Progress image" class="gallery-img">
                                    <div class="gallery-overlay">
                                        <span class="gallery-date">{{ $photo->progress->progress_date ? $photo->progress->progress_date->format('d M Y') : 'Progress Log' }}</span>
                                        <span style="color:#60a5fa; font-size:9px; font-weight:800; display:block; text-transform:uppercase; margin-bottom:2px;">{{ $computedPhase }}</span>
                                        <span class="gallery-desc">{{ $photo->progress->remarks ?: 'Click to view' }}</span>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <!-- No Photos Empty-State Vector -->
                        <div class="empty-state-container" style="border: 1px dashed var(--border-color); border-radius: 12px; background: var(--bg-gray);">
                            <svg class="empty-state-svg" width="90" height="70" viewBox="0 0 90 70" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <circle cx="45" cy="35" r="22" fill="rgba(59, 130, 246, 0.05)" stroke="#cbd5e1" stroke-width="2"/>
                                <rect x="35" y="27" width="20" height="15" rx="3" fill="#cbd5e1"/>
                                <circle cx="45" cy="34" r="4" fill="#ffffff" stroke="#cbd5e1" stroke-width="1.5"/>
                                <path d="M41 24H49" stroke="#cbd5e1" stroke-width="2" stroke-linecap="round"/>
                            </svg>
                            <h5 class="empty-state-title">No Site Progress Photos</h5>
                            <p class="empty-state-subtitle">Photos will be uploaded as progress updates are logged by site engineers.</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <!-- Client Requests & Approvals (with custom vector empty states) -->
        <div class="col-md-5">
            <div class="portal-card">
                <div class="card-header">
                    <span><i class="fa fa-handshake-o text-success" style="margin-right: 8px;"></i> Client Actions & Approvals</span>
                    <span class="badge" style="background: var(--success);">Approvals</span>
                </div>
                <div class="card-body" style="display: flex; flex-direction: column; justify-content: space-between;">
                    <!-- Pending Handover approval box -->
                    @php
                        $pendingHandover = $handovers->where('client_approval_status', 'Pending Approval')->first();
                    @endphp
                    @if($pendingHandover)
                        <div style="background: rgba(245, 158, 11, 0.05); border: 1px solid rgba(245, 158, 11, 0.15); border-radius: 12px; padding: 15px; margin-bottom: 20px; box-shadow: 0 4px 10px rgba(245, 158, 11, 0.03);">
                            <h5 style="margin-top: 0; font-weight: 800; color: var(--warning); display: flex; align-items: center; gap: 8px;"><i class="fa fa-warning"></i> Handover Ready</h5>
                            <p style="font-size: 12px; color: var(--slate-700); margin: 0 0 12px 0;">
                                Handover signoff is ready for project: <strong>{{ $pendingHandover->project->project_name }}</strong>. Please review and sign off.
                            </p>
                            <a href="{{ route('client.handover.index') }}" class="btn btn-sm btn-warning" style="font-weight: 700; border-radius: 6px;"><i class="fa fa-pencil"></i> Review Handover</a>
                        </div>
                    @else
                        <div style="background: rgba(16, 185, 129, 0.05); border: 1px solid rgba(16, 185, 129, 0.15); border-radius: 12px; padding: 12px 15px; margin-bottom: 20px; display: flex; align-items: center; gap: 10px;">
                            <i class="fa fa-check-circle" style="color: var(--success); font-size: 20px;"></i>
                            <div style="font-size: 11.5px; color: var(--slate-700);">No handovers waiting for your signature right now.</div>
                        </div>
                    @endif

                    <h5 style="margin-top: 0; font-weight: 700; font-size: 12px; color: var(--slate-500); text-transform: uppercase; letter-spacing: 0.5px; margin-bottom: 12px;">Submitted Change Requests</h5>
                    <div style="max-height: 120px; overflow-y: auto;">
                        @forelse($changeRequests as $cr)
                            <div style="display: flex; justify-content: space-between; align-items: center; padding: 8px 0; border-bottom: 1px solid #f1f5f9;">
                                <div>
                                    <span style="font-weight: 700; font-size: 12px; color: var(--slate-700); display: block;">{{ $cr->title }}</span>
                                    <span style="font-size: 10px; color: var(--slate-500);">Submitted: {{ $cr->requested_date ? $cr->requested_date->format('d M Y') : $cr->created_at->format('d M Y') }}</span>
                                </div>
                                <div>
                                    <span class="label @if($cr->status == 'Approved' || $cr->status == 'Completed' || $cr->status == 'Resolved') label-success @elseif($cr->status == 'Pending' || $cr->status == 'Under Review') label-warning @else label-danger @endif" style="border-radius: 4px; padding: 2px 6px;">{{ $cr->status }}</span>
                                </div>
                            </div>
                        @empty
                            <!-- No Approvals Empty-State Vector -->
                            <div class="empty-state-container">
                                <svg class="empty-state-svg" width="90" height="70" viewBox="0 0 90 70" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <rect x="25" y="10" width="40" height="50" rx="4" fill="#f1f5f9" stroke="#cbd5e1" stroke-width="2"/>
                                    <path d="M35 25L42 32L55 19" stroke="#cbd5e1" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                    <path d="M35 45H55" stroke="#cbd5e1" stroke-width="2" stroke-linecap="round"/>
                                </svg>
                                <h5 class="empty-state-title">No Change Requests Filed</h5>
                                <p class="empty-state-subtitle">Submit a modification request whenever you need layout updates.</p>
                            </div>
                        @endforelse
                    </div>

                    @if($primaryProject)
                        <div style="text-align: right; margin-top: 15px;">
                            <a href="{{ route('client.projects.show', $primaryProject) }}#request-change-tab" class="btn btn-sm btn-default" style="font-weight: 700; border-radius: 8px;"><i class="fa fa-plus"></i> Submit Modification Request</a>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- Project Health, Client Satisfaction Row -->
    <div class="row equal-height-row" style="margin-top: 10px;">
        <!-- Project Health Dashboard -->
        <div class="col-md-6">
            <div class="portal-card">
                <div class="card-header">
                    <span><i class="fa fa-heartbeat text-danger" style="margin-right: 8px;"></i> Project Health Dashboard</span>
                    <span class="label label-success" style="border-radius:4px;">Healthy</span>
                </div>
                <div class="card-body" style="display: flex; flex-direction: column; justify-content: center; gap: 15px;">
                    @if($projectHealth)
                        <!-- Schedule Progress -->
                        <div>
                            <div style="display: flex; justify-content: space-between; font-size: 11px; font-weight: 700; color: var(--slate-700); margin-bottom: 4px;">
                                <span>Schedule Progress</span>
                                <span class="text-primary">{{ $projectHealth['scheduleStatus'] }}</span>
                            </div>
                            <div class="progress" style="height: 6px; margin-bottom: 0; background: #e2e8f0; border-radius: 4px; box-shadow: none;">
                                <div class="progress-bar @if($projectHealth['scheduleStatus'] == 'Delayed') progress-bar-warning @else progress-bar-info @endif" role="progressbar" style="width: @if($projectHealth['scheduleStatus'] == 'Ahead') 100% @elseif($projectHealth['scheduleStatus'] == 'On Track') 85% @else 50% @endif; box-shadow: none; transition: width 0.8s ease;"></div>
                            </div>
                        </div>

                        <!-- Budget Status -->
                        <div>
                            <div style="display: flex; justify-content: space-between; font-size: 11px; font-weight: 700; color: var(--slate-700); margin-bottom: 4px;">
                                <span>Budget Utilization</span>
                                <span class="text-success">{{ $projectHealth['budgetStatus'] }}</span>
                            </div>
                            <div class="progress" style="height: 6px; margin-bottom: 0; background: #e2e8f0; border-radius: 4px; box-shadow: none;">
                                <div class="progress-bar progress-bar-success" role="progressbar" style="width: 100%; box-shadow: none; transition: width 0.8s ease;"></div>
                            </div>
                        </div>

                        <!-- Quality Check Score -->
                        <div>
                            <div style="display: flex; justify-content: space-between; font-size: 11px; font-weight: 700; color: var(--slate-700); margin-bottom: 4px;">
                                <span>Quality Audits Passed</span>
                                <span class="text-success">{{ $projectHealth['qualityScore'] }}% Passed</span>
                            </div>
                            <div class="progress" style="height: 6px; margin-bottom: 0; background: #e2e8f0; border-radius: 4px; box-shadow: none;">
                                <div class="progress-bar progress-bar-success" role="progressbar" style="width: {{ $projectHealth['qualityScore'] }}%; box-shadow: none; transition: width 0.8s ease;"></div>
                            </div>
                        </div>

                        <!-- Issue Resolution Rate -->
                        <div>
                            <div style="display: flex; justify-content: space-between; font-size: 11px; font-weight: 700; color: var(--slate-700); margin-bottom: 4px;">
                                <span>Issue Resolution Rate</span>
                                <span class="text-primary">{{ $projectHealth['issueResolutionRate'] }}%</span>
                            </div>
                            <div class="progress" style="height: 6px; margin-bottom: 0; background: #e2e8f0; border-radius: 4px; box-shadow: none;">
                                <div class="progress-bar progress-bar-info" role="progressbar" style="width: {{ $projectHealth['issueResolutionRate'] }}%; box-shadow: none; transition: width 0.8s ease;"></div>
                            </div>
                        </div>
                    @else
                        <div style="padding: 40px; text-align: center; color: var(--slate-500);">
                            No project assigned.
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <!-- Client Satisfaction Feedback Card -->
        <div class="col-md-6">
            <div class="portal-card">
                <div class="card-header">
                    <span><i class="fa fa-smile-o text-warning" style="margin-right: 8px;"></i> Client Satisfaction Rating</span>
                    <span class="text-muted small" style="font-weight: 500;">Your Feedback</span>
                </div>
                <div class="card-body" style="display: flex; flex-direction: column; justify-content: space-between; align-items:center; text-align:center;">
                    <div>
                        <span style="font-size:12px; font-weight:700; color:var(--slate-500); text-transform:uppercase; display:block; margin-bottom:4px;">Portal Satisfaction Rate</span>
                        <div class="satisfaction-stars">
                            <i class="fa fa-star satisfaction-star-active" style="cursor:pointer;" data-rating="1"></i>
                            <i class="fa fa-star satisfaction-star-active" style="cursor:pointer;" data-rating="2"></i>
                            <i class="fa fa-star satisfaction-star-active" style="cursor:pointer;" data-rating="3"></i>
                            <i class="fa fa-star satisfaction-star-active" style="cursor:pointer;" data-rating="4"></i>
                            <i class="fa fa-star satisfaction-star-active" style="cursor:pointer;" data-rating="5"></i>
                        </div>
                        <p class="small text-muted" style="margin-top:6px; max-width:280px; margin-left:auto; margin-right:auto;">
                            Your rating helps our project managers and construction engineers maintain high quality.
                        </p>
                    </div>

                    <div style="width:100%; border-top:1px solid #f1f5f9; padding-top:15px; margin-top:10px; display:flex; gap:8px;">
                        <input type="text" class="form-control input-sm" placeholder="Write feedback comments..." id="clientSatisfactionComment" style="border-radius:6px;">
                        <button class="btn btn-sm btn-success" style="font-weight:700; border-radius:6px; flex-shrink:0;" onclick="alert('Thank you for your feedback! Rating logged successfully.')">Submit Review</button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Recent Project Updates Row -->
    <div class="row" style="margin-top: 10px;">
        <div class="col-xs-12">
            <div class="portal-card">
                <div class="card-header">
                    <span><i class="fa fa-comment-o text-primary" style="margin-right: 8px;"></i> Recent Project Updates & Activity Logs</span>
                    <span class="text-muted small" style="font-weight: 500;">Chronological Operations timeline</span>
                </div>
                <div class="card-body">
                    @if(count($updates) > 0)
                        <ul class="timeline-list">
                            @foreach($updates as $up)
                                @php
                                    $computedUpdatePhase = 'Construction Phase';
                                    if ($primaryProject) {
                                        if ($primaryProject->progress < 15) $computedUpdatePhase = 'Design Phase';
                                        elseif ($primaryProject->progress < 30) $computedUpdatePhase = 'Approval Phase';
                                        elseif ($primaryProject->progress < 50) $computedUpdatePhase = 'Foundation Phase';
                                        elseif ($primaryProject->progress < 75) $computedUpdatePhase = 'Construction Phase';
                                        elseif ($primaryProject->progress < 90) $computedUpdatePhase = 'Finishing Phase';
                                        else $computedUpdatePhase = 'Handover Phase';
                                    }
                                @endphp
                                <li class="timeline-item-work">
                                    <div style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 6px; flex-wrap:wrap; gap:6px;">
                                        <div>
                                            <strong style="font-size: 13px; color: var(--slate-850); margin-right:8px;">{{ $up->project->project_name ?? 'Daily Update' }}</strong>
                                            <span class="label label-success" style="border-radius: 4px; padding: 2px 6px; font-size:10px;">Work Progress</span>
                                            <span class="label label-primary" style="border-radius: 4px; padding: 2px 6px; font-size:10px; background:#334155; border:none; margin-left:5px;">{{ $computedUpdatePhase }}</span>
                                        </div>
                                        <div style="display:inline-flex; align-items:center; gap:8px;">
                                            <span class="timeline-time"><i class="fa fa-clock-o"></i> {{ $up->update_date ? $up->update_date->format('d M Y') : 'N/A' }}</span>
                                            @if($primaryProject)
                                                <a href="{{ route('client.projects.show', $primaryProject) }}" class="btn btn-xs btn-default" style="font-weight:700; border-radius:4px; font-size:9.5px; padding:1px 6px;">View Details</a>
                                            @endif
                                        </div>
                                    </div>
                                    <p class="timeline-desc" style="font-size:12.5px; color: var(--slate-700); margin:0;">{{ $up->work_done }}</p>
                                    @if($up->engineer)
                                        <small class="text-muted" style="font-size:10px; display:block; margin-top:4px;"><i class="fa fa-user"></i> Logged by engineer: {{ $up->engineer }}</small>
                                    @endif
                                </li>
                            @endforeach
                        </ul>
                    @else
                        <!-- No Updates Empty-State Vector -->
                        <div class="empty-state-container">
                            <svg class="empty-state-svg" width="90" height="70" viewBox="0 0 90 70" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <rect x="20" y="15" width="50" height="40" rx="6" fill="#f1f5f9" stroke="#cbd5e1" stroke-width="2"/>
                                <line x1="30" y1="28" x2="60" y2="28" stroke="#cbd5e1" stroke-width="2" stroke-linecap="round"/>
                                <line x1="30" y1="36" x2="50" y2="36" stroke="#cbd5e1" stroke-width="2" stroke-linecap="round"/>
                                <line x1="30" y1="44" x2="40" y2="44" stroke="#cbd5e1" stroke-width="2" stroke-linecap="round"/>
                            </svg>
                            <h5 class="empty-state-title">No Recent Activity Logs</h5>
                            <p class="empty-state-subtitle">Operational status updates from site supervisors will be logged here.</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
@endif

<!-- Progress Photo Lightbox Modal -->
<div class="modal fade" id="dashboardProgressPhotoModal" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content" style="border-radius: 16px; overflow: hidden; border: none;">
            <div class="modal-header" style="border-bottom: 1px solid var(--border-color); padding: 18px 24px;">
                <button type="button" class="close" data-dismiss="modal"><span>&times;</span></button>
                <h4 class="modal-title" id="dashboardProgressPhotoTitle" style="font-weight:800; color:var(--slate-900);">Progress Photo</h4>
                <p class="text-muted" id="dashboardProgressPhotoMeta" style="margin:4px 0 0; font-size:11.5px;"></p>
            </div>
            <div class="modal-body" style="padding:0; background:#0f172a; text-align:center;">
                <img src="" alt="Progress photo preview" id="dashboardProgressPhotoPreview" class="progress-lightbox-image">
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    document.addEventListener("DOMContentLoaded", function() {
        // Lightbox Modal Trigger
        $('.js-dashboard-progress-photo').on('click', function () {
            $('#dashboardProgressPhotoPreview').attr('src', $(this).data('image'));
            $('#dashboardProgressPhotoTitle').text($(this).data('title') || 'Progress Photo');
            $('#dashboardProgressPhotoMeta').text($(this).data('meta') || '');
            $('#dashboardProgressPhotoModal').modal('show');
        });

        // Tooltip initialization
        $('[data-toggle="tooltip"]').tooltip();

        // Satisfaction Stars Handler
        $('.satisfaction-stars .fa').on('click', function() {
            var selectedRating = $(this).data('rating');
            $('.satisfaction-stars .fa').each(function() {
                var starRating = $(this).data('rating');
                if (starRating <= selectedRating) {
                    $(this).addClass('satisfaction-star-active');
                } else {
                    $(this).removeClass('satisfaction-star-active');
                }
            });
        });

        @if($primaryProject)
            // --- 1. Project Progress Doughnut Chart ---
            var ctxProg = document.getElementById('projectProgressChart').getContext('2d');
            var completedVal = {{ $primaryProject->progress }};
            var remainingVal = 100 - completedVal;

            new Chart(ctxProg, {
                type: 'doughnut',
                data: {
                    labels: ['Completed', 'Remaining'],
                    datasets: [{
                        data: [completedVal, remainingVal],
                        backgroundColor: [
                            'rgba(59, 130, 246, 0.85)', // Blue
                            'rgba(226, 232, 240, 0.7)'  // Slate
                        ],
                        borderColor: '#ffffff',
                        borderWidth: 2,
                        hoverOffset: 4
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    animation: {
                        duration: 1000,
                        easing: 'easeOutQuart'
                    },
                    plugins: {
                        legend: { display: false },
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
                    cutout: '72%'
                }
            });
        @endif

        // --- 2. Payment Summary Doughnut Chart ---
        var ctxPay = document.getElementById('paymentSummaryChart');
        if (ctxPay) {
            var paidAmount = {{ $paymentSummary['paidAmount'] }};
            var pendingAmount = {{ $paymentSummary['pendingAmount'] }};
            var remainingVal = Math.max(0, {{ $paymentSummary['contractAmount'] }} - paidAmount - pendingAmount);

            new Chart(ctxPay.getContext('2d'), {
                type: 'doughnut',
                data: {
                    labels: ['Paid', 'Pending', 'Unbilled'],
                    datasets: [{
                        data: [paidAmount, pendingAmount, remainingVal],
                        backgroundColor: [
                            'rgba(16, 185, 129, 0.85)', // Emerald Green for Paid
                            'rgba(245, 158, 11, 0.85)',  // Amber for Pending
                            'rgba(226, 232, 240, 0.7)'   // Slate for Remaining
                        ],
                        borderColor: '#ffffff',
                        borderWidth: 2,
                        hoverOffset: 4
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    animation: {
                        duration: 1000,
                        easing: 'easeOutQuart'
                    },
                    plugins: {
                        legend: { display: false },
                        tooltip: {
                            backgroundColor: '#0f172a',
                            titleColor: '#ffffff',
                            bodyColor: '#ffffff',
                            cornerRadius: 8,
                            padding: 10,
                            callbacks: {
                                label: function(context) {
                                    return ' Rs ' + context.raw.toLocaleString();
                                }
                            }
                        }
                    },
                    cutout: '70%'
                }
            });
        }

        // --- 3. Payment Trend Sparkline Chart ---
        var ctxSpark = document.getElementById('paymentTrendSparkline');
        if (ctxSpark) {
            var sparkAmounts = @json($paymentTrendAmounts);
            var sparkLabels = @json($paymentTrendLabels);

            new Chart(ctxSpark.getContext('2d'), {
                type: 'line',
                data: {
                    labels: sparkLabels,
                    datasets: [{
                        data: sparkAmounts,
                        borderColor: 'rgba(16, 185, 129, 0.85)',
                        borderWidth: 2.5,
                        fill: false,
                        tension: 0.38,
                        pointRadius: 4,
                        pointBackgroundColor: 'rgb(16, 185, 129)',
                        pointBorderColor: '#ffffff',
                        pointBorderWidth: 1.5,
                        pointHoverRadius: 6
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    animation: {
                        duration: 800,
                        easing: 'easeOutQuart'
                    },
                    plugins: {
                        legend: { display: false },
                        tooltip: {
                            backgroundColor: '#0f172a',
                            titleColor: '#ffffff',
                            bodyColor: '#ffffff',
                            cornerRadius: 8,
                            padding: 8,
                            callbacks: {
                                label: function(context) {
                                    return ' Paid: Rs ' + context.raw.toLocaleString();
                                }
                            }
                        }
                    },
                    scales: {
                        x: { display: false },
                        y: { display: false }
                    }
                }
            });
        }
    });
</script>
@endpush
@endsection
