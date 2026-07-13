@extends('layout.app')

@section('title', 'Client Profile')

@include('client._portal-styles')

@push('styles')
<style>
.profile-photo-preview{width:112px;height:112px;border-radius:50%;object-fit:cover;border:3px solid #fff;box-shadow:0 8px 18px rgba(15,23,42,.14);background:#1f3c88;color:#fff;display:flex;align-items:center;justify-content:center;font-size:42px;font-weight:700;margin-bottom:12px;}
.profile-photo-preview img{width:100%;height:100%;border-radius:50%;object-fit:cover;}
.role-pill{display:inline-block;background:#e8f1ff;color:#1f3c88;border-radius:999px;padding:5px 12px;font-weight:700;font-size:12px;}
</style>
@endpush

@section('content')
@include('partials.page-header', [
    'title' => 'My Profile',
    'icon' => 'fa-user',
    'subtitle' => 'Manage your personal and professional contact information.',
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

<div class="portal-card">
    <div class="card-header"><i class="fa fa-id-card"></i> Profile Information</div>
    <div class="card-body">
        <form action="{{ route('client.profile.update') }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            <div class="row">
                <div class="col-md-3 text-center">
                    <div class="profile-photo-preview" id="clientProfilePhotoPreview">
                        @if(Auth::user()->profile_photo_path)
                            <img src="{{ route('profile.photo', Auth::user()) }}" alt="Profile photo">
                        @else
                            {{ strtoupper(substr($client->name, 0, 1)) }}
                        @endif
                    </div>
                    <label class="btn btn-default btn-sm">
                        <i class="fa fa-upload"></i> Edit Profile Photo
                        <input type="file" name="profile_photo" id="clientProfilePhotoInput" accept=".jpg,.jpeg,.png,image/jpeg,image/png" style="display:none;">
                    </label>
                    <p class="help-block">JPG, JPEG, or PNG. Max 4 MB.</p>
                </div>
                <div class="col-md-9">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Name</label>
                                <input type="text" name="name" class="form-control" value="{{ old('name', $client->name) }}" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Company Name</label>
                                <input type="text" name="company_name" class="form-control" value="{{ old('company_name', $client->company_name) }}">
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Email</label>
                                <input type="email" name="email" class="form-control" value="{{ old('email', $client->email) }}" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label>Phone</label>
                                <input type="text" name="phone" class="form-control" value="{{ old('phone', $client->phone) }}">
                            </div>
                        </div>
                    </div>

                    <div class="form-group">
                        <label>Address</label>
                        <textarea name="address" class="form-control" rows="4">{{ old('address', $client->address) }}</textarea>
                    </div>

                    <div class="form-group">
                        <label>Role</label><br>
                        <span class="role-pill">{{ Auth::user()->role }}</span>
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
    $('#clientProfilePhotoInput').on('change', function () {
        var file = this.files && this.files[0];
        if (!file) return;
        var reader = new FileReader();
        reader.onload = function (event) {
            $('#clientProfilePhotoPreview').html('<img src="' + event.target.result + '" alt="Profile photo preview">');
        };
        reader.readAsDataURL(file);
    });
</script>
@endpush
