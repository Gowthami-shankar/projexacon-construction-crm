@extends('layout.app')

@section('title', 'Create User - ProjexaCon')

@section('content')
@include('partials.page-header', [
    'title' => 'Create User',
    'icon' => 'fa-user-plus',
    'subtitle' => 'Add a new CRM user and assign their role.',
    'actions' => '<a href="' . route('users.index') . '" class="btn btn-default"><i class="fa fa-arrow-left"></i> Back</a>',
])

@if($errors->any())
<div class="alert alert-danger">
    <ul style="margin-bottom: 0;">
        @foreach($errors->all() as $error)
            <li>{{ $error }}</li>
        @endforeach
    </ul>
</div>
@endif

<div class="panel panel-default">
    <div class="panel-heading">
        <strong>User Details</strong>
    </div>
    <div class="panel-body">
        <form action="{{ route('users.store') }}" method="POST">
            @csrf

            <div class="row">
                <div class="col-md-6">
                    <div class="form-group">
                        <label>Name</label>
                        <input type="text" name="name" class="form-control" value="{{ old('name') }}" required>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-group">
                        <label>Email</label>
                        <input type="email" name="email" class="form-control" value="{{ old('email') }}" required>
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-md-6">
                    <div class="form-group">
                        <label>Password</label>
                        <input type="password" name="password" class="form-control" required>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-group">
                        <label>Confirm Password</label>
                        <input type="password" name="password_confirmation" class="form-control" required>
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-md-6">
                    <div class="form-group">
                        <label>Role</label>
                        <select name="role" class="form-control" required>
                            @foreach($roles as $role)
                                <option value="{{ $role }}" {{ old('role') === $role ? 'selected' : '' }}>{{ $role }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-group">
                        <label>Status</label>
                        <select name="status" class="form-control" required>
                            @foreach($statuses as $status)
                                <option value="{{ $status }}" {{ old('status', \App\Models\User::STATUS_ACTIVE) === $status ? 'selected' : '' }}>{{ $status }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
            </div>

            <button type="submit" class="btn btn-success">
                <i class="bi bi-check2"></i> Save User
            </button>
        </form>
    </div>
</div>
@endsection
