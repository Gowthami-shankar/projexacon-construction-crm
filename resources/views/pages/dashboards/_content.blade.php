@if(auth()->user()->role != \App\Models\User::ROLE_ADMIN)
@include('partials.page-header', [
    'title' => $dashboardTitle,
    'icon' => 'fa-dashboard',
    'subtitle' => 'Overview of projects, activity, and key metrics for your role.',
    'meta' => '<p class="page-header-meta" style="margin:0;"><i class="fa fa-user"></i> ' . e($user->name ?? auth()->user()->name) . '<br><i class="fa fa-shield"></i> Role: <strong>' . e($user->role ?? auth()->user()->role) . '</strong></p>',
])
@endif

@if(session('success'))
    <div class="alert alert-success" style="border-radius: 8px;">{{ session('success') }}</div>
@endif

@if(auth()->user()->role == \App\Models\User::ROLE_ADMIN)
<style>
    @keyframes pulse {
        0% { transform: scale(1); box-shadow: 0 0 0 0 rgba(34, 197, 94, 0.4); }
        70% { transform: scale(1.05); box-shadow: 0 0 0 10px rgba(34, 197, 94, 0); }
        100% { transform: scale(1); box-shadow: 0 0 0 0 rgba(34, 197, 94, 0); }
    }
    .portal-card {
        transition: transform 0.2s ease, box-shadow 0.2s ease;
    }
    .portal-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 25px rgba(0, 0, 0, 0.08) !important;
    }
    .kpi-mini-card {
        transition: transform 0.15s ease, box-shadow 0.15s ease;
    }
    .kpi-mini-card:hover {
        transform: translateY(-1px);
        box-shadow: 0 4px 10px rgba(0, 0, 0, 0.04);
        background-color: #ffffff !important;
    }
    .sparkline {
        filter: drop-shadow(0px 1px 2px rgba(0, 0, 0, 0.05));
    }
</style>

<!-- Modern Unified Hero Dashboard Header Card -->
<div class="row" style="margin-top: 15px;">
    <div class="col-xs-12">
        <div class="welcome-card" style="background: linear-gradient(135deg, #1f2937 0%, #111827 100%); color: #ffffff; border-radius: 16px; padding: 25px 30px; box-shadow: 0 10px 25px rgba(0, 0, 0, 0.12); margin-bottom: 25px; border: 1px solid rgba(255, 255, 255, 0.08); position: relative; overflow: hidden;">
            <div style="position: absolute; right: -50px; top: -50px; width: 200px; height: 200px; border-radius: 50%; background: radial-gradient(circle, rgba(59, 130, 246, 0.15) 0%, rgba(59, 130, 246, 0) 70%); pointer-events: none;"></div>
            <div style="position: absolute; left: 10%; bottom: -50px; width: 150px; height: 150px; border-radius: 50%; background: radial-gradient(circle, rgba(16, 185, 129, 0.1) 0%, rgba(16, 185, 129, 0) 70%); pointer-events: none;"></div>
            
            <div class="row">
                <div class="col-md-7">
                    <div style="display: flex; align-items: center; gap: 10px; margin-bottom: 12px; flex-wrap: wrap;">
                        <span style="background: rgba(59, 130, 246, 0.15); color: #3b82f6; border-radius: 20px; padding: 4px 12px; font-size: 11px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.5px; border: 1px solid rgba(59, 130, 246, 0.25);">
                            <i class="fa fa-dashboard"></i> Admin Portal
                        </span>
                        <span style="color: #9ca3af; font-size: 12px; font-weight: 500;">
                            <i class="fa fa-calendar"></i> {{ now()->format('l, F j, Y') }}
                        </span>
                    </div>
                    <h2 style="margin: 0 0 8px 0; font-weight: 800; font-size: 26px; letter-spacing: -0.5px; color:#ffffff; display: flex; align-items: center; gap: 8px;">
                        @if($greeting == 'Good Morning')
                            <i class="fa fa-sun-o" style="color: #f59e0b;"></i>
                        @elseif($greeting == 'Good Afternoon')
                            <i class="fa fa-cloud" style="color: #3b82f6;"></i>
                        @else
                            <i class="fa fa-moon-o" style="color: #818cf8;"></i>
                        @endif
                        {{ $greeting }}, {{ auth()->user()->name }}
                    </h2>
                    <p style="margin: 0 0 20px 0; color: #9ca3af; font-size: 14px; line-height: 1.5; max-width: 580px;">
                        Welcome back to ProjexaCon CRM. You are currently logged in as a system administrator. The operations, invoices, projects, and recent activity metrics are updated in real time.
                    </p>
                    <div style="display: flex; gap: 10px; flex-wrap: wrap;">
                        <a href="{{ route('projects.index') }}" class="btn btn-primary" style="background: #3b82f6; border: none; border-radius: 8px; font-weight: 600; padding: 8px 16px; font-size: 13px; box-shadow: 0 4px 10px rgba(59, 130, 246, 0.25);"><i class="fa fa-folder-open" style="margin-right: 6px;"></i> View Projects</a>
                        <a href="{{ route('profile.index') }}" class="btn btn-default" style="background: rgba(255, 255, 255, 0.08); border: 1px solid rgba(255, 255, 255, 0.15); color: #ffffff; border-radius: 8px; font-weight: 600; padding: 8px 16px; font-size: 13px;"><i class="fa fa-user" style="margin-right: 6px;"></i> My Profile</a>
                    </div>
                </div>
                <div class="col-md-5" style="border-left: 1px solid rgba(255, 255, 255, 0.1); padding-left: 30px;">
                    <h5 style="text-transform: uppercase; color: #9ca3af; font-weight: 700; font-size: 11px; letter-spacing: 1.5px; margin: 0 0 15px 0;">Quick Performance Pills</h5>
                    <div style="display: flex; flex-direction: column; gap: 10px;">
                        <!-- Pill 1: Active Projects -->
                        <div style="background: rgba(59, 130, 246, 0.08); border: 1px solid rgba(59, 130, 246, 0.15); border-radius: 10px; padding: 10px 15px; display: flex; justify-content: space-between; align-items: center;">
                            <span style="font-size: 12px; color: #e5e7eb; font-weight: 600;"><i class="fa fa-circle" style="color: #3b82f6; margin-right: 6px; font-size: 8px;"></i> Active Projects</span>
                            <span style="font-size: 14px; font-weight: 800; color: #ffffff;">{{ $ongoingProjects }} Projects</span>
                        </div>
                        <!-- Pill 2: Total Clients -->
                        <div style="background: rgba(16, 185, 129, 0.08); border: 1px solid rgba(16, 185, 129, 0.15); border-radius: 10px; padding: 10px 15px; display: flex; justify-content: space-between; align-items: center;">
                            <span style="font-size: 12px; color: #e5e7eb; font-weight: 600;"><i class="fa fa-users" style="color: #10b981; margin-right: 6px; font-size: 10px;"></i> Total Clients</span>
                            <span style="font-size: 14px; font-weight: 800; color: #ffffff;">{{ $totalClients }} Clients</span>
                        </div>
                        <!-- Pill 3: Revenue -->
                        <div style="background: rgba(245, 158, 11, 0.08); border: 1px solid rgba(245, 158, 11, 0.15); border-radius: 10px; padding: 10px 15px; display: flex; justify-content: space-between; align-items: center;">
                            <span style="font-size: 12px; color: #e5e7eb; font-weight: 600;"><i class="fa fa-money" style="color: #f59e0b; margin-right: 6px; font-size: 10px;"></i> Paid Revenue</span>
                            <span style="font-size: 14px; font-weight: 800; color: #ffffff;">Rs {{ number_format($revenue) }}</span>
                        </div>
                        <!-- Pill 4: Pending Payments -->
                        <div style="background: rgba(239, 68, 68, 0.08); border: 1px solid rgba(239, 68, 68, 0.15); border-radius: 10px; padding: 10px 15px; display: flex; justify-content: space-between; align-items: center;">
                            <span style="font-size: 12px; color: #e5e7eb; font-weight: 600;"><i class="fa fa-credit-card" style="color: #ef4444; margin-right: 6px; font-size: 10px;"></i> Pending Payments</span>
                            <span style="font-size: 14px; font-weight: 800; color: #ffffff;">Rs {{ number_format($pendingPayments) }}</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Compact Premium Summary Cards -->
<div class="row" style="margin-top:10px;">
    <!-- Card 1: Total Projects -->
    <div class="col-md-3 col-sm-6">
        <div class="portal-card" style="background: #ffffff; border: 1px solid #e5e7eb; border-radius: 12px; box-shadow: 0 4px 15px rgba(0, 0, 0, 0.02); margin-bottom: 20px; padding: 16px 20px; display: flex; flex-direction: column; justify-content: space-between; height: 120px;">
            <div style="display: flex; justify-content: space-between; align-items: flex-start;">
                <div>
                    <span style="font-size: 11px; font-weight: 700; color: #6b7280; text-transform: uppercase; letter-spacing: 0.5px; display: block; margin-bottom: 4px;">Total Projects</span>
                    <h3 style="margin: 0; font-size: 24px; font-weight: 800; color: #111827; line-height: 1;">{{ $totalProjects }}</h3>
                </div>
                <div style="width: 34px; height: 34px; border-radius: 8px; background: rgba(59, 130, 246, 0.08); color: #3b82f6; display: flex; align-items: center; justify-content: center; font-size: 14px; flex-shrink: 0;">
                    <i class="fa fa-folder-open"></i>
                </div>
            </div>
            
            <div style="display: flex; justify-content: space-between; align-items: center; margin-top: 8px;">
                <div style="font-size: 11px; font-weight: 600;" class="{{ $projectsThisMonth > 0 ? 'text-success' : 'text-muted' }}">
                    @if($projectsThisMonth > 0)
                        +{{ $projectsThisMonth }} New Project{{ $projectsThisMonth > 1 ? 's' : '' }}
                    @else
                        No new projects
                    @endif
                </div>
                
                <svg class="sparkline" width="60" height="20" viewBox="0 0 60 20" style="stroke: #3b82f6; stroke-width: 1.5; fill: rgba(59, 130, 246, 0.05); overflow: visible;">
                    <path d="M 0 15 L 12 12 L 24 16 L 36 8 L 48 6 L 60 2" stroke-linecap="round" stroke-linejoin="round" />
                </svg>
            </div>
        </div>
    </div>

    <!-- Card 2: Total Clients -->
    <div class="col-md-3 col-sm-6">
        <div class="portal-card" style="background: #ffffff; border: 1px solid #e5e7eb; border-radius: 12px; box-shadow: 0 4px 15px rgba(0, 0, 0, 0.02); margin-bottom: 20px; padding: 16px 20px; display: flex; flex-direction: column; justify-content: space-between; height: 120px;">
            <div style="display: flex; justify-content: space-between; align-items: flex-start;">
                <div>
                    <span style="font-size: 11px; font-weight: 700; color: #6b7280; text-transform: uppercase; letter-spacing: 0.5px; display: block; margin-bottom: 4px;">Total Clients</span>
                    <h3 style="margin: 0; font-size: 24px; font-weight: 800; color: #111827; line-height: 1;">{{ $totalClients }}</h3>
                </div>
                <div style="width: 34px; height: 34px; border-radius: 8px; background: rgba(16, 185, 129, 0.08); color: #10b981; display: flex; align-items: center; justify-content: center; font-size: 14px; flex-shrink: 0;">
                    <i class="fa fa-users"></i>
                </div>
            </div>
            
            <div style="display: flex; justify-content: space-between; align-items: center; margin-top: 8px;">
                <div style="font-size: 11px; font-weight: 600;" class="{{ $clientsThisMonth > 0 ? 'text-success' : 'text-muted' }}">
                    @if($clientsThisMonth > 0)
                        +{{ $clientsThisMonth }} New Client{{ $clientsThisMonth > 1 ? 's' : '' }}
                    @else
                        No new clients
                    @endif
                </div>
                
                <svg class="sparkline" width="60" height="20" viewBox="0 0 60 20" style="stroke: #10b981; stroke-width: 1.5; fill: rgba(16, 185, 129, 0.05); overflow: visible;">
                    <path d="M 0 18 Q 15 12, 30 14 T 60 4" stroke-linecap="round" stroke-linejoin="round" />
                </svg>
            </div>
        </div>
    </div>

    <!-- Card 3: Pending Payments -->
    <div class="col-md-3 col-sm-6">
        <div class="portal-card" style="background: #ffffff; border: 1px solid #e5e7eb; border-radius: 12px; box-shadow: 0 4px 15px rgba(0, 0, 0, 0.02); margin-bottom: 20px; padding: 16px 20px; display: flex; flex-direction: column; justify-content: space-between; height: 120px;">
            <div style="display: flex; justify-content: space-between; align-items: flex-start;">
                <div>
                    <span style="font-size: 11px; font-weight: 700; color: #6b7280; text-transform: uppercase; letter-spacing: 0.5px; display: block; margin-bottom: 4px;">Pending Payments</span>
                    <h3 style="margin: 0; font-size: 18px; font-weight: 800; color: #111827; line-height: 1; min-height: 24px; display: flex; align-items: center;">Rs {{ number_format($pendingPayments) }}</h3>
                </div>
                <div style="width: 34px; height: 34px; border-radius: 8px; background: rgba(245, 158, 11, 0.08); color: #f59e0b; display: flex; align-items: center; justify-content: center; font-size: 14px; flex-shrink: 0;">
                    <i class="fa fa-credit-card"></i>
                </div>
            </div>
            
            <div style="display: flex; justify-content: space-between; align-items: center; margin-top: 8px;">
                <div style="font-size: 11px; font-weight: 600;" class="{{ $pendingPayments == 0 ? 'text-success' : 'text-warning' }}">
                    @if($pendingPayments == 0)
                        No Pending Payments
                    @else
                        Rs {{ number_format($pendingThisMonth) }} added
                    @endif
                </div>
                
                <svg class="sparkline" width="60" height="20" viewBox="0 0 60 20" style="stroke: #f59e0b; stroke-width: 1.5; fill: rgba(245, 158, 11, 0.05); overflow: visible;">
                    <path d="M 0 8 L 15 12 L 30 6 L 45 14 L 60 10" stroke-linecap="round" stroke-linejoin="round" />
                </svg>
            </div>
        </div>
    </div>

    <!-- Card 4: Revenue -->
    <div class="col-md-3 col-sm-6">
        <div class="portal-card" style="background: #ffffff; border: 1px solid #e5e7eb; border-radius: 12px; box-shadow: 0 4px 15px rgba(0, 0, 0, 0.02); margin-bottom: 20px; padding: 16px 20px; display: flex; flex-direction: column; justify-content: space-between; height: 120px;">
            <div style="display: flex; justify-content: space-between; align-items: flex-start;">
                <div>
                    <span style="font-size: 11px; font-weight: 700; color: #6b7280; text-transform: uppercase; letter-spacing: 0.5px; display: block; margin-bottom: 4px;">Revenue</span>
                    <h3 style="margin: 0; font-size: 18px; font-weight: 800; color: #111827; line-height: 1; min-height: 24px; display: flex; align-items: center;">Rs {{ number_format($revenue) }}</h3>
                </div>
                <div style="width: 34px; height: 34px; border-radius: 8px; background: rgba(16, 185, 129, 0.08); color: #10b981; display: flex; align-items: center; justify-content: center; font-size: 14px; flex-shrink: 0;">
                    <i class="fa fa-line-chart"></i>
                </div>
            </div>
            
            <div style="display: flex; justify-content: space-between; align-items: center; margin-top: 8px;">
                <div style="font-size: 11px; font-weight: 600;" class="{{ $revenueThisMonth > 0 ? 'text-success' : 'text-muted' }}">
                    @if($revenueThisMonth > 0)
                        +Rs {{ number_format($revenueThisMonth) }} this month
                    @else
                        Revenue Updated
                    @endif
                </div>
                
                <svg class="sparkline" width="60" height="20" viewBox="0 0 60 20" style="stroke: #10b981; stroke-width: 1.5; fill: rgba(16, 185, 129, 0.05); overflow: visible;">
                    <path d="M 0 20 L 15 18 L 30 12 L 45 6 L 60 2" stroke-linecap="round" stroke-linejoin="round" />
                </svg>
            </div>
        </div>
    </div>
</div>

<!-- Row 1: Total Projects Overview & Revenue Analytics -->
<div class="row" style="margin-top: 20px;">
    <!-- Projects Overview Chart -->
    <div class="col-md-6">
        <div class="portal-card" style="background: #ffffff; border: 1px solid #e5e7eb; border-radius: 12px; box-shadow: 0 4px 20px rgba(0, 0, 0, 0.05); margin-bottom: 25px; height: 330px;">
            <div class="card-header" style="border-bottom: 1px solid #eef2f7; padding: 15px 20px; font-weight: 700; font-size: 15px; color: #1f2937; display: flex; align-items: center; justify-content: space-between;">
                <span><i class="fa fa-bar-chart" style="margin-right: 8px; color: #3b82f6;"></i> Total Projects Overview</span>
                <span class="badge" style="background: #3b82f6; font-size: 11px; font-weight: 600; padding: 4px 8px; border-radius: 6px;">{{ $totalProjects }} Projects</span>
            </div>
            <div class="card-body" style="padding: 15px 20px;">
                <div style="position: relative; height: 240px; width: 100%;">
                    <canvas id="projectsOverviewChart"></canvas>
                </div>
            </div>
        </div>
    </div>

    <!-- Revenue Analytics Chart -->
    <div class="col-md-6">
        <div class="portal-card" style="background: #ffffff; border: 1px solid #e5e7eb; border-radius: 12px; box-shadow: 0 4px 20px rgba(0, 0, 0, 0.05); margin-bottom: 25px; height: 330px;">
            <div class="card-header" style="border-bottom: 1px solid #eef2f7; padding: 15px 20px; font-weight: 700; font-size: 15px; color: #1f2937; display: flex; align-items: center; justify-content: space-between;">
                <span><i class="fa fa-line-chart" style="margin-right: 8px; color: #10b981;"></i> Revenue Analytics</span>
                <span class="badge" style="background: #10b981; font-size: 11px; font-weight: 600; padding: 4px 8px; border-radius: 6px;">Last 12 Months</span>
            </div>
            <div class="card-body" style="padding: 15px 20px;">
                <div style="position: relative; height: 240px; width: 100%;">
                    <canvas id="revenueAnalyticsChart"></canvas>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Row 2: Recent Activity & KPI Analytics -->
<div class="row" style="margin-top: 20px;">
    <!-- Recent Activity spanning side-by-side with KPI Analytics for Admin -->
    <div class="col-md-6">
        <div class="portal-card" style="background: #ffffff; border: 1px solid #e5e7eb; border-radius: 12px; box-shadow: 0 4px 20px rgba(0, 0, 0, 0.05); margin-bottom: 25px; height: 350px; display: flex; flex-direction: column;">
            <div class="card-header" style="border-bottom: 1px solid #eef2f7; padding: 18px 24px; font-weight: 700; font-size: 16px; color: #1f2937; display: flex; align-items: center; justify-content: space-between;">
                <span><i class="fa fa-history" style="margin-right: 8px; color: #3b82f6;"></i> Recent Activity</span>
                <span class="badge" style="background: #3b82f6; font-size: 12px; font-weight: 600; padding: 5px 10px; border-radius: 8px;">Updates</span>
            </div>
            <div class="card-body" style="padding: 15px 24px; overflow-y: auto; flex: 1;">
                <ul class="list-group" style="margin-bottom:0;">
                    @forelse($recentActivity as $activity)
                        <li class="list-group-item" style="border:none; border-bottom: 1px solid #f3f4f6; padding: 12px 0;">
                            <i class="{{ $activity['icon'] }}" style="margin-right:10px; color:#3b82f6;"></i>
                            <strong>{{ $activity['project'] }}</strong>:
                            {{ $activity['message'] }}
                            <div class="small text-muted" style="margin-top:4px;">
                                {{ $activity['label'] }} - {{ $activity['time']->diffForHumans() }}
                            </div>
                        </li>
                    @empty
                        <li class="list-group-item text-muted" style="border:none; padding:12px 0;">No recent activity found.</li>
                    @endforelse
                </ul>
            </div>
        </div>
    </div>

    <!-- KPI Analytics Panel -->
    <div class="col-md-6">
        <div class="portal-card" style="background: #ffffff; border: 1px solid #e5e7eb; border-radius: 12px; box-shadow: 0 4px 20px rgba(0, 0, 0, 0.05); margin-bottom: 25px; height: 350px; display: flex; flex-direction: column;">
            <div class="card-header" style="border-bottom: 1px solid #eef2f7; padding: 18px 24px; font-weight: 700; font-size: 16px; color: #1f2937;">
                <span><i class="fa fa-tachometer" style="margin-right: 8px; color: #10b981;"></i> KPI Analytics Panel</span>
            </div>
            <div class="card-body" style="padding: 20px; flex: 1; display: flex; flex-direction: column; justify-content: center;">
                <div class="row" style="margin: 0 -5px;">
                    <!-- Card 1: Total Projects -->
                    <div class="col-xs-4" style="padding: 0 5px; margin-bottom: 10px;">
                        <div class="kpi-mini-card" style="background: rgba(59, 130, 246, 0.03); border: 1px solid rgba(59, 130, 246, 0.12); border-radius: 8px; padding: 8px 5px; text-align: center; height: 75px; display: flex; flex-direction: column; justify-content: center; align-items: center;">
                            <div style="font-size: 14px; color: #3b82f6; margin-bottom: 2px;"><i class="fa fa-folder-open"></i></div>
                            <div style="font-size: 16px; font-weight: 800; color: #111827; line-height: 1.2;">{{ $totalProjects }}</div>
                            <div style="font-size: 8px; color: #4b5563; font-weight: 700; text-transform: uppercase; margin-top: 2px; letter-spacing: 0.2px;">Total Projects</div>
                        </div>
                    </div>
                    <!-- Card 2: Completed -->
                    <div class="col-xs-4" style="padding: 0 5px; margin-bottom: 10px;">
                        <div class="kpi-mini-card" style="background: rgba(16, 185, 129, 0.03); border: 1px solid rgba(16, 185, 129, 0.12); border-radius: 8px; padding: 8px 5px; text-align: center; height: 75px; display: flex; flex-direction: column; justify-content: center; align-items: center;">
                            <div style="font-size: 14px; color: #10b981; margin-bottom: 2px;"><i class="fa fa-check-square-o"></i></div>
                            <div style="font-size: 16px; font-weight: 800; color: #111827; line-height: 1.2;">{{ $completedProjects }}</div>
                            <div style="font-size: 8px; color: #4b5563; font-weight: 700; text-transform: uppercase; margin-top: 2px; letter-spacing: 0.2px;">Completed</div>
                        </div>
                    </div>
                    <!-- Card 3: Ongoing -->
                    <div class="col-xs-4" style="padding: 0 5px; margin-bottom: 10px;">
                        <div class="kpi-mini-card" style="background: rgba(245, 158, 11, 0.03); border: 1px solid rgba(245, 158, 11, 0.12); border-radius: 8px; padding: 8px 5px; text-align: center; height: 75px; display: flex; flex-direction: column; justify-content: center; align-items: center;">
                            <div style="font-size: 14px; color: #f59e0b; margin-bottom: 2px;"><i class="fa fa-play-circle-o"></i></div>
                            <div style="font-size: 16px; font-weight: 800; color: #111827; line-height: 1.2;">{{ $ongoingProjectsCount }}</div>
                            <div style="font-size: 8px; color: #4b5563; font-weight: 700; text-transform: uppercase; margin-top: 2px; letter-spacing: 0.2px;">Ongoing</div>
                        </div>
                    </div>
                    <!-- Card 4: Clients -->
                    <div class="col-xs-4" style="padding: 0 5px; margin-bottom: 10px;">
                        <div class="kpi-mini-card" style="background: rgba(99, 102, 241, 0.03); border: 1px solid rgba(99, 102, 241, 0.12); border-radius: 8px; padding: 8px 5px; text-align: center; height: 75px; display: flex; flex-direction: column; justify-content: center; align-items: center;">
                            <div style="font-size: 14px; color: #6366f1; margin-bottom: 2px;"><i class="fa fa-users"></i></div>
                            <div style="font-size: 16px; font-weight: 800; color: #111827; line-height: 1.2;">{{ $totalClients }}</div>
                            <div style="font-size: 8px; color: #4b5563; font-weight: 700; text-transform: uppercase; margin-top: 2px; letter-spacing: 0.2px;">Clients</div>
                        </div>
                    </div>
                    <!-- Card 5: Issues -->
                    <div class="col-xs-4" style="padding: 0 5px; margin-bottom: 10px;">
                        <div class="kpi-mini-card" style="background: rgba(239, 68, 68, 0.03); border: 1px solid rgba(239, 68, 68, 0.12); border-radius: 8px; padding: 8px 5px; text-align: center; height: 75px; display: flex; flex-direction: column; justify-content: center; align-items: center;">
                            <div style="font-size: 14px; color: #ef4444; margin-bottom: 2px;"><i class="fa fa-exclamation-triangle"></i></div>
                            <div style="font-size: 16px; font-weight: 800; color: #111827; line-height: 1.2;">{{ $totalIssues }}</div>
                            <div style="font-size: 8px; color: #4b5563; font-weight: 700; text-transform: uppercase; margin-top: 2px; letter-spacing: 0.2px;">Issues</div>
                        </div>
                    </div>
                    <!-- Card 6: Daily Updates -->
                    <div class="col-xs-4" style="padding: 0 5px; margin-bottom: 10px;">
                        <div class="kpi-mini-card" style="background: rgba(20, 184, 166, 0.03); border: 1px solid rgba(20, 184, 166, 0.12); border-radius: 8px; padding: 8px 5px; text-align: center; height: 75px; display: flex; flex-direction: column; justify-content: center; align-items: center;">
                            <div style="font-size: 14px; color: #14b8a6; margin-bottom: 2px;"><i class="fa fa-pencil-square-o"></i></div>
                            <div style="font-size: 16px; font-weight: 800; color: #111827; line-height: 1.2;">{{ $dailyUpdatesCount }}</div>
                            <div style="font-size: 8px; color: #4b5563; font-weight: 700; text-transform: uppercase; margin-top: 2px; letter-spacing: 0.2px;">Updates</div>
                        </div>
                    </div>
                    <!-- Card 7: Invoices -->
                    <div class="col-xs-4" style="padding: 0 5px;">
                        <div class="kpi-mini-card" style="background: rgba(107, 114, 128, 0.03); border: 1px solid rgba(107, 114, 128, 0.12); border-radius: 8px; padding: 8px 5px; text-align: center; height: 75px; display: flex; flex-direction: column; justify-content: center; align-items: center;">
                            <div style="font-size: 14px; color: #6b7280; margin-bottom: 2px;"><i class="fa fa-file-text-o"></i></div>
                            <div style="font-size: 16px; font-weight: 800; color: #111827; line-height: 1.2;">{{ $totalInvoices }}</div>
                            <div style="font-size: 8px; color: #4b5563; font-weight: 700; text-transform: uppercase; margin-top: 2px; letter-spacing: 0.2px;">Invoices</div>
                        </div>
                    </div>
                    <!-- Card 8: Paid Invoices -->
                    <div class="col-xs-4" style="padding: 0 5px;">
                        <div class="kpi-mini-card" style="background: rgba(5, 150, 105, 0.03); border: 1px solid rgba(5, 150, 105, 0.12); border-radius: 8px; padding: 8px 5px; text-align: center; height: 75px; display: flex; flex-direction: column; justify-content: center; align-items: center;">
                            <div style="font-size: 14px; color: #059669; margin-bottom: 2px;"><i class="fa fa-credit-card"></i></div>
                            <div style="font-size: 16px; font-weight: 800; color: #111827; line-height: 1.2;">{{ $paidInvoicesCount }}</div>
                            <div style="font-size: 8px; color: #4b5563; font-weight: 700; text-transform: uppercase; margin-top: 2px; letter-spacing: 0.2px;">Paid Invs</div>
                        </div>
                    </div>
                    <!-- Card 9: Paid Revenue -->
                    <div class="col-xs-4" style="padding: 0 5px;">
                        <div class="kpi-mini-card" style="background: rgba(217, 119, 6, 0.03); border: 1px solid rgba(217, 119, 6, 0.12); border-radius: 8px; padding: 8px 5px; text-align: center; height: 75px; display: flex; flex-direction: column; justify-content: center; align-items: center;">
                            <div style="font-size: 14px; color: #d97706; margin-bottom: 2px;"><i class="fa fa-money"></i></div>
                            <div style="font-size: 10px; font-weight: 800; color: #111827; line-height: 1.2; word-break: break-all;">Rs{{ number_format($revenue) }}</div>
                            <div style="font-size: 8px; color: #4b5563; font-weight: 700; text-transform: uppercase; margin-top: 2px; letter-spacing: 0.2px;">Revenue</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Row 3: Client Distribution & Payment Status -->
<div class="row" style="margin-top:25px;">
    <!-- Client Distribution Doughnut Chart -->
    <div class="col-md-6">
        <div class="portal-card" style="background: #ffffff; border: 1px solid #e5e7eb; border-radius: 12px; box-shadow: 0 4px 20px rgba(0, 0, 0, 0.05); margin-bottom: 25px; height: 330px;">
            <div class="card-header" style="border-bottom: 1px solid #eef2f7; padding: 15px 20px; font-weight: 700; font-size: 15px; color: #1f2937; display: flex; align-items: center; justify-content: space-between;">
                <span><i class="fa fa-pie-chart" style="margin-right: 8px; color: #6366f1;"></i> Client Distribution</span>
                <span class="badge" style="background: #6366f1; font-size: 11px; font-weight: 600; padding: 4px 8px; border-radius: 6px;">By Status</span>
            </div>
            <div class="card-body" style="padding: 15px 20px;">
                <div style="position: relative; height: 240px; width: 100%;">
                    <canvas id="clientDistributionChart"></canvas>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Payment Status Pie Chart -->
    <div class="col-md-6">
        <div class="portal-card" style="background: #ffffff; border: 1px solid #e5e7eb; border-radius: 12px; box-shadow: 0 4px 20px rgba(0, 0, 0, 0.05); margin-bottom: 25px; height: 330px;">
            <div class="card-header" style="border-bottom: 1px solid #eef2f7; padding: 15px 20px; font-weight: 700; font-size: 15px; color: #1f2937; display: flex; align-items: center; justify-content: space-between;">
                <span><i class="fa fa-adjust" style="margin-right: 8px; color: #f59e0b;"></i> Payment Status</span>
                <span class="badge" style="background: #f59e0b; font-size: 11px; font-weight: 600; padding: 4px 8px; border-radius: 6px;">Invoices</span>
            </div>
            <div class="card-body" style="padding: 15px 20px;">
                @if($invoicePending == 0 && $invoiceOverdue == 0)
                    <!-- Modern 100% Paid Success Overlay -->
                    <div style="display: flex; flex-direction: column; align-items: center; justify-content: center; height: 240px; text-align: center;">
                        <div style="width: 60px; height: 60px; border-radius: 50%; background: rgba(34, 197, 94, 0.1); color: #22c55e; display: flex; align-items: center; justify-content: center; font-size: 32px; margin-bottom: 12px; animation: pulse 2s infinite;">
                            <i class="fa fa-check-circle"></i>
                        </div>
                        <h4 style="font-weight: 700; color: #1f2937; margin: 0 0 4px 0; font-size: 16px;">100% Outstanding Paid</h4>
                        <p style="color: #6b7280; font-size: 13px; margin: 0; max-width: 280px;">All invoices have been settled. No pending or overdue payments outstanding.</p>
                    </div>
                @else
                    <div style="position: relative; height: 240px; width: 100%;">
                        <canvas id="paymentStatusChart"></canvas>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>

<!-- Row 4: Monthly Project Growth Chart (Full Width) -->
<div class="row" style="margin-top:25px;">
    <div class="col-xs-12">
        <div class="portal-card" style="background: #ffffff; border: 1px solid #e5e7eb; border-radius: 12px; box-shadow: 0 4px 20px rgba(0, 0, 0, 0.05); margin-bottom: 25px;">
            <div class="card-header" style="border-bottom: 1px solid #eef2f7; padding: 18px 24px; font-weight: 700; font-size: 16px; color: #3b82f6; display: flex; align-items: center; justify-content: space-between;">
                <span><i class="fa fa-line-chart" style="margin-right: 8px; color: #3b82f6;"></i> Monthly Project Growth</span>
                <span class="badge" style="background: #3b82f6; font-size: 12px; font-weight: 600; padding: 5px 10px; border-radius: 8px;">Last 12 Months</span>
            </div>
            <div class="card-body" style="padding: 24px;">
                <div style="position: relative; height: 280px; width: 100%;">
                    <canvas id="projectGrowthChart"></canvas>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    document.addEventListener("DOMContentLoaded", function() {
        // --- Projects Overview Chart ---
        var ctxProjects = document.getElementById('projectsOverviewChart').getContext('2d');
        var completedCount = {{ $completedProjects }};
        var ongoingCount = {{ $ongoingProjectsCount }};
        var pendingCount = {{ $pendingProjects }};
        var cancelledCount = {{ $cancelledProjects }};
        
        new Chart(ctxProjects, {
            type: 'bar',
            data: {
                labels: ['Completed', 'Ongoing', 'Pending', 'Cancelled'],
                datasets: [{
                    label: 'Number of Projects',
                    data: [completedCount, ongoingCount, pendingCount, cancelledCount],
                    backgroundColor: [
                        'rgba(34, 197, 94, 0.75)',  // Soft green for Completed
                        'rgba(59, 130, 246, 0.75)',  // Soft blue for Ongoing
                        'rgba(245, 158, 11, 0.75)',  // Soft orange for Pending
                        'rgba(239, 68, 68, 0.75)'    // Soft red for Cancelled
                    ],
                    borderColor: [
                        'rgb(34, 197, 94)',
                        'rgb(59, 130, 246)',
                        'rgb(245, 158, 11)',
                        'rgb(239, 68, 68)'
                    ],
                    borderWidth: 1.5,
                    borderRadius: 6,
                    borderSkipped: false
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
                        backgroundColor: '#1f2937',
                        titleColor: '#ffffff',
                        bodyColor: '#ffffff',
                        cornerRadius: 8,
                        padding: 12,
                        displayColors: false,
                        callbacks: {
                            label: function(context) {
                                return ' Projects: ' + context.raw;
                            }
                        }
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            precision: 0,
                            color: '#9ca3af',
                            font: {
                                family: 'Inter, Arial, sans-serif',
                                size: 12
                            }
                        },
                        grid: {
                            color: '#f3f4f6'
                        }
                    },
                    x: {
                        ticks: {
                            color: '#4b5563',
                            font: {
                                family: 'Inter, Arial, sans-serif',
                                size: 12,
                                weight: '600'
                            }
                        },
                        grid: {
                            display: false
                        }
                    }
                },
                animation: {
                    duration: 1200,
                    easing: 'easeOutQuart'
                }
            }
        });

        // --- Revenue Analytics Chart ---
        var ctxRevenue = document.getElementById('revenueAnalyticsChart').getContext('2d');
        var revenueTrend = @json($revenueTrend);
        var revenueLabels = @json($revenueLabels);
        
        var revenueGradient = ctxRevenue.createLinearGradient(0, 0, 0, 300);
        revenueGradient.addColorStop(0, 'rgba(16, 185, 129, 0.35)');
        revenueGradient.addColorStop(1, 'rgba(16, 185, 129, 0.00)');

        new Chart(ctxRevenue, {
            type: 'line',
            data: {
                labels: revenueLabels,
                datasets: [{
                    label: 'Revenue (Rs)',
                    data: revenueTrend,
                    fill: true,
                    backgroundColor: revenueGradient,
                    borderColor: 'rgb(16, 185, 129)',
                    borderWidth: 3,
                    pointBackgroundColor: 'rgb(16, 185, 129)',
                    pointBorderColor: '#ffffff',
                    pointBorderWidth: 2,
                    pointRadius: 4,
                    pointHoverRadius: 6,
                    pointHoverBackgroundColor: 'rgb(16, 185, 129)',
                    pointHoverBorderColor: '#ffffff',
                    pointHoverBorderWidth: 2,
                    tension: 0.4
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
                        backgroundColor: '#1f2937',
                        titleColor: '#ffffff',
                        bodyColor: '#ffffff',
                        cornerRadius: 8,
                        padding: 12,
                        displayColors: false,
                        callbacks: {
                            label: function(context) {
                                return ' Revenue: Rs ' + Number(context.raw).toLocaleString();
                            }
                        }
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            color: '#9ca3af',
                            font: {
                                family: 'Inter, Arial, sans-serif',
                                size: 12
                            },
                            callback: function(value) {
                                if (value >= 1000) {
                                    return 'Rs ' + (value / 1000).toFixed(0) + 'k';
                                }
                                return 'Rs ' + value;
                            }
                        },
                        grid: {
                            color: '#f3f4f6'
                        }
                    },
                    x: {
                        ticks: {
                            color: '#4b5563',
                            font: {
                                family: 'Inter, Arial, sans-serif',
                                size: 11,
                                weight: '600'
                            }
                        },
                        grid: {
                            display: false
                        }
                    }
                },
                animation: {
                    duration: 1200,
                    easing: 'easeOutQuart'
                }
            }
        });

        // --- Client Distribution Chart ---
        var ctxClient = document.getElementById('clientDistributionChart');
        if (ctxClient) {
            var clientStatuses = @json($clientStatuses);
            var statusesLabels = Object.keys(clientStatuses);
            var statusesCounts = Object.values(clientStatuses);
            var totalClientsCount = statusesCounts.reduce((a, b) => a + b, 0);

            new Chart(ctxClient.getContext('2d'), {
                type: 'doughnut',
                data: {
                    labels: statusesLabels,
                    datasets: [{
                        data: statusesCounts,
                        backgroundColor: [
                            'rgba(34, 197, 94, 0.8)',    // Soft green for Completed
                            'rgba(59, 130, 246, 0.8)',   // Soft blue for Ongoing
                            'rgba(245, 158, 11, 0.8)',   // Soft orange for Pending
                            'rgba(239, 68, 68, 0.8)'     // Soft red for Cancelled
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
                            position: 'right',
                            labels: {
                                color: '#4b5563',
                                font: {
                                    family: 'Inter, Arial, sans-serif',
                                    size: 12,
                                    weight: '600'
                                },
                                padding: 15
                            }
                        },
                        tooltip: {
                            backgroundColor: '#1f2937',
                            titleColor: '#ffffff',
                            bodyColor: '#ffffff',
                            cornerRadius: 8,
                            padding: 12,
                            callbacks: {
                                label: function(context) {
                                    var value = context.raw;
                                    var percentage = totalClientsCount > 0 ? ((value / totalClientsCount) * 100).toFixed(1) + '%' : '0%';
                                    return ' Clients: ' + value + ' (' + percentage + ')';
                                }
                            }
                        }
                    },
                    cutout: '65%'
                }
            });
        }

        // --- Payment Status Pie Chart ---
        var ctxPayment = document.getElementById('paymentStatusChart');
        if (ctxPayment) {
            var invoicePaid = {{ $invoicePaid }};
            var invoicePending = {{ $invoicePending }};
            var invoiceOverdue = {{ $invoiceOverdue }};
            var totalInvoicesCount = invoicePaid + invoicePending + invoiceOverdue;

            new Chart(ctxPayment.getContext('2d'), {
                type: 'pie',
                data: {
                    labels: ['Paid', 'Pending', 'Overdue'],
                    datasets: [{
                        data: [invoicePaid, invoicePending, invoiceOverdue],
                        backgroundColor: [
                            'rgba(34, 197, 94, 0.8)',   // Green for Paid
                            'rgba(245, 158, 11, 0.8)',   // Orange/Amber for Pending
                            'rgba(239, 68, 68, 0.8)'     // Red for Overdue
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
                            position: 'right',
                            labels: {
                                color: '#4b5563',
                                font: {
                                    family: 'Inter, Arial, sans-serif',
                                    size: 12,
                                    weight: '600'
                                },
                                padding: 15
                            }
                        },
                        tooltip: {
                            backgroundColor: '#1f2937',
                            titleColor: '#ffffff',
                            bodyColor: '#ffffff',
                            cornerRadius: 8,
                            padding: 12,
                            callbacks: {
                                label: function(context) {
                                    var value = context.raw;
                                    var percentage = totalInvoicesCount > 0 ? ((value / totalInvoicesCount) * 100).toFixed(1) + '%' : '0%';
                                    return ' Invoices: ' + value + ' (' + percentage + ')';
                                }
                            }
                        }
                    }
                }
            });
        }

        // --- Monthly Project Growth Chart ---
        var ctxGrowth = document.getElementById('projectGrowthChart');
        if (ctxGrowth) {
            var projectTrend = @json($projectTrend);
            var projectLabels = @json($projectLabels);

            var growthGradient = ctxGrowth.getContext('2d').createLinearGradient(0, 0, 0, 300);
            growthGradient.addColorStop(0, 'rgba(59, 130, 246, 0.35)');
            growthGradient.addColorStop(1, 'rgba(59, 130, 246, 0.00)');

            new Chart(ctxGrowth.getContext('2d'), {
                type: 'line',
                data: {
                    labels: projectLabels,
                    datasets: [{
                        label: 'Projects Created',
                        data: projectTrend,
                        fill: true,
                        backgroundColor: growthGradient,
                        borderColor: 'rgb(59, 130, 246)',
                        borderWidth: 3,
                        pointBackgroundColor: 'rgb(59, 130, 246)',
                        pointBorderColor: '#ffffff',
                        pointBorderWidth: 2,
                        pointRadius: 4,
                        pointHoverRadius: 6,
                        pointHoverBackgroundColor: 'rgb(59, 130, 246)',
                        pointHoverBorderColor: '#ffffff',
                        pointHoverBorderWidth: 2,
                        tension: 0.4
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
                            backgroundColor: '#1f2937',
                            titleColor: '#ffffff',
                            bodyColor: '#ffffff',
                            cornerRadius: 8,
                            padding: 12,
                            displayColors: false,
                            callbacks: {
                                label: function(context) {
                                    return ' Created: ' + context.raw + ' Projects';
                                }
                            }
                        }
                    },
                    scales: {
                        y: {
                            beginAtZero: true,
                            ticks: {
                                precision: 0,
                                color: '#9ca3af',
                                font: {
                                    family: 'Inter, Arial, sans-serif',
                                    size: 12
                                }
                            },
                            grid: {
                                color: '#f3f4f6'
                            }
                        },
                        x: {
                            ticks: {
                                color: '#4b5563',
                                font: {
                                    family: 'Inter, Arial, sans-serif',
                                    size: 11,
                                    weight: '600'
                                }
                            },
                            grid: {
                                display: false
                            }
                        }
                    },
                    animation: {
                        duration: 1200,
                        easing: 'easeOutQuart'
                    }
                }
            });
        }
    });
</script>
@endpush
@else
<!-- Non-Admin Standard View Layout -->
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
                                {{ $activity['label'] }} - {{ $activity['time']->diffForHumans() }}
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

                @if(auth()->user()->role == \App\Models\User::ROLE_ADMIN)
                <p><strong>Total Clients:</strong> {{ $totalClients }}</p>
                <p><strong>Pending Payments:</strong> Rs {{ number_format($pendingPayments) }}</p>
                <p><strong>Revenue:</strong> Rs {{ number_format($revenue) }}</p>
                @elseif(auth()->user()->role == \App\Models\User::ROLE_ACCOUNTANT)
                <p><strong>Pending Payments:</strong> Rs {{ number_format($pendingPayments) }}</p>
                <p><strong>Revenue:</strong> Rs {{ number_format($revenue) }}</p>
                <p><strong>Recent Focus:</strong> Billing, invoices, and payment tracking.</p>
                @elseif(auth()->user()->role == \App\Models\User::ROLE_SITE_MANAGER)
                <p><strong>Total Issues:</strong> {{ $totalIssues }}</p>
                <p><strong>Daily Updates Count:</strong> {{ $dailyUpdatesCount }}</p>
                <p><strong>Recent Focus:</strong> Daily updates, issue reports, and work progress.</p>
                @elseif(auth()->user()->role == \App\Models\User::ROLE_PROJECT_MANAGER)
                <p><strong>Recent Focus:</strong> Project delivery, meetings, agreements, and billing overview.</p>
                @else
                <p><strong>Project Visibility:</strong> Operational summary for your role.</p>
                @endif

                <hr>
            </div>
        </div>
    </div>
</div>
@endif
