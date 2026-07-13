<?php

namespace App\Http\Controllers;

use App\Models\Invoice;
use App\Models\Project;
use App\Models\Client;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class InvoiceController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $user              = Auth::user();
        $visibleProjectIds = Project::visibleTo($user)->pluck('id');

        $invoices  = Invoice::with(['project', 'client'])
            ->whereIn('project_id', $visibleProjectIds)
            ->latest()
            ->get();
        $projects  = Project::visibleTo($user)->get();
        $clients   = Client::all();

        // Calculate stats
        $totalRevenue      = Invoice::where('payment_status', 'Paid')->sum('amount');
        $pendingPayments   = Invoice::where('payment_status', 'Pending')->sum('amount');
        $receivedPayments  = $totalRevenue;

        return view('pages.billing', compact('invoices', 'projects', 'clients', 'totalRevenue', 'pendingPayments', 'receivedPayments'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'project_id' => 'required|exists:projects,id',
            'client_id' => 'required|exists:clients,id',
            'invoice_number' => 'nullable|string|max:255',
            'subtotal' => 'required|numeric|min:0',
            'gst_percentage' => 'required|numeric|min:0|max:100',
            'invoice_date' => 'required|date',
            'due_date' => 'nullable|date|after_or_equal:invoice_date',
            'payment_status' => 'required|string|in:Paid,Pending',
        ]);

        $validated = $this->withCalculatedTotals($validated);
        $this->authorizeProjectAccess(Project::findOrFail($validated['project_id']));

        $invoice = Invoice::create($validated);
        event(new \App\Events\InvoiceCreated($invoice));

        return redirect()->route('billing.index')->with('success', 'Invoice created successfully.');
    }

    public function show(Invoice $invoice)
    {
        $invoice->load(['project', 'client', 'payments']);
        $this->authorizeProjectAccess($invoice->project);

        return view('pages.billing-show', compact('invoice'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Invoice $invoice)
    {
        $invoice->loadMissing('project');
        $this->authorizeProjectAccess($invoice->project);

        $validated = $request->validate([
            'project_id' => 'sometimes|required|exists:projects,id',
            'client_id' => 'sometimes|required|exists:clients,id',
            'invoice_number' => 'sometimes|nullable|string|max:255',
            'subtotal' => 'sometimes|required|numeric|min:0',
            'gst_percentage' => 'sometimes|required|numeric|min:0|max:100',
            'invoice_date' => 'sometimes|required|date',
            'due_date' => 'sometimes|nullable|date|after_or_equal:invoice_date',
            'payment_status' => 'required|string|in:Paid,Pending',
        ]);

        if (array_key_exists('subtotal', $validated) || array_key_exists('gst_percentage', $validated)) {
            $validated = $this->withCalculatedTotals($validated);
        }

        if (isset($validated['project_id'])) {
            $this->authorizeProjectAccess(Project::findOrFail($validated['project_id']));
        }

        $invoice->update($validated);

        return redirect()->route('billing.index')->with('success', 'Invoice updated successfully.');
    }

    public function print(Invoice $invoice)
    {
        $invoice->load(['project', 'client']);
        $this->authorizeProjectAccess($invoice->project);

        return view('pages.billing-print', compact('invoice'));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Invoice $invoice)
    {
        $invoice->loadMissing('project');
        $this->authorizeProjectAccess($invoice->project);

        $invoice->delete();

        return redirect()->route('billing.index')->with('success', 'Invoice deleted successfully.');
    }

    private function withCalculatedTotals(array $data): array
    {
        $subtotal = round((float) ($data['subtotal'] ?? 0), 2);
        $gstPercentage = round((float) ($data['gst_percentage'] ?? 0), 2);
        $gstAmount = round($subtotal * ($gstPercentage / 100), 2);
        $finalTotal = round($subtotal + $gstAmount, 2);

        $data['subtotal'] = $subtotal;
        $data['gst_percentage'] = $gstPercentage;
        $data['gst_amount'] = $gstAmount;
        $data['final_total_amount'] = $finalTotal;
        $data['amount'] = $finalTotal;

        return $data;
    }

    private function authorizeProjectAccess(Project $project): void
    {
        $user = Auth::user();

        if (in_array($user->role, [User::ROLE_ADMIN, User::ROLE_ACCOUNTANT])) {
            return;
        }

        abort_unless(
            Project::visibleTo($user)->where('id', $project->id)->exists(),
            403,
            'You do not have access to this project.'
        );
    }
}
