@extends('layout.app')

@section('title', 'Change Requests - ProjexaCon')

@push('styles')
<style>
    .section-box {
        background: white;
        padding: 20px;
        border-radius: 8px;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
    }
    .actions-column {
        white-space: nowrap;
        width: 1%;
        min-width: 330px;
    }
    .actions-column .btn {
        margin-right: 3px;
        display: inline-block;
        vertical-align: middle;
    }
    .actions-column form {
        display: inline-block;
        margin: 0;
        vertical-align: middle;
    }
    .status-column {
        white-space: nowrap;
        width: 100px;
    }
</style>
@endpush

@section('content')
@include('partials.page-header', [
    'title' => 'Change Request Management',
    'icon' => 'fa-exchange',
    'subtitle' => 'Track requested scope changes, approvals, and completion status.',
    'actions' => '<a href="' . route('change_requests.create') . '" class="btn btn-success"><i class="fa fa-plus"></i> Create Request</a>',
])

@if(session('success'))
<div class="alert alert-success">{{ session('success') }}</div>
@endif

@if(session('error'))
<div class="alert alert-danger">{{ session('error') }}</div>
@endif

<div class="section-box">
    <div class="table-responsive">
        <table class="table table-striped table-hover">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Title</th>
                    <th>Client</th>
                    <th>Project</th>
                    <th>Date</th>
                    <th class="status-column">Status</th>
                    <th class="actions-column">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($changeRequests as $request)
                <tr>
                    <td>CR{{ str_pad($request->id, 3, '0', STR_PAD_LEFT) }}</td>
                    <td>{{ $request->title }}</td>
                    <td>{{ $request->client->name ?? '-' }}</td>
                    <td>{{ $request->project->project_name ?? '-' }}</td>
                    <td>{{ $request->requested_date ? $request->requested_date->format('d M Y') : '-' }}</td>
                    <td class="status-column">
                        <span class="label
                            @if($request->status === \App\Models\ChangeRequest::STATUS_APPROVED) label-success
                            @elseif($request->status === \App\Models\ChangeRequest::STATUS_REJECTED) label-danger
                            @elseif($request->status === \App\Models\ChangeRequest::STATUS_COMPLETED) label-primary
                            @else label-warning
                            @endif">
                            {{ $request->status }}
                        </span>
                    </td>
                    <td class="actions-column">
                        <a href="{{ route('change_requests.show', $request) }}" class="btn btn-info btn-xs">
                            <i class="bi bi-eye"></i>
                        </a>
                        <a href="{{ route('change_requests.edit', $request) }}" class="btn btn-warning btn-xs">
                            <i class="bi bi-pencil"></i>
                        </a>

                        @if(auth()->user()->hasAnyRole([\App\Models\User::ROLE_ADMIN, \App\Models\User::ROLE_PROJECT_MANAGER]))
                        <form action="{{ route('change_requests.approve', $request) }}" method="POST" style="display:inline-block; margin: 0;">
                            @csrf
                            <button type="submit" class="btn btn-success btn-xs" {{ $request->status === \App\Models\ChangeRequest::STATUS_APPROVED ? 'disabled' : '' }}>Approve</button>
                        </form>
                        <form action="{{ route('change_requests.reject', $request) }}" method="POST" style="display:inline-block; margin: 0;">
                            @csrf
                            <button type="submit" class="btn btn-danger btn-xs" {{ $request->status === \App\Models\ChangeRequest::STATUS_REJECTED ? 'disabled' : '' }}>Reject</button>
                        </form>
                        <form action="{{ route('change_requests.destroy', $request) }}" method="POST" style="display:inline-block; margin: 0;" onsubmit="return confirm('Delete this change request?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-xs">
                                <i class="bi bi-trash"></i>
                            </button>
                        </form>
                        @endif

                        @if(auth()->user()->hasAnyRole([\App\Models\User::ROLE_ADMIN, \App\Models\User::ROLE_PROJECT_MANAGER, \App\Models\User::ROLE_SITE_MANAGER]))
                        <form action="{{ route('change_requests.complete', $request) }}" method="POST" style="display:inline-block; margin: 0;">
                            @csrf
                            <button type="submit" class="btn btn-primary btn-xs" {{ $request->status === \App\Models\ChangeRequest::STATUS_COMPLETED ? 'disabled' : '' }}>Complete</button>
                        </form>
                        @endif
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="text-center text-muted">No change requests found.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
