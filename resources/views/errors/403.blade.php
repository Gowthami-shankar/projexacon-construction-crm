@extends('layout.app')

@section('title', 'Access Denied - ProjexaCon')

@push('styles')
<style>
    .error-wrap {
        min-height: 520px;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .error-panel {
        background: #fff;
        border: 1px solid #e5e7eb;
        border-radius: 8px;
        box-shadow: 0 10px 24px rgba(15, 23, 42, 0.08);
        max-width: 680px;
        width: 100%;
        padding: 36px;
        text-align: center;
    }

    .error-icon {
        width: 76px;
        height: 76px;
        border-radius: 50%;
        background: #f2dede;
        color: #a94442;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 34px;
        margin-bottom: 18px;
    }

    .error-code {
        font-size: 13px;
        font-weight: 700;
        letter-spacing: 0.12em;
        color: #6b7280;
        text-transform: uppercase;
        margin-bottom: 8px;
    }

    .error-panel h2 {
        margin-top: 0;
        color: #111827;
        font-weight: 700;
    }

    .error-panel p {
        color: #6b7280;
        font-size: 15px;
        margin-bottom: 24px;
    }

    .error-actions .btn {
        margin: 4px;
    }
</style>
@endpush

@section('content')
@php
    $user = Auth::user();
    $dashboardRoute = match ($user->role) {
        \App\Models\User::ROLE_ADMIN => 'dashboards.admin',
        \App\Models\User::ROLE_PROJECT_MANAGER => 'dashboards.project_manager',
        \App\Models\User::ROLE_SITE_MANAGER => 'dashboards.site_manager',
        \App\Models\User::ROLE_ACCOUNTANT => 'dashboards.accountant',
        \App\Models\User::ROLE_EMPLOYEE => 'dashboards.employee',
        \App\Models\User::ROLE_CLIENT => 'client.portal',
        default => 'dashboard',
    };
@endphp

<div class="error-wrap">
    <div class="error-panel">
        <div class="error-icon">
            <i class="bi bi-shield-lock"></i>
        </div>
        <div class="error-code">403 Unauthorized</div>
        <h2>Access Denied</h2>
        <p>
            You do not have permission to view this page. If you believe this is a mistake,
            please contact the administrator.
        </p>
        <div class="error-actions">
            <button type="button" class="btn btn-default" onclick="window.history.back();">
                <i class="bi bi-arrow-left"></i> Go Back
            </button>
            <a href="{{ route($dashboardRoute) }}" class="btn btn-primary">
                <i class="bi bi-speedometer2"></i> Dashboard
            </a>
        </div>
    </div>
</div>
@endsection
