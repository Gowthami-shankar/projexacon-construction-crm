@extends('layout.app')

@section('title', 'Change Request Details - ProjexaCon')

@section('content')
@include('partials.page-header', [
    'title' => $changeRequest->title,
    'icon' => 'fa-exchange',
    'subtitle' => 'Change request details and approval history.',
    'actions' => '<a href="' . route('change_requests.edit', $changeRequest) . '" class="btn btn-warning"><i class="fa fa-pencil"></i> Edit</a> <a href="' . route('change_requests.index') . '" class="btn btn-default"><i class="fa fa-arrow-left"></i> Back</a>',
])

<div class="panel panel-default">
    <div class="panel-heading">
        <strong>Request Summary</strong>
    </div>
    <div class="panel-body">
        <p><strong>Status:</strong> {{ $changeRequest->status }}</p>
        <p><strong>Client:</strong> {{ $changeRequest->client->name ?? '-' }}</p>
        <p><strong>Project:</strong> {{ $changeRequest->project->project_name ?? '-' }}</p>
        <p><strong>Requested Date:</strong> {{ $changeRequest->requested_date ? $changeRequest->requested_date->format('d M Y') : '-' }}</p>
        <p><strong>Requested By:</strong> {{ $changeRequest->requester->name ?? '-' }}</p>
        <hr>
        <p><strong>Description:</strong></p>
        <p>{{ $changeRequest->description }}</p>
        <p><strong>Notes / Comments:</strong></p>
        <p>{{ $changeRequest->notes ?: '-' }}</p>
        <hr>
        <p><strong>Reviewed By:</strong> {{ $changeRequest->reviewer->name ?? '-' }}</p>
        <p><strong>Reviewed At:</strong> {{ $changeRequest->reviewed_at ? $changeRequest->reviewed_at->format('d M Y h:i A') : '-' }}</p>
    </div>
</div>
@endsection
