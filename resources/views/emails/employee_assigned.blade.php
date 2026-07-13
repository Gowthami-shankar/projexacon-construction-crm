@extends('emails.layout')

@section('subject', 'New Project Assignment - ProjexaCon')

@section('content')
<h2 style="margin-top: 0; color: #111827; font-size: 20px; font-weight: 700;">Hello, {{ $assignment->employee->name }}!</h2>
<p style="color: #4b5563; font-size: 15px; margin-bottom: 20px; line-height: 1.6;">
    You have been assigned to a new project in the <strong>ProjexaCon Construction CRM</strong> portal. You can now access your dashboard to view project details, milestones, recent updates, and collaborate.
</p>

<!-- Assignment Information Card -->
<table border="0" cellpadding="0" cellspacing="0" width="100%" style="background-color: #f9fafb; border: 1px solid #e5e7eb; border-radius: 6px; padding: 18px; margin-bottom: 25px;">
    <tr>
        <td style="padding-bottom: 10px; color: #6b7280; font-size: 12px; font-weight: 600; text-transform: uppercase; width: 150px;">
            Project Name
        </td>
        <td style="padding-bottom: 10px; color: #111827; font-size: 14px; font-weight: 700;">
            {{ $assignment->project->project_name ?? 'N/A' }}
        </td>
    </tr>
    <tr>
        <td style="padding-bottom: 10px; color: #6b7280; font-size: 12px; font-weight: 600; text-transform: uppercase;">
            Assignment Role
        </td>
        <td style="padding-bottom: 10px; color: #111827; font-size: 14px; font-weight: 700;">
            <span style="display: inline-block; padding: 3px 8px; border-radius: 4px; background-color: #e0f2fe; color: #0369a1; font-size: 11px; font-weight: bold; text-transform: uppercase; letter-spacing: 0.5px;">
                {{ $assignment->assignment_role }}
            </span>
        </td>
    </tr>
    <tr>
        <td style="padding-bottom: 10px; color: #6b7280; font-size: 12px; font-weight: 600; text-transform: uppercase;">
            Assigned Date
        </td>
        <td style="padding-bottom: 10px; color: #111827; font-size: 14px; font-weight: bold;">
            {{ optional($assignment->assigned_date)->format('d-M-Y') ?: 'N/A' }}
        </td>
    </tr>
    <tr>
        <td style="padding-bottom: 10px; color: #6b7280; font-size: 12px; font-weight: 600; text-transform: uppercase;">
            Assigned By
        </td>
        <td style="padding-bottom: 10px; color: #111827; font-size: 14px; font-weight: bold;">
            {{ $assignment->assignedBy->name ?? 'N/A' }}
        </td>
    </tr>
    @if($assignment->assignment_notes)
    <tr>
        <td valign="top" style="color: #6b7280; font-size: 12px; font-weight: 600; text-transform: uppercase; padding-top: 2px;">
            Responsibilities / Notes
        </td>
        <td style="color: #4b5563; font-size: 13.5px; line-height: 1.5; font-style: italic;">
            {!! nl2br(e($assignment->assignment_notes)) !!}
        </td>
    </tr>
    @endif
</table>

<!-- Call to Action -->
<table border="0" cellpadding="0" cellspacing="0" width="100%" style="text-align: center; margin-top: 30px; margin-bottom: 15px;">
    <tr>
        <td align="center">
            <a href="{{ route('dashboard') }}" target="_blank" style="display: inline-block; background-color: #3b82f6; color: #ffffff; font-weight: bold; font-size: 15px; padding: 12px 28px; text-decoration: none; border-radius: 6px; box-shadow: 0 4px 6px rgba(59, 130, 246, 0.2);">
                View Assigned Project Details
            </a>
        </td>
    </tr>
</table>
@endsection
