<div class="modal fade" id="detailModal{{ $invoice->id }}" tabindex="-1" role="dialog">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal"><span>&times;</span></button>
                <h4 class="modal-title">Invoice Details</h4>
            </div>
            <div class="modal-body">
                <div class="invoice-detail-box">
                    <h5>{{ $invoice->invoice_number ?: 'INV-' . str_pad($invoice->id, 4, '0', STR_PAD_LEFT) }}</h5>
                    <p><strong>Client:</strong> {{ $invoice->client->name ?? 'N/A' }}</p>
                    <p><strong>Project:</strong> {{ $invoice->project->project_name ?? 'N/A' }}</p>
                    <p><strong>Invoice Date:</strong> {{ optional($invoice->invoice_date)->format('d M Y') ?: 'N/A' }}</p>
                    <p><strong>Due Date:</strong> {{ optional($invoice->due_date)->format('d M Y') ?: 'N/A' }}</p>
                    <p><strong>Status:</strong> {{ $invoice->payment_status ?: 'Pending' }}</p>
                </div>
                <div class="tax-summary">
                    <div class="tax-summary-row"><span>Subtotal</span><span>{{ $money($invoice->display_subtotal) }}</span></div>
                    <div class="tax-summary-row"><span>GST ({{ number_format($invoice->display_gst_percentage, 2) }}%)</span><span>{{ $money($invoice->display_gst_amount) }}</span></div>
                    <div class="tax-summary-row total"><span>Final Total Amount</span><span>{{ $money($invoice->display_final_total) }}</span></div>
                </div>
            </div>
            <div class="modal-footer">
                <a href="{{ route('billing.print', $invoice) }}" target="_blank" class="btn btn-primary"><i class="fa fa-print"></i> Print</a>
                <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="editInvoiceModal{{ $invoice->id }}" tabindex="-1" role="dialog">
    <div class="modal-dialog">
        <form action="{{ route('billing.update', $invoice) }}" method="POST" class="modal-content invoice-form">
            @csrf
            @method('PUT')
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal"><span>&times;</span></button>
                <h4 class="modal-title">Edit Invoice</h4>
            </div>
            <div class="modal-body">
                <div class="form-group">
                    <label>Invoice Number</label>
                    <input type="text" name="invoice_number" class="form-control" value="{{ $invoice->invoice_number }}" placeholder="Optional custom invoice number">
                </div>
                <div class="row">
                    <div class="col-sm-6">
                        <div class="form-group">
                            <label>Client</label>
                            <select name="client_id" class="form-control" required>
                                @foreach($clients as $client)
                                <option value="{{ $client->id }}" {{ $invoice->client_id == $client->id ? 'selected' : '' }}>{{ $client->name }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="col-sm-6">
                        <div class="form-group">
                            <label>Project</label>
                            <select name="project_id" class="form-control" required>
                                @foreach($projects as $project)
                                <option value="{{ $project->id }}" {{ $invoice->project_id == $project->id ? 'selected' : '' }}>{{ $project->project_name }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-sm-6">
                        <div class="form-group">
                            <label>Subtotal</label>
                            <input type="number" name="subtotal" class="form-control js-subtotal" min="0" step="0.01" value="{{ number_format($invoice->display_subtotal, 2, '.', '') }}" required>
                        </div>
                    </div>
                    <div class="col-sm-6">
                        <div class="form-group">
                            <label>GST Percentage</label>
                            <input type="number" name="gst_percentage" class="form-control js-gst-percentage" min="0" max="100" step="0.01" value="{{ number_format($invoice->display_gst_percentage, 2, '.', '') }}" required>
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
                                <option value="Pending" {{ $invoice->payment_status == 'Pending' ? 'selected' : '' }}>Pending</option>
                                <option value="Paid" {{ $invoice->payment_status == 'Paid' ? 'selected' : '' }}>Paid</option>
                            </select>
                        </div>
                    </div>
                    <div class="col-sm-6">
                        <div class="form-group">
                            <label>Invoice Date</label>
                            <input type="date" name="invoice_date" class="form-control" value="{{ optional($invoice->invoice_date)->format('Y-m-d') }}" required>
                        </div>
                    </div>
                </div>
                <div class="form-group">
                    <label>Due Date</label>
                    <input type="date" name="due_date" class="form-control" value="{{ optional($invoice->due_date)->format('Y-m-d') }}">
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-default" data-dismiss="modal">Cancel</button>
                <button type="submit" class="btn btn-primary">Update Invoice</button>
            </div>
        </form>
    </div>
</div>

<div class="modal fade" id="paymentModal{{ $invoice->id }}" tabindex="-1" role="dialog">
    <div class="modal-dialog">
        <form action="{{ route('payments.store') }}" method="POST" class="modal-content">
            @csrf
            <input type="hidden" name="invoice_id" value="{{ $invoice->id }}">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal"><span>&times;</span></button>
                <h4 class="modal-title">Record Payment for {{ $invoice->invoice_number ?: 'INV-' . str_pad($invoice->id, 4, '0', STR_PAD_LEFT) }}</h4>
            </div>
            <div class="modal-body">
                <div class="alert alert-info">
                    Final invoice amount: <strong>{{ $money($invoice->display_final_total) }}</strong>
                </div>
                <div class="form-group">
                    <label>Amount Paid</label>
                    <input type="number" name="amount_paid" class="form-control" min="0" step="0.01" required>
                </div>
                <div class="form-group">
                    <label>Payment Date</label>
                    <input type="date" name="payment_date" class="form-control" value="{{ date('Y-m-d') }}" required>
                </div>
                <div class="form-group">
                    <label>Method</label>
                    <select name="payment_method" class="form-control" required>
                        <option value="Bank Transfer">Bank Transfer</option>
                        <option value="Cash">Cash</option>
                        <option value="Cheque">Cheque</option>
                    </select>
                </div>
                <div class="form-group">
                    <label>Notes</label>
                    <textarea name="notes" class="form-control" rows="3" placeholder="Optional payment notes"></textarea>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-default" data-dismiss="modal">Cancel</button>
                <button type="submit" class="btn btn-success">Save Payment</button>
            </div>
        </form>
    </div>
</div>
