@extends('layout.app')

@section('title', 'Meetings - ProjexaCon')

@push('styles')
<style>
.actions-column {
    white-space: nowrap;
    width: 180px;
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
@php
    $actions = '';
    if (Auth::user()->hasAnyRole([\App\Models\User::ROLE_ADMIN, \App\Models\User::ROLE_PROJECT_MANAGER])) {
        $actions = '<button class="btn btn-success" data-toggle="modal" data-target="#meetingModal"><i class="fa fa-plus"></i> Log Meeting</button>';
    }
@endphp
@include('partials.page-header', [
    'title' => 'Meetings & Communication',
    'icon' => 'fa-calendar',
    'subtitle' => 'Schedule meetings, track minutes, and client communication.',
    'actions' => $actions,
])

@if(session('success'))
    <div class="alert alert-success mt-3">{{ session('success') }}</div>
@endif

<div class="panel panel-default mt-4">
    <div class="panel-body">
        <div class="table-responsive">
            <table class="table table-striped table-hover">
                <thead>
                    <tr>
                        <th>Date</th>
                        <th>Project</th>
                        <th>Topic</th>
                        <th class="status-column">Status</th>
                        @if(Auth::user()->role !== \App\Models\User::ROLE_EMPLOYEE)
                            <th class="actions-column">Actions</th>
                        @endif
                    </tr>
                </thead>
                <tbody>
                    @foreach($meetings as $meeting)
                    <tr>
                        <td>{{ $meeting->meeting_date instanceof \Carbon\Carbon ? $meeting->meeting_date->format('Y-m-d H:i') : $meeting->meeting_date }}</td>
                        <td>{{ $meeting->project->project_name ?? 'N/A' }}</td>
                        <td>
                            <strong>{{ $meeting->topic }}</strong>
                            @if($meeting->minutes)
                                <div class="text-muted" style="font-size: 12px; margin-top: 4px;">
                                    {{ $meeting->minutes }}
                                </div>
                            @endif
                        </td>
                        <td class="status-column">
                            @if($meeting->status === 'Completed')
                                <span class="label label-success">{{ $meeting->status }}</span>
                            @elseif($meeting->status === 'Cancelled')
                                <span class="label label-danger">{{ $meeting->status }}</span>
                            @elseif($meeting->status === 'Requested')
                                <span class="label label-warning">{{ $meeting->status }}</span>
                            @elseif($meeting->status === 'Scheduled')
                                <span class="label label-primary">{{ $meeting->status }}</span>
                            @else
                                <span class="label label-info">{{ $meeting->status }}</span>
                            @endif
                        </td>
                        @if(Auth::user()->role !== \App\Models\User::ROLE_EMPLOYEE)
                        <td class="actions-column">
                            @if($meeting->status === 'Requested' && Auth::user()->hasAnyRole([\App\Models\User::ROLE_ADMIN, \App\Models\User::ROLE_PROJECT_MANAGER]))
                                <form action="{{ route('meetings.update', $meeting->id) }}" method="POST" style="display:inline; margin: 0;">
                                    @csrf
                                    @method('PUT')
                                    <input type="hidden" name="project_id" value="{{ $meeting->project_id }}">
                                    <input type="hidden" name="meeting_date" value="{{ $meeting->meeting_date instanceof \Carbon\Carbon ? $meeting->meeting_date->format('Y-m-d') : $meeting->meeting_date }}">
                                    <input type="hidden" name="topic" value="{{ $meeting->topic }}">
                                    <input type="hidden" name="minutes" value="{{ $meeting->minutes }}">
                                    <input type="hidden" name="status" value="Scheduled">
                                    <button type="submit" class="btn btn-xs btn-success" title="Approve Request"><i class="fa fa-check"></i></button>
                                </form>
                                <form action="{{ route('meetings.update', $meeting->id) }}" method="POST" style="display:inline; margin: 0;">
                                    @csrf
                                    @method('PUT')
                                    <input type="hidden" name="project_id" value="{{ $meeting->project_id }}">
                                    <input type="hidden" name="meeting_date" value="{{ $meeting->meeting_date instanceof \Carbon\Carbon ? $meeting->meeting_date->format('Y-m-d') : $meeting->meeting_date }}">
                                    <input type="hidden" name="topic" value="{{ $meeting->topic }}">
                                    <input type="hidden" name="minutes" value="{{ $meeting->minutes }}">
                                    <input type="hidden" name="status" value="Cancelled">
                                    <button type="submit" class="btn btn-xs btn-danger" title="Reject Request"><i class="fa fa-times"></i></button>
                                </form>
                            @endif

                            @if(Auth::user()->hasAnyRole([\App\Models\User::ROLE_ADMIN, \App\Models\User::ROLE_PROJECT_MANAGER]))
                                <button class="btn btn-xs btn-primary btn-edit-meeting" 
                                    title="Edit"
                                    data-id="{{ $meeting->id }}"
                                    data-project="{{ $meeting->project_id }}"
                                    data-topic="{{ $meeting->topic }}"
                                    data-date="{{ $meeting->meeting_date instanceof \Carbon\Carbon ? $meeting->meeting_date->format('Y-m-d') : $meeting->meeting_date }}"
                                    data-status="{{ $meeting->status }}"
                                    data-minutes="{{ $meeting->minutes }}"><i class="bi bi-pencil"></i></button>

                                <form action="{{ route('meetings.destroy', $meeting->id) }}" method="POST" style="display:inline; margin: 0;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-xs btn-danger" title="Delete" onclick="return confirm('Delete this meeting log?')"><i class="bi bi-trash"></i></button>
                                </form>
                            @elseif(Auth::user()->role === \App\Models\User::ROLE_SITE_MANAGER)
                                <button class="btn btn-xs btn-primary btn-edit-meeting" 
                                    title="Edit Notes"
                                    data-id="{{ $meeting->id }}"
                                    data-project="{{ $meeting->project_id }}"
                                    data-topic="{{ $meeting->topic }}"
                                    data-date="{{ $meeting->meeting_date instanceof \Carbon\Carbon ? $meeting->meeting_date->format('Y-m-d') : $meeting->meeting_date }}"
                                    data-status="{{ $meeting->status }}"
                                    data-minutes="{{ $meeting->minutes }}"><i class="bi bi-pencil-square"></i></button>
                            @endif
                        </td>
                        @endif
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Meeting Modal (For Creating Log) -->
<div class="modal fade" id="meetingModal">
    <div class="modal-dialog">
        <form action="{{ route('meetings.store') }}" method="POST" class="modal-content">
            @csrf
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal">×</button>
                <h4 class="modal-title">Log New Meeting</h4>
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
                    <label>Topic</label>
                    <input type="text" name="topic" class="form-control" required>
                </div>
                <div class="form-group">
                    <label>Date</label>
                    <input type="date" name="meeting_date" class="form-control" required>
                </div>
                <div class="form-group">
                    <label>Status</label>
                    <select name="status" class="form-control">
                        <option>Scheduled</option>
                        <option>Completed</option>
                        <option>Cancelled</option>
                    </select>
                </div>
                <div class="form-group">
                    <label>Minutes of Meeting</label>
                    <textarea name="minutes" class="form-control" rows="4"></textarea>
                </div>
            </div>
            <div class="modal-footer">
                <button type="submit" class="btn btn-success">Save Log</button>
            </div>
        </form>
    </div>
</div>

<!-- Edit Meeting Modal -->
<div class="modal fade" id="editMeetingModal">
    <div class="modal-dialog">
        <form id="editMeetingForm" method="POST" class="modal-content">
            @csrf
            @method('PUT')
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal">×</button>
                <h4 class="modal-title">Edit Meeting</h4>
            </div>
            <div class="modal-body">
                @if(Auth::user()->role === \App\Models\User::ROLE_SITE_MANAGER)
                    <!-- Site Manager read-only information, can only edit minutes -->
                    <div class="form-group">
                        <label>Project</label>
                        <input type="text" id="edit_project_readonly" class="form-control" readonly>
                    </div>
                    <div class="form-group">
                        <label>Topic</label>
                        <input type="text" id="edit_topic_readonly" class="form-control" readonly>
                    </div>
                    <div class="form-group">
                        <label>Date</label>
                        <input type="text" id="edit_date_readonly" class="form-control" readonly>
                    </div>
                    <div class="form-group">
                        <label>Status</label>
                        <input type="text" id="edit_status_readonly" class="form-control" readonly>
                    </div>
                @else
                    <!-- Admin / PM editable fields -->
                    <div class="form-group">
                        <label>Project</label>
                        <select name="project_id" id="edit_project_id" class="form-control" required>
                            @foreach($projects as $project)
                            <option value="{{ $project->id }}">{{ $project->project_name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Topic</label>
                        <input type="text" name="topic" id="edit_topic" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label>Date</label>
                        <input type="date" name="meeting_date" id="edit_meeting_date" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label>Status</label>
                        <select name="status" id="edit_status" class="form-control">
                            <option value="Requested">Requested</option>
                            <option value="Scheduled">Scheduled</option>
                            <option value="Completed">Completed</option>
                            <option value="Cancelled">Cancelled</option>
                        </select>
                    </div>
                @endif

                <div class="form-group">
                    <label>Minutes of Meeting / Notes</label>
                    <textarea name="minutes" id="edit_minutes" class="form-control" rows="4"></textarea>
                </div>
            </div>
            <div class="modal-footer">
                <button type="submit" class="btn btn-success">Update Record</button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
    $(document).on('click', '.btn-edit-meeting', function() {
        var id = $(this).data('id');
        var project = $(this).data('project');
        var topic = $(this).data('topic');
        var date = $(this).data('date');
        var status = $(this).data('status');
        var minutes = $(this).data('minutes');

        // Set action url
        $('#editMeetingForm').attr('action', '/meetings/' + id);

        // Populate fields
        @if(Auth::user()->role === \App\Models\User::ROLE_SITE_MANAGER)
            var projectName = $(this).closest('tr').find('td:nth-child(2)').text().trim();
            $('#edit_project_readonly').val(projectName);
            $('#edit_topic_readonly').val(topic);
            $('#edit_date_readonly').val(date);
            $('#edit_status_readonly').val(status);
        @else
            $('#edit_project_id').val(project);
            $('#edit_topic').val(topic);
            $('#edit_meeting_date').val(date);
            $('#edit_status').val(status);
        @endif

        $('#edit_minutes').val(minutes);

        $('#editMeetingModal').modal('show');
    });
</script>
@endpush
