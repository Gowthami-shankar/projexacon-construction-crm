{{-- @var \App\Models\Project $project --}}

@extends('layout.app')

@section('title', 'Project Details')

@include('client._portal-styles')

@push('styles')
<style>
.progress-photo-gallery{
    display:flex;
    flex-wrap:wrap;
    gap:8px;
    margin-top:12px;
}
.progress-photo-gallery img{
    width:72px;
    height:72px;
    border:1px solid #dbe4f0;
    border-radius:6px;
    object-fit:cover;
    background:#f8fafc;
    cursor:pointer;
    transition:box-shadow .2s ease, transform .2s ease;
}
.progress-photo-gallery img:hover{
    box-shadow:0 5px 14px rgba(31,60,136,.18);
    transform:translateY(-1px);
}
.progress-photo-caption{
    color:#6b7280;
    font-size:12px;
    margin-top:6px;
}
.progress-lightbox-image{
    width:100%;
    max-height:70vh;
    object-fit:contain;
    background:#111827;
}
@media (max-width:767px){
    .progress-photo-gallery img{width:62px;height:62px;}
}
</style>
@endpush

@php
    use Illuminate\Support\Str;
    $handover = $project->handover;
    $latestUpdate = $project->siteUpdates->sortByDesc('update_date')->first();
    $assignedTeam = optional(optional($latestUpdate)->engineerUser)->name ?: optional($latestUpdate)->engineer ?: 'Not assigned';
    $projectBarWidth = $project->progress . '%';
@endphp

@section('content')
@include('partials.page-header', [
    'title' => $project->project_name,
    'icon' => 'fa-briefcase',
    'subtitle' => $project->description ?: 'Detailed project visibility, updates, documents, and handover information.',
    'meta' => '<span class="status-pill status-' . \Illuminate\Support\Str::slug($project->status ?: 'planning') . '" style="background:#fff;color:#1f2937;">' . e($project->status ?: 'Planning') . '</span>',
    'actions' => '<a href="' . route('client.projects.index') . '" class="btn btn-default btn-sm"><i class="fa fa-arrow-left"></i> All Projects</a>',
])

@if(session('success'))
<div class="alert alert-success" style="margin-top:15px;">{{ session('success') }}</div>
@endif

<div class="row">
    <div class="col-md-4">
        <div class="portal-card">
            <div class="card-header"><i class="fa fa-info-circle"></i> Project Snapshot</div>
            <div class="card-body">
                <div class="info-row"><strong>Client</strong><div class="text-muted">{{ $project->client->name ?? 'Client' }}</div></div>
                <div class="info-row"><strong>Phase</strong><div class="text-muted">{{ $project->phase ?: 'Not set' }}</div></div>
                <div class="info-row"><strong>Milestone</strong><div class="text-muted">{{ $project->milestone ?: 'Not set' }}</div></div>
                <div class="info-row"><strong>Assigned Site Lead</strong><div class="text-muted">{{ $assignedTeam }}</div></div>
                <div class="info-row"><strong>Start Date</strong><div class="text-muted">{{ optional($project->start_date)->format('d M Y') ?: 'Not set' }}</div></div>
                <div class="info-row"><strong>End Date</strong><div class="text-muted">{{ optional($project->end_date)->format('d M Y') ?: 'Not set' }}</div></div>
                <div class="info-row"><strong>Budget</strong><div class="text-muted">Rs {{ number_format($project->budget ?: 0, 0) }}</div></div>
                <div class="info-row">
                    <strong>Work Progress</strong>
                    <div class="progress" style="margin-top:10px;">
                        <div class="progress-bar progress-bar-info" style="width:0;" data-width="{{ $project->progress }}%"></div>
                    </div>
                    <div class="text-muted">{{ $project->progress }}% complete</div>
                </div>
            </div>
        </div>

        <div class="portal-card">
            <div class="card-header"><i class="fa fa-handshake-o"></i> Handover Readiness</div>
            <div class="card-body">
                @if($handover)
                <div class="info-row"><strong>Handover Date</strong><div class="text-muted">{{ optional($handover->handover_date)->format('d M Y') ?: 'Pending' }}</div></div>
                <div class="info-row"><strong>Checklist Status</strong><div class="text-muted">{{ $handover->checklist_status ?: 'Pending' }}</div></div>
                <div class="info-row">
                    <strong>Client Approval</strong>
                    <div class="text-muted">
                        @if($handover->isApproved())
                            <span class="label label-success">Approved</span><br>
                            <small>{{ optional($handover->approval_date)->format('d M Y') }}</small>
                        @else
                            <span class="label label-warning">Pending Approval</span>
                        @endif
                    </div>
                </div>
                <div class="info-row"><strong>Certificate</strong><div class="text-muted">{{ $handover->certificate_issued ? 'Issued' : 'Pending' }}</div></div>
                @if($handover->final_document_path)
                <div class="info-row"><strong>Final Documents</strong><div class="text-muted"><a href="{{ route('client.handover.download', $handover) }}">Download handover files</a></div></div>
                @endif
                @if($handover->isApproved())
                <div class="info-row"><strong>Acknowledgment</strong><div class="text-muted"><a href="{{ route('client.handover.acknowledgement', $handover) }}" target="_blank">Print client sign-off</a></div></div>
                @endif
                @else
                <p class="text-muted" style="margin-bottom:0;">Handover details have not been published for this project yet.</p>
                @endif
            </div>
        </div>
    </div>

    <div class="col-md-8">
        <div class="portal-card">
            <div class="card-header"><i class="fa fa-line-chart"></i> Progress & Updates</div>
            <div class="card-body">
                <div class="info-row"><strong>Primary Phase</strong><div class="text-muted">{{ $project->phase ?: 'Not assigned' }}</div></div>
                <div class="info-row"><strong>Milestone Goal</strong><div class="text-muted">{{ $project->milestone ?: 'Not assigned' }}</div></div>
                <div class="info-row"><strong>Latest Site Update</strong><div class="text-muted">{{ $latestUpdate ? $latestUpdate->work_done : 'No recent updates available.' }}</div></div>
                <div class="progress" style="margin:20px 0; height:18px;">
                    <div class="progress-bar progress-bar-success" style="width:0;" data-width="{{ $project->progress }}%">{{ $project->progress }}%</div>
                </div>
                @if($project->progressUpdates->isNotEmpty())
                <div class="progress-list">
                    @foreach($project->progressUpdates->sortByDesc('progress_date')->take(5) as $update)
                    <div class="progress-update-item">
                        <div class="row">
                            <div class="col-sm-8">
                                <strong>{{ optional($update->progress_date)->format('d M Y') }}</strong> - {{ $update->engineer->name ?? $update->remarks ?: 'Progress update' }}
                                <div class="text-muted" style="margin-top:4px;">{{ $update->remarks ?: 'No remarks added.' }}</div>
                            </div>
                            <div class="col-sm-4 text-right">
                                <span class="status-pill status-{{ $update->progress >= 100 ? 'completed' : 'in-progress' }}">{{ $update->progress }}%</span>
                            </div>
                        </div>
                        <div class="progress" style="margin-top:10px; height:10px;">
                            <div class="progress-bar progress-bar-info" style="width:0;" data-width="{{ $update->progress }}%"></div>
                        </div>
                        @if($update->photos->isNotEmpty())
                        <div class="progress-photo-gallery">
                            @foreach($update->photos as $photo)
                            <img
                                src="{{ route('progress_photos.show', $photo) }}"
                                alt="{{ $photo->original_name ?: 'Site progress photo' }}"
                                class="js-client-progress-photo"
                                data-image="{{ route('progress_photos.show', $photo) }}"
                                data-title="{{ optional($update->progress_date)->format('d M Y') ?: 'Progress photo' }}"
                                data-meta="Uploaded {{ optional($photo->created_at)->format('d M Y') }} by {{ $photo->uploader->name ?? 'Site team' }}">
                            @endforeach
                        </div>
                        <div class="progress-photo-caption">
                            {{ $update->photos->count() }} site photo{{ $update->photos->count() === 1 ? '' : 's' }}
                        </div>
                        @endif
                    </div>
                    @endforeach
                </div>
                @else
                <p class="text-muted" style="margin-bottom:0;">No phase progress entries have been recorded yet.</p>
                @endif
            </div>
        </div>

        <div class="portal-card">
            <div class="card-header">
                <i class="fa fa-edit"></i> Request Modification
                <button type="button" class="btn btn-sm btn-primary pull-right" data-toggle="modal" data-target="#requestModificationModal">
                    <i class="fa fa-plus"></i> Request Modification
                </button>
            </div>
            <div class="card-body">
                <p class="text-muted">Submit a lightweight modification request for this project. Our team will review it and provide an update as soon as possible.</p>

                @if($project->changeRequests->isNotEmpty())
                <div class="table-responsive">
                    <table class="table table-striped portal-table">
                        <thead>
                            <tr>
                                <th>Title</th>
                                <th>Priority</th>
                                <th>Status</th>
                                <th>Date</th>
                                <th class="text-right">Attachment</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($project->changeRequests->sortByDesc('created_at') as $request)
                            <tr>
                                <td>
                                    <strong>{{ $request->title }}</strong>
                                    <div class="text-muted" style="margin-top:4px;">{{ Str::limit($request->description, 90) }}</div>
                                </td>
                                <td>{{ $request->priority ?? 'Medium' }}</td>
                                <td>
                                    @php
                                        $labelClass = 'label-default';
                                        if ($request->status === \App\Models\ChangeRequest::STATUS_PENDING) {
                                            $labelClass = 'label-warning';
                                        } elseif ($request->status === \App\Models\ChangeRequest::STATUS_UNDER_REVIEW) {
                                            $labelClass = 'label-info';
                                        } elseif ($request->status === \App\Models\ChangeRequest::STATUS_RESOLVED) {
                                            $labelClass = 'label-success';
                                        } elseif ($request->status === \App\Models\ChangeRequest::STATUS_APPROVED) {
                                            $labelClass = 'label-primary';
                                        } elseif ($request->status === \App\Models\ChangeRequest::STATUS_REJECTED) {
                                            $labelClass = 'label-danger';
                                        } elseif ($request->status === \App\Models\ChangeRequest::STATUS_COMPLETED) {
                                            $labelClass = 'label-success';
                                        }
                                    @endphp
                                    <span class="label {{ $labelClass }}">{{ $request->status }}</span>
                                </td>
                                <td>{{ optional($request->requested_date)->format('d M Y') }}</td>
                                <td class="text-right">
                                    @if($request->attachment_path)
                                        <a href="{{ route('client.projects.requests.attachment.download', ['project' => $project, 'changeRequest' => $request]) }}" class="btn btn-xs btn-default">
                                            <i class="fa fa-download"></i> View
                                        </a>
                                    @else
                                        <span class="text-muted">—</span>
                                    @endif
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                @else
                <div class="portal-empty-state">
                    <i class="fa fa-folder-open"></i>
                    <p>No modification requests have been submitted for this project yet.</p>
                </div>
                @endif
            </div>
        </div>

        <div class="portal-card">
            <div class="card-header"><i class="fa fa-history"></i> Project Timeline</div>
            <div class="card-body">
                <ul class="timeline-list">
                    @forelse($project->siteUpdates as $update)
                    <li>
                        <strong>{{ optional($update->update_date)->format('d M Y') }}</strong>
                        <div>{{ $update->work_done }}</div>
                        <small class="text-muted">{{ optional($update->engineerUser)->name ?: $update->engineer ?: 'Site team' }} | {{ $update->status ?: 'Status unknown' }}</small>
                    </li>
                    @empty
                    <li style="border-left:0; padding-left:0; margin-left:0;">
                        <span class="text-muted">No timeline updates have been shared yet.</span>
                    </li>
                    @endforelse
                </ul>
            </div>
        </div>

        <div class="portal-card">
            <div class="card-header"><i class="fa fa-paperclip"></i> Uploaded Documents</div>
            <div class="card-body">
                @forelse($project->documents as $document)
                <div class="document-item">
                    <strong>{{ $document->title }}</strong>
                    <div>{{ $document->document_type ?: 'Project Document' }}</div>
                    <small class="text-muted">Uploaded {{ optional($document->uploaded_on)->format('d M Y') ?: optional($document->created_at)->format('d M Y') }}</small>
                    <div class="document-actions">
                        @if($document->file_path)
                        <a href="{{ route('client.projects.documents.download', ['project' => $project, 'document' => $document]) }}" class="btn btn-sm btn-primary pull-right"><i class="fa fa-download"></i> Download</a>
                        @else
                        <span class="text-muted">File unavailable</span>
                        @endif
                    </div>
                </div>
                @empty
                <p class="text-muted" style="margin-bottom:0;">No project documents uploaded yet.</p>
                @endforelse
            </div>
        </div>

        <div class="portal-card">
            <div class="card-header"><i class="fa fa-link"></i> Related Meetings & Agreements</div>
            <div class="card-body">
                <div class="row">
                    <div class="col-sm-6">
                        <h4 style="margin-top:0;">Meetings</h4>
                        @forelse($project->meetings as $meeting)
                        <div class="info-row">
                            <strong>{{ $meeting->topic }}</strong>
                            <div class="text-muted">{{ optional($meeting->meeting_date)->format('d M Y, h:i A') }} | {{ $meeting->status }}</div>
                        </div>
                        @empty
                        <p class="text-muted">No meetings logged.</p>
                        @endforelse
                    </div>
                    <div class="col-sm-6">
                        <h4 style="margin-top:0;">Agreements</h4>
                        @forelse($project->agreements as $agreement)
                        <div class="info-row">
                            <strong>{{ $agreement->title ?: $agreement->agreement_type ?: 'Agreement' }}</strong>
                            <div class="text-muted">{{ optional($agreement->agreement_date)->format('d M Y') ?: 'Date pending' }} | {{ $agreement->is_signed ? 'Signed' : ($agreement->status ?: 'Pending') }}</div>
                        </div>
                        @empty
                        <p class="text-muted">No agreements linked.</p>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        document.querySelectorAll('.progress-bar[data-width]').forEach(function (bar) {
            bar.style.width = bar.dataset.width;
        });

        document.querySelectorAll('.js-client-progress-photo').forEach(function (photo) {
            photo.addEventListener('click', function () {
                document.getElementById('clientProgressPhotoPreview').setAttribute('src', this.dataset.image);
                document.getElementById('clientProgressPhotoTitle').textContent = this.dataset.title || 'Progress Photo';
                document.getElementById('clientProgressPhotoMeta').textContent = this.dataset.meta || '';
                $('#clientProgressPhotoModal').modal('show');
            });
        });
    });
</script>
<div class="modal fade" id="clientProgressPhotoModal" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal"><span>&times;</span></button>
                <h4 class="modal-title" id="clientProgressPhotoTitle">Progress Photo</h4>
                <p class="text-muted" id="clientProgressPhotoMeta" style="margin:4px 0 0;"></p>
            </div>
            <div class="modal-body" style="padding:0;background:#111827;">
                <img src="" alt="Progress photo preview" id="clientProgressPhotoPreview" class="progress-lightbox-image">
            </div>
        </div>
    </div>
</div>
<!-- Request Modification Modal -->
<div id="requestModificationModal" class="modal fade" tabindex="-1" role="dialog">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <form action="{{ route('client.projects.request_modification.store', $project) }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title">Request Modification</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                </div>
                <div class="modal-body">
                    <div class="form-group">
                        <label>Request Title</label>
                        <input type="text" name="title" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label>Description</label>
                        <textarea name="description" rows="4" class="form-control" required></textarea>
                    </div>
                    <div class="form-group">
                        <label>Priority</label>
                        <select name="priority" class="form-control">
                            <option>Low</option>
                            <option selected>Medium</option>
                            <option>High</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Attachment (optional)</label>
                        <input type="file" name="attachment" class="form-control">
                    </div>
                    <div class="form-group">
                        <label>Submitted By</label>
                        <input type="text" class="form-control" value="{{ optional(Auth::user())->name ?? '' }} ({{ optional(Auth::user())->email ?? '' }})" disabled>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-default" data-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Submit Request</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
