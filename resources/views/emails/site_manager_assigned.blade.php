@extends('layout.mail')

@section('subject', 'Assigned as Site Manager: ' . $project->project_name)

@section('content')
<h2 style="margin-top: 0; color: #111827; font-size: 20px; font-weight: 700;">Hello {{ $project->assignedSiteManager->name ?? 'Site Manager' }},</h2>

<p>
    You have been assigned as the Site Manager for <strong>{{ $project->project_name }}</strong>.
</p>

<h3 style="color: #374151; font-size: 16px; font-weight: 600; margin-top: 20px;">Project Details</h3>
<ul style="color: #6B7280; line-height: 1.6;">
    <li><strong>Project Name:</strong> {{ $project->project_name }}</li>
    <li><strong>Client:</strong> {{ $project->client->name ?? 'N/A' }}</li>
    <li><strong>Project Manager:</strong> {{ $project->assignedManager->name ?? 'Unassigned' }}</li>
    <li><strong>Status:</strong> {{ $project->status }}</li>
    <li><strong>Phase:</strong> {{ $project->phase }}</li>
    <li><strong>Budget:</strong> ${{ number_format($project->budget, 2) }}</li>
</ul>

<p style="margin-top: 20px; color: #6B7280;">
    You can now manage work progress, upload site photos, report issues, and view assigned employees for this project.
</p>

<p style="color: #6B7280;">
    <strong>Next Steps:</strong>
    <br />Log in to your dashboard to view project details and begin managing the project.
</p>
@endsection
