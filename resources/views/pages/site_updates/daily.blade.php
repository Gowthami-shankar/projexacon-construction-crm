@extends('layouts.app')

@section('title', 'Daily Updates - ProjexaCon')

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
    }
</style>
@endpush

@section('content')
@include('pages.site_updates._page_header', ['title' => 'Daily Updates'])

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
        <strong class="pull-left" style="line-height: 34px;">Daily Updates List</strong>
        @if(auth()->user()->hasAnyRole([\App\Models\User::ROLE_ADMIN, \App\Models\User::ROLE_EMPLOYEE]))
        <button type="button" class="btn btn-primary pull-right" data-toggle="modal" data-target="#dailyCreateModal">
            <i class="fa fa-plus"></i> Add Daily Update
        </button>
        @endif
    </div>
    <div class="panel-body">
        <div class="table-responsive">
            <table class="table table-striped table-bordered">
                <thead>
                    <tr>
                        <th>Project</th>
                        <th>Date</th>
                        <th>Work Done</th>
                        <th>Engineer</th>
                        <th class="status-column">Work Status</th>
                        <th class="status-column">Approval Status</th>
                        <th class="actions-column">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($siteUpdates as $update)
                    <tr>
                        <td>{{ $update->project->project_name ?? 'N/A' }}</td>
                        <td>{{ optional($update->update_date)->format('d-M-Y') ?: 'N/A' }}</td>
                        <td>{{ $update->work_done }}</td>
                        <td>{{ $update->engineerUser->name ?? $update->engineer ?? 'N/A' }}</td>
                        <td class="status-column">
                            <span class="label {{ $update->status === 'Completed' ? 'label-success' : 'label-warning' }}">
                                {{ $update->status ?: 'Ongoing' }}
                            </span>
                        </td>
                        <td class="status-column">
                            @if($update->approval_status === 'Approved')
                                <span class="label label-success">Approved</span>
                            @elseif($update->approval_status === 'Rejected')
                                <span class="label label-danger">Rejected</span>
                            @elseif($update->approval_status === 'Submitted')
                                <span class="label label-info">Submitted</span>
                            @else
                                <span class="label label-warning">Pending</span>
                            @endif
                        </td>
                        <td class="actions-column">
                            <!-- View Button -->
                            <button type="button"
                                class="btn btn-xs btn-info btn-view-daily"
                                data-id="{{ $update->id }}"
                                data-project="{{ $update->project->project_name ?? 'N/A' }}"
                                data-date="{{ optional($update->update_date)->format('d-M-Y') }}"
                                data-work-done="{{ $update->work_done }}"
                                data-engineer="{{ $update->engineerUser->name ?? $update->engineer ?? 'N/A' }}"
                                data-status="{{ $update->status ?: 'Ongoing' }}"
                                data-approval-status="{{ $update->approval_status ?: 'Pending' }}"
                                data-remarks="{{ $update->remarks }}"
                                title="View Details">
                                <i class="bi bi-eye"></i>
                            </button>

                            <!-- Edit Button -->
                            @if(auth()->user()->role === \App\Models\User::ROLE_ADMIN || (auth()->user()->role === \App\Models\User::ROLE_EMPLOYEE && $update->engineer_id === auth()->id() && ($update->approval_status ?: 'Pending') === 'Pending'))
                            <button type="button"
                                class="btn btn-xs btn-warning btn-edit-daily"
                                data-id="{{ $update->id }}"
                                data-project-id="{{ $update->project_id }}"
                                data-update-date="{{ optional($update->update_date)->format('Y-m-d') }}"
                                data-work-done="{{ $update->work_done }}"
                                data-engineer-id="{{ $update->engineer_id }}"
                                data-status="{{ $update->status }}"
                                title="Edit">
                                <i class="bi bi-pencil"></i>
                            </button>
                            @endif

                            <!-- Approve & Reject Buttons (Site Manager for assigned projects, or Admin) -->
                            @if(($update->approval_status ?: 'Pending') === 'Pending' && (auth()->user()->role === \App\Models\User::ROLE_ADMIN || (auth()->user()->role === \App\Models\User::ROLE_SITE_MANAGER && $update->project->site_manager_id === auth()->id())))
                            <button type="button"
                                class="btn btn-xs btn-success btn-approve-daily"
                                data-id="{{ $update->id }}"
                                data-work-done="{{ $update->work_done }}"
                                title="Approve">
                                <i class="bi bi-check-lg"></i>
                            </button>
                            <button type="button"
                                class="btn btn-xs btn-danger btn-reject-daily"
                                data-id="{{ $update->id }}"
                                data-work-done="{{ $update->work_done }}"
                                title="Reject">
                                <i class="bi bi-x-lg"></i>
                            </button>
                            @endif

                            <!-- Delete Button (Admin only) -->
                            @if(auth()->user()->role === \App\Models\User::ROLE_ADMIN)
                            <form action="{{ route('site_updates.daily.destroy', $update) }}" method="POST" style="display:inline;" onsubmit="return confirm('Delete this daily update?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-xs btn-danger" title="Delete"><i class="bi bi-trash"></i></button>
                            </form>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="text-center text-muted">No daily updates available.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

@if(auth()->user()->hasAnyRole([\App\Models\User::ROLE_ADMIN, \App\Models\User::ROLE_EMPLOYEE]))
<div class="modal fade" id="dailyCreateModal" tabindex="-1" role="dialog">
    <div class="modal-dialog" role="document">
        <form action="{{ route('site_updates.daily.store') }}" method="POST" class="modal-content">
            @csrf
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal"><span>&times;</span></button>
                <h4 class="modal-title">Add Daily Update</h4>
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
                    <label>Date</label>
                    <input type="date" name="update_date" class="form-control" value="{{ date('Y-m-d') }}" required>
                </div>
                <div class="form-group">
                    <label>Work Done</label>
                    <textarea name="work_done" class="form-control" rows="4" required></textarea>
                </div>
                @if(auth()->user()->role === \App\Models\User::ROLE_ADMIN)
                <div class="form-group">
                    <label>Engineer</label>
                    <select name="engineer_id" class="form-control" required>
                        <option value="">Select Engineer</option>
                        @foreach($engineers as $engineer)
                        <option value="{{ $engineer->id }}" {{ auth()->id() == $engineer->id ? 'selected' : '' }}>{{ $engineer->name }} ({{ $engineer->role }})</option>
                        @endforeach
                    </select>
                </div>
                @else
                <input type="hidden" name="engineer_id" value="{{ auth()->id() }}">
                @endif
                <div class="form-group">
                    <label>Status</label>
                    <select name="status" class="form-control" required>
                        <option value="Ongoing">Ongoing</option>
                        <option value="Completed">Completed</option>
                    </select>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-default" data-dismiss="modal">Cancel</button>
                <button type="submit" class="btn btn-primary">Save Update</button>
            </div>
        </form>
    </div>
</div>
@endif

@if(auth()->user()->role === \App\Models\User::ROLE_ADMIN || auth()->user()->role === \App\Models\User::ROLE_EMPLOYEE)
<div class="modal fade" id="dailyEditModal" tabindex="-1" role="dialog">
    <div class="modal-dialog" role="document">
        <form id="dailyEditForm" method="POST" class="modal-content">
            @csrf
            @method('PUT')
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal"><span>&times;</span></button>
                <h4 class="modal-title">Edit Daily Update</h4>
            </div>
            <div class="modal-body">
                <div class="form-group">
                    <label>Project</label>
                    <select name="project_id" id="daily_edit_project_id" class="form-control" required>
                        <option value="">Select Project</option>
                        @foreach($projects as $project)
                        <option value="{{ $project->id }}">{{ $project->project_name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group">
                    <label>Date</label>
                    <input type="date" name="update_date" id="daily_edit_update_date" class="form-control" required>
                </div>
                <div class="form-group">
                    <label>Work Done</label>
                    <textarea name="work_done" id="daily_edit_work_done" class="form-control" rows="4" required></textarea>
                </div>
                @if(auth()->user()->role === \App\Models\User::ROLE_ADMIN)
                <div class="form-group">
                    <label>Engineer</label>
                    <select name="engineer_id" id="daily_edit_engineer_id" class="form-control" required>
                        <option value="">Select Engineer</option>
                        @foreach($engineers as $engineer)
                        <option value="{{ $engineer->id }}">{{ $engineer->name }} ({{ $engineer->role }})</option>
                        @endforeach
                    </select>
                </div>
                @else
                <input type="hidden" name="engineer_id" id="daily_edit_engineer_id" value="{{ auth()->id() }}">
                @endif
                <div class="form-group">
                    <label>Status</label>
                    <select name="status" id="daily_edit_status" class="form-control" required>
                        <option value="Ongoing">Ongoing</option>
                        <option value="Completed">Completed</option>
                    </select>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-default" data-dismiss="modal">Cancel</button>
                <button type="submit" class="btn btn-warning">Update</button>
            </div>
        </form>
    </div>
</div>
@endif

<!-- View Modal -->
<div class="modal fade" id="dailyViewModal" tabindex="-1" role="dialog">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal"><span>&times;</span></button>
                <h4 class="modal-title">View Daily Update Details</h4>
            </div>
            <div class="modal-body">
                <div class="row">
                    <div class="col-sm-6">
                        <p><strong>Project:</strong> <span id="view_project"></span></p>
                        <p><strong>Date:</strong> <span id="view_date"></span></p>
                    </div>
                    <div class="col-sm-6">
                        <p><strong>Engineer:</strong> <span id="view_engineer"></span></p>
                        <p><strong>Work Status:</strong> <span id="view_status"></span></p>
                    </div>
                </div>
                <hr style="margin: 10px 0;">
                <p><strong>Work Done:</strong></p>
                <div class="well well-sm" style="white-space: pre-wrap;" id="view_work_done"></div>
                <hr style="margin: 10px 0;">
                <p><strong>Approval Status:</strong> <span id="view_approval_status"></span></p>
                <p><strong>Remarks / Comments:</strong></p>
                <div class="well well-sm" style="white-space: pre-wrap;" id="view_remarks"></div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>

<!-- Review Modal (Approve/Reject) -->
<div class="modal fade" id="dailyReviewModal" tabindex="-1" role="dialog">
    <div class="modal-dialog" role="document">
        <form id="dailyReviewForm" method="POST" class="modal-content">
            @csrf
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal"><span>&times;</span></button>
                <h4 class="modal-title" id="reviewModalTitle">Review Daily Update</h4>
            </div>
            <div class="modal-body">
                <div class="form-group">
                    <label>Work Done</label>
                    <div class="well well-sm" style="white-space: pre-wrap; max-height: 150px; overflow-y: auto;" id="review_work_done"></div>
                </div>
                <div class="form-group">
                    <label>Remarks / Comments</label>
                    <textarea name="remarks" class="form-control" rows="4" placeholder="Enter review remarks/comments (optional)..."></textarea>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-default" data-dismiss="modal">Cancel</button>
                <button type="submit" class="btn btn-primary" id="reviewSubmitBtn">Submit Review</button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
    $(function () {
        // Edit button handler
        $(document).on('click', '.btn-edit-daily', function () {
            $('#daily_edit_project_id').val($(this).data('project-id'));
            $('#daily_edit_update_date').val($(this).data('update-date'));
            $('#daily_edit_work_done').val($(this).data('work-done'));
            $('#daily_edit_engineer_id').val($(this).data('engineer-id'));
            $('#daily_edit_status').val($(this).data('status'));
            $('#dailyEditForm').attr('action', '/site-updates/daily/' + $(this).data('id'));
            $('#dailyEditModal').modal('show');
        });

        // View button handler
        $(document).on('click', '.btn-view-daily', function () {
            $('#view_project').text($(this).data('project'));
            $('#view_date').text($(this).data('date'));
            $('#view_work_done').text($(this).data('work-done'));
            $('#view_engineer').text($(this).data('engineer'));
            $('#view_status').text($(this).data('status'));
            
            var approvalStatus = $(this).data('approval-status');
            var approvalBadge = '';
            if (approvalStatus === 'Approved') {
                approvalBadge = '<span class="label label-success">Approved</span>';
            } else if (approvalStatus === 'Rejected') {
                approvalBadge = '<span class="label label-danger">Rejected</span>';
            } else if (approvalStatus === 'Submitted') {
                approvalBadge = '<span class="label label-info">Submitted</span>';
            } else {
                approvalBadge = '<span class="label label-warning">Pending</span>';
            }
            $('#view_approval_status').html(approvalBadge);
            $('#view_remarks').text($(this).data('remarks') || 'No remarks provided.');
            $('#dailyViewModal').modal('show');
        });

        // Approve button handler
        $(document).on('click', '.btn-approve-daily', function () {
            var id = $(this).data('id');
            var workDone = $(this).data('work-done');
            $('#review_work_done').text(workDone);
            $('#reviewModalTitle').text('Approve Daily Update');
            $('#reviewSubmitBtn').text('Approve').removeClass('btn-danger').addClass('btn-success');
            $('#dailyReviewForm').attr('action', '/site-updates/daily/' + id + '/approve');
            $('#dailyReviewModal').modal('show');
        });

        // Reject button handler
        $(document).on('click', '.btn-reject-daily', function () {
            var id = $(this).data('id');
            var workDone = $(this).data('work-done');
            $('#review_work_done').text(workDone);
            $('#reviewModalTitle').text('Reject Daily Update');
            $('#reviewSubmitBtn').text('Reject').removeClass('btn-success').addClass('btn-danger');
            $('#dailyReviewForm').attr('action', '/site-updates/daily/' + id + '/reject');
            $('#dailyReviewModal').modal('show');
        });
    });
</script>
@endpush
