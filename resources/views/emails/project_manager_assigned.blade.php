@extends('emails.layout')

@section('subject', 'Assigned as Project Manager: ' . $project->project_name)

@section('content')
<h2 style="margin-top: 0; color: #111827; font-size: 20px; font-weight: 700;">Hello {{ $project->assignedManager->name ?? 'Project Manager' }},</h2>

<p style="color: #4b7280; font-size: 15px; margin-bottom: 20px; line-height: 1.6;">
    You have been assigned as the Project Manager for <strong>{{ $project->project_name }}</strong>.
</p>

<table border="0" cellpadding="0" cellspacing="0" width="100%" style="background-color: #f9fafb; border: 1px solid #e5e7eb; border-radius: 6px; padding: 18px; margin-bottom: 25px;">
    <tr>
        <td style="padding-bottom: 10px; color: #6b7280; font-size: 12px; font-weight: 600; text-transform: uppercase; width: 180px;">Project Name</td>
        <td style="padding-bottom: 10px; color: #111827; font-size: 14px; font-weight: 700;">{{ $project->project_name }}</td>
    </tr>
    <tr>
        <td style="padding-bottom: 10px; color: #6b7280; font-size: 12px; font-weight: 600; text-transform: uppercase;">Client</td>
        <td style="padding-bottom: 10px; color: #111827; font-size: 14px;">{{ $project->client->name ?? 'N/A' }}</td>
    </tr>
    <tr>
        <td style="padding-bottom: 10px; color: #6b7280; font-size: 12px; font-weight: 600; text-transform: uppercase;">Status</td>
        <td style="padding-bottom: 10px; color: #111827; font-size: 14px;">{{ $project->status ?: 'Planning' }}</td>
    </tr>
    <tr>
        <td style="color: #6b7280; font-size: 12px; font-weight: 600; text-transform: uppercase;">Start Date</td>
        <td style="color: #111827; font-size: 14px; font-weight: bold;">{{ $project->start_date ? $project->start_date->format('d M Y') : 'TBD' }}</td>
    </tr>
</table>

<p style="color: #4b7280; font-size: 15px; margin-bottom: 20px; line-height: 1.6;">
    Please review the project details and begin coordination with the client and team.
</p>

<table border="0" cellpadding="0" cellspacing="0" width="100%" style="text-align: center; margin-top: 25px; margin-bottom: 15px;">
    <tr>
        <td align="center">
            <a href="{{ route('dashboard') }}" target="_blank" style="display: inline-block; background-color: #3b82f6; color: #ffffff; font-weight: bold; font-size: 15px; padding: 12px 28px; text-decoration: none; border-radius: 6px; box-shadow: 0 4px 6px rgba(59, 130, 246, 0.2);">
                View Dashboard
            </a>
        </td>
    </tr>
</table>
@endsection
