<?php

namespace App\Http\Controllers\Client;

use App\Models\Handover;
use App\Models\Invoice;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class HandoverController extends BaseClientController
{
    public function index()
    {
        $client = $this->requireClient();

        $handovers = Handover::with(['project', 'approvedBy'])
            ->where('client_id', $client->id)
            ->latest('handover_date')
            ->get();

        $projectIds = $handovers->pluck('project_id');
        $summary = [
            'paid' => Invoice::whereIn('project_id', $projectIds)->where('payment_status', 'Paid')->sum('amount'),
            'pending' => Invoice::whereIn('project_id', $projectIds)->where('payment_status', 'Pending')->sum('amount'),
        ];

        return view('client.handover.index', compact('handovers', 'summary'));
    }

    public function download(Handover $handover)
    {
        $client = $this->requireClient();
        $this->authorizeHandover($handover, $client);

        if (!$handover->final_document_path || !Storage::exists($handover->final_document_path)) {
            return back()->with('error', 'Handover document not found.');
        }

        $downloadName = 'handover_' . Str::slug($handover->project->project_name ?: 'project') . '.' . pathinfo($handover->final_document_path, PATHINFO_EXTENSION);
        return Storage::download($handover->final_document_path, $downloadName);
    }

    public function approve(Request $request, Handover $handover)
    {
        $client = $this->requireClient();
        $this->authorizeHandover($handover, $client);

        if ($handover->isApproved()) {
            return redirect()
                ->route('client.handover.index')
                ->with('success', 'This handover has already been approved.');
        }

        $validated = $request->validate([
            'client_remarks' => ['nullable', 'string', 'max:2000'],
            'signature' => ['nullable', 'image', 'mimes:jpg,jpeg,png', 'max:4096'],
        ]);

        $signaturePath = null;

        if ($request->hasFile('signature')) {
            $signaturePath = $request->file('signature')->store('handover-signatures/' . $handover->id, 'local');
        }

        $handover->update([
            'client_approval_status' => Handover::APPROVAL_APPROVED,
            'approved_by' => Auth::id(),
            'approval_date' => now(),
            'client_remarks' => $validated['client_remarks'] ?? null,
            'signature_path' => $signaturePath,
            'checklist_status' => 'Completed',
        ]);

        return redirect()
            ->route('client.handover.index')
            ->with('success', 'Handover approved successfully. Your sign-off has been recorded.');
    }

    public function acknowledgement(Handover $handover)
    {
        $client = $this->requireClient();
        $this->authorizeHandover($handover, $client);

        $handover->load(['project', 'client', 'approvedBy']);

        return view('client.handover.acknowledgement', compact('handover'));
    }
}
