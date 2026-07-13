@extends('layouts.app')

@section('title', 'Material Usage - ProjexaCon')

@section('content')
@include('pages.site_updates._page_header', ['title' => 'Material Usage'])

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
        <strong class="pull-left" style="line-height: 34px;">Material Usage List</strong>
        <button type="button" class="btn btn-primary pull-right" data-toggle="modal" data-target="#materialCreateModal">
            <i class="fa fa-plus"></i> Add Material Usage
        </button>
    </div>
    <div class="panel-body">
        <div class="table-responsive">
            <table class="table table-striped table-bordered">
                <thead>
                    <tr>
                        <th>Project</th>
                        <th>Material Name</th>
                        <th>Quantity</th>
                        <th>Date</th>
                        <th>Used By</th>
                        <th style="width: 110px;">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($materialUsages as $materialUsage)
                    <tr>
                        <td>{{ $materialUsage->project->project_name ?? 'N/A' }}</td>
                        <td>{{ $materialUsage->material_name }}</td>
                        <td>{{ $materialUsage->quantity }}</td>
                        <td>{{ optional($materialUsage->usage_date)->format('d-M-Y') ?: 'N/A' }}</td>
                        <td>{{ $materialUsage->engineer->name ?? $materialUsage->used_by ?? 'N/A' }}</td>
                        <td>
                            <button type="button"
                                class="btn btn-xs btn-warning btn-edit-material"
                                data-id="{{ $materialUsage->id }}"
                                data-project-id="{{ $materialUsage->project_id }}"
                                data-material-name="{{ $materialUsage->material_name }}"
                                data-quantity="{{ $materialUsage->quantity }}"
                                data-usage-date="{{ optional($materialUsage->usage_date)->format('Y-m-d') }}"
                                data-user-id="{{ $materialUsage->user_id }}">
                                Edit
                            </button>
                            <form action="{{ route('site_updates.material.destroy', $materialUsage) }}" method="POST" style="display:inline;" onsubmit="return confirm('Delete this material usage record?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-xs btn-danger">Delete</button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="text-center text-muted">No material usage records available.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<div class="modal fade" id="materialCreateModal" tabindex="-1" role="dialog">
    <div class="modal-dialog" role="document">
        <form action="{{ route('site_updates.material.store') }}" method="POST" class="modal-content">
            @csrf
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal"><span>&times;</span></button>
                <h4 class="modal-title">Add Material Usage</h4>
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
                    <label>Material Name</label>
                    <input type="text" name="material_name" class="form-control" required>
                </div>
                <div class="form-group">
                    <label>Quantity</label>
                    <input type="text" name="quantity" class="form-control" required>
                </div>
                <div class="form-group">
                    <label>Date</label>
                    <input type="date" name="usage_date" class="form-control" value="{{ date('Y-m-d') }}" required>
                </div>
                <div class="form-group">
                    <label>Used By</label>
                    <select name="user_id" class="form-control" required>
                        <option value="">Select User</option>
                        @foreach($engineers as $engineer)
                        <option value="{{ $engineer->id }}">{{ $engineer->name }} ({{ $engineer->role }})</option>
                        @endforeach
                    </select>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-default" data-dismiss="modal">Cancel</button>
                <button type="submit" class="btn btn-primary">Save Material Usage</button>
            </div>
        </form>
    </div>
</div>

<div class="modal fade" id="materialEditModal" tabindex="-1" role="dialog">
    <div class="modal-dialog" role="document">
        <form id="materialEditForm" method="POST" class="modal-content">
            @csrf
            @method('PUT')
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal"><span>&times;</span></button>
                <h4 class="modal-title">Edit Material Usage</h4>
            </div>
            <div class="modal-body">
                <div class="form-group">
                    <label>Project</label>
                    <select name="project_id" id="material_edit_project_id" class="form-control" required>
                        <option value="">Select Project</option>
                        @foreach($projects as $project)
                        <option value="{{ $project->id }}">{{ $project->project_name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group">
                    <label>Material Name</label>
                    <input type="text" name="material_name" id="material_edit_material_name" class="form-control" required>
                </div>
                <div class="form-group">
                    <label>Quantity</label>
                    <input type="text" name="quantity" id="material_edit_quantity" class="form-control" required>
                </div>
                <div class="form-group">
                    <label>Date</label>
                    <input type="date" name="usage_date" id="material_edit_usage_date" class="form-control" required>
                </div>
                <div class="form-group">
                    <label>Used By</label>
                    <select name="user_id" id="material_edit_user_id" class="form-control" required>
                        <option value="">Select User</option>
                        @foreach($engineers as $engineer)
                        <option value="{{ $engineer->id }}">{{ $engineer->name }} ({{ $engineer->role }})</option>
                        @endforeach
                    </select>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-default" data-dismiss="modal">Cancel</button>
                <button type="submit" class="btn btn-warning">Update Material Usage</button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
    $(function () {
        $('.btn-edit-material').on('click', function () {
            $('#material_edit_project_id').val($(this).data('project-id'));
            $('#material_edit_material_name').val($(this).data('material-name'));
            $('#material_edit_quantity').val($(this).data('quantity'));
            $('#material_edit_usage_date').val($(this).data('usage-date'));
            $('#material_edit_user_id').val($(this).data('user-id'));
            $('#materialEditForm').attr('action', '/site-updates/material/' + $(this).data('id'));
            $('#materialEditModal').modal('show');
        });
    });
</script>
@endpush
