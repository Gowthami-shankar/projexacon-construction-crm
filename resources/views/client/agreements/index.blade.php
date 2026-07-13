@extends('layout.app')

@section('title', 'Client Agreements')

@include('agreements._styles')

@section('content')
@include('partials.page-header', [
    'title' => 'Agreements & Contracts',
    'icon' => 'fa-file-text',
    'subtitle' => 'View, download, and print all project agreements and contract documents.',
])


@if(session('success'))
<div class="alert alert-success alert-dismissible" role="alert">
    <button type="button" class="close" data-dismiss="alert"><span>&times;</span></button>
    <i class="fa fa-check-circle"></i> {{ session('success') }}
</div>
@endif

@if(session('error'))
<div class="alert alert-danger alert-dismissible" role="alert">
    <button type="button" class="close" data-dismiss="alert"><span>&times;</span></button>
    <i class="fa fa-exclamation-circle"></i> {{ session('error') }}
</div>
@endif

@include('agreements._stat-cards')

<div class="portal-card" style="margin-bottom:20px;">
    <div class="card-body">
        <form method="GET" action="{{ route('client.agreements.index') }}">
            <div class="input-group">
                <input type="text" name="search" class="form-control input-lg" placeholder="Search by agreement name or project..." value="{{ $searchTerm }}">
                <span class="input-group-btn">
                    <button class="btn btn-primary" type="submit"><i class="fa fa-search"></i> Search</button>
                    @if($searchTerm)
                    <a href="{{ route('client.agreements.index') }}" class="btn btn-default"><i class="fa fa-times"></i> Clear</a>
                    @endif
                </span>
            </div>
        </form>
    </div>
</div>

<div class="portal-card">
    <div class="card-header">
        <i class="fa fa-list"></i> Agreement Records
        @if($searchTerm)
        <span class="text-muted" style="font-size:12px; margin-left:10px;">Results for "{{ $searchTerm }}"</span>
        @endif
    </div>
    <div class="card-body">
        <div class="table-responsive responsive-table">
            <table class="table table-striped table-hover agreement-table">
                <thead>
                    <tr>
                        <th><i class="fa fa-file-o"></i> Agreement</th>
                        <th><i class="fa fa-briefcase"></i> Project</th>
                        <th><i class="fa fa-calendar"></i> Date</th>
                        <th><i class="fa fa-flag"></i> Status</th>
                        <th><i class="fa fa-cogs"></i> Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($agreements as $agreement)
                    <tr>
                        <td>
                            <strong>{{ $agreement->displayTitle() }}</strong>
                            <small class="text-muted" style="display:block;">{{ $agreement->agreement_type ?: 'General Agreement' }}</small>
                        </td>
                        <td>
                            <a href="{{ route('client.projects.show', $agreement->project_id) }}">
                                {{ $agreement->project->project_name ?? 'N/A' }}
                            </a>
                        </td>
                        <td>
                            {{ optional($agreement->agreement_date)->format('d M Y') ?: '—' }}
                            @if($agreement->end_date)
                            <small class="text-muted" style="display:block;">Expires: {{ $agreement->end_date->format('d M Y') }}</small>
                            @endif
                        </td>
                        <td>@include('agreements._status-badge', ['agreement' => $agreement])</td>
                        <td class="agreement-actions">
                            @if($agreement->storagePath())
                            <a href="{{ route('client.agreements.show', $agreement) }}" class="btn btn-sm btn-info"><i class="fa fa-eye"></i> View</a>
                            <a href="{{ route('client.agreements.download', $agreement) }}" class="btn btn-sm btn-primary"><i class="fa fa-download"></i> Download</a>
                            <a href="{{ route('client.agreements.print', $agreement) }}" class="btn btn-sm btn-default" target="_blank"><i class="fa fa-print"></i> Print</a>
                            @else
                            <span class="text-muted">No file</span>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="text-center" style="padding:40px 20px;">
                            <i class="fa fa-inbox" style="font-size:48px; color:#ddd; display:block; margin-bottom:10px;"></i>
                            <p class="text-muted"><strong>No agreements found</strong></p>
                            <p class="text-muted" style="font-size:12px;">
                                @if($searchTerm)
                                No results for "{{ $searchTerm }}".
                                @else
                                No agreements have been uploaded for your projects yet.
                                @endif
                            </p>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @foreach($agreements as $agreement)
        <div class="mobile-card">
            <div class="portal-card" style="box-shadow:none; margin-bottom:12px; border-left:4px solid #337ab7;">
                <div class="card-body">
                    <h4 style="margin-top:0;">{{ $agreement->displayTitle() }}</h4>
                    <p><strong>Project:</strong> {{ $agreement->project->project_name ?? 'N/A' }}</p>
                    <p class="text-muted">{{ optional($agreement->agreement_date)->format('d M Y') ?: 'Date not set' }}</p>
                    <p>@include('agreements._status-badge', ['agreement' => $agreement])</p>
                    <div class="agreement-actions">
                        @if($agreement->storagePath())
                        <a href="{{ route('client.agreements.show', $agreement) }}" class="btn btn-sm btn-info"><i class="fa fa-eye"></i> View</a>
                        <a href="{{ route('client.agreements.download', $agreement) }}" class="btn btn-sm btn-primary"><i class="fa fa-download"></i> Download</a>
                        <a href="{{ route('client.agreements.print', $agreement) }}" class="btn btn-sm btn-default" target="_blank"><i class="fa fa-print"></i> Print</a>
                        @endif
                    </div>
                </div>
            </div>
        </div>
        @endforeach
    </div>
</div>
@endsection
