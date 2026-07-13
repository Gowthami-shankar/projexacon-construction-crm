@extends('layout.app')

@section('title', $agreement->title ?: 'Agreement')

@section('content')
@include('partials.page-header', [
    'title' => $agreement->displayTitle(),
    'icon' => 'fa-file-text',
    'subtitle' => 'Review agreement details and take actions',
    'actions' => '<a href="' . route('client.agreements.index') . '" class="btn btn-default"><i class="fa fa-arrow-left"></i> Back to Agreements</a>',
])

<div class="row">
    <div class="col-md-8">
        <!-- Agreement Details Card -->
        <div class="portal-card" style="margin-bottom:20px;">
            <div class="card-header">
                <i class="fa fa-info-circle"></i> Agreement Details
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-sm-6">
                        <div class="form-group">
                            <label style="font-weight:600; color:#333;">Agreement Title</label>
                            <p style="margin:0; font-size:15px;">{{ $agreement->title ?: 'Not specified' }}</p>
                        </div>
                    </div>
                    <div class="col-sm-6">
                        <div class="form-group">
                            <label style="font-weight:600; color:#333;">Agreement Type</label>
                            <p style="margin:0; font-size:15px;">{{ $agreement->agreement_type ?: 'General Agreement' }}</p>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-sm-6">
                        <div class="form-group">
                            <label style="font-weight:600; color:#333;">Project</label>
                            <p style="margin:0;">
                                <a href="{{ route('client.projects.show', $agreement->project_id) }}" style="text-decoration:none; font-size:15px;">
                                    {{ $agreement->project->project_name ?? 'N/A' }}
                                    <i class="fa fa-external-link" style="margin-left:5px; font-size:12px;"></i>
                                </a>
                            </p>
                        </div>
                    </div>
                    <div class="col-sm-6">
                        <div class="form-group">
                            <label style="font-weight:600; color:#333;">Status</label>
                            <p style="margin:0;">
                                @include('agreements._status-badge', ['agreement' => $agreement])
                            </p>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-sm-6">
                        <div class="form-group">
                            <label style="font-weight:600; color:#333;">Agreement Date</label>
                            <p style="margin:0; font-size:15px;">
                                @if($agreement->agreement_date)
                                    {{ $agreement->agreement_date->format('d M Y') }}
                                    <small class="text-muted">({{ $agreement->agreement_date->diffForHumans() }})</small>
                                @else
                                    <span class="text-muted">Not specified</span>
                                @endif
                            </p>
                        </div>
                    </div>
                    <div class="col-sm-6">
                        <div class="form-group">
                            <label style="font-weight:600; color:#333;">Expiration Date</label>
                            <p style="margin:0; font-size:15px;">
                                @if($agreement->end_date)
                                    {{ $agreement->end_date->format('d M Y') }}
                                    <small class="text-muted">
                                        @if($agreement->isExpired())
                                            (Expired {{ $agreement->end_date->diffForHumans() }})
                                        @else
                                            (Expires {{ $agreement->end_date->diffForHumans() }})
                                        @endif
                                    </small>
                                @else
                                    <span class="text-muted">No expiration</span>
                                @endif
                            </p>
                        </div>
                    </div>
                </div>

                @if($agreement->description)
                <div class="form-group">
                    <label style="font-weight:600; color:#333;">Description</label>
                    <div style="background-color:#f9f9f9; border:1px solid #eee; border-radius:4px; padding:15px; font-size:14px; line-height:1.6;">
                        {{ $agreement->description }}
                    </div>
                </div>
                @endif

                @if($agreement->is_signed)
                <div class="row">
                    <div class="col-sm-6">
                        <div class="form-group">
                            <label style="font-weight:600; color:#333;">Signed Date</label>
                            <p style="margin:0; font-size:15px;">
                                @if($agreement->signed_date)
                                    {{ $agreement->signed_date->format('d M Y') }}
                                    <small class="text-muted">({{ $agreement->signed_date->diffForHumans() }})</small>
                                @else
                                    <span class="text-muted">Not recorded</span>
                                @endif
                            </p>
                        </div>
                    </div>
                    <div class="col-sm-6">
                        <div class="form-group">
                            <label style="font-weight:600; color:#333;">Signed By</label>
                            <p style="margin:0; font-size:15px;">
                                {{ $agreement->signed_by ?: 'Not recorded' }}
                            </p>
                        </div>
                    </div>
                </div>
                @endif
            </div>
        </div>

        <!-- File Preview Card -->
        @if($agreement->storagePath())
        <div class="portal-card">
            <div class="card-header">
                <i class="fa fa-file-pdf-o"></i> Document
            </div>
            <div class="card-body" style="text-align:center; padding:30px;">
                <i class="fa fa-file-pdf-o" style="font-size:64px; color:#dc3545; margin-bottom:15px; display:block;"></i>
                <p style="font-size:14px; color:#666; margin-bottom:15px;">
                    @php
                        $fileName = $agreement->file_path ? basename($agreement->file_path) : ($agreement->document?->file_name ?? 'agreement.pdf');
                    @endphp
                    {{ $fileName }}
                </p>
                <p style="font-size:12px; color:#999; margin-bottom:20px;">
                    PDF Document • 
                    @if($agreement->file_path)
                        {{ \Storage::size($agreement->file_path) ? round(\Storage::size($agreement->file_path) / 1024, 1) : '?' }}KB
                    @else
                        Document file
                    @endif
                </p>
            </div>
        </div>
        @endif
    </div>

    <div class="col-md-4">
        <!-- Actions Card -->
        <div class="portal-card" style="margin-bottom:20px;">
            <div class="card-header">
                <i class="fa fa-cogs"></i> Actions
            </div>
            <div class="card-body" style="padding:15px;">
                @if($agreement->storagePath())
                <a href="{{ route('client.agreements.download', $agreement) }}" class="btn btn-block btn-primary" style="margin-bottom:10px;">
                    <i class="fa fa-download"></i> Download PDF
                </a>
                <a href="{{ route('client.agreements.print', $agreement) }}" class="btn btn-block btn-default">
                    <i class="fa fa-print"></i> Print
                </a>
                @else
                <p class="text-muted" style="font-size:12px;">No document file available for this agreement.</p>
                @endif
            </div>
        </div>

        <!-- Info Card -->
        <div class="portal-card">
            <div class="card-header">
                <i class="fa fa-question-circle"></i> Information
            </div>
            <div class="card-body" style="padding:15px;">
                <p style="font-size:12px; line-height:1.6; color:#666; margin:0;">
                    This agreement document is securely stored and accessible only to authorized project members. 
                    For questions about the terms or signing process, please contact your project manager.
                </p>
            </div>
        </div>
    </div>
</div>

<style>
.badge-status {
    padding: 8px 12px;
    font-size: 12px;
    font-weight: 600;
}
.badge-success { background-color: #28a745; }
.badge-warning { background-color: #ffc107; color: #333; }
.badge-danger { background-color: #dc3545; }
</style>
@endsection
