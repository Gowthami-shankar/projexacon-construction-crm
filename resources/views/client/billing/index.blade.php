@extends('layout.app')

@section('title', 'Client Billing')

@php
    use Illuminate\Support\Str;
    $invoiceCount = $invoices->count();
    $paidCount = $invoices->filter(fn ($i) => Str::lower($i->payment_status ?? '') === 'paid')->count();
    $pendingCount = $invoiceCount - $paidCount;
    $money = fn ($amount) => 'Rs ' . number_format((float) $amount, 2);
@endphp

@include('client._portal-styles')

@section('content')
@include('partials.page-header', [
    'title' => 'Billing',
    'icon' => 'fa-credit-card',
    'subtitle' => 'Track invoice amounts, due dates, payment status, and downloadable invoice files.',
])

@include('client._alerts')

<div class="row" style="margin-bottom:25px;">
    @include('client._stat-card', ['value' => $invoiceCount, 'label' => 'Total Invoices', 'icon' => 'fa-file-text', 'color' => 'blue'])
    @include('client._stat-card', ['value' => 'Rs ' . number_format($totalPaid, 0), 'label' => 'Paid Amount', 'subtitle' => 'Invoices already settled.', 'icon' => 'fa-check-circle', 'color' => 'green'])
    @include('client._stat-card', ['value' => 'Rs ' . number_format($totalPending, 0), 'label' => 'Pending Amount', 'subtitle' => 'Awaiting payment.', 'icon' => 'fa-clock-o', 'color' => 'orange'])
    @include('client._stat-card', ['value' => $pendingCount, 'label' => 'Open Invoices', 'icon' => 'fa-exclamation-circle', 'color' => 'red'])
</div>

<div class="portal-card">
    <div class="card-header"><i class="fa fa-list"></i> Invoices</div>
    <div class="card-body">
        <div class="table-responsive responsive-table">
            <table class="table table-striped table-hover portal-table">
                <thead>
                    <tr>
                        <th><i class="fa fa-hashtag"></i> Invoice</th>
                        <th><i class="fa fa-briefcase"></i> Project</th>
                        <th><i class="fa fa-money"></i> GST Breakdown</th>
                        <th><i class="fa fa-calendar"></i> Due Date</th>
                        <th><i class="fa fa-flag"></i> Status</th>
                        <th><i class="fa fa-cogs"></i> Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($invoices as $invoice)
                    <tr>
                        <td><strong>{{ $invoice->invoice_number ?: 'INV-' . str_pad($invoice->id, 4, '0', STR_PAD_LEFT) }}</strong></td>
                        <td>{{ $invoice->project->project_name ?? 'N/A' }}</td>
                        <td>
                            <strong>{{ $money($invoice->display_final_total) }}</strong><br>
                            <small class="text-muted">
                                Subtotal {{ $money($invoice->display_subtotal) }} + GST {{ $money($invoice->display_gst_amount) }}
                            </small>
                        </td>
                        <td>{{ optional($invoice->due_date)->format('d M Y') ?: 'Not set' }}</td>
                        <td><span class="status-pill status-{{ Str::slug($invoice->payment_status ?: 'pending') }}">{{ $invoice->payment_status ?: 'Pending' }}</span></td>
                        <td class="portal-actions">
                            @if($invoice->file_path)
                            <a href="{{ route('client.invoices.download', $invoice) }}" class="btn btn-sm btn-primary"><i class="fa fa-download"></i> Download</a>
                            <a href="{{ route('client.invoices.print', $invoice) }}" target="_blank" class="btn btn-sm btn-default"><i class="fa fa-print"></i> Print</a>
                            @else
                            <a href="{{ route('client.invoices.print', $invoice) }}" target="_blank" class="btn btn-sm btn-default"><i class="fa fa-print"></i> Print</a>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6">
                            <div class="portal-empty-state">
                                <i class="fa fa-inbox"></i>
                                <p class="text-muted"><strong>No invoices found</strong></p>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @foreach($invoices as $invoice)
        <div class="mobile-card">
            <div class="portal-card portal-nested-card">
                <div class="card-body">
                    <h4 style="margin-top:0;">{{ $invoice->invoice_number ?: 'INV-' . str_pad($invoice->id, 4, '0', STR_PAD_LEFT) }}</h4>
                    <p><i class="fa fa-briefcase"></i> {{ $invoice->project->project_name ?? 'N/A' }}</p>
                    <p class="text-muted">Due {{ optional($invoice->due_date)->format('d M Y') ?: 'Not set' }}</p>
                    <p><strong>{{ $money($invoice->display_final_total) }}</strong></p>
                    <p class="text-muted">
                        Subtotal {{ $money($invoice->display_subtotal) }}<br>
                        GST ({{ number_format($invoice->display_gst_percentage, 2) }}%) {{ $money($invoice->display_gst_amount) }}
                    </p>
                    <span class="status-pill status-{{ Str::slug($invoice->payment_status ?: 'pending') }}">{{ $invoice->payment_status ?: 'Pending' }}</span>
                    @if($invoice->file_path)
                    <div class="portal-actions" style="margin-top:12px;">
                        <a href="{{ route('client.invoices.download', $invoice) }}" class="btn btn-sm btn-primary"><i class="fa fa-download"></i> Download</a>
                    </div>
                    @endif
                    <div class="portal-actions" style="margin-top:12px;">
                        <a href="{{ route('client.invoices.print', $invoice) }}" target="_blank" class="btn btn-sm btn-default"><i class="fa fa-print"></i> Print</a>
                    </div>
                </div>
            </div>
        </div>
        @endforeach
    </div>
</div>
@endsection
