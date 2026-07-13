@extends('layout.app')

@section('title', 'User Management - ProjexaCon')

@push('styles')
<style>
    .table-box {
        background: white;
        padding: 20px;
        border-radius: 8px;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
    }

    .page-actions {
        margin: 20px 0;
    }
</style>
@endpush

@section('content')
@include('partials.page-header', [
    'title' => 'User Management',
    'icon' => 'fa-users',
    'subtitle' => 'Manage CRM users, roles, and account access.',
    'actions' => '<a href="' . route('users.create') . '" class="btn btn-success"><i class="fa fa-user-plus"></i> Create User</a>',
])

@if(session('success'))
<div class="alert alert-success">{{ session('success') }}</div>
@endif

@if(session('error'))
<div class="alert alert-danger">{{ session('error') }}</div>
@endif

@if($errors->any())
<div class="alert alert-danger">
    <ul style="margin-bottom: 0;">
        @foreach($errors->all() as $error)
            <li>{{ $error }}</li>
        @endforeach
    </ul>
</div>
@endif

<div class="table-box">
    <div class="table-responsive">
        <table class="table table-striped table-hover">
            <thead>
                <tr>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Role</th>
                    <th>Status</th>
                    <th>Created</th>
                    <th class="text-right">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($users as $user)
                <tr>
                    <td>{{ $user->name }}</td>
                    <td>{{ $user->email }}</td>
                    <td>{{ $user->role }}</td>
                    <td>
                        <span class="status-pill {{ $user->status === \App\Models\User::STATUS_ACTIVE ? 'status-active' : 'status-expired' }}">
                            {{ $user->status }}
                        </span>
                    </td>
                    <td>{{ $user->created_at ? $user->created_at->format('d M Y') : '-' }}</td>
                    <td class="text-right">
                        <a href="{{ route('users.edit', $user) }}" class="btn btn-warning btn-xs">
                            <i class="bi bi-pencil"></i> Edit
                        </a>
                        <form action="{{ route('users.destroy', $user) }}" method="POST" style="display:inline;" onsubmit="return confirm('Delete this user?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-xs" {{ auth()->id() === $user->id ? 'disabled' : '' }}>
                                <i class="bi bi-trash"></i> Delete
                            </button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="text-center text-muted">No users found.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
