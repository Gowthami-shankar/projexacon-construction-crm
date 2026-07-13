@extends('emails.layout')

@section('subject', 'Meeting Scheduled: ' . ($meeting->topic ?? 'Project Discussion'))

@section('content')
<h2 style="margin-top: 0; color: #111827; font-size: 20px; font-weight: 700;">Hello!</h2>
<p style="color: #4b5563; font-size: 15px; margin-bottom: 20px; line-height: 1.6;">
    A meeting has been scheduled/requested regarding the project <strong>{{ $meeting->project->project_name ?? 'your project' }}</strong>. Please check the details and save this date in your calendar.
</p>

<!-- Meeting Details Card -->
<table border="0" cellpadding="0" cellspacing="0" width="100%" style="background-color: #f9fafb; border: 1px solid #e5e7eb; border-radius: 6px; padding: 18px; margin-bottom: 25px;">
    <tr>
        <td style="padding-bottom: 10px; color: #6b7280; font-size: 12px; font-weight: 600; text-transform: uppercase; width: 180px;">
            Project Name
        </td>
        <td style="padding-bottom: 10px; color: #111827; font-size: 14px; font-weight: 700;">
            {{ $meeting->project->project_name ?? 'N/A' }}
        </td>
    </tr>
    <tr>
        <td style="padding-bottom: 10px; color: #6b7280; font-size: 12px; font-weight: 600; text-transform: uppercase;">
            Date
        </td>
        <td style="padding-bottom: 10px; color: #111827; font-size: 14px; font-weight: bold;">
            {{ $meeting->meeting_date ? $meeting->meeting_date->format('d M Y') : 'TBD' }}
        </td>
    </tr>
    <tr>
        <td style="padding-bottom: 10px; color: #6b7280; font-size: 12px; font-weight: 600; text-transform: uppercase;">
            Time
        </td>
        <td style="padding-bottom: 10px; color: #111827; font-size: 14px; font-weight: bold;">
            {{ $meeting->meeting_date ? $meeting->meeting_date->format('h:i A') : 'TBD' }}
        </td>
    </tr>
    <tr>
        <td style="padding-bottom: 10px; color: #6b7280; font-size: 12px; font-weight: 600; text-transform: uppercase;">
            Location
        </td>
        <td style="padding-bottom: 10px; color: #111827; font-size: 14px; font-weight: bold;">
            Project Site Office / Online Video Link
        </td>
    </tr>
    <tr>
        <td style="padding-bottom: 10px; color: #6b7280; font-size: 12px; font-weight: 600; text-transform: uppercase;">
            Status
        </td>
        <td style="padding-bottom: 10px; color: #111827; font-size: 14px;">
            @php
                $isReq = $meeting->status === 'Requested';
                $bg = $isReq ? '#fcf8e3' : '#dff0d8';
                $color = $isReq ? '#8a6d3b' : '#3c763d';
            @endphp
            <span style="display: inline-block; padding: 3px 8px; border-radius: 4px; background-color: {{ $bg }}; color: {{ $color }}; font-size: 11px; font-weight: bold; text-transform: uppercase; letter-spacing: 0.5px;">
                {{ $meeting->status ?: 'Scheduled' }}
            </span>
        </td>
    </tr>
    <tr>
        <td style="color: #6b7280; font-size: 12px; font-weight: 600; text-transform: uppercase;">
            Topic / Agenda
        </td>
        <td style="color: #111827; font-size: 14px; font-weight: bold;">
            {{ $meeting->topic }}
        </td>
    </tr>
</table>

@if($meeting->minutes)
<!-- Notes/Agenda Details -->
<div style="margin-top: 15px; margin-bottom: 25px; padding: 18px; background-color: #ffffff; border-left: 4px solid #3b82f6; border-radius: 4px; border: 1px solid #e5e7eb; border-left-width: 4px; box-shadow: 0 1px 3px rgba(0,0,0,0.02);">
    <h4 style="margin: 0 0 8px 0; color: #1f2937; font-size: 12px; font-weight: bold; text-transform: uppercase; letter-spacing: 0.5px;">Meeting Notes / Agenda</h4>
    <p style="margin: 0; color: #4b5563; font-size: 14px; line-height: 1.6; white-space: pre-line;">{{ $meeting->minutes }}</p>
</div>
@endif

<!-- Call to Action -->
<table border="0" cellpadding="0" cellspacing="0" width="100%" style="text-align: center; margin-top: 25px; margin-bottom: 15px;">
    <tr>
        <td align="center">
            @php
                $url = $roleName === 'Client' ? route('client.meetings.index') : url('/meetings');
            @endphp
            <a href="{{ $url }}" target="_blank" style="display: inline-block; background-color: #3b82f6; color: #ffffff; font-weight: bold; font-size: 15px; padding: 12px 28px; text-decoration: none; border-radius: 6px; box-shadow: 0 4px 6px rgba(59, 130, 246, 0.2);">
                View Meetings Schedule
            </a>
        </td>
    </tr>
</table>
@endsection
