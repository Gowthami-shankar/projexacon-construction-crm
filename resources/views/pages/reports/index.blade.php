@extends('layout.app')

@section('title', 'Reports & Exports - ProjexaCon')

@push('styles')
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

    @keyframes bar-in { from { width: 0; } }



    /* ── Filter panel ── */
    .filter-panel {
        background: #fff;
        border: 1px solid var(--border);
        border-radius: 14px;
        padding: 20px 22px;
        margin-bottom: 22px;
        box-shadow: 0 4px 15px rgba(0,0,0,.025);
    }
    .filter-panel .filter-title {
        font-size: 13px; font-weight: 700; color: var(--slate-800);
        margin: 0 0 16px; padding-bottom: 12px;
        border-bottom: 1px solid var(--border);
        display: flex; align-items: center; gap: 8px;
    }
    .filter-panel label {
        font-size: 11px; font-weight: 700; color: var(--slate-600);
        text-transform: uppercase; letter-spacing: .4px; margin-bottom: 5px; display: block;
    }
    .filter-panel .form-control {
        border: 1px solid var(--border);
        border-radius: 8px;
        font-size: 12.5px;
        height: 34px;
        color: var(--slate-800);
        box-shadow: none;
        transition: border-color .2s;
    }
    .filter-panel .form-control:focus { border-color: var(--primary); outline: none; box-shadow: 0 0 0 3px rgba(59,130,246,.12); }

    /* ── Section box ── */
    .section-box {
        background: #fff;
        border: 1px solid var(--border);
        border-radius: 14px;
        box-shadow: 0 4px 15px rgba(0,0,0,.025);
        margin-bottom: 22px;
        overflow: hidden;
    }
    .section-box .sb-header {
        border-bottom: 1px solid var(--border);
        padding: 14px 20px;
        font-weight: 700; font-size: 13.5px; color: var(--slate-900);
        display: flex; align-items: center; justify-content: space-between;
    }
    .section-box .sb-body { padding: 20px; }

    /* ── Equal-height columns ── */
    .ehr { display: flex; flex-wrap: wrap; }
    @media(max-width: 991px) { .ehr { display: block; } }
    .ehr > [class*="col-"] { display: flex; flex-direction: column; }
    .ehr .section-box { flex: 1; }

    /* ── Report table ── */
    .report-table { font-size: 12px; margin: 0; width: 100%; }
    .report-table thead th {
        background: var(--bg-gray) !important;
        font-weight: 700; font-size: 10.5px;
        text-transform: uppercase; letter-spacing: .4px;
        color: var(--slate-600); padding: 10px 14px;
        border-bottom: 1px solid var(--border);
        white-space: nowrap;
    }
    .report-table tbody td {
        padding: 9px 14px; border-bottom: 1px solid #f8fafc;
        color: var(--slate-700); vertical-align: middle;
    }
    .report-table tbody tr:last-child td { border-bottom: none; }
    .report-table tbody tr:hover td { background: var(--bg-gray); }

    /* ── Export action bar ── */
    .export-bar {
        background: linear-gradient(135deg, #1e293b 0%, #0f172a 100%);
        border-radius: 14px; padding: 16px 22px;
        display: flex; align-items: center; justify-content: space-between;
        flex-wrap: wrap; gap: 12px; margin-bottom: 22px;
        border: 1px solid rgba(255,255,255,.07);
    }
    .export-bar .export-info { color: #e2e8f0; }
    .export-bar .export-info strong { font-size: 14px; font-weight: 700; display: block; color: #fff; }
    .export-bar .export-info span  { font-size: 11.5px; color: #94a3b8; }
    .export-bar .export-btns { display: flex; gap: 8px; flex-wrap: wrap; }

    /* Badge */
    .sbadge {
        display: inline-block; padding: 2px 9px;
        border-radius: 5px; font-size: 10px; font-weight: 700;
    }

    /* Chart legend */
    .chart-legend { display: flex; gap: 16px; flex-wrap: wrap; margin-top: 14px; justify-content: center; }
    .legend-dot   { width: 10px; height: 10px; border-radius: 50%; display: inline-block; margin-right: 5px; }
</style>
@endpush

@section('content')
@php $query = request()->query(); @endphp

{{-- ── Page header ── --}}
@include('partials.page-header', [
    'title'    => 'Reports & Exports',
    'icon'     => 'fa-bar-chart',
    'subtitle' => 'Filter, analyse, print and export CRM reports.',
    'actions'  => '',
])

{{-- ── KPI Summary Row ── --}}
<div class="row" style="margin-top: 6px;">

    <div class="col-md-2 col-sm-4 col-xs-6">
        <div class="kpi-card">
            <div class="kpi-card-content">
                <span class="kpi-card-title">Total Projects</span>
                <h3 class="kpi-card-value">{{ $analytics['totalProjects'] }}</h3>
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
                <span class="kpi-card-title">Active Projects</span>
                <h3 class="kpi-card-value" style="color: #3b82f6 !important;">{{ $analytics['activeProjects'] }}</h3>
                <span class="kpi-card-status">In Progress</span>
            </div>
            <div class="kpi-card-icon-box kpi-icon-blue">
                <i class="fa fa-spinner"></i>
            </div>
        </div>
    </div>

    <div class="col-md-2 col-sm-4 col-xs-6">
        <div class="kpi-card">
            <div class="kpi-card-content">
                <span class="kpi-card-title">Completed</span>
                <h3 class="kpi-card-value" style="color: #22c55e !important;">{{ $analytics['completedProjects'] }}</h3>
                <span class="kpi-card-status">Delivered</span>
            </div>
            <div class="kpi-card-icon-box kpi-icon-green">
                <i class="fa fa-check-circle"></i>
            </div>
        </div>
    </div>

    <div class="col-md-3 col-sm-6 col-xs-6">
        <div class="kpi-card">
            <div class="kpi-card-content">
                <span class="kpi-card-title">Pending Payments</span>
                <h3 class="kpi-card-value" style="color: #f97316 !important; font-size: 18px !important;">
                    Rs {{ number_format((float) $analytics['pendingPayments'], 0) }}
                </h3>
                <span class="kpi-card-status">Awaiting</span>
            </div>
            <div class="kpi-card-icon-box kpi-icon-orange">
                <i class="fa fa-clock-o"></i>
            </div>
        </div>
    </div>

    <div class="col-md-3 col-sm-6 col-xs-6">
        <div class="kpi-card">
            <div class="kpi-card-content">
                <span class="kpi-card-title">Revenue Received</span>
                <h3 class="kpi-card-value" style="color: #22c55e !important; font-size: 18px !important;">
                    Rs {{ number_format((float) $analytics['revenue'], 0) }}
                </h3>
                <span class="kpi-card-status">Collected</span>
            </div>
            <div class="kpi-card-icon-box kpi-icon-green">
                <i class="fa fa-money"></i>
            </div>
        </div>
    </div>

</div>

{{-- ── Export Action Bar ── --}}
<div class="export-bar">
    <div class="export-info">
        <strong><i class="fa fa-download" style="margin-right: 8px;"></i>Export Report</strong>
        <span>Download the current filtered report in your preferred format</span>
    </div>
    <div class="export-btns">
        <a href="{{ route('reports.print', $query) }}" target="_blank"
           class="btn btn-default"
           style="background: rgba(255,255,255,.1); border: 1px solid rgba(255,255,255,.2); color: #fff; border-radius: 8px; font-weight: 700; font-size: 12.5px; padding: 8px 16px;">
            <i class="fa fa-print" style="margin-right: 6px;"></i>Print
        </a>
        <a href="{{ route('reports.export', array_merge(['format' => 'pdf'], $query)) }}"
           class="btn btn-danger"
           style="border-radius: 8px; font-weight: 700; font-size: 12.5px; padding: 8px 16px; background: #ef4444; border: none; box-shadow: 0 4px 12px rgba(239,68,68,.3);">
            <i class="fa fa-file-pdf-o" style="margin-right: 6px;"></i>Export PDF
        </a>
        <a href="{{ route('reports.export', array_merge(['format' => 'excel'], $query)) }}"
           class="btn btn-success"
           style="border-radius: 8px; font-weight: 700; font-size: 12.5px; padding: 8px 16px; background: #10b981; border: none; box-shadow: 0 4px 12px rgba(16,185,129,.3);">
            <i class="fa fa-file-excel-o" style="margin-right: 6px;"></i>Export Excel
        </a>
    </div>
</div>

{{-- ── Filter Panel ── --}}
<div class="filter-panel">
    <div class="filter-title">
        <i class="fa fa-filter" style="color: var(--primary);"></i> Report Filters
        @if(array_filter(array_diff_key($filters, ['type' => ''])))
            <span class="sbadge" style="background: rgba(59,130,246,.1); color: var(--primary);">Filters Active</span>
        @endif
    </div>

    <form method="GET" action="{{ route('reports.index') }}">
        <div class="row">
            <div class="col-md-3 col-sm-6">
                <div class="form-group" style="margin-bottom: 14px;">
                    <label>Report Type</label>
                    <select name="type" class="form-control">
                        @foreach([
                            'projects'       => 'Projects',
                            'clients'        => 'Clients',
                            'billing'        => 'Billing & Invoices',
                            'payments'       => 'Payments',
                            'agreements'     => 'Agreements',
                            'change_requests'=> 'Change Requests',
                            'financial'      => 'Financial Summary',
                            'handover'       => 'Handover Status',
                            'employee_assignments' => 'Employee Assignments',
                        ] as $value => $label)
                            <option value="{{ $value }}" {{ ($filters['type'] ?? 'projects') === $value ? 'selected' : '' }}>
                                {{ $label }}
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>
            <div class="col-md-3 col-sm-6">
                <div class="form-group" style="margin-bottom: 14px;">
                    <label>Project</label>
                    <select name="project_id" class="form-control">
                        <option value="">All Projects</option>
                        @foreach($filterData['projects'] as $project)
                            <option value="{{ $project->id }}" {{ (string)($filters['project_id'] ?? '') === (string)$project->id ? 'selected' : '' }}>
                                {{ $project->project_name }}
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>
            <div class="col-md-3 col-sm-6">
                <div class="form-group" style="margin-bottom: 14px;">
                    <label>Client</label>
                    <select name="client_id" class="form-control">
                        <option value="">All Clients</option>
                        @foreach($filterData['clients'] as $client)
                            <option value="{{ $client->id }}" {{ (string)($filters['client_id'] ?? '') === (string)$client->id ? 'selected' : '' }}>
                                {{ $client->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>
            <div class="col-md-3 col-sm-6">
                <div class="form-group" style="margin-bottom: 14px;">
                    <label>Status</label>
                    <input type="text" name="status" value="{{ $filters['status'] ?? '' }}"
                           class="form-control" placeholder="e.g. Pending, Completed…">
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-md-2 col-sm-4">
                <div class="form-group" style="margin-bottom: 14px;">
                    <label>Payment Status</label>
                    <select name="payment_status" class="form-control">
                        <option value="">Any</option>
                        <option value="Paid"    {{ ($filters['payment_status'] ?? '') === 'Paid'    ? 'selected' : '' }}>Paid</option>
                        <option value="Pending" {{ ($filters['payment_status'] ?? '') === 'Pending' ? 'selected' : '' }}>Pending</option>
                    </select>
                </div>
            </div>
            <div class="col-md-2 col-sm-4">
                <div class="form-group" style="margin-bottom: 14px;">
                    <label>Role</label>
                    <select name="role" class="form-control">
                        <option value="">Any</option>
                        @foreach($filterData['roles'] as $role)
                            <option value="{{ $role }}" {{ ($filters['role'] ?? '') === $role ? 'selected' : '' }}>{{ $role }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
            <div class="col-md-2 col-sm-4">
                <div class="form-group" style="margin-bottom: 14px;">
                    <label>User</label>
                    <select name="user_id" class="form-control">
                        <option value="">Any</option>
                        @foreach($filterData['users'] as $user)
                            <option value="{{ $user->id }}" {{ (string)($filters['user_id'] ?? '') === (string)$user->id ? 'selected' : '' }}>{{ $user->name }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
            <div class="col-md-2 col-sm-4">
                <div class="form-group" style="margin-bottom: 14px;">
                    <label>Start Date</label>
                    <input type="date" name="start_date" value="{{ $filters['start_date'] ?? '' }}" class="form-control">
                </div>
            </div>
            <div class="col-md-2 col-sm-4">
                <div class="form-group" style="margin-bottom: 14px;">
                    <label>End Date</label>
                    <input type="date" name="end_date" value="{{ $filters['end_date'] ?? '' }}" class="form-control">
                </div>
            </div>
            <div class="col-md-2 col-sm-4">
                <label style="font-size: 11px; font-weight: 700; color: var(--slate-600); text-transform: uppercase; letter-spacing: .4px; display: block; margin-bottom: 5px;">&nbsp;</label>
                <div style="display: flex; gap: 6px;">
                    <button type="submit" class="btn btn-primary"
                            style="flex: 1; border-radius: 8px; font-weight: 700; font-size: 12.5px; background: var(--primary); border: none; box-shadow: 0 4px 12px rgba(59,130,246,.25);">
                        <i class="fa fa-search" style="margin-right: 5px;"></i>Apply
                    </button>
                    <a href="{{ route('reports.index') }}" class="btn btn-default"
                       style="border-radius: 8px; font-weight: 700; font-size: 12.5px; border: 1px solid var(--border);" title="Clear Filters">
                        <i class="fa fa-times"></i>
                    </a>
                </div>
            </div>
        </div>
    </form>
</div>

{{-- ── Report Table + Project Status Chart ── --}}
<div class="row ehr">

    {{-- Report Table --}}
    <div class="col-md-8">
        <div class="section-box">
            <div class="sb-header">
                <span>
                    <i class="fa fa-table" style="color: var(--primary); margin-right: 8px;"></i>
                    {{ $report['title'] }}
                </span>
                <span style="display: flex; align-items: center; gap: 8px;">
                    <span class="sbadge" style="background: rgba(59,130,246,.1); color: var(--primary);">
                        {{ $report['rows']->count() }} {{ Str::plural('record', $report['rows']->count()) }}
                    </span>
                    <span style="font-size: 11px; color: var(--slate-500); font-weight: 500;">
                        Generated {{ $report['generated_at']->format('d M Y, h:i A') }}
                    </span>
                </span>
            </div>
            <div style="padding: 0; overflow-x: auto; max-height: 420px; overflow-y: auto;">
                @if($report['rows']->isNotEmpty())
                <table class="report-table">
                    <thead>
                        <tr>
                            @foreach($report['headers'] as $header)
                                <th>{{ $header }}</th>
                            @endforeach
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($report['rows'] as $row)
                        <tr>
                            @foreach($row as $cell)
                                <td>{{ $cell }}</td>
                            @endforeach
                        </tr>
                        @endforeach
                    </tbody>
                </table>
                @else
                <div style="display: flex; flex-direction: column; align-items: center; text-align: center; padding: 48px 20px;">
                    <i class="fa fa-inbox" style="font-size: 32px; color: #cbd5e1; margin-bottom: 12px; display: block;"></i>
                    <p style="font-size: 13px; color: var(--slate-500); margin: 0;">No records found for the selected filters.</p>
                    <p style="font-size: 11.5px; color: var(--slate-500); margin: 6px 0 0;">Try adjusting the filters above to find what you need.</p>
                </div>
                @endif
            </div>
        </div>
    </div>

    {{-- Project Status Overview Chart ── --}}
    <div class="col-md-4">
        <div class="section-box">
            <div class="sb-header">
                <span>
                    <i class="fa fa-pie-chart" style="color: var(--primary); margin-right: 8px;"></i>
                    Project Status Overview
                </span>
                <span class="sbadge" style="background: rgba(59,130,246,.1); color: var(--primary);">
                    {{ $analytics['totalProjects'] }} Total
                </span>
            </div>
            <div class="sb-body" style="display: flex; flex-direction: column; align-items: center; justify-content: space-between;">

                <div style="position: relative; height: 230px; width: 100%;">
                    <canvas id="projectStatusChart"></canvas>
                </div>

                {{-- Legend ── --}}
                <div style="width: 100%; margin-top: 18px;">
                    @php
                    $statusItems = [
                        ['label' => 'Planning',    'count' => $analytics['projectStatusCounts']['Planning'],    'color' => '#3b82f6'],
                        ['label' => 'In Progress', 'count' => $analytics['projectStatusCounts']['In Progress'], 'color' => '#10b981'],
                        ['label' => 'Completed',   'count' => $analytics['projectStatusCounts']['Completed'],   'color' => '#8b5cf6'],
                        ['label' => 'On Hold',     'count' => $analytics['projectStatusCounts']['On Hold'],     'color' => '#f59e0b'],
                        ['label' => 'Cancelled',   'count' => $analytics['projectStatusCounts']['Cancelled'],   'color' => '#ef4444'],
                    ];
                    @endphp

                    @foreach($statusItems as $item)
                    <div style="display: flex; align-items: center; justify-content: space-between; padding: 7px 0; border-bottom: 1px solid #f8fafc;">
                        <div style="display: flex; align-items: center; gap: 8px;">
                            <span style="width: 10px; height: 10px; border-radius: 50%; background: {{ $item['color'] }}; display: inline-block; flex-shrink: 0;"></span>
                            <span style="font-size: 12px; color: var(--slate-700); font-weight: 600;">{{ $item['label'] }}</span>
                        </div>
                        <div style="display: flex; align-items: center; gap: 8px;">
                            <div style="width: 80px; background: #f1f5f9; border-radius: 4px; height: 5px; overflow: hidden;">
                                <div style="width: {{ $analytics['totalProjects'] > 0 ? round(($item['count'] / $analytics['totalProjects']) * 100) : 0 }}%; height: 100%; background: {{ $item['color'] }}; border-radius: 4px; animation: bar-in .8s ease both;"></div>
                            </div>
                            <span style="font-size: 12px; font-weight: 800; color: var(--slate-900); min-width: 20px; text-align: right;">{{ $item['count'] }}</span>
                        </div>
                    </div>
                    @endforeach
                </div>

            </div>
        </div>
    </div>

</div>

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {

    var statusData = {
        labels: ['Planning', 'In Progress', 'Completed', 'On Hold', 'Cancelled'],
        counts: [
            {{ $analytics['projectStatusCounts']['Planning'] }},
            {{ $analytics['projectStatusCounts']['In Progress'] }},
            {{ $analytics['projectStatusCounts']['Completed'] }},
            {{ $analytics['projectStatusCounts']['On Hold'] }},
            {{ $analytics['projectStatusCounts']['Cancelled'] }},
        ],
        colors: [
            'rgba(59,130,246,0.85)',
            'rgba(16,185,129,0.85)',
            'rgba(139,92,246,0.85)',
            'rgba(245,158,11,0.85)',
            'rgba(239,68,68,0.85)',
        ],
        borders: [
            'rgba(59,130,246,1)',
            'rgba(16,185,129,1)',
            'rgba(139,92,246,1)',
            'rgba(245,158,11,1)',
            'rgba(239,68,68,1)',
        ],
    };

    new Chart(document.getElementById('projectStatusChart').getContext('2d'), {
        type: 'doughnut',
        data: {
            labels: statusData.labels,
            datasets: [{
                data: statusData.counts,
                backgroundColor: statusData.colors,
                borderColor: '#ffffff',
                borderWidth: 2.5,
                hoverOffset: 6,
                hoverBorderColor: statusData.borders,
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            cutout: '68%',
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
                        label: function (c) {
                            var total = statusData.counts.reduce(function (a, b) { return a + b; }, 0);
                            var pct   = total > 0 ? ((c.raw / total) * 100).toFixed(1) : '0.0';
                            return '  ' + c.label + ': ' + c.raw + ' (' + pct + '%)';
                        }
                    }
                }
            }
        }
    });

});
</script>
@endpush

@endsection
