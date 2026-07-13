@extends('emails.layout')

@section('subject', 'Change Request Update - #' . $changeRequest->id)

@section('content')
<h2 style="margin-top: 0; color: #111827; font-size: 20px; font-weight: 700;">Hello!</h2>
<p style="color: #4b5563; font-size: 15px; margin-bottom: 20px; line-height: 1.6;">
    @if($status === 'Submitted')
        A new project modification request has been submitted by the client <strong>{{ $changeRequest->client->name ?? 'Client' }}</strong> for project <strong>{{ $changeRequest->project->project_name ?? 'Project' }}</strong>. Please review this request inside the CRM portal.
    @elseif($status === 'Approved')
        We are pleased to inform you that your modification request <strong>"{{ $changeRequest->title }}"</strong> for project <strong>{{ $changeRequest->project->project_name ?? 'Project' }}</strong> has been **APPROVED**!
    @elseif($status === 'Rejected')
        Please be informed that your modification request <strong>"{{ $changeRequest->title }}"</strong> for project <strong>{{ $changeRequest->project->project_name ?? 'Project' }}</strong> has been **REJECTED**. You can check the notes or contact the project manager for details.
    @else
        There is an update regarding your modification request <strong>"{{ $changeRequest->title }}"</strong>.
    @endif
</p>

<!-- Details Card -->
<table border="0" cellpadding="0" cellspacing="0" width="100%" style="background-color: #f9fafb; border: 1px solid #e5e7eb; border-radius: 6px; padding: 18px; margin-bottom: 25px;">
    <tr>
        <td style="padding-bottom: 10px; color: #6b7280; font-size: 12px; font-weight: 600; text-transform: uppercase; width: 180px;">
            Request Title
        </td>
        <td style="padding-bottom: 10px; color: #111827; font-size: 14px; font-weight: 700;">
            {{ $changeRequest->title }}
        </td>
    </tr>
    <tr>
        <td style="padding-bottom: 10px; color: #6b7280; font-size: 12px; font-weight: 600; text-transform: uppercase;">
            Priority
        </td>
        <td style="padding-bottom: 10px; color: #111827; font-size: 14px;">
            @php
                $prio = $changeRequest->priority ?? 'Medium';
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
            Review Status
        </td>
        <td style="padding-bottom: 10px; color: #111827; font-size: 14px;">
            @php
                $currStatus = $status;
                $statusBg = match($currStatus) {
                    'Approved' => '#dff0d8',
                    'Rejected' => '#f2dede',
                    default => '#d9edf7'
                };
                $statusColor = match($currStatus) {
                    'Approved' => '#3c763d',
                    'Rejected' => '#a94442',
                    default => '#31708f'
                };
            @endphp
            <span style="display: inline-block; padding: 3px 8px; border-radius: 4px; background-color: {{ $statusBg }}; color: {{ $statusColor }}; font-size: 11px; font-weight: bold; text-transform: uppercase; letter-spacing: 0.5px;">
                {{ $status }}
            </span>
        </td>
    </tr>
    @if($changeRequest->reviewed_at)
    <tr>
        <td style="color: #6b7280; font-size: 12px; font-weight: 600; text-transform: uppercase;">
            Reviewed Date
        </td>
        <td style="color: #111827; font-size: 14px; font-weight: bold;">
            {{ $changeRequest->reviewed_at->format('d M Y') }}
        </td>
    </tr>
    @endif
</table>

<!-- Description Box -->
<div style="margin-top: 15px; margin-bottom: 25px; padding: 18px; background-color: #ffffff; border-left: 4px solid #3b82f6; border-radius: 4px; border: 1px solid #e5e7eb; border-left-width: 4px; box-shadow: 0 1px 3px rgba(0,0,0,0.02);">
    <h4 style="margin: 0 0 8px 0; color: #1f2937; font-size: 12px; font-weight: bold; text-transform: uppercase; letter-spacing: 0.5px;">Request Details</h4>
    <p style="margin: 0; color: #4b5563; font-size: 14px; line-height: 1.6; white-space: pre-line;">{{ $changeRequest->description }}</p>
</div>

@if($changeRequest->notes)
<!-- Reviewer Notes -->
<div style="margin-top: 15px; margin-bottom: 25px; padding: 18px; background-color: #fcf8e3; border-left: 4px solid #f0ad4e; border-radius: 4px; border: 1px solid #faebcc; border-left-width: 4px; box-shadow: 0 1px 3px rgba(0,0,0,0.02);">
    <h4 style="margin: 0 0 8px 0; color: #8a6d3b; font-size: 12px; font-weight: bold; text-transform: uppercase; letter-spacing: 0.5px;">Reviewer Notes / Feedback</h4>
    <p style="margin: 0; color: #8a6d3b; font-size: 14px; line-height: 1.6; white-space: pre-line;">{{ $changeRequest->notes }}</p>
</div>
@endif

<!-- Call to Action -->
<table border="0" cellpadding="0" cellspacing="0" width="100%" style="text-align: center; margin-top: 25px; margin-bottom: 15px;">
    <tr>
        <td align="center">
            @php
                $url = ($status === 'Submitted') ? route('change_requests.index') : route('client.portal');
            @endphp
            <a href="{{ $url }}" target="_blank" style="display: inline-block; background-color: #3b82f6; color: #ffffff; font-weight: bold; font-size: 15px; padding: 12px 28px; text-decoration: none; border-radius: 6px; box-shadow: 0 4px 6px rgba(59, 130, 246, 0.2);">
                View Change Request
            </a>
        </td>
    </tr>
</table>
@endsection
