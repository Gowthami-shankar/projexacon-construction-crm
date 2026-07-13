@extends('emails.layout')

@section('subject', 'ALERT: Issue Reported - ' . ($issue->project->project_name ?? 'Project'))

@section('content')
<h2 style="margin-top: 0; color: #111827; font-size: 20px; font-weight: 700;">Hello, {{ $roleName }}!</h2>
<p style="color: #4b5563; font-size: 15px; margin-bottom: 20px; line-height: 1.6;">
    An issue has been reported on site for <strong>{{ $issue->project->project_name ?? 'Project' }}</strong>. Immediate attention or oversight is required.
</p>

<!-- Issue Details Card -->
<table border="0" cellpadding="0" cellspacing="0" width="100%" style="background-color: #f9fafb; border: 1px solid #e5e7eb; border-radius: 6px; padding: 18px; margin-bottom: 25px;">
    <tr>
        <td style="padding-bottom: 10px; color: #6b7280; font-size: 12px; font-weight: 600; text-transform: uppercase; width: 180px;">
            Issue Title
        </td>
        <td style="padding-bottom: 10px; color: #111827; font-size: 14px; font-weight: 700;">
            {{ $issue->issue_title }}
        </td>
    </tr>
    <tr>
        <td style="padding-bottom: 10px; color: #6b7280; font-size: 12px; font-weight: 600; text-transform: uppercase;">
            Priority
        </td>
        <td style="padding-bottom: 10px; color: #111827; font-size: 14px;">
            @php
                $prio = $issue->priority ?? 'Medium';
                $prioBg = match($prio) {
                    'High' => '#f2dede',
                    'Low' => '#dff0d8',
                    default => '#fcf8e3'
                };
                $prioColor = match($prio) {
                    'High' => '#a94442',
                    'Low' => '#3c763d',
                    default => '#8a6d3b'
                };
            @endphp
            <span style="display: inline-block; padding: 3px 8px; border-radius: 4px; background-color: {{ $prioBg }}; color: {{ $prioColor }}; font-size: 11px; font-weight: bold; text-transform: uppercase; letter-spacing: 0.5px;">
                {{ $prio }}
            </span>
        </td>
    </tr>
    <tr>
        <td style="padding-bottom: 10px; color: #6b7280; font-size: 12px; font-weight: 600; text-transform: uppercase;">
            Status
        </td>
        <td style="padding-bottom: 10px; color: #111827; font-size: 14px;">
            <span style="display: inline-block; padding: 3px 8px; border-radius: 4px; background-color: #f2dede; color: #a94442; font-size: 11px; font-weight: bold; text-transform: uppercase; letter-spacing: 0.5px;">
                {{ $issue->status ?: 'Open' }}
            </span>
        </td>
    </tr>
    <tr>
        <td style="color: #6b7280; font-size: 12px; font-weight: 600; text-transform: uppercase;">
            Reported By
        </td>
        <td style="color: #111827; font-size: 14px; font-weight: bold;">
            {{ $issue->reported_by ?? $issue->engineerUser->name ?? 'N/A' }}
        </td>
    </tr>
</table>

<!-- Description Box -->
<div style="margin-top: 15px; margin-bottom: 25px; padding: 18px; background-color: #ffffff; border-left: 4px solid #d9534f; border-radius: 4px; border: 1px solid #e5e7eb; border-left-width: 4px; box-shadow: 0 1px 3px rgba(0,0,0,0.02);">
    <h4 style="margin: 0 0 8px 0; color: #1f2937; font-size: 12px; font-weight: bold; text-transform: uppercase; letter-spacing: 0.5px;">Issue Description</h4>
    <p style="margin: 0; color: #4b5563; font-size: 14px; line-height: 1.6; white-space: pre-line;">{{ $issue->issue_description }}</p>
</div>

<!-- Call to Action -->
<table border="0" cellpadding="0" cellspacing="0" width="100%" style="text-align: center; margin-top: 25px; margin-bottom: 15px;">
    <tr>
        <td align="center">
            <a href="{{ route('dashboard') }}" target="_blank" style="display: inline-block; background-color: #d9534f; color: #ffffff; font-weight: bold; font-size: 15px; padding: 12px 28px; text-decoration: none; border-radius: 6px; box-shadow: 0 4px 6px rgba(217, 83, 79, 0.2);">
                Review Site Issues
            </a>
        </td>
    </tr>
</table>
@endsection
