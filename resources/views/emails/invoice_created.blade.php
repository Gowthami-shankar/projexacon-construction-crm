@extends('emails.layout')

@section('subject', 'New Invoice Issued: #' . ($invoice->invoice_number ?? $invoice->id))

@section('content')
<h2 style="margin-top: 0; color: #111827; font-size: 20px; font-weight: 700;">Hello, {{ $invoice->client->name ?? 'Client' }}!</h2>
<p style="color: #4b5563; font-size: 15px; margin-bottom: 20px; line-height: 1.6;">
    A new invoice has been generated for your project <strong>{{ $invoice->project->project_name ?? 'Project' }}</strong>. Please find the details of this bill below.
</p>

<!-- Invoice Details Card -->
<table border="0" cellpadding="0" cellspacing="0" width="100%" style="background-color: #f9fafb; border: 1px solid #e5e7eb; border-radius: 6px; padding: 18px; margin-bottom: 25px;">
    <tr>
        <td style="padding-bottom: 10px; color: #6b7280; font-size: 12px; font-weight: 600; text-transform: uppercase; width: 180px;">
            Invoice Number
        </td>
        <td style="padding-bottom: 10px; color: #111827; font-size: 14px; font-weight: 700;">
            #{{ $invoice->invoice_number ?: $invoice->id }}
        </td>
    </tr>
    <tr>
        <td style="padding-bottom: 10px; color: #6b7280; font-size: 12px; font-weight: 600; text-transform: uppercase;">
            Invoice Amount
        </td>
        <td style="padding-bottom: 10px; color: #111827; font-size: 16px; font-weight: bold; color: #1f3c88;">
            ${{ number_format($invoice->getDisplayFinalTotalAttribute(), 2) }}
        </td>
    </tr>
    <tr>
        <td style="padding-bottom: 10px; color: #6b7280; font-size: 12px; font-weight: 600; text-transform: uppercase;">
            Due Date
        </td>
        <td style="padding-bottom: 10px; color: #111827; font-size: 14px; font-weight: bold;">
            {{ $invoice->due_date ? $invoice->due_date->format('d M Y') : 'Immediate' }}
        </td>
    </tr>
    <tr>
        <td style="color: #6b7280; font-size: 12px; font-weight: 600; text-transform: uppercase;">
            Payment Status
        </td>
        <td style="color: #111827; font-size: 14px;">
            @php
                $isPaid = $invoice->payment_status === 'Paid';
                $bg = $isPaid ? '#dff0d8' : '#f2dede';
                $color = $isPaid ? '#3c763d' : '#a94442';
            @endphp
            <span style="display: inline-block; padding: 3px 8px; border-radius: 4px; background-color: {{ $bg }}; color: {{ $color }}; font-size: 11px; font-weight: bold; text-transform: uppercase; letter-spacing: 0.5px;">
                {{ $invoice->payment_status }}
            </span>
        </td>
    </tr>
</table>

<!-- Call to Action -->
<table border="0" cellpadding="0" cellspacing="0" width="100%" style="text-align: center; margin-top: 25px; margin-bottom: 15px;">
    <tr>
        <td align="center">
            <a href="{{ route('client.billing.index') }}" target="_blank" style="display: inline-block; background-color: #3b82f6; color: #ffffff; font-weight: bold; font-size: 15px; padding: 12px 28px; text-decoration: none; border-radius: 6px; box-shadow: 0 4px 6px rgba(59, 130, 246, 0.2);">
                View & Pay Invoice
            </a>
        </td>
    </tr>
</table>
@endsection
