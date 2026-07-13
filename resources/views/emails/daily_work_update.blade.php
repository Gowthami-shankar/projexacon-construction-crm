@extends('emails.layout')

@section('subject', 'Daily Work Update: ' . ($siteUpdate->project->project_name ?? 'Project'))

@section('content')
<h2 style="margin-top: 0; color: #111827; font-size: 20px; font-weight: 700;">Hello!</h2>
<p style="color: #4b5563; font-size: 15px; margin-bottom: 20px; line-height: 1.6;">
    A new daily work update has been submitted by the Site Manager for <strong>{{ $siteUpdate->project->project_name ?? 'your project' }}</strong>. Please find the work details and project progress metrics below.
</p>

<!-- Update Information Card -->
<table border="0" cellpadding="0" cellspacing="0" width="100%" style="background-color: #f9fafb; border: 1px solid #e5e7eb; border-radius: 6px; padding: 18px; margin-bottom: 25px;">
    <tr>
        <td style="padding-bottom: 10px; color: #6b7280; font-size: 12px; font-weight: 600; text-transform: uppercase; width: 180px;">
            Project Name
        </td>
        <td style="padding-bottom: 10px; color: #111827; font-size: 14px; font-weight: 700;">
            {{ $siteUpdate->project->project_name ?? 'N/A' }}
        </td>
    </tr>
    <tr>
        <td style="padding-bottom: 10px; color: #6b7280; font-size: 12px; font-weight: 600; text-transform: uppercase;">
            Update Date
        </td>
        <td style="padding-bottom: 10px; color: #111827; font-size: 14px; font-weight: bold;">
            {{ \Carbon\Carbon::parse($siteUpdate->update_date)->format('d M Y') }}
        </td>
    </tr>
    <tr>
        <td style="padding-bottom: 10px; color: #6b7280; font-size: 12px; font-weight: 600; text-transform: uppercase;">
            Site Manager / Engineer
        </td>
        <td style="padding-bottom: 10px; color: #111827; font-size: 14px; font-weight: bold;">
            {{ $siteUpdate->engineer ?? $siteUpdate->engineerUser->name ?? 'N/A' }}
        </td>
    </tr>
    <tr>
        <td style="padding-bottom: 10px; color: #6b7280; font-size: 12px; font-weight: 600; text-transform: uppercase;">
            Status
        </td>
        <td style="padding-bottom: 10px; color: #111827; font-size: 14px;">
            @php
                $isComp = $siteUpdate->status === 'Completed';
                $bg = $isComp ? '#dff0d8' : '#d9edf7';
                $color = $isComp ? '#3c763d' : '#31708f';
            @endphp
            <span style="display: inline-block; padding: 3px 8px; border-radius: 4px; background-color: {{ $bg }}; color: {{ $color }}; font-size: 11px; font-weight: bold; text-transform: uppercase; letter-spacing: 0.5px;">
                {{ $siteUpdate->status }}
            </span>
        </td>
    </tr>
    <tr>
        <td style="color: #6b7280; font-size: 12px; font-weight: 600; text-transform: uppercase; vertical-align: middle;">
            Overall Progress
        </td>
        <td style="color: #111827; font-size: 14px; font-weight: 700; vertical-align: middle;">
            <div style="display: inline-block; margin-right: 10px; vertical-align: middle;">
                {{ $siteUpdate->project->progress ?? 0 }}%
            </div>
            <div style="display: inline-block; background-color: #e5e7eb; border-radius: 9999px; height: 10px; width: 120px; overflow: hidden; vertical-align: middle; border: 1px solid #d1d5db;">
                <div style="background-color: #3b82f6; height: 100%; width: {{ $siteUpdate->project->progress ?? 0 }}%;"></div>
            </div>
        </td>
    </tr>
</table>

<!-- Work Completed Box -->
<div style="margin-top: 15px; margin-bottom: 25px; padding: 18px; background-color: #ffffff; border-left: 4px solid #3b82f6; border-radius: 4px; border: 1px solid #e5e7eb; border-left-width: 4px; box-shadow: 0 1px 3px rgba(0,0,0,0.02);">
    <h4 style="margin: 0 0 8px 0; color: #1f2937; font-size: 12px; font-weight: bold; text-transform: uppercase; letter-spacing: 0.5px;">Work Completed Details</h4>
    <p style="margin: 0; color: #4b5563; font-size: 14.5px; line-height: 1.6; white-space: pre-line;">{{ $siteUpdate->work_done }}</p>
</div>

<!-- Call to Action -->
<table border="0" cellpadding="0" cellspacing="0" width="100%" style="text-align: center; margin-top: 25px; margin-bottom: 15px;">
    <tr>
        <td align="center">
            @php
                $url = $roleName === 'Client' ? route('client.portal') : route('dashboard');
            @endphp
            <a href="{{ $url }}" target="_blank" style="display: inline-block; background-color: #3b82f6; color: #ffffff; font-weight: bold; font-size: 15px; padding: 12px 28px; text-decoration: none; border-radius: 6px; box-shadow: 0 4px 6px rgba(59, 130, 246, 0.2);">
                Open CRM Dashboard
            </a>
        </td>
    </tr>
</table>
@endsection
