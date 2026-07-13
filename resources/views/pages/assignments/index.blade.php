@extends('layout.app')

@section('title', 'Employee Assignments - ProjexaCon')

@push('styles')
<style>
    :root {
        --primary:  #3b82f6;
        --success:  #10b981;
        --warning:  #f59e0b;
        --danger:   #ef4444;
        --purple:   #8b5cf6;
        --slate-900: #0f172a;
        --slate-800: #1e293b;
        --slate-700: #334155;
        --slate-500: #64748b;
        --border:   #e2e8f0;
        --bg-gray:  #f8fafc;
    }

    .kpi-row {
        margin-top: 10px;
        margin-bottom: 20px;
    }

    .kpi-card {
        background: #fff;
        border: 1px solid var(--border);
        border-radius: 14px;
        padding: 16px 20px;
        height: 105px;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.02);
        transition: transform .2s, box-shadow .2s;
    }

    .kpi-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 8px 24px rgba(0, 0, 0, 0.05);
    }

    .kpi-header {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
    }

    .kpi-title {
        font-size: 10.5px;
        font-weight: 700;
        color: var(--slate-500);
        text-transform: uppercase;
        letter-spacing: .5px;
    }

    .kpi-value {
        font-size: 20px;
        font-weight: 800;
        color: var(--slate-900);
        line-height: 1.1;
        margin: 0;
        margin-top: 4px;
    }

    .kpi-icon {
        width: 36px;
        height: 36px;
        border-radius: 9px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 14px;
        flex-shrink: 0;
    }

    .kpi-footer {
        font-size: 10.5px;
        font-weight: 600;
        color: var(--slate-500);
    }

    .table-box {
        background: white;
        padding: 22px;
        border-radius: 12px;
        border: 1px solid var(--border);
        box-shadow: 0 4px 20px rgba(0,0,0,.02);
        margin-bottom: 25px;
    }

    .nav-tabs-custom {
        border-bottom: 2px solid var(--border);
        margin-bottom: 20px;
    }

    .nav-tabs-custom > li > a {
        border: none;
        color: var(--slate-500);
        font-weight: 700;
        padding: 10px 16px;
        border-radius: 0;
        transition: color .2s;
    }

    .nav-tabs-custom > li.active > a,
    .nav-tabs-custom > li.active > a:hover,
    .nav-tabs-custom > li.active > a:focus {
        border: none;
        border-bottom: 3px solid var(--primary);
        color: var(--primary);
        background: transparent;
    }

    .nav-tabs-custom > li > a:hover {
        background: transparent;
        color: var(--primary);
    }

    .search-filter-row {
        margin-bottom: 16px;
        display: flex;
        gap: 10px;
        align-items: center;
    }

    .search-input {
        border-radius: 8px;
        border: 1px solid var(--border);
        padding: 8px 14px;
        font-size: 13px;
        height: 36px;
        box-shadow: none;
        outline: none;
    }

    .search-input:focus {
        border-color: var(--primary);
    }

    .status-badge {
        display: inline-block;
        padding: 3px 8px;
        border-radius: 5px;
        font-size: 10.5px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.3px;
    }

    .badge-active {
        background: rgba(16, 185, 129, 0.1);
        color: var(--success);
    }

    .badge-completed {
        background: rgba(59, 130, 246, 0.1);
        color: var(--primary);
    }

    .badge-removed {
        background: rgba(239, 68, 68, 0.1);
        color: var(--danger);
    }

    .actions-column {
        white-space: nowrap;
        width: 1%;
        min-width: 160px;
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
@include('partials.page-header', [
    'title' => 'Employee Assignments',
    'icon' => 'fa-user-plus',
    'subtitle' => 'Assign employees to projects, allocate roles, and view resource utilization.',
    'actions' => '<button type="button" class="btn btn-success" data-toggle="modal" data-target="#assignEmployeesModal"><i class="fa fa-user-plus"></i> Assign Employees</button>',
])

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

{{-- ── ALLOCATION KPI OVERVIEW ── --}}
<div class="row kpi-row">
    <div class="col-md-4 col-sm-6">
        <div class="kpi-card">
            <div class="kpi-header">
                <div>
                    <span class="kpi-title">Allocated Employees</span>
                    <h3 class="kpi-value">{{ $totalAssignedEmployees }} / {{ $totalEmployees }}</h3>
                </div>
                <div class="kpi-icon" style="background: rgba(59, 130, 246, 0.09); color: var(--primary);">
                    <i class="fa fa-users"></i>
                </div>
            </div>
            <div class="kpi-footer"><i class="fa fa-pie-chart"></i> Active on projects</div>
        </div>
    </div>

    <div class="col-md-4 col-sm-6">
        <div class="kpi-card">
            <div class="kpi-header">
                <div>
                    <span class="kpi-title">Active Assignments</span>
                    <h3 class="kpi-value" style="color: var(--success);">{{ $activeAssignmentsCount }} Active</h3>
                </div>
                <div class="kpi-icon" style="background: rgba(16, 185, 129, 0.09); color: var(--success);">
                    <i class="fa fa-briefcase"></i>
                </div>
            </div>
            <div class="kpi-footer" style="color: var(--success);"><i class="fa fa-circle"></i> On-site allocations</div>
        </div>
    </div>

    <div class="col-md-4 col-sm-12">
        <div class="kpi-card">
            <div class="kpi-header">
                <div>
                    <span class="kpi-title">Bench Strength (Unassigned)</span>
                    <h3 class="kpi-value" style="color: var(--danger);">{{ $unassignedEmployeesCount }} Bench</h3>
                </div>
                <div class="kpi-icon" style="background: rgba(239, 68, 68, 0.09); color: var(--danger);">
                    <i class="fa fa-user-times"></i>
                </div>
            </div>
            <div class="kpi-footer" style="color: var(--danger);"><i class="fa fa-exclamation-triangle"></i> Available for allocation</div>
        </div>
    </div>
</div>

{{-- ── TABBED MANAGER TABLE BOX ── --}}
<div class="table-box">
    <ul class="nav nav-tabs nav-tabs-custom">
        <li class="active"><a href="#tab_active" data-toggle="tab"><i class="fa fa-check-circle"></i> Active Assignments ({{ $activeAssignments->count() }})</a></li>
        <li><a href="#tab_history" data-toggle="tab"><i class="fa fa-history"></i> Allocation History ({{ $historyAssignments->count() }})</a></li>
    </ul>

    <div class="tab-content">
        {{-- TAB A: ACTIVE ASSIGNMENTS --}}
        <div class="tab-pane active" id="tab_active">
            <div class="search-filter-row">
                <i class="fa fa-search text-muted"></i>
                <input type="text" id="activeSearchInput" class="form-control search-input" placeholder="Search by Project, Employee, Role..." style="max-width: 300px; display: inline-block;">
            </div>

            <div class="table-responsive">
                <table class="table table-striped table-hover" id="activeAssignmentsTable">
                    <thead>
                        <tr>
                            <th>Project</th>
                            <th>Employee</th>
                            <th class="status-column">Role / Responsibility</th>
                            <th>Assigned By</th>
                            <th>Assigned Date</th>
                            <th>Notes</th>
                            <th class="actions-column">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($activeAssignments as $assignment)
                        <tr>
                            <td style="font-weight: 700; color: var(--slate-800);">{{ $assignment->project->project_name ?? 'N/A' }}</td>
                            <td>
                                <strong style="color: var(--slate-900);">{{ $assignment->employee->name ?? 'N/A' }}</strong><br>
                                <span class="text-muted small">{{ $assignment->employee->email ?? '' }}</span>
                            </td>
                            <td class="status-column">
                                <span class="status-badge badge-active">{{ $assignment->assignment_role }}</span>
                            </td>
                            <td>{{ $assignment->assignedBy->name ?? 'N/A' }}</td>
                            <td>{{ optional($assignment->assigned_date)->format('d M Y') ?: 'N/A' }}</td>
                            <td class="text-muted small" style="max-width: 200px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;" title="{{ $assignment->assignment_notes }}">
                                {{ $assignment->assignment_notes ?: '-' }}
                            </td>
                            <td class="actions-column">
                                <button type="button" 
                                        class="btn btn-warning btn-xs edit-assignment-btn" 
                                        data-id="{{ $assignment->id }}"
                                        data-project-name="{{ $assignment->project->project_name ?? '' }}"
                                        data-employee-name="{{ $assignment->employee->name ?? '' }}"
                                        data-role="{{ $assignment->assignment_role }}"
                                        data-notes="{{ $assignment->assignment_notes }}"
                                        data-date="{{ optional($assignment->assigned_date)->format('Y-m-d') }}"
                                        data-status="{{ $assignment->status }}">
                                    <i class="fa fa-pencil"></i> Edit
                                </button>
                                <form action="{{ route('assignments.destroy', $assignment) }}" method="POST" style="display: inline-block; margin: 0;" onsubmit="return confirm('Are you sure you want to remove this employee assignment?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-xs">
                                        <i class="fa fa-trash"></i> Remove
                                    </button>
                                </form>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="7" class="text-center text-muted" style="padding: 30px;">No active assignments found. Click "Assign Employees" to allocate staff.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        {{-- TAB B: HISTORY ASSIGNMENTS --}}
        <div class="tab-pane" id="tab_history">
            <div class="search-filter-row">
                <i class="fa fa-search text-muted"></i>
                <input type="text" id="historySearchInput" class="form-control search-input" placeholder="Search history..." style="max-width: 300px; display: inline-block;">
            </div>

            <div class="table-responsive">
                <table class="table table-striped table-hover" id="historyAssignmentsTable">
                    <thead>
                        <tr>
                            <th>Project</th>
                            <th>Employee</th>
                            <th class="status-column">Role / Responsibility</th>
                            <th>Assigned By</th>
                            <th>Assigned Date</th>
                            <th class="status-column">Status</th>
                            <th>Notes</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($historyAssignments as $assignment)
                        <tr>
                            <td><strong>{{ $assignment->project->project_name ?? 'N/A' }}</strong></td>
                            <td>{{ $assignment->employee->name ?? 'N/A' }}</td>
                            <td class="status-column"><span class="status-badge" style="background:#f1f5f9; color: var(--slate-700);">{{ $assignment->assignment_role }}</span></td>
                            <td>{{ $assignment->assignedBy->name ?? 'N/A' }}</td>
                            <td>{{ optional($assignment->assigned_date)->format('d M Y') ?: 'N/A' }}</td>
                            <td class="status-column">
                                <span class="status-badge {{ $assignment->status === 'Completed' ? 'badge-completed' : 'badge-removed' }}">
                                    {{ $assignment->status }}
                                </span>
                            </td>
                            <td class="text-muted small" title="{{ $assignment->assignment_notes }}">{{ $assignment->assignment_notes ?: '-' }}</td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="7" class="text-center text-muted" style="padding: 30px;">No historical assignments found.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

{{-- ── MODAL 1: ASSIGN EMPLOYEES ── --}}
<div class="modal fade" id="assignEmployeesModal" tabindex="-1" role="dialog">
    <div class="modal-dialog" role="document">
        <form action="{{ route('assignments.store') }}" method="POST" class="modal-content">
            @csrf
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal"><span>&times;</span></button>
                <h4 class="modal-title"><strong><i class="fa fa-user-plus text-success"></i> Assign Employees to Project</strong></h4>
            </div>
            <div class="modal-body">
                <div class="form-group">
                    <label>Select Project <span class="text-danger">*</span></label>
                    <select name="project_id" class="form-control" required>
                        <option value="">-- Choose Project --</option>
                        @foreach($projects as $project)
                        <option value="{{ $project->id }}">{{ $project->project_name }} ({{ $project->status }})</option>
                        @endforeach
                    </select>
                </div>
                
                <div class="form-group">
                    <label>Select Employee(s) <span class="text-danger">*</span></label>
                    <select name="employee_ids[]" class="form-control" multiple style="height: 140px;" required>
                        @foreach($employees as $employee)
                        <option value="{{ $employee->id }}">{{ $employee->name }} (Bench: {{ $employee->projectAssignments()->active()->count() === 0 ? 'Yes' : 'No' }})</option>
                        @endforeach
                    </select>
                    <p class="help-block text-muted small" style="margin-top: 4px;">Hold Ctrl (Cmd on Mac) to select multiple employees.</p>
                </div>

                <div class="form-group">
                    <label>Assignment Role / Responsibility <span class="text-danger">*</span></label>
                    <input type="text" name="assignment_role" class="form-control" placeholder="e.g. Lead Structural Engineer, Site Supervisor, Electrician..." required>
                </div>

                <div class="form-group">
                    <label>Assignment Start Date <span class="text-danger">*</span></label>
                    <input type="date" name="assigned_date" class="form-control" value="{{ date('Y-m-d') }}" required>
                </div>

                <div class="form-group">
                    <label>Assignment Notes / Responsibilities</label>
                    <textarea name="assignment_notes" class="form-control" rows="4" placeholder="Detail the duties, milestones, or specific guidelines for this allocation..."></textarea>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-default" data-dismiss="modal">Cancel</button>
                <button type="submit" class="btn btn-success">Save Assignment</button>
            </div>
        </form>
    </div>
</div>

{{-- ── MODAL 2: EDIT ASSIGNMENT ── --}}
<div class="modal fade" id="editAssignmentModal" tabindex="-1" role="dialog">
    <div class="modal-dialog" role="document">
        <form id="editAssignmentForm" method="POST" class="modal-content">
            @csrf
            @method('PUT')
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal"><span>&times;</span></button>
                <h4 class="modal-title"><strong><i class="fa fa-pencil text-warning"></i> Edit Employee Assignment</strong></h4>
            </div>
            <div class="modal-body">
                <div class="form-group">
                    <label>Project</label>
                    <input type="text" id="edit_project_name" class="form-control" disabled>
                </div>

                <div class="form-group">
                    <label>Employee</label>
                    <input type="text" id="edit_employee_name" class="form-control" disabled>
                </div>

                <div class="form-group">
                    <label>Assignment Role / Responsibility <span class="text-danger">*</span></label>
                    <input type="text" name="assignment_role" id="edit_role" class="form-control" required>
                </div>

                <div class="form-group">
                    <label>Assignment Date <span class="text-danger">*</span></label>
                    <input type="date" name="assigned_date" id="edit_date" class="form-control" required>
                </div>

                <div class="form-group">
                    <label>Status <span class="text-danger">*</span></label>
                    <select name="status" id="edit_status" class="form-control" required>
                        <option value="Active">Active</option>
                        <option value="Completed">Completed (Project Ended / Assignment Finished)</option>
                        <option value="Removed">Removed</option>
                    </select>
                </div>

                <div class="form-group">
                    <label>Assignment Notes / Responsibilities</label>
                    <textarea name="assignment_notes" id="edit_notes" class="form-control" rows="4"></textarea>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-default" data-dismiss="modal">Cancel</button>
                <button type="submit" class="btn btn-warning">Update Assignment</button>
            </div>
        </form>
    </div>
</div>

@push('scripts')
<script>
    $(function () {
        // Edit Assignment Modal launcher
        $('.edit-assignment-btn').on('click', function () {
            var id = $(this).data('id');
            $('#edit_project_name').val($(this).data('project-name'));
            $('#edit_employee_name').val($(this).data('employee-name'));
            $('#edit_role').val($(this).data('role'));
            $('#edit_date').val($(this).data('date'));
            $('#edit_status').val($(this).data('status'));
            $('#edit_notes').val($(this).data('notes'));
            
            $('#editAssignmentForm').attr('action', '/assignments/' + id);
            $('#editAssignmentModal').modal('show');
        });

        // Realtime JQuery Filtering for Active Assignments
        $('#activeSearchInput').on('keyup', function() {
            var value = $(this).val().toLowerCase();
            $('#activeAssignmentsTable tbody tr').filter(function() {
                $(this).toggle($(this).text().toLowerCase().indexOf(value) > -1);
            });
        });

        // Realtime JQuery Filtering for History
        $('#historySearchInput').on('keyup', function() {
            var value = $(this).val().toLowerCase();
            $('#historyAssignmentsTable tbody tr').filter(function() {
                $(this).toggle($(this).text().toLowerCase().indexOf(value) > -1);
            });
        });
    });
</script>
@endpush
@endsection
