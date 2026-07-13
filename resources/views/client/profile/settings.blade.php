@extends('layout.app')

@section('title', 'Client Account Settings')

@include('client._portal-styles')

@push('styles')
<style>
.settings-card{background:#fff;border:1px solid #e5e7eb;border-radius:8px;box-shadow:0 6px 18px rgba(15,23,42,.05);margin-bottom:20px;}
.settings-card .card-header{padding:15px 18px;border-bottom:1px solid #eef2f7;font-weight:700;}
.settings-card .card-body{padding:18px;}
.toggle-row{padding:12px 0;border-bottom:1px solid #eef2f7;}
.toggle-row:last-child{border-bottom:0;}
.toggle-row label{margin-bottom:0;}
.login-activity{margin:0;padding:0;list-style:none;}
.login-activity li{padding:10px 0;border-bottom:1px solid #eef2f7;}
.login-activity li:last-child{border-bottom:0;}
</style>
@endpush

@section('content')
@include('partials.page-header', [
    'title' => 'Account Settings',
    'icon' => 'fa-cog',
    'subtitle' => 'Manage account security and portal preferences.',
])

@if(session('success'))
<div class="alert alert-success">{{ session('success') }}</div>
@endif

@if($errors->any())
<div class="alert alert-danger">
    <ul style="margin-bottom:0; padding-left:20px;">
        @foreach($errors->all() as $error)
            <li>{{ $error }}</li>
        @endforeach
    </ul>
</div>
@endif

<div class="row">
    <div class="col-md-6">
        <div class="settings-card">
            <div class="card-header"><i class="fa fa-lock"></i> Security Settings</div>
            <div class="card-body">
                <form action="{{ route('client.settings.password') }}" method="POST">
                    @csrf
                    <div class="form-group">
                        <label>Current Password</label>
                        <input type="password" class="form-control" name="current_password" required>
                    </div>
                    <div class="form-group">
                        <label>New Password</label>
                        <input type="password" class="form-control" name="password" required>
                    </div>
                    <div class="form-group">
                        <label>Confirm Password</label>
                        <input type="password" class="form-control" name="password_confirmation" required>
                    </div>
                    <button type="submit" class="btn btn-primary"><i class="fa fa-key"></i> Update Password</button>
                </form>
            </div>
        </div>

        <div class="settings-card">
            <div class="card-header"><i class="fa fa-history"></i> Login Activity</div>
            <div class="card-body">
                <ul class="login-activity">
                    <li><strong>Portal profile</strong><br><span class="text-muted">{{ $client->company_name ?: $client->name }}</span></li>
                    <li><strong>Current role</strong><br><span class="text-muted">{{ $user->role }}</span></li>
                    <li><strong>Last account update</strong><br><span class="text-muted">{{ optional($user->updated_at)->format('d M Y, h:i A') ?: 'N/A' }}</span></li>
                </ul>
            </div>
        </div>
    </div>

    <div class="col-md-6">
        <div class="settings-card">
            <div class="card-header"><i class="fa fa-bell"></i> Notification Preferences</div>
            <div class="card-body">
                <form action="{{ route('client.settings.preferences') }}" method="POST">
                    @csrf
                    <div class="toggle-row">
                        <label><input type="checkbox" name="email_notifications" value="1" {{ $user->email_notifications ? 'checked' : '' }}> Email Notifications</label>
                    </div>
                    <div class="toggle-row">
                        <label><input type="checkbox" name="project_update_notifications" value="1" {{ $user->project_update_notifications ? 'checked' : '' }}> Project Update Notifications</label>
                    </div>
                    <div class="toggle-row">
                        <label><input type="checkbox" name="billing_notifications" value="1" {{ $user->billing_notifications ? 'checked' : '' }}> Billing Notifications</label>
                    </div>
                    <div class="toggle-row">
                        <label><input type="checkbox" name="dark_mode" value="1" {{ $user->dark_mode ? 'checked' : '' }}> Dark Mode</label>
                        <p class="help-block" style="margin-bottom:0;">Reserved for future interface theme support.</p>
                    </div>
                    <button type="submit" class="btn btn-success" style="margin-top:15px;"><i class="fa fa-save"></i> Save Preferences</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
