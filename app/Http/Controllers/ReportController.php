<?php

namespace App\Http\Controllers;

use App\Models\Agreement;
use App\Models\ChangeRequest;
use App\Models\Client;
use App\Models\Handover;
use App\Models\Invoice;
use App\Models\Payment;
use App\Models\Project;
use App\Models\ProjectCost;
use App\Models\SiteUpdate;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        $filters    = $this->validatedFilters($request);
        $report     = $this->buildReport($filters);
        $analytics  = $this->analytics();
        $filterData = $this->filterData();

        return view('pages.reports.index', compact('filters', 'report', 'analytics', 'filterData'));
    }

    public function export(Request $request, string $format)
    {
        abort_unless(in_array($format, ['pdf', 'excel'], true), 404);

        $filters = $this->validatedFilters($request);
        $this->authorizeReport($filters['type']);

        $report = $this->buildReport($filters);
        $fileName = str_replace('_', '-', $filters['type']) . '-report-' . now()->format('Ymd-His');

        if ($format === 'excel') {
            return response($this->excelContent($report), 200, [
                'Content-Type' => 'application/vnd.ms-excel; charset=UTF-8',
                'Content-Disposition' => 'attachment; filename="' . $fileName . '.xls"',
            ]);
        }

        return response($this->pdfContent($report), 200, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'attachment; filename="' . $fileName . '.pdf"',
        ]);
    }

    public function print(Request $request)
    {
        $filters = $this->validatedFilters($request);
        $report = $this->buildReport($filters);

        return view('pages.reports.print', compact('filters', 'report'));
    }

    private function validatedFilters(Request $request): array
    {
        $filters = $request->validate([
            'type' => ['nullable', 'in:projects,clients,billing,payments,agreements,change_requests,financial,handover,employee_assignments'],
            'project_id' => ['nullable', 'exists:projects,id'],
            'client_id' => ['nullable', 'exists:clients,id'],
            'status' => ['nullable', 'string', 'max:100'],
            'payment_status' => ['nullable', 'in:Paid,Pending'],
            'role' => ['nullable', 'in:' . implode(',', User::roles())],
            'user_id' => ['nullable', 'exists:users,id'],
            'start_date' => ['nullable', 'date'],
            'end_date' => ['nullable', 'date', 'after_or_equal:start_date'],
        ]);

        $filters['type'] = $filters['type'] ?? 'projects';
        $this->authorizeReport($filters['type']);

        return $filters;
    }

    private function authorizeReport(string $type): void
    {
        $user = auth()->user();

        if ($user->hasRole(User::ROLE_ADMIN)) {
            return;
        }

        $allowed = match ($user->role) {
            User::ROLE_ACCOUNTANT => ['billing', 'payments', 'financial', 'projects', 'clients'],
            User::ROLE_PROJECT_MANAGER => ['projects', 'clients', 'billing', 'payments', 'agreements', 'change_requests', 'financial', 'handover', 'employee_assignments'],
            User::ROLE_SITE_MANAGER => ['projects', 'change_requests', 'handover'],
            User::ROLE_EMPLOYEE => ['projects', 'change_requests'],
            default => [],
        };

        abort_unless(in_array($type, $allowed, true), 403);
    }

    private function buildReport(array $filters): array
    {
        return match ($filters['type']) {
            'clients' => $this->clientsReport($filters),
            'billing' => $this->billingReport($filters),
            'payments' => $this->paymentsReport($filters),
            'agreements' => $this->agreementsReport($filters),
            'change_requests' => $this->changeRequestsReport($filters),
            'financial' => $this->financialReport($filters),
            'handover' => $this->handoverReport($filters),
            'employee_assignments' => $this->employeeAssignmentsReport($filters),
            default => $this->projectsReport($filters),
        };
    }

    private function projectsReport(array $filters): array
    {
        $user = Auth::user();
        $rows = Project::visibleTo($user)
            ->with('client')
            ->when($filters['project_id'] ?? null, fn ($query, $id) => $query->where('id', $id))
            ->when($filters['client_id'] ?? null, fn ($query, $id) => $query->where('client_id', $id))
            ->when($filters['status'] ?? null, fn ($query, $status) => $query->where('status', $status))
            ->when($filters['start_date'] ?? null, fn ($query, $date) => $query->whereDate('start_date', '>=', $date))
            ->when($filters['end_date'] ?? null, fn ($query, $date) => $query->whereDate('start_date', '<=', $date))
            ->latest()
            ->get()
            ->map(fn (Project $project) => [
                $project->project_name,
                $project->client->name ?? '-',
                $project->status ?? '-',
                $project->progress . '%',
                $this->money($project->budget),
                $this->date($project->start_date),
                $this->date($project->end_date),
            ]);

        return $this->report('Project Report', ['Project', 'Client', 'Status', 'Progress', 'Budget', 'Start', 'End'], $rows);
    }

    private function clientsReport(array $filters): array
    {
        $user = Auth::user();
        $visibleProjectIds = $this->visibleProjectIds();
        $visibleClientIds = Project::whereIn('id', $visibleProjectIds)->pluck('client_id')->filter()->unique();

        $rows = Client::withCount(['projects', 'invoices'])
            ->when(
                !in_array($user->role, [User::ROLE_ADMIN, User::ROLE_ACCOUNTANT]),
                fn ($query) => $query->whereIn('id', $visibleClientIds)
            )
            ->when($filters['client_id'] ?? null, fn ($query, $id) => $query->where('id', $id))
            ->latest()
            ->get()
            ->map(fn (Client $client) => [
                $client->name,
                $client->company_name ?? '-',
                $client->email,
                $client->phone ?? '-',
                $client->projects_count,
                $client->invoices_count,
                $client->portal_access_status ?? '-',
            ]);

        return $this->report('Client Report', ['Client', 'Company', 'Email', 'Phone', 'Projects', 'Invoices', 'Portal Status'], $rows);
    }

    private function billingReport(array $filters): array
    {
        $rows = $this->invoiceQuery($filters)
            ->latest('invoice_date')
            ->get()
            ->map(fn (Invoice $invoice) => [
                $invoice->invoice_number ?: 'INV-' . str_pad($invoice->id, 4, '0', STR_PAD_LEFT),
                $invoice->client->name ?? '-',
                $invoice->project->project_name ?? '-',
                $this->money($invoice->display_subtotal),
                number_format($invoice->display_gst_percentage, 2) . '%',
                $this->money($invoice->display_gst_amount),
                $this->money($invoice->display_final_total),
                $invoice->payment_status ?? '-',
                $this->date($invoice->invoice_date),
                $this->date($invoice->due_date),
            ]);

        return $this->report('Billing & Invoice Report', ['Invoice', 'Client', 'Project', 'Subtotal', 'GST %', 'GST Amount', 'Final Amount', 'Payment Status', 'Invoice Date', 'Due Date'], $rows);
    }

    private function paymentsReport(array $filters): array
    {
        $rows = Payment::with('invoice.project.client')
            ->whereHas('invoice', fn ($query) => $this->applyInvoiceFilters($query, $filters))
            ->when($filters['start_date'] ?? null, fn ($query, $date) => $query->whereDate('payment_date', '>=', $date))
            ->when($filters['end_date'] ?? null, fn ($query, $date) => $query->whereDate('payment_date', '<=', $date))
            ->latest('payment_date')
            ->get()
            ->map(fn (Payment $payment) => [
                $payment->invoice->invoice_number ?? 'INV-' . str_pad($payment->invoice_id, 4, '0', STR_PAD_LEFT),
                $payment->invoice->client->name ?? '-',
                $payment->invoice->project->project_name ?? '-',
                $this->money($payment->amount_paid),
                $payment->payment_method ?? '-',
                $this->date($payment->payment_date),
                $payment->notes ?? '-',
            ]);

        return $this->report('Payment Report', ['Invoice', 'Client', 'Project', 'Paid Amount', 'Method', 'Payment Date', 'Notes'], $rows);
    }

    private function agreementsReport(array $filters): array
    {
        $visibleProjectIds = $this->visibleProjectIds();

        $rows = Agreement::with(['client', 'project'])
            ->whereIn('project_id', $visibleProjectIds)
            ->when($filters['project_id'] ?? null, fn ($query, $id) => $query->where('project_id', $id))
            ->when($filters['client_id'] ?? null, fn ($query, $id) => $query->where('client_id', $id))
            ->when($filters['status'] ?? null, fn ($query, $status) => $query->where('status', $status))
            ->when($filters['start_date'] ?? null, fn ($query, $date) => $query->whereDate('agreement_date', '>=', $date))
            ->when($filters['end_date'] ?? null, fn ($query, $date) => $query->whereDate('agreement_date', '<=', $date))
            ->latest('agreement_date')
            ->get()
            ->map(fn (Agreement $agreement) => [
                $agreement->title,
                $agreement->client->name ?? '-',
                $agreement->project->project_name ?? '-',
                $agreement->agreement_type ?? '-',
                $agreement->status ?? '-',
                $agreement->is_signed ? 'Signed' : 'Unsigned',
                $this->money($agreement->contract_value),
                $this->date($agreement->agreement_date),
            ]);

        return $this->report('Agreement Report', ['Title', 'Client', 'Project', 'Type', 'Status', 'Signed', 'Value', 'Date'], $rows);
    }

    private function changeRequestsReport(array $filters): array
    {
        $visibleProjectIds = $this->visibleProjectIds();

        $rows = ChangeRequest::with(['client', 'project', 'requester', 'reviewer'])
            ->whereIn('project_id', $visibleProjectIds)
            ->when($filters['project_id'] ?? null, fn ($query, $id) => $query->where('project_id', $id))
            ->when($filters['client_id'] ?? null, fn ($query, $id) => $query->where('client_id', $id))
            ->when($filters['status'] ?? null, fn ($query, $status) => $query->where('status', $status))
            ->when($filters['user_id'] ?? null, fn ($query, $id) => $query->where('requested_by', $id))
            ->when($filters['role'] ?? null, fn ($query, $role) => $query->whereHas('requester', fn ($userQuery) => $userQuery->where('role', $role)))
            ->when($filters['start_date'] ?? null, fn ($query, $date) => $query->whereDate('requested_date', '>=', $date))
            ->when($filters['end_date'] ?? null, fn ($query, $date) => $query->whereDate('requested_date', '<=', $date))
            ->latest('requested_date')
            ->get()
            ->map(fn (ChangeRequest $request) => [
                'CR' . str_pad($request->id, 4, '0', STR_PAD_LEFT),
                $request->title,
                $request->client->name ?? '-',
                $request->project->project_name ?? '-',
                $request->status,
                $request->requester->name ?? '-',
                $request->reviewer->name ?? '-',
                $this->date($request->requested_date),
            ]);

        return $this->report('Change Request Report', ['ID', 'Title', 'Client', 'Project', 'Status', 'Requested By', 'Reviewed By', 'Date'], $rows);
    }

    private function financialReport(array $filters): array
    {
        $visibleProjectIds = $this->visibleProjectIds();
        $invoices = $this->invoiceQuery($filters)->with('payments')->get();
        $payments = Payment::whereHas('invoice', fn ($query) => $this->applyInvoiceFilters($query, $filters))
            ->when($filters['start_date'] ?? null, fn ($query, $date) => $query->whereDate('payment_date', '>=', $date))
            ->when($filters['end_date'] ?? null, fn ($query, $date) => $query->whereDate('payment_date', '<=', $date))
            ->get();
        $costs = ProjectCost::query()
            ->whereIn('project_id', $visibleProjectIds)
            ->when($filters['project_id'] ?? null, fn ($query, $id) => $query->where('project_id', $id))
            ->when($filters['start_date'] ?? null, fn ($query, $date) => $query->whereDate('cost_date', '>=', $date))
            ->when($filters['end_date'] ?? null, fn ($query, $date) => $query->whereDate('cost_date', '<=', $date))
            ->get();

        $billed = (float) $invoices->sum('amount');
        $received = (float) $payments->sum('amount_paid');
        $costTotal = (float) $costs->sum('amount');
        $outstanding = max($billed - $received, 0);
        $profit = $received - $costTotal;

        return $this->report('Financial Summary Report', ['Metric', 'Amount'], collect([
            ['Total Billed', $this->money($billed)],
            ['Revenue Received', $this->money($received)],
            ['Project Costs', $this->money($costTotal)],
            ['Outstanding Dues', $this->money($outstanding)],
            ['Net Profit / Loss', $this->money($profit)],
        ]));
    }

    private function handoverReport(array $filters): array
    {
        $visibleProjectIds = $this->visibleProjectIds();

        $rows = Handover::with(['client', 'project'])
            ->whereIn('project_id', $visibleProjectIds)
            ->when($filters['project_id'] ?? null, fn ($query, $id) => $query->where('project_id', $id))
            ->when($filters['client_id'] ?? null, fn ($query, $id) => $query->where('client_id', $id))
            ->when($filters['status'] ?? null, fn ($query, $status) => $query->where('checklist_status', $status))
            ->when($filters['start_date'] ?? null, fn ($query, $date) => $query->whereDate('handover_date', '>=', $date))
            ->when($filters['end_date'] ?? null, fn ($query, $date) => $query->whereDate('handover_date', '<=', $date))
            ->latest('handover_date')
            ->get()
            ->map(fn (Handover $handover) => [
                $handover->project->project_name ?? '-',
                $handover->client->name ?? '-',
                $handover->checklist_status ?? '-',
                $handover->certificate_issued ? 'Issued' : 'Pending',
                $handover->warranty_period ?? '-',
                $this->date($handover->handover_date),
            ]);

        return $this->report('Handover Status Report', ['Project', 'Client', 'Checklist Status', 'Certificate', 'Warranty', 'Handover Date'], $rows);
    }

    private function invoiceQuery(array $filters)
    {
        return Invoice::with(['client', 'project', 'payments'])
            ->tap(fn ($query) => $this->applyInvoiceFilters($query, $filters));
    }

    private function applyInvoiceFilters($query, array $filters): void
    {
        $visibleProjectIds = $this->visibleProjectIds();

        $query
            ->whereIn('project_id', $visibleProjectIds)
            ->when($filters['project_id'] ?? null, fn ($query, $id) => $query->where('project_id', $id))
            ->when($filters['client_id'] ?? null, fn ($query, $id) => $query->where('client_id', $id))
            ->when($filters['payment_status'] ?? null, fn ($query, $status) => $query->where('payment_status', $status))
            ->when($filters['start_date'] ?? null, fn ($query, $date) => $query->whereDate('invoice_date', '>=', $date))
            ->when($filters['end_date'] ?? null, fn ($query, $date) => $query->whereDate('invoice_date', '<=', $date));
    }

    private function analytics(): array
    {
        $user = Auth::user();
        $base = Project::visibleTo($user);

        $totalProjects     = (clone $base)->count();
        $activeProjects    = (clone $base)->where('status', '!=', 'Completed')->count();
        $completedProjects = (clone $base)->where('status', 'Completed')->count();
        $visibleProjectIds = $this->visibleProjectIds();
        $pendingPayments   = Invoice::whereIn('project_id', $visibleProjectIds)->where('payment_status', 'Pending')->sum('amount');
        $revenue           = Payment::whereHas('invoice', fn ($query) => $query->whereIn('project_id', $visibleProjectIds))->sum('amount_paid');

        // Project status breakdown for chart
        $projectStatusCounts = [
            'Planning'    => (clone $base)->where('status', 'Planning')->count(),
            'In Progress' => (clone $base)->whereIn('status', ['In Progress', 'Ongoing'])->count(),
            'Completed'   => (clone $base)->where('status', 'Completed')->count(),
            'On Hold'     => (clone $base)->whereIn('status', ['On Hold', 'Pending'])->count(),
            'Cancelled'   => (clone $base)->where('status', 'Cancelled')->count(),
        ];

        return compact(
            'totalProjects', 'activeProjects', 'completedProjects',
            'pendingPayments', 'revenue', 'projectStatusCounts'
        );
    }

    private function filterData(): array
    {
        $user = Auth::user();
        $visibleClientIds = Project::visibleTo($user)->pluck('client_id')->filter()->unique();

        return [
            'projects' => Project::visibleTo($user)->orderBy('project_name')->get(),
            'clients'  => Client::when(
                !in_array($user->role, [User::ROLE_ADMIN, User::ROLE_ACCOUNTANT]),
                fn ($query) => $query->whereIn('id', $visibleClientIds)
            )->orderBy('name')->get(),
            'users'    => User::orderBy('name')->get(),
            'roles'    => User::roles(),
            'statuses' => [
                'Planning', 'In Progress', 'Completed', 'Pending', 'Approved', 'Rejected', 'Signed', 'Draft',
                'Open', 'Closed', 'Issued', 'Not Started',
            ],
        ];
    }

    private function report(string $title, array $headers, Collection $rows): array
    {
        return [
            'title' => $title,
            'headers' => $headers,
            'rows' => $rows,
            'generated_at' => now(),
        ];
    }

    private function excelContent(array $report): string
    {
        return view('pages.reports.export_excel', compact('report'))->render();
    }

    private function pdfContent(array $report): string
    {
        $lines = array_merge(
            [$report['title'], 'Generated: ' . $report['generated_at']->format('d M Y h:i A'), ''],
            [implode(' | ', $report['headers'])],
            $report['rows']->map(fn ($row) => implode(' | ', array_map(fn ($cell) => (string) $cell, $row)))->all()
        );

        $text = implode("\n", array_map(fn ($line) => substr($line, 0, 110), $lines));
        $stream = "BT /F1 9 Tf 40 780 Td 12 TL (" . $this->pdfEscape($text) . ") Tj ET";
        $objects = [
            "1 0 obj << /Type /Catalog /Pages 2 0 R >> endobj",
            "2 0 obj << /Type /Pages /Kids [3 0 R] /Count 1 >> endobj",
            "3 0 obj << /Type /Page /Parent 2 0 R /MediaBox [0 0 612 792] /Resources << /Font << /F1 4 0 R >> >> /Contents 5 0 R >> endobj",
            "4 0 obj << /Type /Font /Subtype /Type1 /BaseFont /Courier >> endobj",
            "5 0 obj << /Length " . strlen($stream) . " >> stream\n{$stream}\nendstream endobj",
        ];

        $pdf = "%PDF-1.4\n";
        $offsets = [0];
        foreach ($objects as $object) {
            $offsets[] = strlen($pdf);
            $pdf .= $object . "\n";
        }

        $xref = strlen($pdf);
        $pdf .= "xref\n0 " . (count($objects) + 1) . "\n0000000000 65535 f \n";
        for ($i = 1; $i <= count($objects); $i++) {
            $pdf .= str_pad((string) $offsets[$i], 10, '0', STR_PAD_LEFT) . " 00000 n \n";
        }

        return $pdf . "trailer << /Size " . (count($objects) + 1) . " /Root 1 0 R >>\nstartxref\n{$xref}\n%%EOF";
    }

    private function pdfEscape(string $text): string
    {
        return str_replace(["\\", "(", ")", "\n"], ["\\\\", "\\(", "\\)", ") Tj T* ("], $text);
    }

    private function money($amount): string
    {
        return 'Rs ' . number_format((float) $amount, 2);
    }

    private function date($date): string
    {
        return $date ? $date->format('d M Y') : '-';
    }

    private function employeeAssignmentsReport(array $filters): array
    {
        $visibleProjectIds = $this->visibleProjectIds();

        $rows = \App\Models\ProjectEmployee::with(['project', 'employee', 'assignedBy'])
            ->whereIn('project_id', $visibleProjectIds)
            ->when($filters['project_id'] ?? null, fn ($query, $id) => $query->where('project_id', $id))
            ->when($filters['user_id'] ?? null, fn ($query, $id) => $query->where('employee_id', $id))
            ->when($filters['status'] ?? null, fn ($query, $status) => $query->where('status', $status))
            ->when($filters['start_date'] ?? null, fn ($query, $date) => $query->whereDate('assigned_date', '>=', $date))
            ->when($filters['end_date'] ?? null, fn ($query, $date) => $query->whereDate('assigned_date', '<=', $date))
            ->latest('assigned_date')
            ->get()
            ->map(fn (\App\Models\ProjectEmployee $assignment) => [
                $assignment->project->project_name ?? '-',
                $assignment->employee->name ?? '-',
                $assignment->assignment_role ?? '-',
                $assignment->assignedBy->name ?? '-',
                $this->date($assignment->assigned_date),
                $assignment->status ?? '-',
                $assignment->assignment_notes ?? '-',
            ]);

        return $this->report('Employee Assignments Report', ['Project', 'Employee', 'Role / Responsibility', 'Assigned By', 'Date', 'Status', 'Notes'], $rows);
    }

    private function visibleProjectIds(): Collection
    {
        return Project::visibleTo(Auth::user())->pluck('id');
    }
}
