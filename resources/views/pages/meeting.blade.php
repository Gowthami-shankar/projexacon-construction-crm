@extends('layout.app')

@section('title', 'Client Meetings - ProjexaCon')

@push('styles')
<style>
.table-box{
background:white;
padding:20px;
border-radius:8px;
box-shadow:0 2px 8px rgba(0,0,0,0.05);
}
</style>
@endpush

@section('content')
@include('partials.page-header', [
    'title' => 'Client Meetings',
    'icon' => 'fa-calendar',
    'subtitle' => 'Meeting schedule and communication records.',
])

    <div class="row" style="margin-top:20px;margin-bottom:20px;">
        <div class="col-md-4">
            <input type="text" class="form-control" placeholder="Search Meeting...">
        </div>
        <div class="col-md-3 col-md-offset-5 text-right">
            <button class="btn btn-primary" data-toggle="modal" data-target="#meetingModal">
                <i class="bi bi-plus"></i> Add Meeting
            </button>
        </div>
    </div>

    <div class="table-box">
        <table class="table table-striped table-hover">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Client</th>
                    <th>Date</th>
                    <th>Topic</th>
                    <th>Notes</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>M101</td>
                    <td>Ravi Kumar</td>
                    <td>12-Mar-2025</td>
                    <td>Project Planning</td>
                    <td>Discussed foundation design</td>
                    <td><span class="label label-success">Completed</span></td>
                    <td>
                        <button class="btn btn-warning btn-xs"><i class="bi bi-pencil"></i></button>
                        <button class="btn btn-danger btn-xs"><i class="bi bi-trash"></i></button>
                    </td>
                </tr>
                <tr>
                    <td>M102</td>
                    <td>Sneha Shetty</td>
                    <td>15-Mar-2025</td>
                    <td>Budget Discussion</td>
                    <td>Client requested revised estimate</td>
                    <td><span class="label label-warning">Pending</span></td>
                    <td>
                        <button class="btn btn-warning btn-xs"><i class="bi bi-pencil"></i></button>
                        <button class="btn btn-danger btn-xs"><i class="bi bi-trash"></i></button>
                    </td>
                </tr>
            </tbody>
        </table>
    </div>

<!-- Add Meeting Modal -->
<div class="modal fade" id="meetingModal">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal">&times;</button>
                <h4 class="modal-title">Add Meeting</h4>
            </div>
            <div class="modal-body">
                <form>
                    <div class="form-group">
                        <label>Client Name</label>
                        <input type="text" class="form-control">
                    </div>
                    <div class="form-group">
                        <label>Meeting Date</label>
                        <input type="date" class="form-control">
                    </div>
                    <div class="form-group">
                        <label>Topic</label>
                        <input type="text" class="form-control">
                    </div>
                    <div class="form-group">
                        <label>Meeting Notes</label>
                        <textarea class="form-control"></textarea>
                    </div>
                    <div class="form-group">
                        <label>Status</label>
                        <select class="form-control">
                            <option>Completed</option>
                            <option>Pending</option>
                        </select>
                    </div>
                    <button class="btn btn-success">Save Meeting</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
