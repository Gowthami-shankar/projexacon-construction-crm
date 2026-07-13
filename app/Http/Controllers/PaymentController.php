<?php

namespace App\Http\Controllers;

use App\Models\Payment;
use App\Models\Invoice;
use Illuminate\Http\Request;

class PaymentController extends Controller
{
    public function store(Request $request)
    {
        $validated = $request->validate([
            'invoice_id' => 'required|exists:invoices,id',
            'amount_paid' => 'required|numeric|min:0',
            'payment_date' => 'required|date',
            'payment_method' => 'required|string',
            'notes' => 'nullable|string',
        ]);

        $payment = Payment::create($validated);

        // Update invoice status if fully paid
        $invoice = Invoice::findOrFail($request->invoice_id);
        $totalPaid = $invoice->payments()->sum('amount_paid');

        if ($totalPaid >= $invoice->amount) {
            $invoice->update(['payment_status' => 'Paid']);
        }

        return back()->with('success', 'Payment recorded successfully.');
    }

    public function destroy(Payment $payment)
    {
        $payment->delete();
        return back()->with('success', 'Payment record deleted.');
    }
}
