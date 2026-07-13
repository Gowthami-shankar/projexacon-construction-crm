@extends('layout.app')

@section('title', 'Clients - ProjexaCon')

@push('styles')
<style>
/* Table container */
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
    'title' => 'Clients',
    'icon' => 'fa-users',
    'subtitle' => 'Manage client records, portal access, and contact information.',
    'actions' => '<button class="btn btn-success" data-toggle="modal" data-target="#addClientModal"><i class="fa fa-plus"></i> Add Client</button>',
])

@if(session('success'))
<div class="alert alert-success">{{ session('success') }}</div>
@endif

@if($errors->any())
<div class="alert alert-danger">
    <ul style="margin-bottom: 0;">
        @foreach($errors->all() as $error)
            <li>{{ $error }}</li>
        @endforeach
    </ul>
</div>
@endif

<div class="row" style="margin-top:20px;margin-bottom:20px;">

    <div class="col-md-4">
        <input type="text" class="form-control" id="searchClient" placeholder="Search Client...">
    </div>

</div>

<div class="table-box">
    <table class="table table-striped table-hover" id="clientTable">
        <thead>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Phone</th>
                <th>Email</th>
                <th>Address</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach($clients as $client)
            <tr>
                <td>{{ $client->id }}</td>
                <td>{{ $client->name }}</td>
                <td>{{ $client->phone }}</td>
                <td>{{ $client->email }}</td>
                <td>{{ $client->address }}</td>
                <td>
                    <button class="btn btn-warning btn-sm btn-edit-client"
                            title="Edit Client"
                            data-id="{{ $client->id }}"
                            data-name="{{ $client->name }}"
                            data-phone="{{ $client->phone }}"
                            data-email="{{ $client->email }}"
                            data-address="{{ $client->address }}">
                        <i class="bi bi-pencil"></i>
                    </button>
                    <form action="{{ route('clients.destroy', $client->id) }}" method="POST" style="display:inline;" onsubmit="return confirm('Are you sure?');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger btn-sm" title="Delete Client"><i class="bi bi-trash"></i></button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>

<!-- Edit Client Modal -->
<div class="modal fade" id="editClientModal">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal">×</button>
                <h4 class="modal-title">Edit Client</h4>
            </div>
            <div class="modal-body">
                <form id="editClientForm" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="form-group">
                        <label>Client Name</label>
                        <input type="text" name="name" id="edit_client_name" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label>Phone Number</label>
                        <input type="text" name="phone" id="edit_client_phone" class="form-control">
                    </div>
                    <div class="form-group">
                        <label>Email Address</label>
                        <input type="email" name="email" id="edit_client_email" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label>Address</label>
                        <textarea name="address" id="edit_client_address" class="form-control"></textarea>
                    </div>
                    <button type="submit" class="btn btn-warning">Update Client</button>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Add Client Modal -->
<div class="modal fade" id="addClientModal">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal">×</button>
                <h4 class="modal-title">Add Client</h4>
            </div>
            <div class="modal-body">
                <form action="{{ route('clients.store') }}" method="POST">
                    @csrf
                    <div class="form-group">
                        <label>Client Name</label>
                        <input type="text" name="name" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label>Phone Number</label>
                        <input type="text" name="phone" class="form-control">
                    </div>
                    <div class="form-group">
                        <label>Email Address</label>
                        <input type="email" name="email" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label>Address</label>
                        <textarea name="address" class="form-control"></textarea>
                    </div>
                    <button type="submit" class="btn btn-success">Save Client</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    document.querySelectorAll('.btn-edit-client').forEach(button => {
        button.addEventListener('click', function() {
            const id = this.getAttribute('data-id');
            const name = this.getAttribute('data-name');
            const phone = this.getAttribute('data-phone');
            const email = this.getAttribute('data-email');
            const address = this.getAttribute('data-address');

            document.getElementById('edit_client_name').value = name;
            document.getElementById('edit_client_phone').value = phone;
            document.getElementById('edit_client_email').value = email;
            document.getElementById('edit_client_address').value = address;

            document.getElementById('editClientForm').action = `/clients/${id}`;
            $('#editClientModal').modal('show');
        });
    });
</script>
@endpush
