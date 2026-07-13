@extends('layouts.app')

@section('title', 'Work Progress - ProjexaCon')

@push('styles')
<style>
.progress-photo-strip{
    display:flex;
    flex-wrap:wrap;
    gap:8px;
}
.progress-photo-thumb{
    width:58px;
    height:58px;
    border:1px solid #dbe4f0;
    border-radius:6px;
    object-fit:cover;
    background:#f8fafc;
    cursor:pointer;
    transition:box-shadow .2s ease, transform .2s ease;
}
.progress-photo-thumb:hover{
    box-shadow:0 5px 14px rgba(31,60,136,.18);
    transform:translateY(-1px);
}
.progress-photo-meta{
    display:block;
    color:#6b7280;
    font-size:11px;
    margin-top:4px;
}
.progress-upload-help{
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
    .progress-photo-thumb{width:52px;height:52px;}
}
</style>
@endpush

@section('content')
@include('pages.site_updates._page_header', ['title' => 'Work Progress'])

@if(session('success'))
<div class="alert alert-success">{{ session('success') }}</div>
@endif

@if($errors->any())
<div class="alert alert-danger">
    <ul style="margin-bottom: 0; padding-left: 20px;">
        @foreach($errors->all() as $error)
            <li>{{ $error }}</li>
        @endforeach
    </ul>
</div>
@endif

<div class="row">
    @foreach($progressProjects as $project)
    <div class="col-md-4">
        <div class="panel panel-default">
            <div class="panel-heading">
                <strong>{{ $project->project_name }}</strong>
            </div>
            <div class="panel-body">
                <p class="text-muted" style="min-height: 20px;">{{ $project->status ?: 'Planning' }}</p>
                <div class="progress">
                    <div class="progress-bar progress-bar-info" role="progressbar" aria-valuenow="{{ $project->progress ?? 0 }}" aria-valuemin="0" aria-valuemax="100" style="width: {{ $project->progress ?? 0 }}%;">
                        {{ $project->progress ?? 0 }}%
                    </div>
                </div>
                <p style="margin-bottom:0;">Latest overall project progress.</p>
            </div>
        </div>
    </div>
    @endforeach
</div>

<div class="panel panel-default">
    <div class="panel-heading clearfix">
        <strong class="pull-left" style="line-height: 34px;">Progress Updates</strong>
        <button type="button" class="btn btn-primary pull-right" data-toggle="modal" data-target="#progressCreateModal">
            <i class="fa fa-plus"></i> Update Work Progress
        </button>
    </div>
    <div class="panel-body">
        <div class="table-responsive">
            <table class="table table-striped table-bordered">
                <thead>
                    <tr>
                        <th>Project</th>
                        <th>Progress</th>
                        <th>Remarks</th>
                        <th>Photos</th>
                        <th>Date</th>
                        <th>Engineer</th>
                        <th style="width: 110px;">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($progressUpdates as $progress)
                    <tr>
                        <td>{{ $progress->project->project_name ?? 'N/A' }}</td>
                        <td style="min-width: 170px;">
                            <div class="progress" style="margin-bottom: 0;">
                                <div class="progress-bar progress-bar-info" role="progressbar" aria-valuenow="{{ $progress->progress }}" aria-valuemin="0" aria-valuemax="100" style="width: {{ $progress->progress }}%;">
                                    {{ $progress->progress }}%
                                </div>
                            </div>
                        </td>
                        <td>{{ $progress->remarks ?: 'N/A' }}</td>
                        <td style="min-width: 150px;">
                            @if($progress->photos->isNotEmpty())
                            <div class="progress-photo-strip">
                                @foreach($progress->photos as $photo)
                                <img
                                    src="{{ route('progress_photos.show', $photo) }}"
                                    alt="{{ $photo->original_name ?: 'Progress photo' }}"
                                    class="progress-photo-thumb js-progress-photo"
                                    data-image="{{ route('progress_photos.show', $photo) }}"
                                    data-title="{{ $progress->project->project_name ?? 'Progress photo' }}"
                                    data-meta="Uploaded {{ optional($photo->created_at)->format('d M Y') }} by {{ $photo->uploader->name ?? 'Site team' }}">
                                @endforeach
                            </div>
                            <span class="progress-photo-meta">{{ $progress->photos->count() }} photo{{ $progress->photos->count() === 1 ? '' : 's' }}</span>
                            @else
                            <span class="text-muted">No photos</span>
                            @endif
                        </td>
                        <td>{{ optional($progress->progress_date)->format('d-M-Y') ?: 'N/A' }}</td>
                        <td>{{ $progress->engineer->name ?? 'N/A' }}</td>
                        <td>
                            <button type="button"
                                class="btn btn-xs btn-warning btn-edit-progress"
                                data-id="{{ $progress->id }}"
                                data-project-id="{{ $progress->project_id }}"
                                data-engineer-id="{{ $progress->engineer_id }}"
                                data-progress="{{ $progress->progress }}"
                                data-remarks="{{ $progress->remarks }}"
                                data-progress-date="{{ optional($progress->progress_date)->format('Y-m-d') }}">
                                Edit
                            </button>
                            <form action="{{ route('site_updates.progress.destroy', $progress) }}" method="POST" style="display:inline;" onsubmit="return confirm('Delete this progress update?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-xs btn-danger">Delete</button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="text-center text-muted">No progress updates available.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<div class="modal fade" id="progressCreateModal" tabindex="-1" role="dialog">
    <div class="modal-dialog" role="document">
        <form action="{{ route('site_updates.progress.store') }}" method="POST" enctype="multipart/form-data" class="modal-content">
            @csrf
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal"><span>&times;</span></button>
                <h4 class="modal-title">Update Work Progress</h4>
            </div>
            <div class="modal-body">
                <div class="form-group">
                    <label>Project</label>
                    <select name="project_id" class="form-control" required>
                        <option value="">Select Project</option>
                        @foreach($projects as $project)
                        <option value="{{ $project->id }}">{{ $project->project_name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group">
                    <label>Progress (%)</label>
                    <input type="number" name="progress" class="form-control" min="0" max="100" required>
                </div>
                <div class="form-group">
                    <label>Remarks</label>
                    <textarea name="remarks" class="form-control" rows="4"></textarea>
                </div>
                <div class="form-group">
                    <label>Date</label>
                    <input type="date" name="progress_date" class="form-control" value="{{ date('Y-m-d') }}" required>
                </div>
                <div class="form-group">
                    <label>Engineer</label>
                    <select name="engineer_id" class="form-control" required>
                        <option value="">Select Engineer</option>
                        @foreach($engineers as $engineer)
                        <option value="{{ $engineer->id }}">{{ $engineer->name }} ({{ $engineer->role }})</option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group">
                    <label><i class="fa fa-upload"></i> Site Photos</label>
                    <input type="file" name="photos[]" class="form-control" accept=".jpg,.jpeg,.png,image/jpeg,image/png" multiple>
                    <div class="progress-upload-help">Upload JPG, JPEG, or PNG images. Max 4 MB per image, up to 8 photos.</div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-default" data-dismiss="modal">Cancel</button>
                <button type="submit" class="btn btn-primary">Save Progress</button>
            </div>
        </form>
    </div>
</div>

<div class="modal fade" id="progressEditModal" tabindex="-1" role="dialog">
    <div class="modal-dialog" role="document">
        <form id="progressEditForm" method="POST" enctype="multipart/form-data" class="modal-content">
            @csrf
            @method('PUT')
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal"><span>&times;</span></button>
                <h4 class="modal-title">Edit Work Progress</h4>
            </div>
            <div class="modal-body">
                <div class="form-group">
                    <label>Project</label>
                    <select name="project_id" id="progress_edit_project_id" class="form-control" required>
                        <option value="">Select Project</option>
                        @foreach($projects as $project)
                        <option value="{{ $project->id }}">{{ $project->project_name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group">
                    <label>Progress (%)</label>
                    <input type="number" name="progress" id="progress_edit_progress" class="form-control" min="0" max="100" required>
                </div>
                <div class="form-group">
                    <label>Remarks</label>
                    <textarea name="remarks" id="progress_edit_remarks" class="form-control" rows="4"></textarea>
                </div>
                <div class="form-group">
                    <label>Date</label>
                    <input type="date" name="progress_date" id="progress_edit_date" class="form-control" required>
                </div>
                <div class="form-group">
                    <label>Engineer</label>
                    <select name="engineer_id" id="progress_edit_engineer_id" class="form-control" required>
                        <option value="">Select Engineer</option>
                        @foreach($engineers as $engineer)
                        <option value="{{ $engineer->id }}">{{ $engineer->name }} ({{ $engineer->role }})</option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group">
                    <label><i class="fa fa-upload"></i> Add Site Photos</label>
                    <input type="file" name="photos[]" class="form-control" accept=".jpg,.jpeg,.png,image/jpeg,image/png" multiple>
                    <div class="progress-upload-help">New uploads are added to the existing gallery. Max 4 MB per image, up to 8 photos.</div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-default" data-dismiss="modal">Cancel</button>
                <button type="submit" class="btn btn-warning">Update Progress</button>
            </div>
        </form>
    </div>
</div>

<div class="modal fade" id="progressPhotoModal" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal"><span>&times;</span></button>
                <h4 class="modal-title" id="progressPhotoTitle">Progress Photo</h4>
                <p class="text-muted" id="progressPhotoMeta" style="margin:4px 0 0;"></p>
            </div>
            <div class="modal-body" style="padding:0;background:#111827;">
                <img src="" alt="Progress photo preview" id="progressPhotoPreview" class="progress-lightbox-image">
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    $(function () {
        $('.btn-edit-progress').on('click', function () {
            $('#progress_edit_project_id').val($(this).data('project-id'));
            $('#progress_edit_engineer_id').val($(this).data('engineer-id'));
            $('#progress_edit_progress').val($(this).data('progress'));
            $('#progress_edit_remarks').val($(this).data('remarks'));
            $('#progress_edit_date').val($(this).data('progress-date'));
            $('#progressEditForm').attr('action', '/site-updates/progress/' + $(this).data('id'));
            $('#progressEditModal').modal('show');
        });

        $('.js-progress-photo').on('click', function () {
            $('#progressPhotoPreview').attr('src', $(this).data('image'));
            $('#progressPhotoTitle').text($(this).data('title') || 'Progress Photo');
            $('#progressPhotoMeta').text($(this).data('meta') || '');
            $('#progressPhotoModal').modal('show');
        });
    });
</script>
@endpush
