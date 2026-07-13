<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Invoice {{ $invoice->invoice_number ?: $invoice->id }}</title>
    <link href="{{ asset('assets/bootstrap/css/bootstrap.min.css') }}" rel="stylesheet">
    <style>
        body{background:#f3f4f6;color:#1f2937;font-family:Arial,Helvetica,sans-serif;padding:24px;}
        .invoice-page{max-width:850px;margin:0 auto;background:#fff;border-radius:8px;box-shadow:0 8px 24px rgba(15,23,42,0.08);padding:34px;}
        .invoice-header{border-bottom:3px solid #1f3c88;padding-bottom:16px;margin-bottom:24px;}
        .brand-title{font-size:28px;font-weight:700;color:#111827;margin:0;}
        .brand-subtitle{font-size:12px;color:#6b7280;text-transform:uppercase;letter-spacing:.4px;margin-top:4px;}
        .invoice-title{text-align:right;}
        .invoice-title h2{margin:0;color:#1f3c88;font-weight:700;}
        .detail-block{margin-bottom:22px;}
        .detail-block h4{font-weight:700;margin:0 0 10px;color:#111827;}
        .totals-table{width:100%;max-width:380px;margin-left:auto;border:1px solid #dbe4f0;}
        .totals-table td{padding:11px 14px;border-bottom:1px solid #edf1f6;}
        .totals-table tr:last-child td{border-bottom:0;}
        .totals-table .final-row td{background:#1f3c88;color:#fff;font-size:18px;font-weight:700;}
        .print-actions{max-width:850px;margin:0 auto 15px;text-align:right;}
        @media print{
            body{background:#fff;padding:0;}
            .invoice-page{box-shadow:none;max-width:100%;border-radius:0;}
            .print-actions{display:none;}
        }
        @media (max-width:767px){
            body{padding:12px;}
            .invoice-page{padding:20px;}
            .invoice-title{text-align:left;margin-top:15px;}
            .totals-table{max-width:100%;}
        }
    </style>
</head>
<body>
@php
    $money = fn ($amount) => 'Rs ' . number_format((float) $amount, 2);
@endphp

<div class="print-actions">
    <button onclick="window.print()" class="btn btn-primary"><i class="glyphicon glyphicon-print"></i> Print Invoice</button>
</div>

<div class="invoice-page">
    <div class="row invoice-header">
        <div class="col-sm-7">
            <h1 class="brand-title">ProjexaCon</h1>
            <div class="brand-subtitle">Smart Construction CRM</div>
        </div>
        <div class="col-sm-5 invoice-title">
            <h2>Invoice</h2>
            <p style="margin:6px 0 0;">{{ $invoice->invoice_number ?: 'INV-' . str_pad($invoice->id, 4, '0', STR_PAD_LEFT) }}</p>
        </div>
    </div>

    <div class="row">
        <div class="col-sm-6 detail-block">
            <h4>Bill To</h4>
            <p><strong>{{ $invoice->client->name ?? 'N/A' }}</strong></p>
            <p>{{ $invoice->client->company_name ?? '' }}</p>
            <p>{{ $invoice->client->email ?? '' }}</p>
        </div>
        <div class="col-sm-6 detail-block text-sm-right">
            <h4>Invoice Details</h4>
            <p><strong>Project:</strong> {{ $invoice->project->project_name ?? 'N/A' }}</p>
            <p><strong>Invoice Date:</strong> {{ optional($invoice->invoice_date)->format('d M Y') ?: 'N/A' }}</p>
            <p><strong>Due Date:</strong> {{ optional($invoice->due_date)->format('d M Y') ?: 'N/A' }}</p>
            <p><strong>Status:</strong> {{ $invoice->payment_status ?: 'Pending' }}</p>
        </div>
    </div>

    <div class="table-responsive">
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>Description</th>
                    <th class="text-right">Amount</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>Construction project billing subtotal</td>
                    <td class="text-right">{{ $money($invoice->display_subtotal) }}</td>
                </tr>
                <tr>
                    <td>GST at {{ number_format($invoice->display_gst_percentage, 2) }}%</td>
                    <td class="text-right">{{ $money($invoice->display_gst_amount) }}</td>
                </tr>
            </tbody>
        </table>
    </div>

    <table class="totals-table">
        <tr>
            <td>Subtotal</td>
            <td class="text-right">{{ $money($invoice->display_subtotal) }}</td>
        </tr>
        <tr>
            <td>GST</td>
            <td class="text-right">{{ $money($invoice->display_gst_amount) }}</td>
        </tr>
        <tr class="final-row">
            <td>Final Total Amount</td>
            <td class="text-right">{{ $money($invoice->display_final_total) }}</td>
        </tr>
    </table>
</div>
</body>
</html>
