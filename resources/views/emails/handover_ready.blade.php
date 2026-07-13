@extends('emails.layout')

@section('subject', 'Project Handover Ready: ' . ($handover->project->project_name ?? 'Project'))

@section('content')
<h2 style="margin-top: 0; color: #111827; font-size: 20px; font-weight: 700;">Congratulations, {{ $handover->client->name ?? 'Client' }}!</h2>
<p style="color: #4b5563; font-size: 15px; margin-bottom: 20px; line-height: 1.6;">
    We are absolutely thrilled to inform you that your project, <strong>{{ $handover->project->project_name ?? 'Project' }}</strong>, is now ready for formal **Handover**! All structural, quality, and administrative checklists have been verified.
</p>

<!-- Handover Details Card -->
<table border="0" cellpadding="0" cellspacing="0" width="100%" style="background-color: #f9fafb; border: 1px solid #e5e7eb; border-radius: 6px; padding: 18px; margin-bottom: 25px;">
    <tr>
        <td style="padding-bottom: 10px; color: #6b7280; font-size: 12px; font-weight: 600; text-transform: uppercase; width: 180px;">
            Project Name
        </td>
        <td style="padding-bottom: 10px; color: #111827; font-size: 14px; font-weight: 700;">
            {{ $handover->project->project_name ?? 'N/A' }}
        </td>
    </tr>
    <tr>
        <td style="padding-bottom: 10px; color: #6b7280; font-size: 12px; font-weight: 600; text-transform: uppercase;">
            Handover Date
        </td>
        <td style="padding-bottom: 10px; color: #111827; font-size: 14px; font-weight: bold;">
            {{ $handover->handover_date ? $handover->handover_date->format('d M Y') : 'TBD' }}
        </td>
    </tr>
    <tr>
        <td style="padding-bottom: 10px; color: #6b7280; font-size: 12px; font-weight: 600; text-transform: uppercase;">
            Certificates Issued
        </td>
        <td style="padding-bottom: 10px; color: #111827; font-size: 14px;">
            @if($handover->certificate_issued || $handover->certificate)
                <span style="display: inline-block; padding: 3px 8px; border-radius: 4px; background-color: #dff0d8; color: #3c763d; font-size: 11px; font-weight: bold; text-transform: uppercase; letter-spacing: 0.5px;">
                    Yes - Ready
                </span>
            @else
                <span style="display: inline-block; padding: 3px 8px; border-radius: 4px; background-color: #fcf8e3; color: #8a6d3b; font-size: 11px; font-weight: bold; text-transform: uppercase; letter-spacing: 0.5px;">
                    In Progress / Pending
                </span>
            @endif
        </td>
    </tr>
    <tr>
        <td style="padding-bottom: 10px; color: #6b7280; font-size: 12px; font-weight: 600; text-transform: uppercase;">
            Warranty Details
        </td>
        <td style="padding-bottom: 10px; color: #111827; font-size: 14px; font-weight: bold;">
            {{ $handover->warranty_period ?: 'Standard structural warranty applies' }}
        </td>
    </tr>
    <tr>
        <td style="color: #6b7280; font-size: 12px; font-weight: 600; text-transform: uppercase;">
            Checklist Status
        </td>
        <td style="color: #111827; font-size: 14px;">
            <span style="display: inline-block; padding: 3px 8px; border-radius: 4px; background-color: #dff0d8; color: #3c763d; font-size: 11px; font-weight: bold; text-transform: uppercase; letter-spacing: 0.5px;">
                {{ $handover->checklist_status ?: 'Complete' }}
            </span>
        </td>
    </tr>
</table>

@if($handover->completion_summary)
<!-- Completion Information Box -->
<div style="margin-top: 15px; margin-bottom: 25px; padding: 18px; background-color: #ffffff; border-left: 4px solid #3b82f6; border-radius: 4px; border: 1px solid #e5e7eb; border-left-width: 4px; box-shadow: 0 1px 3px rgba(0,0,0,0.02);">
    <h4 style="margin: 0 0 8px 0; color: #1f2937; font-size: 12px; font-weight: bold; text-transform: uppercase; letter-spacing: 0.5px;">Completion Information & Summary</h4>
    <p style="margin: 0; color: #4b5563; font-size: 14.5px; line-height: 1.6; white-space: pre-line;">{{ $handover->completion_summary }}</p>
</div>
@endif

<!-- Call to Action -->
<table border="0" cellpadding="0" cellspacing="0" width="100%" style="text-align: center; margin-top: 25px; margin-bottom: 15px;">
    <tr>
        <td align="center">
            <a href="{{ route('client.handover.index') }}" target="_blank" style="display: inline-block; background-color: #3b82f6; color: #ffffff; font-weight: bold; font-size: 15px; padding: 12px 28px; text-decoration: none; border-radius: 6px; box-shadow: 0 4px 6px rgba(59, 130, 246, 0.2);">
                Review & Sign Handover Documents
            </a>
        </td>
    </tr>
</table>
@endsection
