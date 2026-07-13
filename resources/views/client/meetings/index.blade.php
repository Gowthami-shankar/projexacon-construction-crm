@extends('layout.app')

@section('title', 'Client Meetings')

@php
    use Illuminate\Support\Str;
    $totalMeetings = $meetings->count();
    $upcoming = $meetings->filter(fn ($m) => optional($m->meeting_date)->isFuture())->count();
    $completed = $meetings->filter(fn ($m) => Str::contains(Str::lower($m->status ?? ''), 'complet'))->count();
    $requested = $meetings->filter(fn ($m) => Str::contains(Str::lower($m->status ?? ''), 'request'))->count();
@endphp

@include('client._portal-styles')

@section('content')
@include('partials.page-header', [
    'title' => 'Meetings',
    'icon' => 'fa-calendar',
    'subtitle' => 'Review scheduled meetings and request a new one from the portal.',
    'actions' => '<button class="btn btn-success" data-toggle="modal" data-target="#meetingRequestModal"><i class="fa fa-plus"></i> Request Meeting</button>',
])

@include('client._alerts')

<div class="row" style="margin-bottom:25px;">
    @include('client._stat-card', ['value' => $totalMeetings, 'label' => 'Total Meetings', 'icon' => 'fa-calendar', 'color' => 'blue'])
    @include('client._stat-card', ['value' => $upcoming, 'label' => 'Upcoming', 'icon' => 'fa-clock-o', 'color' => 'orange'])
    @include('client._stat-card', ['value' => $completed, 'label' => 'Completed', 'icon' => 'fa-check-circle', 'color' => 'green'])
    @include('client._stat-card', ['value' => $requested, 'label' => 'Requested', 'icon' => 'fa-envelope', 'color' => 'blue'])
</div>

<div class="portal-card">
    <div class="card-header"><i class="fa fa-list"></i> Scheduled Meetings</div>
    <div class="card-body">
        <div class="table-responsive responsive-table">
            <table class="table table-striped table-hover portal-table">
                <thead>
                    <tr>
                        <th><i class="fa fa-briefcase"></i> Project</th>
                        <th><i class="fa fa-comment"></i> Topic / Notes</th>
                        <th><i class="fa fa-calendar"></i> Date</th>
                        <th><i class="fa fa-flag"></i> Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($meetings as $meeting)
                    <tr>
                        <td>{{ $meeting->project->project_name ?? 'General' }}</td>
                        <td>
                            <strong>{{ $meeting->topic }}</strong>
                            @if($meeting->minutes)
                            <small class="text-muted" style="display:block; margin-top:4px;">{{ Str::limit($meeting->minutes, 80) }}</small>
                            @endif
                        </td>
                        <td>{{ optional($meeting->meeting_date)->format('d M Y, h:i A') }}</td>
                        <td><span class="status-pill status-{{ Str::slug($meeting->status ?: 'scheduled') }}">{{ $meeting->status }}</span></td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="4">
                            <div class="portal-empty-state">
                                <i class="fa fa-inbox"></i>
                                <p class="text-muted"><strong>No meetings scheduled yet</strong></p>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @foreach($meetings as $meeting)
        <div class="mobile-card">
            <div class="portal-card portal-nested-card">
                <div class="card-body">
                    <h4 style="margin-top:0;">{{ $meeting->topic }}</h4>
                    <p><i class="fa fa-briefcase"></i> {{ $meeting->project->project_name ?? 'General' }}</p>
                    @if($meeting->minutes)
                    <p class="text-muted">{{ Str::limit($meeting->minutes, 100) }}</p>
                    @endif
                    <p class="text-muted">{{ optional($meeting->meeting_date)->format('d M Y, h:i A') }}</p>
                    <span class="status-pill status-{{ Str::slug($meeting->status ?: 'scheduled') }}">{{ $meeting->status }}</span>
                </div>
            </div>
        </div>
        @endforeach
    </div>
</div>

<div class="modal fade" id="meetingRequestModal">
    <div class="modal-dialog">
        <form action="{{ route('client.meetings.store') }}" method="POST" class="modal-content">
            @csrf
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal">&times;</button>
                <h4 class="modal-title"><i class="fa fa-plus"></i> Request a Meeting</h4>
            </div>
            <div class="modal-body">
                <div class="form-group">
                    <label>Project</label>
                    <select name="project_id" class="form-control" required>
                        <option value="">Select project</option>
                        @foreach($projects as $project)
                        <option value="{{ $project->id }}">{{ $project->project_name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group">
                    <label>Topic</label>
                    <input type="text" name="topic" class="form-control" placeholder="Discuss site progress, billing, design changes..." required>
                </div>
                <div class="form-group">
                    <label>Preferred Date & Time</label>
                    <input type="datetime-local" name="meeting_date" class="form-control" required>
                </div>
                <div class="form-group">
                    <label>Notes / Purpose</label>
                    <textarea name="notes" rows="3" class="form-control" placeholder="Add a short agenda or questions for the team."></textarea>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-default" data-dismiss="modal">Cancel</button>
                <button type="submit" class="btn btn-primary"><i class="fa fa-send"></i> Submit Request</button>
            </div>
        </form>
    </div>
</div>
@endsection
