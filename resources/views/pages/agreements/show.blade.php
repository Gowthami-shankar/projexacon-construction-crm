@extends('layout.app')

@section('title', $agreement->displayTitle() . ' - Agreement')

@include('agreements._styles')

@section('content')
@include('partials.page-header', [
    'title' => $agreement->displayTitle(),
    'icon' => 'fa-file-text',
    'subtitle' => 'Agreement details and document actions',
    'actions' => '<a href="' . route('agreements.index') . '" class="btn btn-default"><i class="fa fa-arrow-left"></i> Back</a>',
])

@if(session('error'))
<div class="alert alert-danger">{{ session('error') }}</div>
@endif

<div class="row">
    <div class="col-md-8">
        <div class="portal-card" style="margin-bottom:20px;">
            <div class="card-header"><i class="fa fa-info-circle"></i> Agreement Details</div>
            <div class="card-body">
                <div class="row">
                    <div class="col-sm-6">
                        <p><strong>Type</strong><br>{{ $agreement->agreement_type ?: 'General Agreement' }}</p>
                    </div>
                    <div class="col-sm-6">
                        <p><strong>Status</strong><br>@include('agreements._status-badge', ['agreement' => $agreement])</p>
                    </div>
                </div>
                <div class="row">
                    <div class="col-sm-6">
                        <p><strong>Project</strong><br>{{ $agreement->project->project_name ?? 'N/A' }}</p>
                    </div>
                    <div class="col-sm-6">
                        <p><strong>Client</strong><br>{{ $agreement->client->name ?? 'N/A' }}</p>
                    </div>
                </div>
                <div class="row">
                    <div class="col-sm-6">
                        <p><strong>Agreement Date</strong><br>{{ optional($agreement->agreement_date)->format('d M Y') ?: 'Not set' }}</p>
                    </div>
                    <div class="col-sm-6">
                        <p><strong>Expiration</strong><br>{{ optional($agreement->end_date)->format('d M Y') ?: 'No expiration' }}</p>
                    </div>
                </div>
                @if($agreement->description)
                <p><strong>Description</strong></p>
                <div style="background:#f9fafb; border:1px solid #e5e7eb; border-radius:4px; padding:15px;">{{ $agreement->description }}</div>
                @endif
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="portal-card">
            <div class="card-header"><i class="fa fa-cogs"></i> Actions</div>
            <div class="card-body agreement-actions">
                @if($agreement->storagePath())
                <a href="{{ route('agreements.download', $agreement) }}" class="btn btn-primary btn-block"><i class="fa fa-download"></i> Download PDF</a>
                <a href="{{ route('agreements.print', $agreement) }}" class="btn btn-default btn-block" target="_blank"><i class="fa fa-print"></i> Print</a>
                @else
                <p class="text-muted">No document file uploaded.</p>
                @endif
                <form action="{{ route('agreements.destroy', $agreement) }}" method="POST" onsubmit="return confirm('Delete this agreement?');" style="margin-top:10px;">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger btn-block"><i class="fa fa-trash"></i> Delete Agreement</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
