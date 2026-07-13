<?php

namespace App\Http\Controllers\Client;

use App\Models\Invoice;
use Illuminate\Support\Facades\Storage;

class InvoiceController extends BaseClientController
{
    public function index()
    {
        $client = $this->requireClient();

        $invoices = Invoice::where('client_id', $client->id)->with('project')->latest()->get();
        $totalPaid = $invoices->where('payment_status', 'Paid')->sum('amount');
        $totalPending = $invoices->where('payment_status', 'Pending')->sum('amount');

        return view('client.billing.index', compact('invoices', 'totalPaid', 'totalPending'));
    }

    public function download(Invoice $invoice)
    {
        $client = $this->requireClient();
        $this->authorizeInvoice($invoice, $client);

        if (!$invoice->file_path || !Storage::exists($invoice->file_path)) {
            return back()->with('error', 'Invoice file not found.');
        }

        return Storage::download($invoice->file_path, 'Invoice_' . ($invoice->invoice_number ?: $invoice->id) . '.pdf');
    }

    public function print(Invoice $invoice)
    {
        $client = $this->requireClient();
        $this->authorizeInvoice($invoice, $client);

        $invoice->load(['project', 'client']);

        return view('pages.billing-print', compact('invoice'));
    }
}
