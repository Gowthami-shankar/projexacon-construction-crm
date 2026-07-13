@extends('layout.app')

@section('title', 'ProjexaCon Dashboard')

@section('content')
@include('partials.page-header', [
    'title' => 'Dashboard',
    'icon' => 'fa-dashboard',
    'subtitle' => 'ProjexaCon overview and quick navigation.',
])

@if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif

<div class="row" style="margin-top:20px; margin-bottom: 10px;">
    @if(auth()->user()->role == 'Admin')
    <!-- Total Projects (Blue) -->
    <div class="col-md-3 col-sm-6 col-xs-12">
        <div class="kpi-card">
            <div class="kpi-card-content">
                <span class="kpi-card-title">Total Projects</span>
                <h3 class="kpi-card-value">{{ $totalProjects }}</h3>
                <span class="kpi-card-status">Registered projects</span>
            </div>
            <div class="kpi-card-icon-box kpi-icon-blue">
                <i class="fa fa-folder-open"></i>
            </div>
        </div>
    </div>

    <!-- Total Clients (Green) -->
    <div class="col-md-3 col-sm-6 col-xs-12">
        <div class="kpi-card">
            <div class="kpi-card-content">
                <span class="kpi-card-title">Total Clients</span>
                <h3 class="kpi-card-value">{{ $totalClients }}</h3>
                <span class="kpi-card-status">Active clients</span>
            </div>
            <div class="kpi-card-icon-box kpi-icon-green">
                <i class="fa fa-users"></i>
            </div>
        </div>
    </div>

    <!-- Pending Payments (Orange) -->
    <div class="col-md-3 col-sm-6 col-xs-12">
        <div class="kpi-card">
            <div class="kpi-card-content">
                <span class="kpi-card-title">Pending Payments</span>
                <h3 class="kpi-card-value" style="font-size: 18px !important; line-height: 1.5 !important;">Rs {{ number_format($pendingPayments) }}</h3>
                <span class="kpi-card-status">Awaiting billing</span>
            </div>
            <div class="kpi-card-icon-box kpi-icon-orange">
                <i class="fa fa-credit-card"></i>
            </div>
        </div>
    </div>

    <!-- Revenue (Red) -->
    <div class="col-md-3 col-sm-6 col-xs-12">
        <div class="kpi-card">
            <div class="kpi-card-content">
                <span class="kpi-card-title">Revenue</span>
                <h3 class="kpi-card-value" style="font-size: 18px !important; line-height: 1.5 !important;">Rs {{ number_format($revenue) }}</h3>
                <span class="kpi-card-status">Cumulative revenue</span>
            </div>
            <div class="kpi-card-icon-box kpi-icon-red">
                <i class="fa fa-line-chart"></i>
            </div>
        </div>
    </div>
    @elseif(auth()->user()->role == 'Site Manager')
    <!-- Total Projects (Blue) -->
    <div class="col-md-3 col-sm-6 col-xs-12">
        <div class="kpi-card">
            <div class="kpi-card-content">
                <span class="kpi-card-title">Total Projects</span>
                <h3 class="kpi-card-value">{{ $totalProjects }}</h3>
                <span class="kpi-card-status">Assigned projects</span>
            </div>
            <div class="kpi-card-icon-box kpi-icon-blue">
                <i class="fa fa-folder-open"></i>
            </div>
        </div>
    </div>

    <!-- Ongoing Projects (Green) -->
    <div class="col-md-3 col-sm-6 col-xs-12">
        <div class="kpi-card">
            <div class="kpi-card-content">
                <span class="kpi-card-title">Ongoing Projects</span>
                <h3 class="kpi-card-value">{{ $ongoingProjects }}</h3>
                <span class="kpi-card-status">Active construction</span>
            </div>
            <div class="kpi-card-icon-box kpi-icon-green">
                <i class="fa fa-spinner"></i>
            </div>
        </div>
    </div>

    <!-- Total Issues (Orange) -->
    <div class="col-md-3 col-sm-6 col-xs-12">
        <div class="kpi-card">
            <div class="kpi-card-content">
                <span class="kpi-card-title">Total Issues</span>
                <h3 class="kpi-card-value">{{ $totalIssues }}</h3>
                <span class="kpi-card-status">Pending resolution</span>
            </div>
            <div class="kpi-card-icon-box kpi-icon-orange">
                <i class="fa fa-exclamation-triangle"></i>
            </div>
        </div>
    </div>

    <!-- Daily Updates Count (Red) -->
    <div class="col-md-3 col-sm-6 col-xs-12">
        <div class="kpi-card">
            <div class="kpi-card-content">
                <span class="kpi-card-title">Daily Updates</span>
                <h3 class="kpi-card-value">{{ $dailyUpdatesCount }}</h3>
                <span class="kpi-card-status">Total logs submitted</span>
            </div>
            <div class="kpi-card-icon-box kpi-icon-red">
                <i class="fa fa-pencil-square-o"></i>
            </div>
        </div>
    </div>
    @else
    <!-- Total Projects (Blue) -->
    <div class="col-md-3 col-sm-6 col-xs-12">
        <div class="kpi-card">
            <div class="kpi-card-content">
                <span class="kpi-card-title">Total Projects</span>
                <h3 class="kpi-card-value">{{ $totalProjects }}</h3>
                <span class="kpi-card-status">Assigned projects</span>
            </div>
            <div class="kpi-card-icon-box kpi-icon-blue">
                <i class="fa fa-folder-open"></i>
            </div>
        </div>
    </div>

    <!-- Ongoing Projects (Green) -->
    <div class="col-md-3 col-sm-6 col-xs-12">
        <div class="kpi-card">
            <div class="kpi-card-content">
                <span class="kpi-card-title">Ongoing Projects</span>
                <h3 class="kpi-card-value">{{ $ongoingProjects }}</h3>
                <span class="kpi-card-status">Active construction</span>
            </div>
            <div class="kpi-card-icon-box kpi-icon-green">
                <i class="fa fa-spinner"></i>
            </div>
        </div>
    </div>
    @endif
</div>

<div class="row" style="margin-top:25px;">
    <div class="col-md-6">
        <div class="panel panel-default">
            <div class="panel-heading">
                <h4 class="panel-title">Recent Activity</h4>
            </div>
            <div class="panel-body" style="height: 250px; overflow-y: auto;">
                <ul class="list-group">
                    @forelse($recentActivity as $activity)
                        <li class="list-group-item">
                            <i class="{{ $activity['icon'] }}"></i>
                            <strong>{{ $activity['project'] }}</strong>:
                            {{ $activity['message'] }}
                            <div class="small text-muted" style="margin-top:4px;">
                                {{ $activity['label'] }} • {{ $activity['time']->diffForHumans() }}
                            </div>
                        </li>
                    @empty
                        <li class="list-group-item text-muted">No recent activity found.</li>
                    @endforelse
                </ul>
            </div>
        </div>
    </div>

    <div class="col-md-6">
        <div class="panel panel-default">
            <div class="panel-heading">
                <h4 class="panel-title">Quick System Summary</h4>
            </div>
            <div class="panel-body" style="height: 250px;">
                <p><strong>Total Projects:</strong> {{ $totalProjects }}</p>
                <p><strong>Ongoing Projects:</strong> {{ $ongoingProjects }}</p>

                @if(auth()->user()->role == 'Admin')
                <p><strong>Total Clients:</strong> {{ $totalClients }}</p>
                <p><strong>Pending Payments:</strong> Rs {{ number_format($pendingPayments) }}</p>
                <p><strong>Revenue:</strong> Rs {{ number_format($revenue) }}</p>
                @elseif(auth()->user()->role == 'Site Manager')
                <p><strong>Total Issues:</strong> {{ $totalIssues }}</p>
                <p><strong>Daily Updates Count:</strong> {{ $dailyUpdatesCount }}</p>
                <p><strong>Recent Focus:</strong> Daily updates, issue reports, and work progress.</p>
                @else
                <p><strong>Project Visibility:</strong> Operational summary for your role.</p>
                @endif

                <hr>
            </div>
        </div>
    </div>
</div>
@endsection
