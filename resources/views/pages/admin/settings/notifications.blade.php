@extends('layout.app')

@section('title', 'Email Notification Settings - ProjexaCon')

@push('styles')
<style>
    .settings-card {
        background: white;
        padding: 30px;
        border-radius: 8px;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
        margin-bottom: 25px;
    }
    .toggle-row {
        padding: 15px 0;
        border-bottom: 1px solid #eef2f7;
    }
    .toggle-row:last-child {
        border-bottom: none;
    }
    .toggle-info h4 {
        margin: 0 0 5px 0;
        font-weight: 700;
        color: #1f2937;
        font-size: 15px;
    }
    .toggle-info p {
        margin: 0;
        color: #6b7280;
        font-size: 13px;
    }
    .checkbox-slider {
        margin-top: 10px;
    }
</style>
@endpush

@section('content')
@include('partials.page-header', [
    'title' => 'Email Settings',
    'icon' => 'fa-sliders',
    'subtitle' => 'Configure system-wide automatic email notification triggers.',
])

@if(session('success'))
<div class="alert alert-success alert-dismissible" role="alert">
    <button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">&times;</span></button>
    <i class="bi bi-check-circle-fill"></i> {{ session('success') }}
</div>
@endif

<div class="row">
    <div class="col-md-8 col-md-offset-2">
        <div class="settings-card">
            <h3 style="margin-top: 0; margin-bottom: 20px; font-weight: 700; color: #111827; border-bottom: 2px solid #3b82f6; padding-bottom: 10px;">
                <i class="bi bi-envelope-gear"></i> Notification Modules
            </h3>
            
            <form action="{{ route('admin.settings.notifications.update') }}" method="POST">
                @csrf
                
                <!-- Invoice Emails Toggle -->
                <div class="row toggle-row">
                    <div class="col-xs-9 toggle-info">
                        <h4>Invoice & Billing Notifications</h4>
                        <p>Sends an automated email to clients when an invoice is created, and issues alerts to both clients and accountants when payments become overdue.</p>
                    </div>
                    <div class="col-xs-3 text-right">
                        <label class="checkbox-inline checkbox-slider">
                            <input type="checkbox" name="invoice_emails" value="1" {{ $settings->invoice_emails ? 'checked' : '' }} style="transform: scale(1.5); cursor: pointer;">
                        </label>
                    </div>
                </div>

                <!-- Meeting Emails Toggle -->
                <div class="row toggle-row">
                    <div class="col-xs-9 toggle-info">
                        <h4>Meeting Notifications</h4>
                        <p>Notifies participants (clients, project managers, and site managers) instantly when a new meeting is scheduled or requested.</p>
                    </div>
                    <div class="col-xs-3 text-right">
                        <label class="checkbox-inline checkbox-slider">
                            <input type="checkbox" name="meeting_emails" value="1" {{ $settings->meeting_emails ? 'checked' : '' }} style="transform: scale(1.5); cursor: pointer;">
                        </label>
                    </div>
                </div>

                <!-- Progress Emails Toggle -->
                <div class="row toggle-row">
                    <div class="col-xs-9 toggle-info">
                        <h4>Daily Updates & Progress Notifications</h4>
                        <p>Dispatches daily work updates submitted by Site Managers to Admins, PMs, and clients, and emails comparative progress reports when milestones are modified.</p>
                    </div>
                    <div class="col-xs-3 text-right">
                        <label class="checkbox-inline checkbox-slider">
                            <input type="checkbox" name="progress_emails" value="1" {{ $settings->progress_emails ? 'checked' : '' }} style="transform: scale(1.5); cursor: pointer;">
                        </label>
                    </div>
                </div>

                <!-- Issue Emails Toggle -->
                <div class="row toggle-row">
                    <div class="col-xs-9 toggle-info">
                        <h4>Issue & Incident Reporting Notifications</h4>
                        <p>Notifies Admins and Project Managers instantly whenever a construction issue or bottleneck is reported on site by the engineering team.</p>
                    </div>
                    <div class="col-xs-3 text-right">
                        <label class="checkbox-inline checkbox-slider">
                            <input type="checkbox" name="issue_emails" value="1" {{ $settings->issue_emails ? 'checked' : '' }} style="transform: scale(1.5); cursor: pointer;">
                        </label>
                    </div>
                </div>

                <!-- Handover Emails Toggle -->
                <div class="row toggle-row">
                    <div class="col-xs-9 toggle-info">
                        <h4>Project Handover & Closing Notifications</h4>
                        <p>Dispatches formal handover alerts, completion certificates, and warranty details to clients when their project closing files are ready.</p>
                    </div>
                    <div class="col-xs-3 text-right">
                        <label class="checkbox-inline checkbox-slider">
                            <input type="checkbox" name="handover_emails" value="1" {{ $settings->handover_emails ? 'checked' : '' }} style="transform: scale(1.5); cursor: pointer;">
                        </label>
                    </div>
                </div>

                <!-- Action Button -->
                <div style="margin-top: 30px; text-align: right; border-top: 1px solid #eef2f7; padding-top: 20px;">
                    <button type="submit" class="btn btn-primary btn-lg" style="box-shadow: 0 4px 10px rgba(59, 130, 246, 0.2);">
                        <i class="bi bi-save"></i> Save Notification Settings
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
