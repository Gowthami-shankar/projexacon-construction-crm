@extends('layout.app')

@section('title', 'Projects - ProjexaCon')

@push('styles')
<style>
.table{
background:white;
border-radius:10px;
overflow:hidden;
}

.badge{
font-size:13px;
border-radius:10px;
}

.card{
border-radius:10px;
border:none;
margin-bottom:20px;
}

.card-body{
padding:25px;
}

.progress{
height:20px;
}

.actions-column {
    white-space: nowrap;
    width: 150px;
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
.project-manager-column {
    white-space: nowrap;
}
</style>
@endpush

@section('content')
@php
    $actions = '';
    if (Auth::user()->hasAnyRole([\App\Models\User::ROLE_ADMIN, \App\Models\User::ROLE_PROJECT_MANAGER])) {
        $actions = '<button class="btn btn-success" data-toggle="modal" data-target="#projectModal"><i class="fa fa-plus"></i> Add Project</button>';
    }
@endphp
@include('partials.page-header', [
    'title' => 'Projects',
    'icon' => 'fa-folder-open',
    'subtitle' => 'Manage construction projects, progress, and assignments.',
    'actions' => $actions,
])

@if(session('success'))
<div class="alert alert-success">{{ session('success') }}</div>
@endif

@if(isset($project))
<div class="card shadow-sm" style="margin-bottom: 1.5rem;">
    <div class="card-body">
        <div class="row">
            <div class="col-md-10">
                <h4 class="mb-2">Project Information</h4>
                <div><strong>Project Name:</strong> {{ $project->project_name }}</div>
                <div><strong>Client:</strong> {{ $project->client->name ?? 'N/A' }}</div>
                <div><strong>Project Manager:</strong> {{ $project->assignedManager->name ?? 'Unassigned' }}</div>
                <div><strong>Project Manager Email:</strong> @if($project->assignedManager && $project->assignedManager->email)<a href="mailto:{{ $project->assignedManager->email }}">{{ $project->assignedManager->email }}</a>@else N/A @endif</div>
                <div><strong>Site Manager:</strong> {{ $project->assignedSiteManager->name ?? 'Unassigned' }}</div>
                <div><strong>Site Manager Email:</strong> @if($project->assignedSiteManager && $project->assignedSiteManager->email)<a href="mailto:{{ $project->assignedSiteManager->email }}">{{ $project->assignedSiteManager->email }}</a>@else N/A @endif</div>
                <div><strong>Status:</strong> {{ $project->status }}</div>
            </div>
            <div class="col-md-2 text-right">
                <a href="{{ route('projects.index') }}" class="btn btn-default" style="margin-top: 10px;">Back to Projects</a>
            </div>
        </div>
    </div>
</div>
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

<!-- Search + Filter -->
<div class="row" style="margin-bottom: 1.5rem">
    <div class="col-md-3">
        <input type="text" id="searchInput" class="form-control" placeholder="Search Project...">
    </div>
    @if(Auth::user()->role === \App\Models\User::ROLE_ADMIN)
    <div class="col-md-3">
        <select id="managerFilter" class="form-control">
            <option value="">All Project Managers</option>
            @foreach($projectManagers as $pm)
                <option value="{{ $pm->name }}">{{ $pm->name }}</option>
            @endforeach
        </select>
    </div>
    @endif
    <div class="col-md-3">
        <select id="statusFilter" class="form-control">
            <option value="">All Status</option>
            <option value="Planning">Planning</option>
            <option value="Ongoing">Ongoing</option>
            <option value="Completed">Completed</option>
        </select>
    </div>
</div>

<!-- Project Table -->
<div class="card shadow-sm">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-striped table-hover" id="projectTable">
                <thead >
                    <tr>
                        <th>ID</th>
                        <th>Project Name</th>
                        @if(Auth::user()->role === \App\Models\User::ROLE_ADMIN)
                        <th class="project-manager-column">Project Manager</th>
                        @endif
                        <th>Client</th>
                        <th>Phase</th>
                        <th>Milestone</th>
                        <th>Progress</th>
                        <th class="status-column">Status</th>
                        <th>Budget</th>
                        @if(Auth::user()->hasAnyRole([\App\Models\User::ROLE_ADMIN, \App\Models\User::ROLE_PROJECT_MANAGER]))
                        <th class="actions-column">Actions</th>
                        @endif
                    </tr>
                </thead>
                <tbody>
                    @forelse($projects as $project)
                    <tr data-manager="{{ $project->assignedManager->name ?? '' }}" data-status="{{ strtolower($project->status ?? '') }}">
                        <td>{{ $project->id }}</td>
                        <td>{{ $project->project_name }}</td>
                        @if(Auth::user()->role === \App\Models\User::ROLE_ADMIN)
                        <td class="project-manager-column">{{ $project->assignedManager->name ?? 'N/A' }}</td>
                        @endif
                        <td>{{ $project->client->name ?? 'N/A' }}</td>
                        <td><span class="label label-primary">{{ $project->phase }}</span></td>
                        <td>{{ $project->milestone }}</td>
                        <td>
                            <div class="progress">
                                <div class="progress-bar progress-bar-success" style="width:{{ $project->progress ?? 0 }}%">{{ $project->progress ?? 0 }}%</div>
                            </div>
                        </td>
                        <td class="status-column"><span class="label @if($project->status == 'Completed') label-success @elseif($project->status == 'Ongoing') label-warning @else label-info @endif">{{ $project->status }}</span></td>
                        <td>{{ $project->budget }}</td>
                        @if(Auth::user()->hasAnyRole([\App\Models\User::ROLE_ADMIN, \App\Models\User::ROLE_PROJECT_MANAGER]))
                        <td class="actions-column">
                            <a href="{{ route('projects.show', $project) }}" class="btn btn-xs btn-info" title="View"><i class="fa fa-eye"></i></a>
                            <button class="btn btn-xs btn-warning btn-edit" 
                                    title="Edit"
                                    data-id="{{ $project->id }}"
                                    data-name="{{ $project->project_name }}"
                                    data-client="{{ $project->client_id }}"
                                    data-start="{{ $project->start_date }}"
                                    data-end="{{ $project->end_date }}"
                                    data-phase="{{ $project->phase }}"
                                    data-status="{{ $project->status }}"
                                    data-budget="{{ $project->budget }}"
                                    data-milestone="{{ $project->milestone }}"
                                    data-description="{{ $project->description }}"
                                    data-manager="{{ $project->assigned_project_manager_id }}"
                                    data-site-manager="{{ $project->site_manager_id }}">
                                    <i class="bi bi-pencil"></i>
                            </button>
                            <form action="{{ route('projects.destroy', $project->id) }}" method="POST" onsubmit="return confirm('Are you sure?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-xs btn-danger" title="Delete"><i class="bi bi-trash"></i></button>
                            </form>
                        </td>
                        @endif
                    </tr>
                    @empty
                    <tr>
                        @php
                            $colspan = 8; // ID, Project Name, Client, Phase, Milestone, Progress, Status, Budget
                            if (Auth::user()->role === \App\Models\User::ROLE_ADMIN) { $colspan += 1; } // Project Manager column
                            if (Auth::user()->hasAnyRole([\App\Models\User::ROLE_ADMIN, \App\Models\User::ROLE_PROJECT_MANAGER])) { $colspan += 1; } // Actions column
                        @endphp
                        <td colspan="{{ $colspan }}" class="text-center text-muted" style="padding: 30px;">
                            @if(Auth::user()->role === \App\Models\User::ROLE_EMPLOYEE)
                                No projects have been assigned to you yet.
                            @else
                                No projects found.
                            @endif
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Edit Project Modal -->
<div class="modal fade" id="editProjectModal" tabindex="-1" role="dialog">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h4 class="modal-title">Edit Project</h4>
        <button type="button" class="close" data-dismiss="modal">
          <span>&times;</span>
        </button>
      </div>
      <div class="modal-body">
        <form id="editProjectForm" method="POST">
            @csrf
            @method('PUT')
            <div class="row">
                <div class="col-md-6">
                    <div class="form-group">
                        <label>Project Name</label>
                        <input type="text" name="project_name" id="edit_name" class="form-control" required>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-group">
                        <label>Client</label>
                        <select name="client_id" id="edit_client_id" class="form-control" required>
                            @foreach($clients as $client)
                                <option value="{{ $client->id }}">{{ $client->name }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-md-6">
                    <div class="form-group">
                        <label>Start Date</label>
                        <input type="date" name="start_date" id="edit_start_date" class="form-control">
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-group">
                        <label>End Date</label>
                        <input type="date" name="end_date" id="edit_end_date" class="form-control">
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-md-6">
                    <div class="form-group">
                        <label>Project Phase</label>
                        <select name="phase" id="edit_phase" class="form-control">
                            <option>Design</option>
                            <option>Approval</option>
                            <option>Construction</option>
                            <option>Finishing</option>
                        </select>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-group">
                        <label>Status</label>
                        <select name="status" id="edit_status" class="form-control">
                            <option>Planning</option>
                            <option>Ongoing</option>
                            <option>Completed</option>
                        </select>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-md-6">
                    <div class="form-group">
                        <label>Budget</label>
                        <input type="number" name="budget" id="edit_budget" class="form-control">
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-group">
                        <label>Milestone</label>
                        <input type="text" name="milestone" id="edit_milestone" class="form-control">
                    </div>
                </div>
            </div>
            @if(Auth::user()->role === \App\Models\User::ROLE_ADMIN)
            <div class="form-group">
                <label>Project Manager</label>
                <select name="assigned_project_manager_id" id="edit_assigned_project_manager_id" class="form-control" required>
                    <option value="">Select a Project Manager</option>
                    @foreach($projectManagers as $pm)
                        <option value="{{ $pm->id }}">{{ $pm->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="form-group">
                <label>Site Manager</label>
                <select name="site_manager_id" id="edit_site_manager_id" class="form-control">
                    <option value="">Select a Site Manager</option>
                    @foreach($siteManagers as $sm)
                        <option value="{{ $sm->id }}">{{ $sm->name }}</option>
                    @endforeach
                </select>
            </div>
            @endif
            <div class="form-group">
                <label>Project Description</label>
                <textarea name="description" id="edit_description" class="form-control" rows="3"></textarea>
            </div>
            <div class="text-right">
                <button type="button" class="btn btn-default" data-dismiss="modal">Cancel</button>
                <button type="submit" class="btn btn-warning">Update Project</button>
            </div>
        </form>
      </div>
    </div>
  </div>
</div>

<!-- Add Project Modal -->
<div class="modal fade" id="projectModal" tabindex="-1" role="dialog">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h4 class="modal-title">Add Project</h4>
        <button type="button" class="close" data-dismiss="modal">
          <span>&times;</span>
        </button>
      </div>
      <div class="modal-body">
        <form action="{{ route('projects.store') }}" method="POST">
            @csrf
            <div class="row">
                <div class="col-md-6">
                    <div class="form-group">
                        <label>Project Name</label>
                        <input type="text" name="project_name" class="form-control" placeholder="Enter project name" required>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-group">
                        <label>Client</label>
                        <select name="client_id" class="form-control" required>
                            <option value="">Select a Client</option>
                            @foreach($clients as $client)
                                <option value="{{ $client->id }}">{{ $client->name }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-md-6">
                    <div class="form-group">
                        <label>Start Date</label>
                        <input type="date" name="start_date" class="form-control">
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-group">
                        <label>End Date</label>
                        <input type="date" name="end_date" class="form-control">
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-md-6">
                    <div class="form-group">
                        <label>Project Phase</label>
                        <select name="phase" class="form-control">
                            <option>Design</option>
                            <option>Approval</option>
                            <option>Construction</option>
                            <option>Finishing</option>
                        </select>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-group">
                        <label>Status</label>
                        <select name="status" class="form-control">
                            <option>Planning</option>
                            <option>Ongoing</option>
                            <option>Completed</option>
                        </select>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-md-6">
                    <div class="form-group">
                        <label>Budget</label>
                        <input type="number" name="budget" class="form-control" placeholder="Enter project budget">
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-group">
                        <label>Milestone</label>
                        <input type="text" name="milestone" class="form-control" placeholder="Example: Foundation Complete">
                    </div>
                </div>
            </div>
            @if(Auth::user()->role === \App\Models\User::ROLE_ADMIN)
            <div class="form-group">
                <label>Project Manager</label>
                <select name="assigned_project_manager_id" class="form-control" required>
                    <option value="">Select a Project Manager</option>
                    @foreach($projectManagers as $pm)
                        <option value="{{ $pm->id }}">{{ $pm->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="form-group">
                <label>Site Manager</label>
                <select name="site_manager_id" class="form-control">
                    <option value="">Select a Site Manager</option>
                    @foreach($siteManagers as $sm)
                        <option value="{{ $sm->id }}">{{ $sm->name }}</option>
                    @endforeach
                </select>
            </div>
            @endif
            <div class="form-group">
                <label>Project Description</label>
                <textarea name="description" class="form-control" rows="3" placeholder="Enter project details"></textarea>
            </div>
            <div class="text-right">
                <button type="button" class="btn btn-default" data-dismiss="modal">Cancel</button>
                <button type="submit" class="btn btn-success">Save Project</button>
            </div>
        </form>
      </div>
    </div>
  </div>
</div>
@endsection

@push('scripts')
<script>
const searchInput = document.getElementById("searchInput");
const managerFilter = document.getElementById("managerFilter");
const statusFilter = document.getElementById("statusFilter");

if (searchInput) searchInput.addEventListener("keyup", filterTable);
if (managerFilter) managerFilter.addEventListener("change", filterTable);
if (statusFilter) statusFilter.addEventListener("change", filterTable);

function filterTable(){
    let search = searchInput ? searchInput.value.toLowerCase() : '';
    let manager = managerFilter ? managerFilter.value.toLowerCase() : '';
    let status = statusFilter ? statusFilter.value.toLowerCase() : '';
    let rows = document.querySelectorAll("#projectTable tbody tr");

    rows.forEach(row => {
        let text = row.textContent.toLowerCase();
        let rowManager = (row.dataset.manager || '').toLowerCase();
        let rowStatus = (row.dataset.status || '').toLowerCase();

        let matchSearch = text.includes(search);
        let matchManager = manager === "" || rowManager.includes(manager);
        let matchStatus = status === "" || rowStatus.includes(status);

        if(matchSearch && matchManager && matchStatus){
            row.style.display="";
        }else{
            row.style.display="none";
        }
    });
}

// Edit Project Modal Population
document.querySelectorAll('.btn-edit').forEach(button => {
    button.addEventListener('click', function() {
        const id = this.getAttribute('data-id');
        const name = this.getAttribute('data-name');
        const clientId = this.getAttribute('data-client');
        const startDate = this.getAttribute('data-start');
        const endDate = this.getAttribute('data-end');
        const phase = this.getAttribute('data-phase');
        const status = this.getAttribute('data-status');
        const budget = this.getAttribute('data-budget');
        const milestone = this.getAttribute('data-milestone');
        const description = this.getAttribute('data-description');

        document.getElementById('edit_name').value = name;
        document.getElementById('edit_client_id').value = clientId;
        document.getElementById('edit_start_date').value = startDate;
        document.getElementById('edit_end_date').value = endDate;
        document.getElementById('edit_phase').value = phase;
        document.getElementById('edit_status').value = status;
        document.getElementById('edit_budget').value = budget;
        document.getElementById('edit_milestone').value = milestone;
        document.getElementById('edit_description').value = description;
        const assignedManager = this.getAttribute('data-manager');
        if (document.getElementById('edit_assigned_project_manager_id')) {
            document.getElementById('edit_assigned_project_manager_id').value = assignedManager;
        }
        const assignedSiteManager = this.getAttribute('data-site-manager');
        if (document.getElementById('edit_site_manager_id')) {
            document.getElementById('edit_site_manager_id').value = assignedSiteManager;
        }

        document.getElementById('editProjectForm').action = `/projects/${id}`;
        $('#editProjectModal').modal('show');
    });
});
</script>
@endpush
