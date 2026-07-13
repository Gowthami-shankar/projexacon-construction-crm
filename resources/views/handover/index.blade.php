@extends('layout.app')

@section('title', 'Handover Management - ProjexaCon')

@push('styles')
<style>
.actions-column {
    white-space: nowrap;
    width: 1%;
    min-width: 150px;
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
    'title' => 'Handover Management',
    'icon' => 'fa-handshake-o',
    'subtitle' => 'Manage project handover records, checklists, and final documents.',
    'actions' => '<button class="btn btn-success" data-toggle="modal" data-target="#addHandoverModal"><i class="fa fa-plus"></i> Add Handover</button>',
])
<div class="container-fluid">
    <div class="row">
        <div class="col-md-12">
            <div class="panel panel-default">
                <div class="panel-heading">
                    <div class="row">
                        <div class="col-xs-6">
                            <h3 class="panel-title" style="line-height: 34px;">
                                <i class="bi bi-check2-square"></i> Handover Management
                            </h3>
                        </div>
                        <div class="col-xs-6 text-right">
                            <button class="btn btn-primary" data-toggle="modal" data-target="#addHandoverModal">
                                <i class="bi bi-plus-lg"></i> Add Handover
                            </button>
                        </div>
                    </div>
                </div>
                <div class="panel-body">
                    @if(session('success'))
                        <div class="alert alert-success">{{ session('success') }}</div>
                    @endif

                    @if($errors->any())
                        <div class="alert alert-danger">
                            <ul style="margin-bottom:0; padding-left:18px;">
                                @foreach($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <div class="table-responsive">
                        <table class="table table-bordered table-striped">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Project Name</th>
                                    <th>Client</th>
                                    <th class="status-column">Status</th>
                                    <th class="status-column">Client Approval</th>
                                    <th>Date</th>
                                    <th class="actions-column">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($handovers as $handover)
                                <tr>
                                    <td>#{{ $handover->id }}</td>
                                    <td>{{ $handover->project->project_name ?? 'N/A' }}</td>
                                    <td>{{ $handover->project->client->name ?? 'N/A' }}</td>
                                    <td class="status-column">
                                        <span class="label {{ $handover->checklist_status == 'Completed' ? 'label-success' : 'label-warning' }}">
                                            {{ $handover->checklist_status }}
                                        </span>
                                    </td>
                                    <td class="status-column">
                                        @if($handover->isApproved())
                                            <span class="label label-success">Approved</span><br>
                                            <small class="text-muted">{{ optional($handover->approval_date)->format('M d, Y') }}</small>
                                        @else
                                            <span class="label label-warning">Pending Approval</span>
                                        @endif
                                    </td>
                                    <td>{{ \Carbon\Carbon::parse($handover->handover_date)->format('M d, Y') }}</td>
                                    <td class="actions-column">
                                            <button type="button"
                                                class="btn btn-xs btn-info btn-view-handover"
                                                title="View"
                                                data-id="{{ $handover->id }}"
                                                data-project="{{ $handover->project->project_name ?? 'N/A' }}"
                                                data-client="{{ $handover->project->client->name ?? 'N/A' }}"
                                                data-status="{{ $handover->checklist_status }}"
                                                data-date="{{ optional($handover->handover_date)->format('Y-m-d') }}"
                                                data-certificate="{{ $handover->certificate_issued ? 'Issued' : 'Pending' }}"
                                                data-approval="{{ $handover->client_approval_status ?: 'Pending Approval' }}"
                                                data-approved-by="{{ $handover->approvedBy->name ?? '-' }}"
                                                data-approval-date="{{ optional($handover->approval_date)->format('M d, Y h:i A') ?: '-' }}"
                                                data-client-remarks="{{ $handover->client_remarks ?: '-' }}"
                                                data-signature-url="{{ $handover->signature_path ? route('handover.signature', $handover) : '' }}">
                                                <i class="bi bi-eye"></i>
                                            </button>
                                            @if(!$handover->isApproved())
                                            <button type="button"
                                                class="btn btn-xs btn-warning btn-edit-handover"
                                                title="Edit"
                                                data-id="{{ $handover->id }}"
                                                data-project-id="{{ $handover->project_id }}"
                                                data-status="{{ $handover->checklist_status }}"
                                                data-date="{{ optional($handover->handover_date)->format('Y-m-d') }}"
                                                data-certificate-issued="{{ $handover->certificate_issued ? 1 : 0 }}">
                                                <i class="bi bi-pencil"></i>
                                            </button>
                                            <form action="{{ route('handover.destroy', $handover->id) }}" method="POST" style="display:inline-block; margin:0;">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-xs btn-danger" onclick="return confirm('Confirm delete?')" title="Delete">
                                                    <i class="bi bi-trash"></i>
                                                </button>
                                            </form>
                                            @else
                                            <button type="button" class="btn btn-xs btn-default" disabled title="Approved handovers are locked">
                                                <i class="bi bi-lock"></i>
                                            </button>
                                            @endif
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="7" class="text-center text-muted">No handover records found.</td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Add Handover Modal -->
<div class="modal fade" id="addHandoverModal" tabindex="-1" role="dialog">
    <div class="modal-dialog" role="document">
        <form action="{{ route('handover.store') }}" method="POST" class="modal-content">
            @csrf
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal"><span>&times;</span></button>
                <h4 class="modal-title">Log New Handover</h4>
            </div>
            <div class="modal-body">
                <div class="form-group">
                    <label>Project</label>
                    <select name="project_id" class="form-control" required>
                        <option value="">-- Select Project --</option>
                        @foreach($projects as $project)
                        <option value="{{ $project->id }}">{{ $project->project_name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group">
                    <label>Handover Date</label>
                    <input type="date" name="handover_date" class="form-control" required value="{{ date('Y-m-d') }}">
                </div>
                <div class="form-group">
                    <label>Checklist Status</label>
                    <select name="checklist_status" class="form-control">
                        <option value="Pending">Pending</option>
                        <option value="In Progress">In Progress</option>
                        <option value="Completed">Completed</option>
                    </select>
                </div>
                <div class="form-group">
                    <label>Certificate Issued?</label>
                    <select name="certificate_issued" class="form-control">
                        <option value="1">Yes, Issued</option>
                        <option value="0" selected>No, Pending</option>
                    </select>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-default" data-dismiss="modal">Cancel</button>
                <button type="submit" class="btn btn-primary">Save Handover</button>
            </div>
        </form>
    </div>
</div>

<div class="modal fade" id="viewHandoverModal" tabindex="-1" role="dialog">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal"><span>&times;</span></button>
                <h4 class="modal-title">Handover Details</h4>
            </div>
            <div class="modal-body">
                <table class="table table-bordered" style="margin-bottom:0;">
                    <tr>
                        <th style="width:35%;">Project</th>
                        <td id="view_handover_project">-</td>
                    </tr>
                    <tr>
                        <th>Client</th>
                        <td id="view_handover_client">-</td>
                    </tr>
                    <tr>
                        <th>Checklist Status</th>
                        <td id="view_handover_status">-</td>
                    </tr>
                    <tr>
                        <th>Handover Date</th>
                        <td id="view_handover_date">-</td>
                    </tr>
                    <tr>
                        <th>Certificate</th>
                        <td id="view_handover_certificate">-</td>
                    </tr>
                    <tr>
                        <th>Client Approval</th>
                        <td id="view_handover_approval">-</td>
                    </tr>
                    <tr>
                        <th>Approved By</th>
                        <td id="view_handover_approved_by">-</td>
                    </tr>
                    <tr>
                        <th>Approval Date</th>
                        <td id="view_handover_approval_date">-</td>
                    </tr>
                    <tr>
                        <th>Client Remarks</th>
                        <td id="view_handover_client_remarks">-</td>
                    </tr>
                    <tr id="view_handover_signature_row" style="display:none;">
                        <th>Signature</th>
                        <td><a href="#" target="_blank" id="view_handover_signature_link" class="btn btn-xs btn-default"><i class="fa fa-image"></i> View Signature</a></td>
                    </tr>
                </table>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="editHandoverModal" tabindex="-1" role="dialog">
    <div class="modal-dialog" role="document">
        <form id="editHandoverForm" method="POST" class="modal-content">
            @csrf
            @method('PUT')
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal"><span>&times;</span></button>
                <h4 class="modal-title">Edit Handover</h4>
            </div>
            <div class="modal-body">
                <div class="form-group">
                    <label>Project</label>
                    <select name="project_id" id="edit_handover_project_id" class="form-control" required>
                        <option value="">-- Select Project --</option>
                        @foreach($projects as $project)
                        <option value="{{ $project->id }}">{{ $project->project_name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group">
                    <label>Handover Date</label>
                    <input type="date" name="handover_date" id="edit_handover_date" class="form-control" required>
                </div>
                <div class="form-group">
                    <label>Checklist Status</label>
                    <select name="checklist_status" id="edit_handover_status" class="form-control" required>
                        <option value="Pending">Pending</option>
                        <option value="In Progress">In Progress</option>
                        <option value="Completed">Completed</option>
                    </select>
                </div>
                <div class="form-group">
                    <label>Certificate Issued?</label>
                    <select name="certificate_issued" id="edit_handover_certificate_issued" class="form-control" required>
                        <option value="1">Yes, Issued</option>
                        <option value="0">No, Pending</option>
                    </select>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-default" data-dismiss="modal">Cancel</button>
                <button type="submit" class="btn btn-warning">Update Handover</button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
    $(function () {
        $('.btn-view-handover').on('click', function () {
            $('#view_handover_project').text($(this).data('project'));
            $('#view_handover_client').text($(this).data('client'));
            $('#view_handover_status').text($(this).data('status'));
            $('#view_handover_date').text($(this).data('date'));
            $('#view_handover_certificate').text($(this).data('certificate'));
            $('#view_handover_approval').text($(this).data('approval'));
            $('#view_handover_approved_by').text($(this).data('approved-by'));
            $('#view_handover_approval_date').text($(this).data('approval-date'));
            $('#view_handover_client_remarks').text($(this).data('client-remarks'));

            if ($(this).data('signature-url')) {
                $('#view_handover_signature_link').attr('href', $(this).data('signature-url'));
                $('#view_handover_signature_row').show();
            } else {
                $('#view_handover_signature_link').attr('href', '#');
                $('#view_handover_signature_row').hide();
            }

            $('#viewHandoverModal').modal('show');
        });

        $('.btn-edit-handover').on('click', function () {
            $('#edit_handover_project_id').val($(this).data('project-id'));
            $('#edit_handover_date').val($(this).data('date'));
            $('#edit_handover_status').val($(this).data('status'));
            $('#edit_handover_certificate_issued').val($(this).data('certificate-issued'));
            $('#editHandoverForm').attr('action', '/handover/' + $(this).data('id'));
            $('#editHandoverModal').modal('show');
        });
    });
</script>
@endpush
