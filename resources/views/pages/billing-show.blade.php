@extends('layout.app')

@section('title', 'Invoice Details - ProjexaCon')

@php
    $money = fn ($amount) => 'Rs ' . number_format((float) $amount, 2);
@endphp

@push('styles')
<style>
.invoice-card{
    background:#fff;
    border:1px solid #e5e7eb;
    border-radius:8px;
    box-shadow:0 6px 18px rgba(15,23,42,0.05);
    padding:22px;
}
.invoice-meta p{margin-bottom:8px;}
.tax-summary{
    background:#f8fafc;
    border:1px solid #dbe4f0;
    border-radius:8px;
    padding:16px;
}
.tax-summary-row{
    display:flex;
    justify-content:space-between;
    padding:7px 0;
}
.tax-summary-row.total{
    margin-top:8px;
    padding-top:12px;
    border-top:1px solid #dbe4f0;
    color:#1f3c88;
    font-size:20px;
    font-weight:700;
}
</style>
@endpush

@section('content')
@include('partials.page-header', [
    'title' => 'Invoice Details',
    'icon' => 'fa-file-text',
    'subtitle' => 'GST breakdown and project billing information.',
    'actions' => '<a href="' . route('billing.print', $invoice) . '" target="_blank" class="btn btn-default"><i class="fa fa-print"></i> Print</a>',
])

<div class="invoice-card">
    <div class="row">
        <div class="col-sm-7 invoice-meta">
            <h3 style="margin-top:0;">{{ $invoice->invoice_number ?: 'INV-' . str_pad($invoice->id, 4, '0', STR_PAD_LEFT) }}</h3>
            <p><strong>Client:</strong> {{ $invoice->client->name ?? 'N/A' }}</p>
            <p><strong>Project:</strong> {{ $invoice->project->project_name ?? 'N/A' }}</p>
            <p><strong>Invoice Date:</strong> {{ optional($invoice->invoice_date)->format('d M Y') ?: 'N/A' }}</p>
            <p><strong>Due Date:</strong> {{ optional($invoice->due_date)->format('d M Y') ?: 'N/A' }}</p>
            <p><strong>Status:</strong> {{ $invoice->payment_status ?: 'Pending' }}</p>
        </div>
        <div class="col-sm-5">
            <div class="tax-summary">
                <div class="tax-summary-row"><span>Subtotal</span><span>{{ $money($invoice->display_subtotal) }}</span></div>
                <div class="tax-summary-row"><span>GST ({{ number_format($invoice->display_gst_percentage, 2) }}%)</span><span>{{ $money($invoice->display_gst_amount) }}</span></div>
                <div class="tax-summary-row total"><span>Final Total</span><span>{{ $money($invoice->display_final_total) }}</span></div>
            </div>
        </div>
    </div>
</div>
@endsection
