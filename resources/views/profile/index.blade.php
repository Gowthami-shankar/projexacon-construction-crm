@extends('layout.app')

@section('title', 'My Profile - ProjexaCon')

@push('styles')
<style>
.profile-card{background:#fff;border:1px solid #e5e7eb;border-radius:8px;box-shadow:0 6px 18px rgba(15,23,42,.05);margin-bottom:20px;}
.profile-card .card-header{padding:15px 18px;border-bottom:1px solid #eef2f7;font-weight:700;}
.profile-card .card-body{padding:18px;}
.profile-photo-preview{width:112px;height:112px;border-radius:50%;object-fit:cover;border:3px solid #fff;box-shadow:0 8px 18px rgba(15,23,42,.14);background:#1f3c88;color:#fff;display:flex;align-items:center;justify-content:center;font-size:42px;font-weight:700;margin-bottom:12px;}
.profile-photo-preview img{width:100%;height:100%;border-radius:50%;object-fit:cover;}
.role-pill{display:inline-block;background:#e8f1ff;color:#1f3c88;border-radius:999px;padding:5px 12px;font-weight:700;font-size:12px;}
</style>
@endpush

@section('content')
@include('partials.page-header', [
    'title' => 'My Profile',
    'icon' => 'fa-user',
    'subtitle' => 'Manage your personal and professional information.',
    'meta' => '<p class="page-header-meta" style="margin:0;"><i class="fa fa-shield"></i> Role: <strong>' . e($user->role) . '</strong></p>',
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

<div class="profile-card">
    <div class="card-header"><i class="fa fa-id-card"></i> Profile Information</div>
    <div class="card-body">
        <form action="{{ route('profile.update') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="row">
                <div class="col-md-3 text-center">
                    <div class="profile-photo-preview" id="profilePhotoPreview">
                        @if($user->profile_photo_path)
                            <img src="{{ route('profile.photo', $user) }}" alt="Profile photo">
                        @else
                            {{ strtoupper(substr($user->name, 0, 1)) }}
                        @endif
                    </div>
                    <label class="btn btn-default btn-sm">
                        <i class="fa fa-upload"></i> Edit Profile Photo
                        <input type="file" name="profile_photo" id="profilePhotoInput" accept=".jpg,.jpeg,.png,image/jpeg,image/png" style="display:none;">
                    </label>
                    <p class="help-block">JPG, JPEG, or PNG. Max 4 MB.</p>
                </div>
                <div class="col-md-9">
                    <div class="row">
                        <div class="col-sm-6">
                            <div class="form-group">
                                <label>Name</label>
                                <input type="text" name="name" class="form-control" value="{{ old('name', $user->name) }}" required>
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="form-group">
                                <label>Email</label>
                                <input type="email" name="email" class="form-control" value="{{ old('email', $user->email) }}" required>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-sm-6">
                            <div class="form-group">
                                <label>Phone</label>
                                <input type="text" name="phone" class="form-control" value="{{ old('phone', $user->phone) }}">
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="form-group">
                                <label>Company Name</label>
                                <input type="text" name="company_name" class="form-control" value="{{ old('company_name', $user->company_name) }}">
                            </div>
                        </div>
                    </div>
                    <div class="form-group">
                        <label>Address</label>
                        <textarea name="address" class="form-control" rows="3">{{ old('address', $user->address) }}</textarea>
                    </div>
                    <div class="form-group">
                        <label>Role</label><br>
                        <span class="role-pill">{{ $user->role }}</span>
                    </div>
                    <button type="submit" class="btn btn-primary"><i class="fa fa-save"></i> Save Changes</button>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
    $('#profilePhotoInput').on('change', function () {
        var file = this.files && this.files[0];
        if (!file) return;
        var reader = new FileReader();
        reader.onload = function (event) {
            $('#profilePhotoPreview').html('<img src="' + event.target.result + '" alt="Profile photo preview">');
        };
        reader.readAsDataURL(file);
    });
</script>
@endpush
