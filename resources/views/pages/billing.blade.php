@extends('layout.app')

@section('title', 'Billing - ProjexaCon')

@php
    $money = fn ($amount) => 'Rs ' . number_format((float) $amount, 2);
@endphp

@push('styles')
<style>
.section-box {
    background:#fff;
    border:1px solid #e5e7eb;
    border-radius:8px;
    box-shadow:0 6px 18px rgba(15,23,42,0.05);
    padding:20px;
}
.billing-toolbar{margin-bottom:15px;}
.billing-table{margin-bottom:0;}
.billing-table>tbody>tr>td{vertical-align:middle;}
.amount-stack strong{display:block;color:#1f2937;}
.amount-stack small{display:block;color:#6b7280;line-height:1.5;}
.tax-summary{
    background:#f8fafc;
    border:1px solid #dbe4f0;
    border-radius:8px;
    padding:14px 16px;
    margin-top:10px;
}
.tax-summary-row{
    display:flex;
    justify-content:space-between;
    padding:6px 0;
    color:#374151;
}
.tax-summary-row.total{
    margin-top:8px;
    padding-top:12px;
    border-top:1px solid #dbe4f0;
    color:#1f3c88;
    font-size:18px;
    font-weight:700;
}
.invoice-detail-box{
    border:1px solid #e5e7eb;
    border-radius:8px;
    padding:15px;
    margin-bottom:15px;
    background:#fff;
}
.invoice-detail-box h5{margin-top:0;font-weight:700;color:#1f2937;}
.actions-column {
    white-space: nowrap;
    width: 1%;
    min-width: 280px;
}
.actions-column .btn {
    margin-right: 3px;
    display: inline-block;
    vertical-align: middle;
}
.actions-column form {
    display: inline-block;
    margin: 0;
    vertical-align: middle;
}
.status-column {
    white-space: nowrap;
    width: 100px;
}
@media (max-width:767px){
    .billing-toolbar .text-right{text-align:left;margin-top:10px;}
    .tax-summary-row{display:block;}
    .tax-summary-row span:last-child{display:block;font-weight:700;margin-top:2px;}
}
</style>
@endpush

@section('content')
@include('partials.page-header', [
    'title' => 'Billing & Payments',
    'icon' => 'fa-credit-card',
    'subtitle' => 'Create GST-ready invoices, track payments, and manage project billing.',
])

@if(session('success'))
<div class="alert alert-success">{{ session('success') }}</div>
@endif

@if($errors->any())
<div class="alert alert-danger">
    <ul style="margin-bottom: 0;">
        @foreach($errors->all() as $error)
            <li>{{ $error }}</li>
        @endforeach
    </ul>
</div>
@endif

<div class="row" style="margin-bottom:20px">
    <!-- Total Revenue (Purple) -->
    <div class="col-md-4 col-sm-4 col-xs-12">
        <div class="kpi-card">
            <div class="kpi-card-content">
                <span class="kpi-card-title">Total Revenue</span>
                <h3 class="kpi-card-value">{{ $money($totalRevenue) }}</h3>
                <span class="kpi-card-status">Cumulative earnings</span>
            </div>
            <div class="kpi-card-icon-box kpi-icon-purple">
                <i class="fa fa-line-chart"></i>
            </div>
        </div>
    </div>

    <!-- Pending Payments (Orange) -->
    <div class="col-md-4 col-sm-4 col-xs-12">
        <div class="kpi-card">
            <div class="kpi-card-content">
                <span class="kpi-card-title">Pending Payments</span>
                <h3 class="kpi-card-value">{{ $money($pendingPayments) }}</h3>
                <span class="kpi-card-status">Awaiting collection</span>
            </div>
            <div class="kpi-card-icon-box kpi-icon-orange">
                <i class="fa fa-credit-card"></i>
            </div>
        </div>
    </div>

    <!-- Received Payments (Green) -->
    <div class="col-md-4 col-sm-4 col-xs-12">
        <div class="kpi-card">
            <div class="kpi-card-content">
                <span class="kpi-card-title">Received Payments</span>
                <h3 class="kpi-card-value">{{ $money($receivedPayments) }}</h3>
                <span class="kpi-card-status">Cleared payments</span>
            </div>
            <div class="kpi-card-icon-box kpi-icon-green">
                <i class="fa fa-check-circle"></i>
            </div>
        </div>
    </div>
</div>

<div class="section-box">
    <div class="row billing-toolbar">
        <div class="col-md-6">
            <input type="text" class="form-control" placeholder="Search Invoice...">
        </div>
        <div class="col-md-6 text-right">
            <button class="btn btn-primary" data-toggle="modal" data-target="#invoiceModal">
                <i class="fa fa-plus"></i> Create Invoice
            </button>
        </div>
    </div>

    <div class="table-responsive">
        <table class="table table-striped table-hover billing-table">
            <thead>
                <tr>
                    <th>Invoice ID</th>
                    <th>Invoice Date</th>
                    <th>Client</th>
                    <th>Project</th>
                    <th>GST Breakdown</th>
                    <th class="status-column">Status</th>
                    <th class="actions-column">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($invoices as $invoice)
                <tr>
                    <td>
                        <strong>{{ $invoice->invoice_number ?: 'INV-' . str_pad($invoice->id, 4, '0', STR_PAD_LEFT) }}</strong><br>
                        <small class="text-muted">Due {{ optional($invoice->due_date)->format('d-M-Y') ?: 'N/A' }}</small>
                    </td>
                    <td>{{ optional($invoice->invoice_date)->format('d-M-Y') ?: 'N/A' }}</td>
                    <td>{{ $invoice->client->name ?? 'N/A' }}</td>
                    <td>{{ $invoice->project->project_name ?? 'N/A' }}</td>
                    <td>
                        <div class="amount-stack">
                            <small>Subtotal: {{ $money($invoice->display_subtotal) }}</small>
                            <small>GST ({{ number_format($invoice->display_gst_percentage, 2) }}%): {{ $money($invoice->display_gst_amount) }}</small>
                            <strong>Final: {{ $money($invoice->display_final_total) }}</strong>
                        </div>
                    </td>
                    <td class="status-column">
                        <span class="label {{ $invoice->payment_status == 'Paid' ? 'label-success' : 'label-warning' }}">
                            {{ $invoice->payment_status }}
                        </span>
                    </td>
                    <td class="actions-column">
                        <button class="btn btn-xs btn-info" data-toggle="modal" data-target="#detailModal{{ $invoice->id }}">Details</button>
                        <button class="btn btn-xs btn-primary" data-toggle="modal" data-target="#editInvoiceModal{{ $invoice->id }}">Edit</button>
                        <a href="{{ route('billing.print', $invoice) }}" target="_blank" class="btn btn-xs btn-default">Print</a>
                        @if($invoice->payment_status !== 'Paid')
                        <button class="btn btn-xs btn-success" data-toggle="modal" data-target="#paymentModal{{ $invoice->id }}">Log Payment</button>
                        @endif
                        <form action="{{ route('billing.destroy', $invoice) }}" method="POST" style="display:inline-block; margin:0;" onsubmit="return confirm('Delete invoice?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-xs btn-danger">Delete</button>
                        </form>
                    </td>
                </tr>

                @include('pages.partials.invoice-modals', ['invoice' => $invoice, 'projects' => $projects, 'clients' => $clients, 'money' => $money])
                @empty
                <tr>
                    <td colspan="7" class="text-center text-muted">No invoices found.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="modal fade" id="invoiceModal" tabindex="-1" role="dialog" aria-labelledby="invoiceModalLabel">
    <div class="modal-dialog" role="document">
        <form action="{{ route('billing.store') }}" method="POST" class="modal-content invoice-form">
            @csrf
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal"><span>&times;</span></button>
                <h4 class="modal-title" id="invoiceModalLabel">Create Invoice</h4>
            </div>
            <div class="modal-body">
                <div class="form-group">
                    <label>Invoice Number</label>
                    <input type="text" name="invoice_number" class="form-control" placeholder="Optional custom invoice number">
                </div>
                <div class="row">
                    <div class="col-sm-6">
                        <div class="form-group">
                            <label>Client</label>
                            <select name="client_id" class="form-control" required>
                                <option value="">Select Client</option>
                                @foreach($clients as $client)
                                <option value="{{ $client->id }}">{{ $client->name }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="col-sm-6">
                        <div class="form-group">
                            <label>Project</label>
                            <select name="project_id" class="form-control" required>
                                <option value="">Select Project</option>
                                @foreach($projects as $project)
                                <option value="{{ $project->id }}">{{ $project->project_name }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-sm-6">
                        <div class="form-group">
                            <label>Subtotal</label>
                            <input type="number" name="subtotal" class="form-control js-subtotal" min="0" step="0.01" required>
                        </div>
                    </div>
                    <div class="col-sm-6">
                        <div class="form-group">
                            <label>GST Percentage</label>
                            <input type="number" name="gst_percentage" class="form-control js-gst-percentage" min="0" max="100" step="0.01" value="18.00" required>
                        </div>
                    </div>
                </div>
                <div class="tax-summary">
                    <div class="tax-summary-row"><span>Subtotal</span><span class="js-subtotal-display">Rs 0.00</span></div>
                    <div class="tax-summary-row"><span>GST Amount</span><span class="js-gst-display">Rs 0.00</span></div>
                    <div class="tax-summary-row total"><span>Final Total Amount</span><span class="js-total-display">Rs 0.00</span></div>
                </div>
                <div class="row" style="margin-top:15px;">
                    <div class="col-sm-6">
                        <div class="form-group">
                            <label>Status</label>
                            <select name="payment_status" class="form-control" required>
                                <option value="Pending" selected>Pending</option>
                                <option value="Paid">Paid</option>
                            </select>
                        </div>
                    </div>
                    <div class="col-sm-6">
                        <div class="form-group">
                            <label>Invoice Date</label>
                            <input type="date" name="invoice_date" class="form-control" value="{{ date('Y-m-d') }}" required>
                        </div>
                    </div>
                </div>
                <div class="form-group">
                    <label>Due Date</label>
                    <input type="date" name="due_date" class="form-control">
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-default" data-dismiss="modal">Cancel</button>
                <button type="submit" class="btn btn-primary">Save Invoice</button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
    function formatRs(amount) {
        return 'Rs ' + (parseFloat(amount || 0)).toLocaleString('en-IN', {
            minimumFractionDigits: 2,
            maximumFractionDigits: 2
        });
    }

    function refreshInvoiceTotals(form) {
        var subtotal = parseFloat($(form).find('.js-subtotal').val()) || 0;
        var gstPercentage = parseFloat($(form).find('.js-gst-percentage').val()) || 0;
        var gstAmount = subtotal * (gstPercentage / 100);
        var finalTotal = subtotal + gstAmount;

        $(form).find('.js-subtotal-display').text(formatRs(subtotal));
        $(form).find('.js-gst-display').text(formatRs(gstAmount));
        $(form).find('.js-total-display').text(formatRs(finalTotal));
    }

    $(function() {
        $('.invoice-form').each(function() {
            refreshInvoiceTotals(this);
        });

        $(document).on('input', '.js-subtotal, .js-gst-percentage', function() {
            refreshInvoiceTotals($(this).closest('.invoice-form'));
        });
    });
</script>
@endpush
