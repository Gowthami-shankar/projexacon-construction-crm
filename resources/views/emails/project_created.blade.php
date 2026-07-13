@extends('emails.layout')

@section('subject', 'Project Created: ' . $project->project_name)

@section('content')
<h2 style="margin-top: 0; color: #111827; font-size: 20px; font-weight: 700;">Hello!</h2>
<p style="color: #4b5563; font-size: 15px; margin-bottom: 20px; line-height: 1.6;">
    @if($roleName === 'Client')
        We are thrilled to inform you that your new construction project, <strong>{{ $project->project_name }}</strong>, has been successfully registered in the ProjexaCon system. Our team is ready to begin coordination and work!
    @else
        You are notified about a newly created project: <strong>{{ $project->project_name }}</strong>. Please find the initial project details below.
    @endif
</p>

<!-- Project Information Card -->
<table border="0" cellpadding="0" cellspacing="0" width="100%" style="background-color: #f9fafb; border: 1px solid #e5e7eb; border-radius: 6px; padding: 18px; margin-bottom: 25px;">
    <tr>
        <td style="padding-bottom: 10px; color: #6b7280; font-size: 12px; font-weight: 600; text-transform: uppercase; width: 180px;">
            Project Name
        </td>
        <td style="padding-bottom: 10px; color: #111827; font-size: 14px; font-weight: 700;">
            {{ $project->project_name }}
        </td>
    </tr>
    <tr>
        <td style="padding-bottom: 10px; color: #6b7280; font-size: 12px; font-weight: 600; text-transform: uppercase;">
            Status
        </td>
        <td style="padding-bottom: 10px; color: #111827; font-size: 14px;">
            <span style="display: inline-block; padding: 3px 8px; border-radius: 4px; background-color: #fcf8e3; color: #8a6d3b; font-size: 11px; font-weight: bold; text-transform: uppercase; letter-spacing: 0.5px;">
                {{ $project->status ?: 'Planning' }}
            </span>
        </td>
    </tr>
    <tr>
        <td style="padding-bottom: 10px; color: #6b7280; font-size: 12px; font-weight: 600; text-transform: uppercase;">
            Start Date
        </td>
        <td style="padding-bottom: 10px; color: #111827; font-size: 14px; font-weight: bold;">
            {{ $project->start_date ? $project->start_date->format('d M Y') : 'TBD' }}
        </td>
    </tr>
    <tr>
        <td style="color: #6b7280; font-size: 12px; font-weight: 600; text-transform: uppercase;">
            Expected Completion
        </td>
        <td style="color: #111827; font-size: 14px; font-weight: bold;">
            {{ $project->end_date ? $project->end_date->format('d M Y') : 'TBD' }}
        </td>
    </tr>
</table>

@if($project->description)
<div style="margin-top: 15px; margin-bottom: 25px; padding: 15px; background-color: #ffffff; border-left: 4px solid #3b82f6; border-radius: 4px; border: 1px solid #e5e7eb; border-left-width: 4px;">
    <h4 style="margin: 0 0 6px 0; color: #1f2937; font-size: 12px; font-weight: bold; text-transform: uppercase; letter-spacing: 0.5px;">Project Scope / Description</h4>
    <p style="margin: 0; color: #4b5563; font-size: 14px; line-height: 1.5;">{{ $project->description }}</p>
</div>
@endif

<!-- Call to Action -->
<table border="0" cellpadding="0" cellspacing="0" width="100%" style="text-align: center; margin-top: 25px; margin-bottom: 15px;">
    <tr>
        <td align="center">
            @php
                $url = $roleName === 'Client' ? route('client.portal') : route('dashboard');
            @endphp
            <a href="{{ $url }}" target="_blank" style="display: inline-block; background-color: #3b82f6; color: #ffffff; font-weight: bold; font-size: 15px; padding: 12px 28px; text-decoration: none; border-radius: 6px; box-shadow: 0 4px 6px rgba(59, 130, 246, 0.2);">
                View Project Dashboard
            </a>
        </td>
    </tr>
</table>
@endsection
