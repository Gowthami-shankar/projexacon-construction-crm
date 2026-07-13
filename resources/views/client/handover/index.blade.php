@extends('layout.app')

@section('title', 'Client Handover')

@php
    use Illuminate\Support\Str;
    $totalHandovers = $handovers->count();
    $certificatesIssued = $handovers->filter(fn ($h) => $h->certificate_issued)->count();
    $approvedHandovers = $handovers->filter(fn ($h) => $h->isApproved())->count();
@endphp

@include('client._portal-styles')

@push('styles')
<style>
.handover-approval-box{
    background:#f8fafc;
    border:1px solid #dbe4f0;
    border-radius:8px;
    padding:16px;
    margin-top:18px;
}
.handover-approval-box.approved{
    background:#f4fbf6;
    border-color:#c8e6d1;
}
.approval-title{
    margin:0 0 12px;
    font-weight:700;
    color:#1f2937;
}
.signature-preview{
    max-width:180px;
    max-height:80px;
    border:1px solid #dbe4f0;
    border-radius:6px;
    background:#fff;
    padding:6px;
}
.approval-actions{
    margin-top:12px;
}
</style>
@endpush

@section('content')
@include('partials.page-header', [
    'title' => 'Handover',
    'icon' => 'fa-handshake-o',
    'subtitle' => 'Review completion details, handover checklist, final certificates, and closeout documents.',
])

@include('client._alerts')

<div class="row" style="margin-bottom:25px;">
    @include('client._stat-card', ['value' => $totalHandovers, 'label' => 'Handover Records', 'icon' => 'fa-archive', 'color' => 'blue', 'cols' => 3])
    @include('client._stat-card', ['value' => 'Rs ' . number_format($summary['paid'] ?? 0, 0), 'label' => 'Paid (Closeout)', 'subtitle' => 'Final invoices paid.', 'icon' => 'fa-check-circle', 'color' => 'green', 'cols' => 3])
    @include('client._stat-card', ['value' => 'Rs ' . number_format($summary['pending'] ?? 0, 0), 'label' => 'Pending (Closeout)', 'subtitle' => 'Outstanding closeout amounts.', 'icon' => 'fa-clock-o', 'color' => 'orange', 'cols' => 3])
    @include('client._stat-card', ['value' => $approvedHandovers . ' / ' . max($totalHandovers, 1), 'label' => 'Client Sign-offs', 'subtitle' => $certificatesIssued . ' certificates issued.', 'icon' => 'fa-pencil-square-o', 'color' => 'green', 'cols' => 3])
</div>

<div class="portal-card">
    <div class="card-header"><i class="fa fa-list"></i> Completion Records</div>
    <div class="card-body">
        @forelse($handovers as $handover)
        <div class="portal-card portal-nested-card">
            <div class="card-body">
                <div class="row">
                    <div class="col-md-8">
                        <h4 style="margin-top:0;"><i class="fa fa-building"></i> {{ $handover->project->project_name ?? 'Project Handover' }}</h4>
                        <p class="text-muted"><i class="fa fa-calendar"></i> Completed on {{ optional($handover->handover_date)->format('d M Y') ?: 'Pending date' }}</p>
                        <p>{{ $handover->completion_summary ?: 'Final completion summary will appear here once published by your project team.' }}</p>
                    </div>
                    <div class="col-md-4 text-right">
                        <span class="status-pill status-{{ Str::slug($handover->checklist_status ?: 'pending') }}">{{ $handover->checklist_status ?: 'Pending' }}</span>
                        <div style="margin-top:8px;">
                            @if($handover->isApproved())
                                <span class="label label-success">Approved</span>
                            @else
                                <span class="label label-warning">Pending Approval</span>
                            @endif
                        </div>
                    </div>
                </div>
                <div class="row" style="margin-top:15px;">
                    <div class="col-md-6">
                        <strong><i class="fa fa-check-square-o"></i> Checklist</strong>
                        @php $items = collect(preg_split('/\r\n|\r|\n/', (string) $handover->checklist_items))->filter(); @endphp
                        @if($items->isNotEmpty())
                        <ul style="margin-top:10px; padding-left:18px;">
                            @foreach($items as $item)
                            <li>{{ $item }}</li>
                            @endforeach
                        </ul>
                        @else
                        <p class="text-muted" style="margin-top:10px;">Checklist items have not been uploaded yet.</p>
                        @endif
                    </div>
                    <div class="col-md-6">
                        <div class="info-row"><strong>Warranty Period</strong><div class="text-muted">{{ $handover->warranty_period ?: 'Not specified' }}</div></div>
                        <div class="info-row"><strong>Certificate</strong><div class="text-muted">{{ $handover->certificate_issued ? 'Issued' : 'Pending' }}</div></div>
                        <div class="info-row"><strong>Final Documents</strong>
                            <div class="text-muted portal-actions">
                                @if($handover->final_document_path)
                                <a href="{{ route('client.handover.download', $handover) }}" class="btn btn-sm btn-primary"><i class="fa fa-download"></i> Download Package</a>
                                @else
                                Final document package not uploaded yet.
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
                <div class="handover-approval-box {{ $handover->isApproved() ? 'approved' : '' }}">
                    <h4 class="approval-title"><i class="fa fa-pencil-square-o"></i> Client Sign-off</h4>
                    @if($handover->isApproved())
                        <div class="row">
                            <div class="col-sm-8">
                                <p><strong>Status:</strong> <span class="label label-success">Approved</span></p>
                                <p><strong>Approved By:</strong> {{ $handover->approvedBy->name ?? 'Client' }}</p>
                                <p><strong>Approval Date:</strong> {{ optional($handover->approval_date)->format('d M Y, h:i A') }}</p>
                                <p><strong>Client Remarks:</strong><br>{{ $handover->client_remarks ?: 'No remarks added.' }}</p>
                                <div class="approval-actions">
                                    <a href="{{ route('client.handover.acknowledgement', $handover) }}" target="_blank" class="btn btn-sm btn-default">
                                        <i class="fa fa-print"></i> Print Acknowledgment
                                    </a>
                                </div>
                            </div>
                            <div class="col-sm-4 text-right">
                                @if($handover->signature_path)
                                <img src="{{ route('handover.signature', $handover) }}" alt="Client signature" class="signature-preview">
                                @else
                                <span class="text-muted">No signature uploaded</span>
                                @endif
                            </div>
                        </div>
                    @else
                        <p class="text-muted">Review the closeout package and confirm handover acceptance. Your approval will lock the handover record.</p>
                        <form action="{{ route('client.handover.approve', $handover) }}" method="POST" enctype="multipart/form-data" onsubmit="return confirm('Approve this handover? This action will record your final sign-off.');">
                            @csrf
                            <div class="form-group">
                                <label>Client Remarks</label>
                                <textarea name="client_remarks" class="form-control" rows="3" placeholder="Add acceptance notes or final remarks"></textarea>
                            </div>
                            <div class="form-group">
                                <label>Signature Upload (optional)</label>
                                <input type="file" name="signature" class="form-control" accept=".jpg,.jpeg,.png,image/jpeg,image/png">
                                <small class="text-muted">JPG, JPEG, or PNG. Max 4 MB.</small>
                            </div>
                            <button type="submit" class="btn btn-success">
                                <i class="fa fa-check"></i> Approve Handover
                            </button>
                        </form>
                    @endif
                </div>
            </div>
        </div>
        @empty
        <div class="portal-empty-state">
            <i class="fa fa-inbox"></i>
            <p class="text-muted"><strong>No handover records are available yet</strong></p>
        </div>
        @endforelse
    </div>
</div>
@endsection
