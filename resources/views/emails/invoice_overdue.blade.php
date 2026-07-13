@extends('emails.layout')

@section('subject', 'URGENT: Overdue Payment - Invoice #' . ($invoice->invoice_number ?? $invoice->id))

@section('content')
<h2 style="margin-top: 0; color: #d9534f; font-size: 20px; font-weight: 700;">Payment Overdue Notice</h2>
<p style="color: #4b5563; font-size: 15px; margin-bottom: 20px; line-height: 1.6;">
    @if($roleName === 'Client')
        This is an urgent reminder that payment for Invoice <strong>#{{ $invoice->invoice_number ?: $invoice->id }}</strong> has passed its due date and is now overdue. Please settle this amount immediately.
    @else
        This is an internal alert that the payment for Invoice <strong>#{{ $invoice->invoice_number ?: $invoice->id }}</strong> for client <strong>{{ $invoice->client->name }}</strong> is overdue.
    @endif
</p>

<!-- Invoice Details Card -->
<table border="0" cellpadding="0" cellspacing="0" width="100%" style="background-color: #fcf8e3; border: 1px solid #f0ad4e; border-radius: 6px; padding: 18px; margin-bottom: 25px;">
    <tr>
        <td style="padding-bottom: 10px; color: #8a6d3b; font-size: 12px; font-weight: 600; text-transform: uppercase; width: 180px;">
            Invoice Number
        </td>
        <td style="padding-bottom: 10px; color: #111827; font-size: 14px; font-weight: 700;">
            #{{ $invoice->invoice_number ?: $invoice->id }}
        </td>
    </tr>
    <tr>
        <td style="padding-bottom: 10px; color: #8a6d3b; font-size: 12px; font-weight: 600; text-transform: uppercase;">
            Overdue Amount
        </td>
        <td style="padding-bottom: 10px; color: #d9534f; font-size: 18px; font-weight: bold;">
            ${{ number_format($invoice->getDisplayFinalTotalAttribute(), 2) }}
        </td>
    </tr>
    <tr>
        <td style="padding-bottom: 10px; color: #8a6d3b; font-size: 12px; font-weight: 600; text-transform: uppercase;">
            Original Due Date
        </td>
        <td style="padding-bottom: 10px; color: #111827; font-size: 14px; font-weight: bold;">
            {{ $invoice->due_date ? $invoice->due_date->format('d M Y') : 'Immediate' }}
        </td>
    </tr>
    <tr>
        <td style="color: #8a6d3b; font-size: 12px; font-weight: 600; text-transform: uppercase;">
            Current Status
        </td>
        <td style="color: #111827; font-size: 14px;">
            <span style="display: inline-block; padding: 3px 8px; border-radius: 4px; background-color: #f2dede; color: #a94442; font-size: 11px; font-weight: bold; text-transform: uppercase; letter-spacing: 0.5px;">
                OVERDUE
            </span>
        </td>
    </tr>
</table>

@if($roleName === 'Client')
<!-- Warning Alert Box -->
<div style="margin-top: 15px; margin-bottom: 25px; padding: 15px; background-color: #f2dede; border-left: 4px solid #d9534f; border-radius: 4px; border: 1px solid #ebccd1; border-left-width: 4px;">
    <p style="margin: 0; color: #a94442; font-size: 13px; font-weight: 500; line-height: 1.5;">
        <strong>Important Notice:</strong> Unpaid invoices may lead to delays in material procurement or site activities. Please process the payment to ensure smooth progress.
    </p>
</div>
@endif

<!-- Call to Action -->
<table border="0" cellpadding="0" cellspacing="0" width="100%" style="text-align: center; margin-top: 25px; margin-bottom: 15px;">
    <tr>
        <td align="center">
            @php
                $url = $roleName === 'Client' ? route('client.billing.index') : url('/billing');
            @endphp
            <a href="{{ $url }}" target="_blank" style="display: inline-block; background-color: #d9534f; color: #ffffff; font-weight: bold; font-size: 15px; padding: 12px 28px; text-decoration: none; border-radius: 6px; box-shadow: 0 4px 6px rgba(217, 83, 79, 0.2);">
                Settle / View Invoice
            </a>
        </td>
    </tr>
</table>
@endsection
