@extends('layout.app')

@section('title', 'Client Projects')

@php
    use Illuminate\Support\Str;
    $totalProjects = $projects->count();
    $inProgress = $projects->filter(fn ($p) => Str::contains(Str::lower($p->status ?? ''), 'progress'))->count();
    $completed = $projects->filter(fn ($p) => Str::contains(Str::lower($p->status ?? ''), 'complet'))->count();
    $avgProgress = $totalProjects ? (int) round($projects->avg('progress')) : 0;
@endphp

@include('client._portal-styles')

@section('content')
@include('partials.page-header', [
    'title' => 'Projects',
    'icon' => 'fa-briefcase',
    'subtitle' => 'View all construction projects assigned to your account.',
])

<div class="row" style="margin-bottom:25px;">
    @include('client._stat-card', ['value' => $totalProjects, 'label' => 'Total Projects', 'icon' => 'fa-folder-open', 'color' => 'blue'])
    @include('client._stat-card', ['value' => $inProgress, 'label' => 'In Progress', 'icon' => 'fa-spinner', 'color' => 'orange'])
    @include('client._stat-card', ['value' => $completed, 'label' => 'Completed', 'icon' => 'fa-check-circle', 'color' => 'green'])
    @include('client._stat-card', ['value' => $avgProgress . '%', 'label' => 'Avg. Progress', 'icon' => 'fa-line-chart', 'color' => 'blue'])
</div>

<div class="portal-card">
    <div class="card-header"><i class="fa fa-list"></i> Assigned Projects</div>
    <div class="card-body">
        <div class="table-responsive responsive-table">
            <table class="table table-striped table-hover portal-table">
                <thead>
                    <tr>
                        <th><i class="fa fa-folder-open"></i> Project</th>
                        <th><i class="fa fa-flag"></i> Status</th>
                        <th><i class="fa fa-tasks"></i> Progress</th>
                        <th><i class="fa fa-calendar"></i> Last Update</th>
                        <th><i class="fa fa-paperclip"></i> Documents</th>
                        <th><i class="fa fa-cogs"></i> Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($projects as $project)
                    <tr>
                        <td><strong>{{ $project->project_name }}</strong></td>
                        <td><span class="status-pill status-{{ Str::slug($project->status ?: 'planning') }}">{{ $project->status ?: 'Planning' }}</span></td>
                        <td style="min-width:140px;">
                            <div class="progress" style="margin-bottom:6px;">
                                <div class="progress-bar progress-bar-info" style="width: {{ $project->progress }}%;"></div>
                            </div>
                            <small class="text-muted">{{ $project->progress }}%</small>
                        </td>
                        <td>{{ optional($project->last_client_update_at ?: $project->updated_at)->format('d M Y') }}</td>
                        <td><span class="label label-default">{{ $project->documents->count() }}</span></td>
                        <td class="portal-actions">
                            <a href="{{ route('client.projects.show', $project) }}" class="btn btn-sm btn-info"><i class="fa fa-eye"></i> Details</a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6">
                            <div class="portal-empty-state">
                                <i class="fa fa-inbox"></i>
                                <p class="text-muted"><strong>No client projects found</strong></p>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @foreach($projects as $project)
        <div class="mobile-card">
            <div class="portal-card portal-nested-card">
                <div class="card-body">
                    <h4 style="margin-top:0;">{{ $project->project_name }}</h4>
                    <p><span class="status-pill status-{{ Str::slug($project->status ?: 'planning') }}">{{ $project->status ?: 'Planning' }}</span></p>
                    <p class="text-muted">Last update: {{ optional($project->last_client_update_at ?: $project->updated_at)->format('d M Y') }}</p>
                    <div class="progress" style="margin-bottom:12px;">
                        <div class="progress-bar progress-bar-info" style="width: {{ $project->progress }}%;"></div>
                    </div>
                    <p><i class="fa fa-paperclip"></i> {{ $project->documents->count() }} documents</p>
                    <a href="{{ route('client.projects.show', $project) }}" class="btn btn-sm btn-info"><i class="fa fa-eye"></i> View Project</a>
                </div>
            </div>
        </div>
        @endforeach
    </div>
</div>
@endsection
