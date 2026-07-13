@extends('layouts.app')

@section('title', 'Issue Reporting - ProjexaCon')

@section('content')
@include('pages.site_updates._page_header', ['title' => 'Issue Reporting'])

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

<div class="panel panel-default">
    <div class="panel-heading clearfix">
        <strong class="pull-left" style="line-height: 34px;">Reported Issues</strong>
        <button type="button" class="btn btn-primary pull-right" data-toggle="modal" data-target="#issueCreateModal">
            <i class="fa fa-plus"></i> Report Issue
        </button>
    </div>
    <div class="panel-body">
        <div class="table-responsive">
            <table class="table table-striped table-bordered">
                <thead>
                    <tr>
                        <th>Project</th>
                        <th>Issue Title</th>
                        <th>Description</th>
                        <th>Status</th>
                        <th>Date</th>
                        <th>Engineer</th>
                        <th style="width: 110px;">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($issues as $issue)
                    <tr>
                        <td>{{ $issue->project->project_name ?? 'N/A' }}</td>
                        <td>{{ $issue->issue_title }}</td>
                        <td>{{ $issue->issue_description }}</td>
                        <td>
                            <span class="label {{ $issue->status === 'Closed' ? 'label-success' : ($issue->status === 'In Progress' ? 'label-info' : 'label-warning') }}">
                                {{ $issue->status }}
                            </span>
                        </td>
                        <td>{{ optional($issue->issue_date)->format('d-M-Y') ?: optional($issue->created_at)->format('d-M-Y') }}</td>
                        <td>{{ $issue->engineerUser->name ?? $issue->reported_by ?? 'N/A' }}</td>
                        <td>
                            <button type="button"
                                class="btn btn-xs btn-warning btn-edit-issue"
                                data-id="{{ $issue->id }}"
                                data-project-id="{{ $issue->project_id }}"
                                data-issue-title="{{ $issue->issue_title }}"
                                data-issue-description="{{ $issue->issue_description }}"
                                data-status="{{ $issue->status }}"
                                data-issue-date="{{ optional($issue->issue_date)->format('Y-m-d') }}"
                                data-engineer-id="{{ $issue->engineer_id }}">
                                Edit
                            </button>
                            <form action="{{ route('site_updates.issues.destroy', $issue) }}" method="POST" style="display:inline;" onsubmit="return confirm('Delete this issue?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-xs btn-danger">Delete</button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="text-center text-muted">No issues reported yet.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<div class="modal fade" id="issueCreateModal" tabindex="-1" role="dialog">
    <div class="modal-dialog" role="document">
        <form action="{{ route('site_updates.issues.store') }}" method="POST" class="modal-content">
            @csrf
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal"><span>&times;</span></button>
                <h4 class="modal-title">Report Issue</h4>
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
                    <label>Issue Title</label>
                    <input type="text" name="issue_title" class="form-control" required>
                </div>
                <div class="form-group">
                    <label>Description</label>
                    <textarea name="issue_description" class="form-control" rows="4" required></textarea>
                </div>
                <div class="form-group">
                    <label>Status</label>
                    <select name="status" class="form-control" required>
                        <option value="Open">Open</option>
                        <option value="In Progress">In Progress</option>
                        <option value="Closed">Closed</option>
                    </select>
                </div>
                <div class="form-group">
                    <label>Date</label>
                    <input type="date" name="issue_date" class="form-control" value="{{ date('Y-m-d') }}" required>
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
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-default" data-dismiss="modal">Cancel</button>
                <button type="submit" class="btn btn-primary">Submit Issue</button>
            </div>
        </form>
    </div>
</div>

<div class="modal fade" id="issueEditModal" tabindex="-1" role="dialog">
    <div class="modal-dialog" role="document">
        <form id="issueEditForm" method="POST" class="modal-content">
            @csrf
            @method('PUT')
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal"><span>&times;</span></button>
                <h4 class="modal-title">Edit Issue</h4>
            </div>
            <div class="modal-body">
                <div class="form-group">
                    <label>Project</label>
                    <select name="project_id" id="issue_edit_project_id" class="form-control" required>
                        <option value="">Select Project</option>
                        @foreach($projects as $project)
                        <option value="{{ $project->id }}">{{ $project->project_name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group">
                    <label>Issue Title</label>
                    <input type="text" name="issue_title" id="issue_edit_title" class="form-control" required>
                </div>
                <div class="form-group">
                    <label>Description</label>
                    <textarea name="issue_description" id="issue_edit_description" class="form-control" rows="4" required></textarea>
                </div>
                <div class="form-group">
                    <label>Status</label>
                    <select name="status" id="issue_edit_status" class="form-control" required>
                        <option value="Open">Open</option>
                        <option value="In Progress">In Progress</option>
                        <option value="Closed">Closed</option>
                    </select>
                </div>
                <div class="form-group">
                    <label>Date</label>
                    <input type="date" name="issue_date" id="issue_edit_date" class="form-control" required>
                </div>
                <div class="form-group">
                    <label>Engineer</label>
                    <select name="engineer_id" id="issue_edit_engineer_id" class="form-control" required>
                        <option value="">Select Engineer</option>
                        @foreach($engineers as $engineer)
                        <option value="{{ $engineer->id }}">{{ $engineer->name }} ({{ $engineer->role }})</option>
                        @endforeach
                    </select>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-default" data-dismiss="modal">Cancel</button>
                <button type="submit" class="btn btn-warning">Update Issue</button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
    $(function () {
        $('.btn-edit-issue').on('click', function () {
            $('#issue_edit_project_id').val($(this).data('project-id'));
            $('#issue_edit_title').val($(this).data('issue-title'));
            $('#issue_edit_description').val($(this).data('issue-description'));
            $('#issue_edit_status').val($(this).data('status'));
            $('#issue_edit_date').val($(this).data('issue-date'));
            $('#issue_edit_engineer_id').val($(this).data('engineer-id'));
            $('#issueEditForm').attr('action', '/site-updates/issues/' + $(this).data('id'));
            $('#issueEditModal').modal('show');
        });
    });
</script>
@endpush
