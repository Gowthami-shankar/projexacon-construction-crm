@extends('layout.app')

@section('title', 'Agreements - ProjexaCon')

@include('agreements._styles')

@section('content')
@include('partials.page-header', [
    'title' => 'Agreements & Contracts',
    'icon' => 'fa-file-text',
    'subtitle' => 'Manage client agreements, upload documents, and track signing status across projects.',
    'actions' => '<button class="btn btn-success" data-toggle="modal" data-target="#uploadAgreementModal"><i class="fa fa-upload"></i> Upload Agreement</button>',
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

@if($errors->any())
<div class="alert alert-danger">
    <ul style="margin-bottom:0;">
        @foreach($errors->all() as $error)
        <li>{{ $error }}</li>
        @endforeach
    </ul>
</div>
@endif

@include('agreements._stat-cards')

<div class="portal-card" style="margin-bottom:20px;">
    <div class="card-body">
        <form method="GET" action="{{ route('agreements.index') }}">
            <div class="input-group">
                <input type="text" name="search" class="form-control input-lg" placeholder="Search by agreement name or project..." value="{{ $searchTerm }}">
                <span class="input-group-btn">
                    <button class="btn btn-primary" type="submit"><i class="fa fa-search"></i> Search</button>
                    @if($searchTerm)
                    <a href="{{ route('agreements.index') }}" class="btn btn-default"><i class="fa fa-times"></i> Clear</a>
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
                        <th><i class="fa fa-user"></i> Client</th>
                        <th><i class="fa fa-calendar"></i> Date</th>
                        <th class="status-column"><i class="fa fa-flag"></i> Status</th>
                        <th class="actions-column"><i class="fa fa-cogs"></i> Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($agreements as $agreement)
                    <tr>
                        <td>
                            <strong>{{ $agreement->displayTitle() }}</strong>
                            <div class="text-muted" style="font-size:12px; margin-top:3px;">{{ $agreement->agreement_type ?: 'General Agreement' }}</div>
                        </td>
                        <td>{{ $agreement->project->project_name ?? 'N/A' }}</td>
                        <td>{{ $agreement->client->name ?? 'N/A' }}</td>
                        <td>
                            {{ optional($agreement->agreement_date)->format('d M Y') ?: '—' }}
                            @if($agreement->end_date)
                            <small class="text-muted" style="display:block;">Expires: {{ $agreement->end_date->format('d M Y') }}</small>
                            @endif
                        </td>
                        <td class="status-column">@include('agreements._status-badge', ['agreement' => $agreement])</td>
                        <td class="actions-column">
                            <a href="{{ route('agreements.show', $agreement) }}" class="btn btn-xs btn-info" title="View">
                                <i class="fa fa-eye"></i> View
                            </a>
                            @if($agreement->storagePath())
                            <a href="{{ route('agreements.download', $agreement) }}" class="btn btn-xs btn-primary" title="Download">
                                <i class="fa fa-download"></i> Download
                            </a>
                            <a href="{{ route('agreements.print', $agreement) }}" class="btn btn-xs btn-default" target="_blank" title="Print">
                                <i class="fa fa-print"></i> Print
                            </a>
                            @endif
                            <form action="{{ route('agreements.destroy', $agreement) }}" method="POST" style="display:inline-block; margin:0;" onsubmit="return confirm('Delete this agreement?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-xs btn-danger" title="Delete">
                                    <i class="fa fa-trash"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="text-center" style="padding:40px 20px;">
                            <i class="fa fa-inbox" style="font-size:48px; color:#ddd; display:block; margin-bottom:10px;"></i>
                            <p class="text-muted"><strong>No agreements found</strong></p>
                            <p class="text-muted" style="font-size:12px;">
                                @if($searchTerm)
                                No results for "{{ $searchTerm }}". Try another search term.
                                @else
                                Upload your first agreement using the button above.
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
                    <p style="margin:5px 0;"><strong>Project:</strong> {{ $agreement->project->project_name ?? 'N/A' }}</p>
                    <p style="margin:5px 0;"><strong>Client:</strong> {{ $agreement->client->name ?? 'N/A' }}</p>
                    <p style="margin:5px 0; color:#999;">{{ optional($agreement->agreement_date)->format('d M Y') ?: 'Date not set' }}</p>
                    <p style="margin:10px 0;">@include('agreements._status-badge', ['agreement' => $agreement])</p>
                    <div class="agreement-actions">
                        <a href="{{ route('agreements.show', $agreement) }}" class="btn btn-sm btn-info"><i class="fa fa-eye"></i> View</a>
                        @if($agreement->storagePath())
                        <a href="{{ route('agreements.download', $agreement) }}" class="btn btn-sm btn-primary"><i class="fa fa-download"></i> Download</a>
                        <a href="{{ route('agreements.print', $agreement) }}" class="btn btn-sm btn-default" target="_blank"><i class="fa fa-print"></i> Print</a>
                        @endif
                    </div>
                </div>
            </div>
        </div>
        @endforeach
    </div>
</div>

<div class="modal fade" id="uploadAgreementModal" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal"><span>&times;</span></button>
                <h4 class="modal-title"><i class="fa fa-upload"></i> Upload Agreement</h4>
            </div>
            <form method="POST" action="{{ route('agreements.store') }}" enctype="multipart/form-data">
                @csrf
                <div class="modal-body">
                    <div class="row">
                        <div class="col-sm-6">
                            <div class="form-group">
                                <label>Agreement Title</label>
                                <input type="text" name="title" class="form-control" placeholder="e.g. Main Construction Contract" value="{{ old('title') }}" required>
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="form-group">
                                <label>Agreement Type</label>
                                <select name="agreement_type" class="form-control" required>
                                    <option value="Service Agreement">Service Agreement</option>
                                    <option value="Contract">Contract</option>
                                    <option value="NDA">Non-Disclosure Agreement</option>
                                    <option value="Work Order">Work Order</option>
                                    <option value="Material Supply">Material Supply</option>
                                    <option value="Other">Other</option>
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="form-group">
                        <label>Project</label>
                        <select name="project_id" class="form-control" required>
                            <option value="">Select project...</option>
                            @foreach($projects as $project)
                            <option value="{{ $project->id }}" {{ old('project_id') == $project->id ? 'selected' : '' }}>{{ $project->project_name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="row">
                        <div class="col-sm-4">
                            <div class="form-group">
                                <label>Agreement Date</label>
                                <input type="date" name="agreement_date" class="form-control" value="{{ old('agreement_date', date('Y-m-d')) }}" required>
                            </div>
                        </div>
                        <div class="col-sm-4">
                            <div class="form-group">
                                <label>Expiration Date</label>
                                <input type="date" name="end_date" class="form-control" value="{{ old('end_date') }}">
                            </div>
                        </div>
                        <div class="col-sm-4">
                            <div class="form-group">
                                <label>Status</label>
                                <select name="status" class="form-control" required>
                                    <option value="Pending">Pending</option>
                                    <option value="Signed">Signed</option>
                                    <option value="Expired">Expired</option>
                                    <option value="Draft">Draft</option>
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="form-group">
                        <label>Description (optional)</label>
                        <textarea name="description" class="form-control" rows="3" placeholder="Brief summary of agreement terms...">{{ old('description') }}</textarea>
                    </div>
                    <div class="form-group">
                        <label>Agreement File (PDF)</label>
                        <input type="file" name="file" class="form-control" accept=".pdf" required>
                        <p class="help-block">PDF only, maximum 10MB.</p>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-default" data-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-success"><i class="fa fa-upload"></i> Upload Agreement</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
