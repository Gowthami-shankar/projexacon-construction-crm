@extends('layout.app')

@section('title', 'Financial Control Center - ProjexaCon')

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
        background: radial-gradient(circle, rgba(16, 185, 129, 0.15) 0%, rgba(16, 185, 129, 0) 70%);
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
        background: radial-gradient(circle, rgba(59, 130, 246, 0.12) 0%, rgba(59, 130, 246, 0) 70%);
        pointer-events: none;
        animation: pulse-slow 12s infinite ease-in-out 2s;
    }

    .hero-pill-badge {
        background: rgba(16, 185, 129, 0.15);
        color: #34d399;
        border-radius: 30px;
        padding: 5px 14px;
        font-size: 11px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 1px;
        border: 1px solid rgba(16, 185, 129, 0.25);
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

    /* Timeline styling */
    .activity-timeline {
        position: relative;
        padding-left: 24px;
        margin-left: 10px;
    }

    .activity-timeline::before {
        content: "";
        position: absolute;
        left: 6px;
        top: 4px;
        bottom: 4px;
        width: 2px;
        background-color: var(--border-color);
    }

    .timeline-node {
        position: relative;
        margin-bottom: 20px;
        animation: timeline-fade-in 0.4s ease-out both;
    }

    .timeline-node:last-child {
        margin-bottom: 0;
    }

    .timeline-marker {
        position: absolute;
        left: -24px;
        top: 2px;
        width: 14px;
        height: 14px;
        border-radius: 50%;
        background-color: #ffffff;
        border: 3.5px solid var(--primary);
        display: flex;
        align-items: center;
        justify-content: center;
        z-index: 2;
    }

    .timeline-desc {
        font-size: 12.5px;
        color: var(--slate-700);
        line-height: 1.5;
        margin: 0;
    }

    /* Sticky Headers Tables */
    .sticky-table-container {
        max-height: 380px;
        overflow-y: auto;
    }

    .sticky-table th {
        position: sticky;
        top: 0;
        background-color: var(--bg-gray) !important;
        z-index: 5;
        box-shadow: 0 1px 0 var(--border-color);
    }

    /* Empty state layouts */
    .empty-state-container {
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        text-align: center;
        padding: 40px 20px;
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
</style>

@php
    $formatMoney = fn ($amount) => 'Rs ' . number_format((float) $amount, 2);
    $chartMax = max(abs($chartData['revenue']), abs($chartData['costs']), abs($chartData['profit']), abs($chartData['outstanding']), 1);
@endphp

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
                            <i class="fa fa-calculator"></i> Accountant Control
                        </span>
                        <span style="color: #94a3b8; font-size: 12px; font-weight: 500;">
                            <i class="fa fa-calendar"></i> {{ now()->format('l, F j, Y') }}
                        </span>
                    </div>
                    <h2 style="margin: 0 0 10px 0; font-weight: 800; font-size: 28px; letter-spacing: -0.5px; color:#ffffff; display: flex; align-items: center; gap: 10px;">
                        <i class="fa fa-calculator" style="color: var(--success);"></i> Financial Control Center
                    </h2>
                    <p style="margin: 0 0 25px 0; color: #cbd5e1; font-size: 13.5px; line-height: 1.6; max-width: 580px;">
                        Welcome back, {{ auth()->user()->name }}. Track and reconcile client invoices, manage direct labor/materials ledger items, check P&L growth, and run visual project financial statements in real time.
                    </p>
                    <div style="display: flex; gap: 12px; flex-wrap: wrap;">
                        <a href="{{ route('billing.index') }}" class="btn btn-primary" style="background: var(--primary); border: none; border-radius: 10px; font-weight: 700; padding: 10px 20px; font-size: 13px; box-shadow: 0 4px 14px rgba(59, 130, 246, 0.3);"><i class="fa fa-plus-circle" style="margin-right: 6px;"></i> Create Invoice</a>
                        <a href="#add-cost-ledger" class="btn btn-default" style="background: rgba(255, 255, 255, 0.08); border: 1px solid rgba(255, 255, 255, 0.15); color: #ffffff; border-radius: 10px; font-weight: 700; padding: 10px 20px; font-size: 13px;"><i class="fa fa-tags" style="margin-right: 6px;"></i> Add Cost Entry</a>
                    </div>
                </div>
                
                <div class="col-md-5" style="border-left: 1px solid rgba(255, 255, 255, 0.1); padding-left: 30px; margin-top: 20px;">
                    <h5 style="text-transform: uppercase; color: #94a3b8; font-weight: 700; font-size: 11px; letter-spacing: 1.5px; margin: 0 0 15px 0;">Financial KPI Summary</h5>
                    <div style="display: flex; flex-direction: column; gap: 10px;">
                        <!-- Total Revenue -->
                        <div style="background: rgba(16, 185, 129, 0.06); border: 1px solid rgba(16, 185, 129, 0.12); border-radius: 12px; padding: 10px 15px; display: flex; justify-content: space-between; align-items: center; transition: all 0.2s;" onmouseover="this.style.background='rgba(16, 185, 129, 0.12)'" onmouseout="this.style.background='rgba(16, 185, 129, 0.06)'">
                            <span style="font-size: 12px; color: #e2e8f0; font-weight: 600;"><i class="fa fa-money" style="color: var(--success); margin-right: 8px;"></i> Total Revenue</span>
                            <span style="font-size: 13px; font-weight: 800; color: #ffffff;">Rs {{ number_format($totalRevenue, 2) }}</span>
                        </div>
                        <!-- Outstanding Dues -->
                        <div style="background: rgba(245, 158, 11, 0.06); border: 1px solid rgba(245, 158, 11, 0.12); border-radius: 12px; padding: 10px 15px; display: flex; justify-content: space-between; align-items: center; transition: all 0.2s;" onmouseover="this.style.background='rgba(245, 158, 11, 0.12)'" onmouseout="this.style.background='rgba(245, 158, 11, 0.06)'">
                            <span style="font-size: 12px; color: #e2e8f0; font-weight: 600;"><i class="fa fa-clock-o" style="color: var(--warning); margin-right: 8px;"></i> Outstanding Dues</span>
                            <span style="font-size: 13px; font-weight: 800; color: #ffffff;">Rs {{ number_format($outstandingDues, 2) }}</span>
                        </div>
                        <!-- Net Profit -->
                        <div style="background: rgba(59, 130, 246, 0.06); border: 1px solid rgba(59, 130, 246, 0.12); border-radius: 12px; padding: 10px 15px; display: flex; justify-content: space-between; align-items: center; transition: all 0.2s;" onmouseover="this.style.background='rgba(59, 130, 246, 0.12)'" onmouseout="this.style.background='rgba(59, 130, 246, 0.06)'">
                            <span style="font-size: 12px; color: #e2e8f0; font-weight: 600;"><i class="fa fa-line-chart" style="color: var(--primary); margin-right: 8px;"></i> Net Profit</span>
                            <span style="font-size: 13px; font-weight: 800; color: #ffffff;">Rs {{ number_format($netProfit, 2) }}</span>
                        </div>
                        <!-- Pending Invoices -->
                        <div style="background: rgba(239, 68, 68, 0.06); border: 1px solid rgba(239, 68, 68, 0.12); border-radius: 12px; padding: 10px 15px; display: flex; justify-content: space-between; align-items: center; transition: all 0.2s;" onmouseover="this.style.background='rgba(239, 68, 68, 0.12)'" onmouseout="this.style.background='rgba(239, 68, 68, 0.06)'">
                            <span style="font-size: 12px; color: #e2e8f0; font-weight: 600;"><i class="fa fa-exclamation-circle" style="color: var(--danger); margin-right: 8px;"></i> Pending Invoices</span>
                            <span style="font-size: 13px; font-weight: 800; color: #ffffff;">{{ $invoicePendingCount }} Invoices</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Ledger Quick Filters form -->
<div class="portal-card">
    <div class="card-header"><i class="fa fa-filter text-primary"></i> Ledger Statement Filters</div>
    <div class="card-body">
        <form method="GET" action="{{ route('accountant') }}">
            <div class="row">
                <div class="col-md-4">
                    <div class="form-group">
                        <label>Filter Project</label>
                        <select name="project_id" class="form-control" style="border-radius:8px;">
                            <option value="">All Active Projects</option>
                            @foreach($projects as $project)
                                <option value="{{ $project->id }}" {{ (string) ($filters['project_id'] ?? '') === (string) $project->id ? 'selected' : '' }}>
                                    {{ $project->project_name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="form-group">
                        <label>Start Date</label>
                        <input type="date" name="start_date" value="{{ $filters['start_date'] ?? '' }}" class="form-control" style="border-radius:8px;">
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="form-group">
                        <label>End Date</label>
                        <input type="date" name="end_date" value="{{ $filters['end_date'] ?? '' }}" class="form-control" style="border-radius:8px;">
                    </div>
                </div>
                <div class="col-md-2">
                    <label>&nbsp;</label>
                    <button type="submit" class="btn btn-primary btn-block" style="border-radius:8px; font-weight:700;"><i class="fa fa-filter"></i> Apply Filter</button>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- Premium Summary Cards -->
<div class="row" style="margin-top: 10px;">
    <!-- Total Billed -->
    <!-- Total Billed (Blue) -->
    <div class="col-md-3 col-sm-6">
        <div class="kpi-card">
            <div class="kpi-card-content">
                <span class="kpi-card-title">Total Billed</span>
                <h3 class="kpi-card-value" style="font-size:18px !important;">Rs {{ number_format($totalBilled, 2) }}</h3>
                <span class="kpi-card-status">Invoiced Value</span>
            </div>
            <div class="kpi-card-icon-box kpi-icon-blue">
                <i class="fa fa-file-text-o"></i>
            </div>
        </div>
    </div>

    <!-- Revenue Received (Green) -->
    <div class="col-md-3 col-sm-6">
        <div class="kpi-card">
            <div class="kpi-card-content">
                <span class="kpi-card-title">Revenue Received</span>
                <h3 class="kpi-card-value" style="font-size:18px !important; color:#22c55e !important;">Rs {{ number_format($totalRevenue, 2) }}</h3>
                <span class="kpi-card-status">{{ $financialHealth['collectionRate'] }}% Collected</span>
            </div>
            <div class="kpi-card-icon-box kpi-icon-green">
                <i class="fa fa-money"></i>
            </div>
        </div>
    </div>

    <!-- Outstanding Dues (Orange) -->
    <div class="col-md-3 col-sm-6">
        <div class="kpi-card">
            <div class="kpi-card-content">
                <span class="kpi-card-title">Outstanding Dues</span>
                <h3 class="kpi-card-value" style="font-size:18px !important; color:#f97316 !important;">Rs {{ number_format($outstandingDues, 2) }}</h3>
                <span class="kpi-card-status">{{ $financialHealth['outstandingRate'] }}% Dues</span>
            </div>
            <div class="kpi-card-icon-box kpi-icon-orange">
                <i class="fa fa-clock-o"></i>
            </div>
        </div>
    </div>

    <!-- Net Profit / Loss (Green or Red) -->
    <div class="col-md-3 col-sm-6">
        <div class="kpi-card">
            <div class="kpi-card-content">
                <span class="kpi-card-title">Net Profit/Loss</span>
                <h3 class="kpi-card-value" style="font-size:18px !important; color: @if($netProfit >= 0) #22c55e @else #ef4444 @endif !important;">Rs {{ number_format($netProfit, 2) }}</h3>
                <span class="kpi-card-status">Margin: {{ $financialHealth['profitMargin'] }}%</span>
            </div>
            <div class="kpi-card-icon-box @if($netProfit >= 0) kpi-icon-green @else kpi-icon-red @endif">
                <i class="fa fa-line-chart"></i>
            </div>
        </div>
    </div>
</div>

<!-- Profit & Loss Summary Row -->
<div class="row equal-height-row" style="margin-top: 10px;">
    <!-- Profit & Loss progress indicators -->
    <div class="col-md-7">
        <div class="portal-card">
            <div class="card-header">
                <span><i class="fa fa-line-chart text-primary" style="margin-right: 8px;"></i> Profit & Loss Statement Summary</span>
                <span class="text-muted small" style="font-weight: 500;">Financial Metrics Breakdown</span>
            </div>
            <div class="card-body" style="display:flex; flex-direction:column; justify-content:space-between; padding-top:15px;">
                @foreach([
                    ['Total Revenue Collected', $chartData['revenue'], 'var(--success)', $formatMoney($chartData['revenue'])],
                    ['Direct Operating Costs', $chartData['costs'], 'var(--danger)', $formatMoney($chartData['costs'])],
                    ['Net Operating Profit / Loss', $chartData['profit'], 'var(--primary)', $formatMoney($chartData['profit'])],
                    ['Outstanding Accounts Receivable', $chartData['outstanding'], 'var(--warning)', $formatMoney($chartData['outstanding'])],
                ] as $row)
                    <div class="custom-progress-container" style="margin-bottom: 20px;">
                        <div class="custom-progress-label" style="font-size:12px;">
                            <span>{{ $row[0] }}</span>
                            <span style="color: {{ $row[2] }}">{{ $row[3] }}</span>
                        </div>
                        <div class="custom-progress-bar" style="height: 10px;">
                            <div class="custom-progress-fill" style="width: {{ max((abs($row[1]) / $chartMax) * 100, 6) }}%; background-color: {{ $row[2] }}; transition: width 0.8s ease;"></div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>

    <!-- Record Project Cost Form -->
    <div class="col-md-5">
        <div class="portal-card" id="add-cost-ledger">
            <div class="card-header">
                <span><i class="fa fa-plus-circle text-success" style="margin-right: 8px;"></i> Record direct Project Cost Entry</span>
                <span class="badge" style="background:var(--success);">Cost Ledger</span>
            </div>
            <div class="card-body">
                <form action="{{ route('accountant.costs.store') }}" method="POST">
                    @csrf
                    <div class="form-group">
                        <label style="font-size:12px; font-weight:700; color:var(--slate-700);">Active Project</label>
                        <select name="project_id" class="form-control" style="border-radius:8px;" required>
                            <option value="">Select Project</option>
                            @foreach($projects as $project)
                                <option value="{{ $project->id }}">{{ $project->project_name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="row">
                        <div class="col-sm-6">
                            <div class="form-group">
                                <label style="font-size:12px; font-weight:700; color:var(--slate-700);">Category</label>
                                <input type="text" name="category" class="form-control" style="border-radius:8px;" placeholder="Labor, Materials, Permits..." required>
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="form-group">
                                <label style="font-size:12px; font-weight:700; color:var(--slate-700);">Amount (Rs)</label>
                                <input type="number" step="0.01" min="0" name="amount" class="form-control" style="border-radius:8px;" required>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-sm-6">
                            <div class="form-group">
                                <label style="font-size:12px; font-weight:700; color:var(--slate-700);">Cost Date</label>
                                <input type="date" name="cost_date" class="form-control" style="border-radius:8px;" value="{{ now()->format('Y-m-d') }}" required>
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="form-group">
                                <label style="font-size:12px; font-weight:700; color:var(--slate-700);">Description</label>
                                <input type="text" name="description" class="form-control" style="border-radius:8px;" placeholder="Optional details...">
                            </div>
                        </div>
                    </div>
                    <button type="submit" class="btn btn-success" style="border-radius:10px; font-weight:700; margin-top:5px; box-shadow: 0 4px 10px rgba(16, 185, 129, 0.15); border:none; background:var(--success); padding: 8px 16px;">
                        <i class="fa fa-save"></i> Save Cost Entry
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Financial Charts Row (Bar + Line sparkline + Doughnut breakdown) -->
<div class="row equal-height-row" style="margin-top: 10px;">
    <!-- Revenue vs Outstanding Comparative Monthly Chart -->
    <div class="col-md-5">
        <div class="portal-card">
            <div class="card-header">
                <span><i class="fa fa-bar-chart text-primary" style="margin-right: 8px;"></i> Monthly Billing vs Collection</span>
                <span class="text-muted small" style="font-weight: 500;">Last 6 Months Comparison</span>
            </div>
            <div class="card-body">
                <div style="position: relative; height: 210px; width: 100%;">
                    <canvas id="revenueVsOutstandingBar"></canvas>
                </div>
            </div>
        </div>
    </div>

    <!-- Collection Wave curve -->
    <div class="col-md-4">
        <div class="portal-card">
            <div class="card-header">
                <span><i class="fa fa-line-chart text-success" style="margin-right: 8px;"></i> Collection Trend</span>
                <span class="text-success small" style="font-weight: 700;">Last 12 Months</span>
            </div>
            <div class="card-body">
                <div style="position: relative; height: 210px; width: 100%;">
                    <canvas id="paymentCollectionCurve"></canvas>
                </div>
            </div>
        </div>
    </div>

    <!-- Invoice Status Breakdown Doughnut -->
    <div class="col-md-3">
        <div class="portal-card">
            <div class="card-header">
                <span><i class="fa fa-pie-chart text-primary" style="margin-right: 8px;"></i> Invoice Statuses</span>
                <span class="badge" style="background: var(--primary);">Breakdown</span>
            </div>
            <div class="card-body" style="display:flex; flex-direction:column; justify-content:space-between; align-items:center;">
                <div style="position: relative; height: 150px; width: 100%;">
                    <canvas id="invoiceStatusBreakdownChart"></canvas>
                </div>
                <div style="display: flex; justify-content: center; gap: 10px; font-size: 9.5px; margin-top: 15px; flex-wrap: wrap;">
                    <span><i class="fa fa-circle" style="color: var(--success);"></i> Paid</span>
                    <span><i class="fa fa-circle" style="color: var(--warning);"></i> Pending</span>
                    <span><i class="fa fa-circle" style="color: var(--danger);"></i> Overdue</span>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Financial Health Scorecard & Financial Rankings Row -->
<div class="row equal-height-row" style="margin-top: 10px;">
    <!-- Health score progress meters -->
    <div class="col-md-6">
        <div class="portal-card">
            <div class="card-header">
                <span><i class="fa fa-heartbeat text-danger" style="margin-right: 8px;"></i> Financial Health Scorecard</span>
                <span class="label label-success" style="border-radius:4px; font-weight:700;"><i class="fa fa-shield"></i> Reconciled</span>
            </div>
            <div class="card-body" style="display: flex; flex-direction: column; justify-content: space-between; gap: 12px;">
                <!-- Collection Rate -->
                <div>
                    <div style="display: flex; justify-content: space-between; font-size: 11.5px; font-weight: 700; color: var(--slate-700); margin-bottom: 4px;">
                        <span>Invoice Collection Rate</span>
                        <span class="text-success">{{ $financialHealth['collectionRate'] }}%</span>
                    </div>
                    <div class="progress" style="height: 6px; margin-bottom: 0; background: #e2e8f0; border-radius: 4px; box-shadow: none;">
                        <div class="progress-bar progress-bar-success" role="progressbar" style="width: {{ $financialHealth['collectionRate'] }}%; box-shadow: none; transition: width 0.8s ease;"></div>
                    </div>
                </div>

                <!-- Outstanding Dues Ratio -->
                <div>
                    <div style="display: flex; justify-content: space-between; font-size: 11.5px; font-weight: 700; color: var(--slate-700); margin-bottom: 4px;">
                        <span>Outstanding Dues Ratio</span>
                        <span class="text-warning">{{ $financialHealth['outstandingRate'] }}%</span>
                    </div>
                    <div class="progress" style="height: 6px; margin-bottom: 0; background: #e2e8f0; border-radius: 4px; box-shadow: none;">
                        <div class="progress-bar progress-bar-warning" role="progressbar" style="width: {{ $financialHealth['outstandingRate'] }}%; box-shadow: none; transition: width 0.8s ease;"></div>
                    </div>
                </div>

                <!-- Net Profit Margin -->
                <div>
                    <div style="display: flex; justify-content: space-between; font-size: 11.5px; font-weight: 700; color: var(--slate-700); margin-bottom: 4px;">
                        <span>Net profit Margin Ratio</span>
                        <span class="text-primary">{{ $financialHealth['profitMargin'] }}%</span>
                    </div>
                    <div class="progress" style="height: 6px; margin-bottom: 0; background: #e2e8f0; border-radius: 4px; box-shadow: none;">
                        <div class="progress-bar progress-bar-info" role="progressbar" style="width: {{ max($financialHealth['profitMargin'], 0) }}%; box-shadow: none; transition: width 0.8s ease;"></div>
                    </div>
                </div>

                <!-- Recovery Score -->
                <div>
                    <div style="display: flex; justify-content: space-between; font-size: 11.5px; font-weight: 700; color: var(--slate-700); margin-bottom: 4px;">
                        <span>Payment Recovery Health Score</span>
                        <span class="text-success">{{ $financialHealth['recoveryScore'] }} / 100</span>
                    </div>
                    <div class="progress" style="height: 6px; margin-bottom: 0; background: #e2e8f0; border-radius: 4px; box-shadow: none;">
                        <div class="progress-bar progress-bar-success" role="progressbar" style="width: {{ $financialHealth['recoveryScore'] }}%; box-shadow: none; transition: width 0.8s ease;"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Financial Performance Cards (highest revenue/profit/client lists) -->
    <div class="col-md-6">
        <div class="portal-card">
            <div class="card-header">
                <span><i class="fa fa-trophy text-warning" style="margin-right: 8px;"></i> Financial Performance scorecards</span>
                <span class="text-muted small" style="font-weight: 500;">Rankings</span>
            </div>
            <div class="card-body" style="display: flex; flex-direction: column; justify-content: space-between; gap: 8px;">
                <!-- Highest Revenue Project -->
                <div style="display:flex; justify-content:space-between; align-items:center; border-bottom:1px solid #f1f5f9; padding-bottom:6px;">
                    <span style="font-size:12px; font-weight:700; color:var(--slate-700);"><i class="fa fa-star text-warning" style="margin-right:6px;"></i> Top Billed Project</span>
                    <span style="font-size:12px; font-weight:800; color:var(--slate-900);">
                        @if($rankings['highestRevenueProj'])
                            {{ $rankings['highestRevenueProj']['project']->project_name }} ({{ $formatMoney($rankings['highestRevenueProj']['paid']) }})
                        @else
                            N/A
                        @endif
                    </span>
                </div>
                
                <!-- Highest Profit Project -->
                <div style="display:flex; justify-content:space-between; align-items:center; border-bottom:1px solid #f1f5f9; padding-bottom:6px;">
                    <span style="font-size:12px; font-weight:700; color:var(--slate-700);"><i class="fa fa-line-chart text-success" style="margin-right:6px;"></i> Top Profit Project</span>
                    <span style="font-size:12px; font-weight:800; color:var(--slate-900);">
                        @if($rankings['highestProfitProj'])
                            {{ $rankings['highestProfitProj']['project']->project_name }} ({{ $formatMoney($rankings['highestProfitProj']['profit']) }})
                        @else
                            N/A
                        @endif
                    </span>
                </div>

                <!-- Largest Outstanding Payment -->
                <div style="display:flex; justify-content:space-between; align-items:center; border-bottom:1px solid #f1f5f9; padding-bottom:6px;">
                    <span style="font-size:12px; font-weight:700; color:var(--slate-700);"><i class="fa fa-warning text-danger" style="margin-right:6px;"></i> Top Outstanding Invoice</span>
                    <span style="font-size:12px; font-weight:800; color:var(--danger);">
                        @if($rankings['largestOutstandingInvoice'])
                            {{ $rankings['largestOutstandingInvoice']['invoice']->invoice_number ?: 'INV-'.$rankings['largestOutstandingInvoice']['invoice']->id }} ({{ $formatMoney($rankings['largestOutstandingInvoice']['balance']) }})
                        @else
                            N/A
                        @endif
                    </span>
                </div>

                <!-- Top Paying Client -->
                <div style="display:flex; justify-content:space-between; align-items:center; padding-bottom:2px;">
                    <span style="font-size:12px; font-weight:700; color:var(--slate-700);"><i class="fa fa-user text-primary" style="margin-right:6px;"></i> Top Paying Client</span>
                    <span style="font-size:12px; font-weight:800; color:var(--slate-900);">{{ $rankings['topClientName'] }} ({{ $formatMoney($rankings['topClientPaid']) }})</span>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Project-wise Cost & Revenue Report (Sticky Table with Export tool) -->
<div class="portal-card">
    <div class="card-header">
        <span><i class="fa fa-building text-primary" style="margin-right: 8px;"></i> Project-wise Cost & Revenue Report</span>
        <button class="btn btn-xs btn-default" onclick="window.print()" style="font-weight:700; border-radius:4px;"><i class="fa fa-print"></i> Export / Print Statement</button>
    </div>
    <div class="card-body">
        <div style="margin-bottom: 12px; display:flex; justify-content:flex-end;">
            <input type="text" id="projectReportSearch" class="form-control input-sm" placeholder="Search project report..." style="width: 220px; border-radius:6px;">
        </div>
        <div class="table-responsive sticky-table-container">
            <table class="table table-striped table-hover sticky-table" id="projectReportTable">
                <thead>
                    <tr style="color: var(--slate-500);">
                        <th>Project Name</th>
                        <th>Client Target</th>
                        <th style="text-align: right;">Budget Value</th>
                        <th style="text-align: right;">Billed Amt</th>
                        <th style="text-align: right;">Received Amt</th>
                        <th style="text-align: right;">Cost Ledger</th>
                        <th style="text-align: right;">Outstanding</th>
                        <th style="text-align: right;">Net Profit/Loss</th>
                        <th style="text-align: right;">Margin</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($projectReports as $report)
                        <tr>
                            <td><strong>{{ $report['project']->project_name }}</strong></td>
                            <td>{{ $report['project']->client->name ?? '-' }}</td>
                            <td style="text-align: right;">{{ $formatMoney($report['budget']) }}</td>
                            <td style="text-align: right;">{{ $formatMoney($report['billed']) }}</td>
                            <td style="text-align: right; font-weight:700; color:var(--success);">{{ $formatMoney($report['paid']) }}</td>
                            <td style="text-align: right; color:var(--danger);">{{ $formatMoney($report['costs']) }}</td>
                            <td style="text-align: right; color:var(--warning);">{{ $formatMoney($report['outstanding']) }}</td>
                            <td style="text-align: right;">
                                <span class="label {{ $report['profit'] >= 0 ? 'label-success' : 'label-danger' }}" style="border-radius:4px; padding:2px 6px;">
                                    {{ $formatMoney($report['profit']) }}
                                </span>
                            </td>
                            <td style="text-align: right; font-weight:700;">{{ $report['margin'] }}%</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" class="text-center text-muted" style="padding:30px;">No project financial accounts found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Payment Reconciliation & Financial Activity Timeline Row -->
<div class="row equal-height-row" style="margin-top: 10px;">
    <!-- Payment Reconciliation Table with status counters -->
    <div class="col-md-8">
        <div class="portal-card">
            <div class="card-header">
                <span><i class="fa fa-check-square-o text-success" style="margin-right: 8px;"></i> Payment Reconciliation & Outstanding Invoices</span>
                <div style="display:inline-flex; gap:6px;">
                    <span class="label label-success" style="border-radius:4px;">Reconciled: {{ count($reconciliation->where('status', 'Reconciled')) }}</span>
                    <span class="label label-warning" style="border-radius:4px;">Pending: {{ count($reconciliation->where('status', 'Pending')) }}</span>
                    <span class="label label-danger" style="border-radius:4px;">Overdue: {{ count($reconciliation->where('status', 'Overdue')) }}</span>
                </div>
            </div>
            <div class="card-body">
                <div class="table-responsive sticky-table-container" style="max-height: 250px;">
                    <table class="table table-striped table-hover sticky-table" style="font-size:12px;">
                        <thead>
                            <tr style="color: var(--slate-500);">
                                <th>Invoice</th>
                                <th>Project Name</th>
                                <th>Due Date</th>
                                <th style="text-align: right;">Total Amount</th>
                                <th style="text-align: right;">Total Paid</th>
                                <th style="text-align: right;">Remaining Balance</th>
                                <th style="text-align: center;">Reconciliation Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($reconciliation as $row)
                                <tr>
                                    <td><strong>{{ $row['invoice']->invoice_number ?: 'INV-' . str_pad($row['invoice']->id, 4, '0', STR_PAD_LEFT) }}</strong></td>
                                    <td>{{ $row['invoice']->project->project_name ?? '-' }}</td>
                                    <td>{{ $row['invoice']->due_date ? $row['invoice']->due_date->format('d M Y') : '-' }}</td>
                                    <td style="text-align: right;">{{ $formatMoney($row['invoice']->amount) }}</td>
                                    <td style="text-align: right; color:var(--success); font-weight:700;">{{ $formatMoney($row['paid']) }}</td>
                                    <td style="text-align: right; color:var(--warning); font-weight:700;">{{ $formatMoney($row['balance']) }}</td>
                                    <td style="text-align: center;">
                                        <span class="label @if($row['status'] === 'Reconciled') label-success @elseif($row['status'] === 'Overdue') label-danger @else label-warning @endif" style="border-radius: 4px; padding:2px 6px;">
                                            {{ $row['status'] }}
                                        </span>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="text-center text-muted" style="padding: 25px;">No outstanding client invoices found.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Financial Activity Timeline -->
    <div class="col-md-4">
        <div class="portal-card">
            <div class="card-header">
                <span><i class="fa fa-history text-primary" style="margin-right: 8px;"></i> Recent Financial Activity Timeline</span>
                <span class="text-muted small" style="font-weight: 500;">Control Feed</span>
            </div>
            <div class="card-body" style="max-height: 290px; overflow-y: auto;">
                @if(count($recentFinancialActivity) > 0)
                    <div class="activity-timeline">
                        @foreach($recentFinancialActivity as $act)
                            <div class="timeline-node">
                                <div class="timeline-marker" style="border-color: {{ $act['color'] }};"></div>
                                <div class="timeline-desc">
                                    <div style="display:flex; justify-content:space-between; margin-bottom: 2px;">
                                        <strong style="font-size: 11.5px; color:var(--slate-800);">{{ $act['title'] }}</strong>
                                        <span style="font-size: 10px; color: var(--slate-500);"><i class="fa fa-clock-o"></i> {{ $act['time'] ? $act['time']->diffForHumans() : 'N/A' }}</span>
                                    </div>
                                    <p style="margin:0; font-size:11px; color:var(--slate-700);">{{ $act['message'] }}</p>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="text-muted text-center" style="padding:40px 0;">
                        <i class="fa fa-history" style="font-size: 24px; color: #cbd5e1; display: block; margin-bottom: 8px;"></i>
                        No recent financial events logged.
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>

<!-- Project Cost Ledger (with categories & running cost total) -->
<div class="portal-card">
    <div class="card-header">
        <span><i class="fa fa-tags text-primary" style="margin-right: 8px;"></i> Project direct Cost Ledger Book</span>
        <span class="badge" style="background: var(--danger);">Costs sum: {{ $formatMoney($totalCosts) }}</span>
    </div>
    <div class="card-body">
        <div style="margin-bottom: 12px; display:flex; justify-content:flex-end;">
            <input type="text" id="costLedgerSearch" class="form-control input-sm" placeholder="Quick search cost ledger..." style="width: 220px; border-radius:6px;">
        </div>
        <div class="table-responsive sticky-table-container" style="max-height: 280px;">
            <table class="table table-striped table-hover sticky-table" id="costLedgerTable">
                <thead>
                    <tr style="color: var(--slate-500);">
                        <th>Ledger Date</th>
                        <th>Project Target</th>
                        <th>Category Heading</th>
                        <th>Ledger Description</th>
                        <th style="text-align: right;">Debit Amount</th>
                        <th class="text-right">Ledger Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($costs as $cost)
                        <tr>
                            <td>{{ $cost->cost_date ? $cost->cost_date->format('d M Y') : '-' }}</td>
                            <td><strong>{{ $cost->project->project_name ?? '-' }}</strong></td>
                            <td>
                                <span class="label label-default" style="background:#475569; border-radius:4px; font-weight:700; padding:2px 6px;">
                                    <i class="fa fa-tag"></i> {{ $cost->category }}
                                </span>
                            </td>
                            <td>{{ $cost->description ?: '-' }}</td>
                            <td style="text-align: right; font-weight:700; color:var(--danger);">{{ $formatMoney($cost->amount) }}</td>
                            <td class="text-right">
                                <form action="{{ route('accountant.costs.destroy', $cost) }}" method="POST" style="display:inline-block;" onsubmit="return confirm('Delete this cost ledger item?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-xs" style="border-radius:4px;">
                                        <i class="fa fa-trash"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6">
                                <!-- Cost Ledger Empty-State Vector -->
                                <div class="empty-state-container">
                                    <svg class="empty-state-svg" width="90" height="70" viewBox="0 0 90 70" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <rect x="25" y="10" width="40" height="50" rx="4" fill="#f1f5f9" stroke="#cbd5e1" stroke-width="2"/>
                                        <path d="M35 25H55" stroke="#cbd5e1" stroke-width="2" stroke-linecap="round"/>
                                        <path d="M35 35H55" stroke="#cbd5e1" stroke-width="2" stroke-linecap="round"/>
                                        <circle cx="45" cy="50" r="5" fill="rgba(239, 68, 68, 0.1)" stroke="var(--danger)" stroke-width="1.5"/>
                                    </svg>
                                    <h5 class="empty-state-title">No Cost Entries Recorded</h5>
                                    <p class="empty-state-subtitle">Use the cost recorder above to log labor, materials, or permit fees.</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    document.addEventListener("DOMContentLoaded", function() {
        // --- 1. Project Report Search Filter ---
        $('#projectReportSearch').on('keyup', function() {
            var val = $(this).val().toLowerCase();
            $('#projectReportTable tbody tr').filter(function() {
                $(this).toggle($(this).text().toLowerCase().indexOf(val) > -1);
            });
        });

        // --- 2. Cost Ledger Search Filter ---
        $('#costLedgerSearch').on('keyup', function() {
            var val = $(this).val().toLowerCase();
            $('#costLedgerTable tbody tr').filter(function() {
                $(this).toggle($(this).text().toLowerCase().indexOf(val) > -1);
            });
        });

        // --- 3. Comparative Billing vs Collection Chart (Bar) ---
        var ctxBar = document.getElementById('revenueVsOutstandingBar').getContext('2d');
        var barLabels = @json($revenueVsOutstandingLabels);
        var revData = @json($revenueChartData);
        var outData = @json($outstandingChartData);

        new Chart(ctxBar, {
            type: 'bar',
            data: {
                labels: barLabels,
                datasets: [
                    {
                        label: 'Revenue',
                        data: revData,
                        backgroundColor: 'rgba(16, 185, 129, 0.85)', // Emerald Green
                        borderColor: 'rgb(16, 185, 129)',
                        borderWidth: 1.5,
                        borderRadius: 4
                    },
                    {
                        label: 'Outstanding',
                        data: outData,
                        backgroundColor: 'rgba(245, 158, 11, 0.85)', // Amber Orange
                        borderColor: 'rgb(245, 158, 11)',
                        borderWidth: 1.5,
                        borderRadius: 4
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                animation: {
                    duration: 1000,
                    easing: 'easeOutQuart'
                },
                plugins: {
                    legend: {
                        position: 'top',
                        labels: {
                            boxWidth: 12,
                            color: '#64748b',
                            font: { family: 'Inter, sans-serif', size: 10.5, weight: '600' }
                        }
                    },
                    tooltip: {
                        backgroundColor: '#0f172a',
                        titleColor: '#ffffff',
                        bodyColor: '#ffffff',
                        cornerRadius: 8,
                        padding: 10,
                        callbacks: {
                            label: function(context) {
                                return ' ' + context.dataset.label + ': Rs ' + context.raw.toLocaleString();
                            }
                        }
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            color: '#64748b',
                            font: { family: 'Inter, sans-serif', size: 10.5 },
                            callback: function(value) {
                                if (value >= 1000) return 'Rs ' + (value/1000).toFixed(0) + 'k';
                                return 'Rs ' + value;
                            }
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

        // --- 4. Payment Collection History sparkline Curve (Line) ---
        var ctxCurve = document.getElementById('paymentCollectionCurve').getContext('2d');
        var curveLabels = @json($collectionLabels);
        var curveData = @json($collectionData);

        var curveGradient = ctxCurve.createLinearGradient(0, 0, 0, 180);
        curveGradient.addColorStop(0, 'rgba(16, 185, 129, 0.3)');
        curveGradient.addColorStop(1, 'rgba(16, 185, 129, 0.00)');

        new Chart(ctxCurve, {
            type: 'line',
            data: {
                labels: curveLabels,
                datasets: [{
                    label: 'Payment Collected',
                    data: curveData,
                    fill: true,
                    backgroundColor: curveGradient,
                    borderColor: 'rgb(16, 185, 129)',
                    borderWidth: 2.5,
                    pointBackgroundColor: 'rgb(16, 185, 129)',
                    pointBorderColor: '#ffffff',
                    pointBorderWidth: 1.5,
                    pointRadius: 3.5,
                    tension: 0.38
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
                                return ' Collected: Rs ' + context.raw.toLocaleString();
                            }
                        }
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            color: '#64748b',
                            font: { family: 'Inter, sans-serif', size: 10.5 },
                            callback: function(value) {
                                if (value >= 1000) return 'Rs ' + (value/1000).toFixed(0) + 'k';
                                return 'Rs ' + value;
                            }
                        },
                        grid: { color: '#f1f5f9' }
                    },
                    x: {
                        ticks: {
                            color: '#64748b',
                            font: { family: 'Inter, sans-serif', size: 9.5 }
                        },
                        grid: { display: false }
                    }
                }
            }
        });

        // --- 5. Invoice Status Doughnut Chart ---
        var ctxStatus = document.getElementById('invoiceStatusBreakdownChart').getContext('2d');
        var paidCount = {{ $invoicePaidCount }};
        var pendingCount = {{ $invoicePendingCount }};
        var overdueCount = {{ $invoiceOverdueCount }};

        new Chart(ctxStatus, {
            type: 'doughnut',
            data: {
                labels: ['Paid', 'Pending', 'Overdue'],
                datasets: [{
                    data: [paidCount, pendingCount, overdueCount],
                    backgroundColor: [
                        'rgba(16, 185, 129, 0.85)', // Emerald Green
                        'rgba(245, 158, 11, 0.85)',  // Amber Orange
                        'rgba(239, 68, 68, 0.85)'    // Rose Red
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
                                var total = paidCount + pendingCount + overdueCount;
                                var val = context.raw;
                                var pct = total > 0 ? ((val / total) * 100).toFixed(1) + '%' : '0%';
                                return ' ' + context.label + ': ' + val + ' Invoices (' + pct + ')';
                            }
                        }
                    }
                },
                cutout: '72%'
            }
        });
    });
</script>
@endpush
@endsection
