<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'ProjexaCon')</title>

    <link href="{{ asset('assets/bootstrap/css/bootstrap.min.css') }}" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">

    <style>
        body {
            margin: 0;
            font-family: Arial, Helvetica, sans-serif;
            background: #f3f4f6;
            overflow-x: hidden;
        }

        /* Sidebar Container */
        #wrapper {
            display: flex;
            width: 100%;
            align-items: stretch;
        }

        /* Sidebar Styles */
        .sidebar {
            min-width: 250px;
            max-width: 250px;
            height: 100vh;
            background: #1f2937;
            color: white;
            transition: all 0.3s;
            position: fixed;
            z-index: 1001;
            overflow-y: auto;
        }

        .sidebar.active {
            margin-left: 0 !important;
        }

        .sidebar-header {
            padding: 20px 18px;
            background: #111827;
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-bottom: 2px solid #1f3c88;
        }

        .sidebar-brand {
            display: flex;
            align-items: center;
            flex: 1;
            min-width: 0;
        }

        .sidebar-brand-icon {
            font-size: 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            width: 42px;
            height: 42px;
            margin-right: 13px;
            flex: 0 0 42px;
            background: linear-gradient(135deg, #1f3c88 0%, #3b82f6 100%);
            border-radius: 8px;
            color: white;
            line-height: 1;
            box-shadow: 0 8px 18px rgba(59, 130, 246, 0.22);
        }

        .sidebar .brand-mark {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 42px;
            height: 42px;
            margin-right: 13px;
            flex: 0 0 42px;
            background: linear-gradient(135deg, #1f3c88 0%, #3b82f6 100%);
            border-radius: 8px;
            color: white;
            font-size: 18px;
            font-weight: 700;
            line-height: 1;
            box-shadow: 0 8px 18px rgba(59, 130, 246, 0.22);
        }

        .sidebar .sidebar-brand-icon i {
            width: auto;
            margin: 0;
            line-height: 1;
        }

        .sidebar-brand-text {
            margin: 0;
            font-size: 20px;
            font-weight: 600;
            line-height: 1.2;
            color: white;
            letter-spacing: 0.2px;
            white-space: nowrap;
            background: linear-gradient(135deg, #60a5fa 0%, #93c5fd 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .sidebar a {
            display: block;
            color: #d1d5db;
            padding: 12px 20px;
            text-decoration: none;
            font-size: 15px;
            border-left: 3px solid transparent;
        }

        .sidebar a:hover,
        .sidebar a.active {
            background: #374151;
            color: white;
            border-left-color: #3b82f6;
            transition: 0.3s;
        }

        .sidebar i {
            margin-right: 10px;
            width: 20px;
            text-align: center;
        }

        .sidebar-submenu-group {
            width: 100%;
        }

        .sidebar-submenu-toggle {
            display: flex !important;
            align-items: center;
            justify-content: space-between;
        }

        .sidebar-menu-label {
            display: inline-flex;
            align-items: center;
        }

        .sidebar-submenu-arrow {
            margin-right: 0 !important;
            width: auto !important;
            font-size: 14px;
            transition: transform 0.25s ease;
        }

        .sidebar-submenu-group.open .sidebar-submenu-arrow {
            transform: rotate(180deg);
        }

        .sidebar-submenu {
            display: none;
            background: #18212f;
            padding: 6px 0;
        }

        .sidebar-submenu-link {
            padding: 10px 20px 10px 52px !important;
            font-size: 14px !important;
            color: #cbd5e1 !important;
            border-left: 3px solid transparent;
            background: transparent;
        }

        .sidebar-submenu-link i {
            margin-right: 10px;
            width: 18px;
            text-align: center;
        }

        .sidebar-submenu-link:hover,
        .sidebar-submenu-link.active {
            background: #2d3748 !important;
            color: #ffffff !important;
            border-left-color: #3b82f6;
        }

        /* Main Content */
        #content {
            width: calc(100% - 250px);
            margin-left: 250px;
            padding: 25px;
            min-height: 100vh;
            transition: all 0.3s;
            display: flex;
            flex-direction: column;
        }

        .top-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            background: white;
            padding: 8px 25px;
            margin: -25px -25px 25px -25px;
            border-bottom: 1px solid #e5e7eb;
            box-shadow: 0 1px 4px rgba(0, 0, 0, 0.03);
            z-index: 1000;
        }

        .user-profile {
            display: flex;
            align-items: center;
            cursor: pointer;
            padding: 6px 12px;
            border-radius: 12px;
            transition: all 0.2s ease;
        }

        .user-profile:hover {
            background: #f3f4f6;
        }

        .user-profile:hover .avatar {
            transform: scale(1.08);
            box-shadow: 0 4px 6px -1px rgba(59, 130, 246, 0.4);
        }

        .user-info {
            text-align: right;
            margin-right: 14px;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .user-name {
            display: block;
            font-size: 14px;
            font-weight: 700;
            color: #111827;
            line-height: 1.2;
        }

        .user-role {
            display: block;
            font-size: 10px;
            font-weight: 600;
            color: #9ca3af;
            text-transform: uppercase;
            letter-spacing: 0.1em;
            margin-top: 2px;
        }

        .avatar {
            width: 40px;
            height: 40px;
            background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%);
            color: white;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
            font-size: 16px;
            border: 2px solid white;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .dropdown-menu {
            margin-top: 10px;
            border: none;
            box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1);
            border-radius: 8px;
            min-width: 180px;
            padding: 8px 0;
        }

        .dropdown-menu>li>a {
            padding: 10px 20px;
            font-size: 14px;
            color: #374151;
        }

        .dropdown-menu>li>a:hover {
            background: #f3f4f6;
            color: #111827;
        }

        .dropdown-menu .divider {
            margin: 5px 0;
            background-color: #f3f4f6;
        }

        /* Mobile Navbar */
        .navbar-mobile {
            display: none;
            background: #111827;
            color: white;
            padding: 10px 20px;
            position: fixed;
            top: 0;
            width: 100%;
            z-index: 1000;
        }

        .navbar-mobile .burger-btn {
            background: none;
            border: none;
            color: white;
            font-size: 24px;
            cursor: pointer;
        }

        /* Overlay */
        #overlay {
            display: none;
            position: fixed;
            width: 100vw;
            height: 100vh;
            background: rgba(0, 0, 0, 0.5);
            z-index: 1000;
            top: 0;
            left: 0;
        }

        /* Close Button inside Sidebar */
        .close-sidebar {
            display: none;
            background: none;
            border: none;
            color: white;
            font-size: 24px;
            cursor: pointer;
        }

        /* Dashboard Stats */
        .dashboard-box {
            color: white;
            padding: 20px;
            border-radius: 6px;
            margin-bottom: 20px;
        }

        .bg-blue {
            background: #337ab7;
        }

        .bg-green {
            background: #5cb85c;
        }

        .bg-orange {
            background: #f0ad4e;
        }

        .bg-red {
            background: #d9534f;
        }

        .page-header-block {
            background: linear-gradient(135deg, #1f2937 0%, #2f4f6f 55%, #1e3a5f 100%);
            color: #fff;
            padding: 24px 26px;
            border-radius: 8px;
            margin-bottom: 22px;
            box-shadow: 0 10px 25px rgba(31, 41, 55, 0.18);
            border: 1px solid rgba(255, 255, 255, 0.06);
        }

        .page-header-block h2,
        .page-header-block h3,
        .page-header-block .page-header-title {
            margin: 0;
            font-size: 24px;
            font-weight: 700;
            color: #fff;
            line-height: 1.3;
        }

        .page-header-block .page-header-title i,
        .page-header-block h3 i {
            margin-right: 10px;
            opacity: 0.92;
        }

        .page-header-block p,
        .page-header-block .page-header-subtitle {
            margin: 8px 0 0;
            color: rgba(255, 255, 255, 0.82);
            font-size: 14px;
            line-height: 1.5;
        }

        .page-header-aside,
        .page-header-block .header-actions {
            margin-top: 0;
        }

        .page-header-meta {
            margin-top: 8px;
            color: rgba(255, 255, 255, 0.85);
            font-size: 13px;
            line-height: 1.6;
        }

        .page-header-meta strong {
            color: #fff;
        }

        .page-header-actions {
            margin-top: 10px;
        }

        .page-header-actions .btn {
            margin-left: 6px;
            margin-bottom: 6px;
        }

        .page-header-breadcrumb {
            margin-bottom: 10px;
        }

        .page-header-breadcrumb .breadcrumb {
            background: transparent;
            margin: 0;
            padding: 0;
        }

        .page-header-breadcrumb .breadcrumb > li,
        .page-header-breadcrumb .breadcrumb > li a {
            color: rgba(255, 255, 255, 0.75);
            font-size: 12px;
        }

        .page-header-breadcrumb .breadcrumb > li.active {
            color: rgba(255, 255, 255, 0.95);
        }

        .page-header-breadcrumb .breadcrumb > li + li:before {
            color: rgba(255, 255, 255, 0.45);
        }

        @media (max-width: 767px) {
            .page-header-aside,
            .page-header-block .header-actions {
                text-align: left;
                margin-top: 16px;
            }

            .page-header-actions .btn {
                margin-left: 0;
                margin-right: 6px;
            }
        }

        .portal-card {
            background: #fff;
            border: 1px solid #e5e7eb;
            border-radius: 8px;
            box-shadow: 0 6px 18px rgba(15, 23, 42, 0.05);
            margin-bottom: 20px;
        }

        .portal-card .card-header {
            border-bottom: 1px solid #eef2f7;
            padding: 15px 18px;
            font-weight: 700;
        }

        .portal-card .card-body {
            padding: 18px;
        }

        .summary-tile {
            background: #fff;
            border-radius: 8px;
            padding: 18px;
            border: 1px solid #e5e7eb;
            box-shadow: 0 6px 18px rgba(15, 23, 42, 0.05);
            margin-bottom: 20px;
            min-height: 120px;
        }

        .summary-tile .metric {
            font-size: 26px;
            font-weight: 700;
            color: #1f2937;
            margin-bottom: 6px;
        }

        .status-pill {
            display: inline-block;
            padding: 4px 10px;
            border-radius: 999px;
            font-size: 12px;
            font-weight: 700;
        }

        .status-planning {
            background: #fcf8e3;
            color: #8a6d3b;
        }

        .status-in-progress,
        .status-requested,
        .status-pending {
            background: #d9edf7;
            color: #31708f;
        }

        .status-completed,
        .status-paid,
        .status-signed,
        .status-active {
            background: #dff0d8;
            color: #3c763d;
        }

        .status-cancelled,
        .status-overdue,
        .status-expired {
            background: #f2dede;
            color: #a94442;
        }

        .timeline-list {
            list-style: none;
            padding: 0;
            margin: 0;
        }

        .timeline-list li {
            position: relative;
            padding: 0 0 18px 22px;
            border-left: 2px solid #d9e2ec;
            margin-left: 8px;
        }

        .timeline-list li:before {
            content: "";
            position: absolute;
            left: -7px;
            top: 3px;
            width: 12px;
            height: 12px;
            background: #337ab7;
            border-radius: 50%;
        }

        .timeline-list li:last-child {
            padding-bottom: 0;
        }

        .notification-item,
        .document-item,
        .info-row {
            padding: 12px 0;
            border-bottom: 1px solid #eef2f7;
        }

        .notification-item:last-child,
        .document-item:last-child,
        .info-row:last-child {
            border-bottom: 0;
        }

        .mobile-card {
            display: none;
        }

        /* Sidebar Brand Responsive */
        @media (max-width: 768px) {
            .sidebar-brand-icon,
            .sidebar .brand-mark {
                width: 38px;
                height: 38px;
                flex-basis: 38px;
                margin-right: 11px;
                font-size: 18px;
            }

            .sidebar-brand-text {
                font-size: 18px;
            }

            .sidebar-header {
                padding: 16px;
            }
        }

        /* Media Queries */
        @media (max-width: 991px) {
            .sidebar {
                margin-left: -250px;
            }

            #content {
                width: 100%;
                margin-left: 0;
                padding-top: 70px;
            }

            .navbar-mobile {
                display: flex;
                align-items: center;
                justify-content: space-between;
            }

            .close-sidebar {
                display: block;
            }

            #overlay.active {
                display: block;
            }

            .responsive-table {
                display: none;
            }

            .mobile-card {
                display: block;
            }
        }

        /* ── Unified KPI Card Styles ── */
        .kpi-card {
            background: #ffffff !important;
            border: 1px solid #e5e7eb !important;
            border-radius: 8px !important;
            padding: 20px !important;
            box-shadow: 0 2px 8px rgba(0,0,0,.05) !important;
            margin-bottom: 20px !important;
            position: relative !important;
            overflow: hidden !important;
            min-height: 110px !important;
            display: flex !important;
            flex-direction: column !important;
            justify-content: space-between !important;
            transition: transform 0.2s ease, box-shadow 0.2s ease !important;
        }
        .kpi-card:hover {
            transform: translateY(-2px) !important;
            box-shadow: 0 4px 12px rgba(0,0,0,.08) !important;
        }
        .kpi-card-content {
            padding-right: 50px !important;
        }
        .kpi-card-title {
            font-size: 11px !important;
            font-weight: 700 !important;
            text-transform: uppercase !important;
            color: #6b7280 !important;
            letter-spacing: 0.05em !important;
            margin: 0 0 6px 0 !important;
            display: block !important;
        }
        .kpi-card-value {
            font-size: 28px !important;
            font-weight: 700 !important;
            color: #111827 !important;
            line-height: 1.1 !important;
            margin: 0 !important;
        }
        .kpi-card-status {
            font-size: 12px !important;
            color: #6b7280 !important;
            margin-top: 6px !important;
            margin-bottom: 0 !important;
            display: block !important;
        }
        .kpi-card-icon-box {
            position: absolute !important;
            top: 20px !important;
            right: 20px !important;
            width: 40px !important;
            height: 40px !important;
            border-radius: 6px !important;
            display: flex !important;
            align-items: center !important;
            justify-content: center !important;
            font-size: 18px !important;
        }
        .kpi-icon-blue {
            background-color: #eff6ff !important;
            color: #3b82f6 !important;
            border: 1px solid #dbeafe !important;
        }
        .kpi-icon-green {
            background-color: #f0fdf4 !important;
            color: #22c55e !important;
            border: 1px solid #dcfce7 !important;
        }
        .kpi-icon-orange {
            background-color: #fff7ed !important;
            color: #f97316 !important;
            border: 1px solid #ffedd5 !important;
        }
        .kpi-icon-red {
            background-color: #fef2f2 !important;
            color: #ef4444 !important;
            border: 1px solid #fee2e2 !important;
        }
        .kpi-icon-purple {
            background-color: #faf5ff !important;
            color: #a855f7 !important;
            border: 1px solid #f3e8ff !important;
        }

        /* ── Unified Button Styles ── */
        .btn-primary {
            background-color: #3b82f6 !important;
            border-color: #2563eb !important;
            color: #ffffff !important;
            font-weight: 600 !important;
            border-radius: 6px !important;
        }
        .btn-primary:hover, .btn-primary:focus, .btn-primary:active {
            background-color: #2563eb !important;
            border-color: #1d4ed8 !important;
            color: #ffffff !important;
        }
        .btn-success {
            background-color: #10b981 !important;
            border-color: #059669 !important;
            color: #ffffff !important;
            font-weight: 600 !important;
            border-radius: 6px !important;
        }
        .btn-success:hover, .btn-success:focus, .btn-success:active {
            background-color: #059669 !important;
            border-color: #047857 !important;
            color: #ffffff !important;
        }
        .btn-warning {
            background-color: #f59e0b !important;
            border-color: #d97706 !important;
            color: #ffffff !important;
            font-weight: 600 !important;
            border-radius: 6px !important;
        }
        .btn-warning:hover, .btn-warning:focus, .btn-warning:active {
            background-color: #d97706 !important;
            border-color: #b45309 !important;
            color: #ffffff !important;
        }
        .btn-danger {
            background-color: #ef4444 !important;
            border-color: #dc2626 !important;
            color: #ffffff !important;
            font-weight: 600 !important;
            border-radius: 6px !important;
        }
        .btn-danger:hover, .btn-danger:focus, .btn-danger:active {
            background-color: #dc2626 !important;
            border-color: #b91c1c !important;
            color: #ffffff !important;
        }
        .btn-default {
            background-color: #f3f4f6 !important;
            border-color: #d1d5db !important;
            color: #374151 !important;
            font-weight: 600 !important;
            border-radius: 6px !important;
        }
        .btn-default:hover, .btn-default:focus, .btn-default:active {
            background-color: #e5e7eb !important;
            border-color: #9ca3af !important;
            color: #374151 !important;
        }

        /* ── Unified Label / Badge / Status Styles ── */
        .label-primary, .badge-primary {
            background-color: #3b82f6 !important;
            color: #ffffff !important;
            font-weight: 600 !important;
            font-size: 11px !important;
            padding: 4px 8px !important;
            border-radius: 4px !important;
        }
        .label-warning, .badge-warning {
            background-color: #f97316 !important;
            color: #ffffff !important;
            font-weight: 600 !important;
            font-size: 11px !important;
            padding: 4px 8px !important;
            border-radius: 4px !important;
        }
        .label-success, .badge-success {
            background-color: #22c55e !important;
            color: #ffffff !important;
            font-weight: 600 !important;
            font-size: 11px !important;
            padding: 4px 8px !important;
            border-radius: 4px !important;
        }
        .label-info, .badge-info {
            background-color: #eab308 !important;
            color: #ffffff !important;
            font-weight: 600 !important;
            font-size: 11px !important;
            padding: 4px 8px !important;
            border-radius: 4px !important;
        }
        .label-danger, .badge-danger {
            background-color: #ef4444 !important;
            color: #ffffff !important;
            font-weight: 600 !important;
            font-size: 11px !important;
            padding: 4px 8px !important;
            border-radius: 4px !important;
        }
        .label-default, .badge-default {
            background-color: #9ca3af !important;
            color: #ffffff !important;
            font-weight: 600 !important;
            font-size: 11px !important;
            padding: 4px 8px !important;
            border-radius: 4px !important;
        }

        /* ── Unified Cards / Panels Styles ── */
        .panel, .panel-default, .portal-card, .section-box {
            border-radius: 8px !important;
            border: 1px solid #e5e7eb !important;
            box-shadow: 0 2px 8px rgba(0,0,0,.05) !important;
            background: #ffffff !important;
            margin-bottom: 20px !important;
        }
        .panel-heading, .card-header {
            background-color: #ffffff !important;
            border-bottom: 1px solid #e5e7eb !important;
            border-top-left-radius: 8px !important;
            border-top-right-radius: 8px !important;
            padding: 14px 20px !important;
            font-weight: 700 !important;
            color: #111827 !important;
        }

        /* ── Unified Table Styles ── */
        .table {
            margin-bottom: 0 !important;
        }
        .table > thead > tr > th {
            background-color: #f9fafb !important;
            color: #374151 !important;
            font-weight: 700 !important;
            text-transform: uppercase !important;
            font-size: 11px !important;
            letter-spacing: 0.05em !important;
            border-bottom: 2px solid #e5e7eb !important;
            padding: 12px 16px !important;
        }
        .table > tbody > tr > td {
            padding: 12px 16px !important;
            vertical-align: middle !important;
            border-top: 1px solid #f3f4f6 !important;
        }
        .table-hover > tbody > tr:hover {
            background-color: #f9fafb !important;
        }
    </style>
    @stack('styles')
</head>

<body>

    <nav class="navbar-mobile">
        <button class="burger-btn" onclick="toggleSidebar()">
            <i class="bi bi-list"></i>
        </button>
        <h4 style="margin:0">CRM System</h4>
        <div></div> <!-- Spacer -->
    </nav>

    <div id="overlay" onclick="toggleSidebar()"></div>

    <div id="wrapper">
        <!-- Sidebar -->
        @include('layout.sidebar')

        <!-- Main Content Area -->
        <div id="content">
            <!-- Top Header -->
            <div class="top-header">
                <div class="hidden-xs hidden-sm">
                    <h4 style="margin:0; font-weight: 600; color: #111827">Welcome, {{ auth()->user()->name }}</h4>
                </div>

                <div class="dropdown" style="margin-left: auto;">
                    <div class="user-profile dropdown-toggle" data-toggle="dropdown" role="button" aria-haspopup="true"
                        aria-expanded="false" style="display: flex; align-items: center;">
                        <div class="user-info hidden-xs">
                            <span class="user-name">{{ Auth::user()->name }}</span>
                            <span class="user-role">{{ Auth::user()->role }}</span>
                        </div>
                        <div class="avatar shadow-sm">
                            @if(Auth::user()->profile_photo_path)
                                <img src="{{ route('profile.photo', Auth::user()) }}" alt="Profile photo" style="width:100%;height:100%;border-radius:50%;object-fit:cover;">
                            @else
                                {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                            @endif
                        </div>
                        <span class="caret text-muted" style="margin-left: 8px"></span>
                    </div>
                    <ul class="dropdown-menu dropdown-menu-right shadow">
                        <li class="dropdown-header hidden-sm hidden-md hidden-lg">{{ Auth::user()->name }}</li>
                        @if(Auth::user()->role === \App\Models\User::ROLE_CLIENT)
                        <li><a href="{{ route('client.profile.edit') }}"><i class="bi bi-person"></i> My Profile</a></li>
                        <li><a href="{{ route('client.settings') }}"><i class="bi bi-gear"></i> Account Settings</a></li>
                        @else
                        <li><a href="{{ route('profile.index') }}"><i class="bi bi-person"></i> My Profile</a></li>
                        <li><a href="{{ route('profile.settings') }}"><i class="bi bi-gear"></i> Account Settings</a></li>
                        @endif
                        <li role="separator" class="divider"></li>
                        <li>
                            <a href="#"
                                onclick="event.preventDefault(); document.getElementById('logout-form-header').submit();"
                                class="text-danger">
                                <i class="bi bi-box-arrow-right"></i> Log Out
                            </a>
                        </li>
                    </ul>
                </div>
                <form action="{{ route('logout') }}" method="POST" id="logout-form-header" style="display: none;">
                    @csrf
                </form>
            </div>

            <main style="flex: 1;">
                @yield('content')
            </main>

            <!-- Footer -->
            @include('layout.footer')
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-1.11.3.min.js"></script>
    <script src="{{ asset('assets/bootstrap/js/bootstrap.min.js') }}"></script>
    <script>
        function toggleSidebar() {
            document.querySelector('.sidebar').classList.toggle('active');
            document.getElementById('overlay').classList.toggle('active');
        }

        $(function() {
            var $siteManagementGroup = $('.sidebar-submenu-group');
            var $siteManagementToggle = $('.sidebar-submenu-toggle');
            var $siteManagementMenu = $('.sidebar-submenu');

            if ($siteManagementMenu.find('.sidebar-submenu-link.active').length) {
                $siteManagementGroup.addClass('open');
                $siteManagementMenu.show();
                $siteManagementToggle.attr('aria-expanded', 'true');
            }

            $siteManagementToggle.on('click', function(e) {
                e.preventDefault();

                var $group = $(this).closest('.sidebar-submenu-group');
                var $submenu = $group.find('.sidebar-submenu').first();
                var isOpen = $group.hasClass('open');

                $submenu.stop(true, true).slideToggle(200);
                $group.toggleClass('open', !isOpen);
                $(this).attr('aria-expanded', !isOpen ? 'true' : 'false');
            });
        });
    </script>
    @stack('scripts')
</body>

</html>
