<div class="sidebar">

<div class="sidebar-header">
    <div class="sidebar-brand">
        <span class="brand-mark">P</span>
        <h4 class="sidebar-brand-text">ProjexaCon</h4>
    </div>
    <button class="close-sidebar" onclick="toggleSidebar()">
        <i class="bi bi-x"></i>
    </button>
</div>

@php
    $user = Auth::user();
    $isClient = $user->role === \App\Models\User::ROLE_CLIENT;
    $dashboardRoute = match ($user->role) {
        \App\Models\User::ROLE_ADMIN => 'dashboards.admin',
        \App\Models\User::ROLE_PROJECT_MANAGER => 'dashboards.project_manager',
        \App\Models\User::ROLE_SITE_MANAGER => 'dashboards.site_manager',
        \App\Models\User::ROLE_ACCOUNTANT => 'dashboards.accountant',
        \App\Models\User::ROLE_EMPLOYEE => 'dashboards.employee',
        \App\Models\User::ROLE_CLIENT => 'client.portal',
        default => 'dashboard',
    };
    $dashboardUrl = route($dashboardRoute);
    $isSiteManagementActive = request()->routeIs('site_updates.daily')
        || request()->routeIs('site_updates.material')
        || request()->routeIs('site_updates.issues')
        || request()->routeIs('site_updates.progress');
@endphp

<a href="{{ $dashboardUrl }}" class="{{ request()->routeIs('dashboards.*') || request()->routeIs('client.portal') || request()->is('dashboard') || request()->is('client_portal') ? 'active' : '' }}">
    <i class="bi bi-speedometer2"></i> {{ $isClient ? 'Client Portal' : 'Dashboard' }}
</a>

@if($isClient)
<a href="{{ route('client.projects.index') }}" class="{{ request()->routeIs('client.projects.*') ? 'active' : '' }}">
    <i class="bi bi-kanban"></i> Projects
</a>
<a href="{{ route('client.meetings.index') }}" class="{{ request()->routeIs('client.meetings.*') ? 'active' : '' }}">
    <i class="bi bi-calendar-event"></i> Meetings
</a>
<a href="{{ route('client.agreements.index') }}" class="{{ request()->routeIs('client.agreements.*') ? 'active' : '' }}">
    <i class="bi bi-file-earmark-text"></i> Agreements
</a>
<a href="{{ route('client.billing.index') }}" class="{{ request()->routeIs('client.billing.*') || request()->routeIs('client.invoices.*') ? 'active' : '' }}">
    <i class="bi bi-receipt"></i> Billing
</a>
<a href="{{ route('client.handover.index') }}" class="{{ request()->routeIs('client.handover.*') ? 'active' : '' }}">
    <i class="bi bi-check2-square"></i> Handover
</a>
{{--<a href="{{ route('client.profile.edit') }}" class="{{ request()->routeIs('client.profile.*') ? 'active' : '' }}">
    <i class="bi bi-person"></i> My Profile
</a>
<a href="{{ route('client.settings') }}" class="{{ request()->routeIs('client.settings*') ? 'active' : '' }}">
    <i class="bi bi-gear"></i> Account Settings
</a>--}}
@else
<a href="{{ url('/projects') }}" class="{{ request()->is('projects*') ? 'active' : '' }}">
    <i class="bi bi-kanban"></i> Projects
</a>

@if($user->hasAnyRole([\App\Models\User::ROLE_ADMIN, \App\Models\User::ROLE_PROJECT_MANAGER]))
<a href="{{ route('assignments.index') }}" class="{{ request()->routeIs('assignments.*') ? 'active' : '' }}">
    <i class="bi bi-person-workspace"></i> Assignments
</a>
@endif

@if($user->hasRole(\App\Models\User::ROLE_ADMIN))
<a href="{{ route('users.index') }}" class="{{ request()->routeIs('users.*') ? 'active' : '' }}">
    <i class="bi bi-person-gear"></i> Users
</a>
<a href="{{ url('/clients') }}" class="{{ request()->is('clients*') ? 'active' : '' }}">
    <i class="bi bi-people"></i> Clients
</a>
<a href="{{ route('admin.email_logs.index') }}" class="{{ request()->routeIs('admin.email_logs.*') ? 'active' : '' }}">
    <i class="bi bi-envelope-paper"></i> Email Logs
</a>
<a href="{{ route('admin.settings.notifications') }}" class="{{ request()->routeIs('admin.settings.notifications') ? 'active' : '' }}">
    <i class="bi bi-sliders"></i> Email Settings
</a>
@endif

@if($user->hasAnyRole([\App\Models\User::ROLE_ADMIN, \App\Models\User::ROLE_PROJECT_MANAGER, \App\Models\User::ROLE_SITE_MANAGER, \App\Models\User::ROLE_EMPLOYEE, \App\Models\User::ROLE_CLIENT]))
<a href="{{ url('/meetings') }}" class="{{ request()->is('meetings*') ? 'active' : '' }}">
    <i class="bi bi-calendar-event"></i> Meetings
</a>
@endif

@if($user->hasAnyRole([\App\Models\User::ROLE_ADMIN, \App\Models\User::ROLE_PROJECT_MANAGER, \App\Models\User::ROLE_SITE_MANAGER, \App\Models\User::ROLE_CLIENT]))
<a href="{{ url('/agreements') }}" class="{{ request()->is('agreements*') ? 'active' : '' }}">
    <i class="bi bi-file-earmark-text"></i> Agreements
</a>
@endif

@if($user->hasAnyRole([\App\Models\User::ROLE_ADMIN, \App\Models\User::ROLE_PROJECT_MANAGER, \App\Models\User::ROLE_SITE_MANAGER, \App\Models\User::ROLE_EMPLOYEE]))
<a href="{{ route('change_requests.index') }}" class="{{ request()->routeIs('change_requests.*') ? 'active' : '' }}">
    <i class="bi bi-arrow-repeat"></i> Change Requests
</a>
@endif

@if($user->hasAnyRole([\App\Models\User::ROLE_ADMIN, \App\Models\User::ROLE_PROJECT_MANAGER, \App\Models\User::ROLE_SITE_MANAGER, \App\Models\User::ROLE_EMPLOYEE]))
<div class="sidebar-submenu-group {{ $isSiteManagementActive ? 'open' : '' }}">
    <a href="javascript:void(0);"
        class="sidebar-submenu-toggle {{ $isSiteManagementActive ? 'active' : '' }}"
        data-toggle="site-management-submenu"
        aria-expanded="{{ $isSiteManagementActive ? 'true' : 'false' }}">
        <span class="sidebar-menu-label">
            <i class="fa fa-sitemap"></i> Site Management
        </span>
        <i class="fa fa-angle-down sidebar-submenu-arrow"></i>
    </a>
    <div class="sidebar-submenu" id="site-management-submenu" @if(!$isSiteManagementActive) style="display:none" @endif>
        <a href="{{ route('site_updates.daily') }}" class="sidebar-submenu-link {{ request()->routeIs('site_updates.daily') ? 'active' : '' }}">
            <i class="fa fa-calendar-check-o"></i> Daily Updates
        </a>
        @if($user->hasAnyRole([\App\Models\User::ROLE_ADMIN, \App\Models\User::ROLE_SITE_MANAGER]))
        <a href="{{ route('site_updates.material') }}" class="sidebar-submenu-link {{ request()->routeIs('site_updates.material') ? 'active' : '' }}">
            <i class="fa fa-cubes"></i> Material Usage
        </a>
        @endif
        <a href="{{ route('site_updates.issues') }}" class="sidebar-submenu-link {{ request()->routeIs('site_updates.issues') ? 'active' : '' }}">
            <i class="fa fa-exclamation-triangle"></i> Issue Reporting
        </a>
        @if($user->hasAnyRole([\App\Models\User::ROLE_ADMIN, \App\Models\User::ROLE_SITE_MANAGER]))
        <a href="{{ route('site_updates.progress') }}" class="sidebar-submenu-link {{ request()->routeIs('site_updates.progress') ? 'active' : '' }}">
            <i class="fa fa-line-chart"></i> Work Progress
        </a>
        @endif
    </div>
</div>
@endif

@if($user->hasAnyRole([\App\Models\User::ROLE_ADMIN, \App\Models\User::ROLE_PROJECT_MANAGER, \App\Models\User::ROLE_ACCOUNTANT, \App\Models\User::ROLE_CLIENT]))
<a href="{{ url('/billing') }}" class="{{ request()->is('billing*') ? 'active' : '' }}">
    <i class="bi bi-receipt"></i> Billing
</a>
@endif

@if($user->hasAnyRole([\App\Models\User::ROLE_ADMIN, \App\Models\User::ROLE_ACCOUNTANT]))
<a href="{{ url('/accountant') }}" class="{{ request()->is('accountant*') ? 'active' : '' }}">
    <i class="bi bi-cash-stack"></i> Accountant
</a>
@endif

@if($user->hasAnyRole([\App\Models\User::ROLE_ADMIN, \App\Models\User::ROLE_PROJECT_MANAGER, \App\Models\User::ROLE_SITE_MANAGER, \App\Models\User::ROLE_ACCOUNTANT, \App\Models\User::ROLE_EMPLOYEE]))
<a href="{{ route('reports.index') }}" class="{{ request()->routeIs('reports.*') ? 'active' : '' }}">
    <i class="bi bi-bar-chart"></i> Reports
</a>
@endif

@if($user->hasAnyRole([\App\Models\User::ROLE_ADMIN, \App\Models\User::ROLE_PROJECT_MANAGER, \App\Models\User::ROLE_SITE_MANAGER, \App\Models\User::ROLE_CLIENT]))
<a href="{{ route('handover.index') }}" class="{{ request()->is('handover*') ? 'active' : '' }}">
    <i class="bi bi-check2-square"></i> Handover
</a>
@endif
{{--<a href="{{ route('profile.index') }}" class="{{ request()->routeIs('profile.index') ? 'active' : '' }}">
    <i class="bi bi-person"></i> My Profile
</a>
<a href="{{ route('profile.settings') }}" class="{{ request()->routeIs('profile.settings') ? 'active' : '' }}">
    <i class="bi bi-gear"></i> Account Settings
</a>--}}
@endif

</div>
