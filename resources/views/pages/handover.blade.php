@extends('layout.app')

@section('title', 'Handover - ProjexaCon')

@section('content')
@include('partials.page-header', [
    'title' => 'Project Handover',
    'icon' => 'fa-handshake-o',
    'subtitle' => 'Log completion, checklist status, and final handover documents.',
    'actions' => '<button class="btn btn-success" data-toggle="modal" data-target="#handoverModal"><i class="fa fa-plus"></i> Log Handover</button>',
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
                        <th>Handover Date</th>
                        <th>Project</th>
                        <th>Checklist Status</th>
                        <th>Certificate</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($handovers as $handover)
                    <tr>
                        <td>{{ $handover->handover_date }}</td>
                        <td>{{ $handover->project->project_name ?? 'N/A' }}</td>
                        <td>
                            @if($handover->checklist_status === 'Completed')
                                <span class="label label-success">Completed</span>
                            @else
                                <span class="label label-warning">In Progress</span>
                            @endif
                        </td>
                        <td>
                            @if($handover->certificate_issued)
                                <span class="label label-success">Issued</span>
                            @else
                                <span class="label label-default">Pending</span>
                            @endif
                        </td>
                        <td>
                            <form action="{{ route('handovers.destroy', $handover->id) }}" method="POST" style="display:inline;">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-xs btn-danger" onclick="return confirm('Delete this record?')">Delete</button>
                            </form>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Handover Modal -->
<div class="modal fade" id="handoverModal">
    <div class="modal-dialog">
        <form action="{{ route('handovers.store') }}" method="POST" class="modal-content">
            @csrf
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal">×</button>
                <h4 class="modal-title">Project Handover Entry</h4>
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
                    <label>Handover Date</label>
                    <input type="date" name="handover_date" class="form-control" required>
                </div>
                <div class="form-group">
                    <label>Checklist Status</label>
                    <select name="checklist_status" class="form-control">
                        <option>In Progress</option>
                        <option>Completed</option>
                    </select>
                </div>
                <div class="form-group">
                    <label>Certificate Issued?</label>
                    <select name="certificate_issued" class="form-control">
                        <option value="1">Yes</option>
                        <option value="0" selected>No</option>
                    </select>
                </div>
            </div>
            <div class="modal-footer">
                <button type="submit" class="btn btn-success">Save Record</button>
            </div>
        </form>
    </div>
</div>
@endsection
