@extends('emails.layout')

@section('subject', 'Welcome to ProjexaCon - Account Created')

@section('content')
<h2 style="margin-top: 0; color: #111827; font-size: 20px; font-weight: 700;">Hello, {{ $user->name }}!</h2>
<p style="color: #4b5563; font-size: 15px; margin-bottom: 20px; line-height: 1.6;">
    An account has been created for you on the <strong>ProjexaCon Construction CRM</strong> portal. You can now access your dashboard to view project updates, manage invoices, schedule meetings, and more.
</p>

<!-- Account Information Card -->
<table border="0" cellpadding="0" cellspacing="0" width="100%" style="background-color: #f9fafb; border: 1px solid #e5e7eb; border-radius: 6px; padding: 18px; margin-bottom: 25px;">
    <tr>
        <td style="padding-bottom: 10px; color: #6b7280; font-size: 12px; font-weight: 600; text-transform: uppercase; width: 150px;">
            Role
        </td>
        <td style="padding-bottom: 10px; color: #111827; font-size: 14px; font-weight: 700;">
            <span style="display: inline-block; padding: 3px 8px; border-radius: 4px; background-color: #d9edf7; color: #31708f; font-size: 11px; font-weight: bold; text-transform: uppercase; letter-spacing: 0.5px;">
                {{ $user->role }}
            </span>
        </td>
    </tr>
    <tr>
        <td style="padding-bottom: 10px; color: #6b7280; font-size: 12px; font-weight: 600; text-transform: uppercase;">
            Username / Email
        </td>
        <td style="padding-bottom: 10px; color: #111827; font-size: 14px; font-weight: bold;">
            {{ $user->email }}
        </td>
    </tr>
    <tr>
        <td style="color: #6b7280; font-size: 12px; font-weight: 600; text-transform: uppercase;">
            Password
        </td>
        <td style="color: #111827; font-size: 14px; font-family: monospace; font-weight: bold; background: #eef2f6; padding: 3px 8px; border-radius: 4px; display: inline-block;">
            {{ $password }}
        </td>
    </tr>
</table>

<p style="color: #4b5563; font-size: 14px; line-height: 1.5; margin-bottom: 25px;">
    For security, we highly recommend that you change your password immediately upon logging in under the Account Settings tab.
</p>

<!-- Call to Action -->
<table border="0" cellpadding="0" cellspacing="0" width="100%" style="text-align: center; margin-top: 30px; margin-bottom: 15px;">
    <tr>
        <td align="center">
            <a href="{{ route('login') }}" target="_blank" style="display: inline-block; background-color: #3b82f6; color: #ffffff; font-weight: bold; font-size: 15px; padding: 12px 28px; text-decoration: none; border-radius: 6px; box-shadow: 0 4px 6px rgba(59, 130, 246, 0.2);">
                Login to CRM Portal
            </a>
        </td>
    </tr>
</table>
@endsection
