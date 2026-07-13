<?php

namespace App\Http\Controllers;

use App\Models\Invoice;
use App\Models\Payment;
use App\Models\Project;
use App\Models\ProjectCost;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AccountantController extends Controller
{
    public function index(Request $request)
    {
        $filters = $request->validate([
            'project_id' => ['nullable', 'exists:projects,id'],
            'start_date' => ['nullable', 'date'],
            'end_date' => ['nullable', 'date', 'after_or_equal:start_date'],
        ]);

        $user = Auth::user();
        $projects = Project::visibleTo($user)->with('client')->orderBy('project_name')->get();
        $visibleProjectIds = $projects->pluck('id');
        $projectId = $filters['project_id'] ?? null;
        $startDate = $filters['start_date'] ?? null;
        $endDate = $filters['end_date'] ?? null;

        $invoices = Invoice::with(['project.client', 'client', 'payments'])
            ->whereIn('project_id', $visibleProjectIds)
            ->when($projectId, fn ($query) => $query->where('project_id', $projectId))
            ->when($startDate, fn ($query) => $query->whereDate('invoice_date', '>=', $startDate))
            ->when($endDate, fn ($query) => $query->whereDate('invoice_date', '<=', $endDate))
            ->latest('invoice_date')
            ->get();

        $payments = Payment::with('invoice.project.client')
            ->whereHas('invoice', fn ($query) => $query->whereIn('project_id', $visibleProjectIds)->when($projectId, fn ($invoiceQuery) => $invoiceQuery->where('project_id', $projectId)))
            ->when($startDate, fn ($query) => $query->whereDate('payment_date', '>=', $startDate))
            ->when($endDate, fn ($query) => $query->whereDate('payment_date', '<=', $endDate))
            ->latest('payment_date')
            ->get();

        $costs = ProjectCost::with(['project.client', 'creator'])
            ->whereIn('project_id', $visibleProjectIds)
            ->when($projectId, fn ($query) => $query->where('project_id', $projectId))
            ->when($startDate, fn ($query) => $query->whereDate('cost_date', '>=', $startDate))
            ->when($endDate, fn ($query) => $query->whereDate('cost_date', '<=', $endDate))
            ->latest('cost_date')
            ->get();

        $projectReports = $this->projectReports($projects, $projectId, $startDate, $endDate);

        $totalBilled = (float) $invoices->sum('amount');
        $totalRevenue = (float) $payments->sum('amount_paid');
        $totalCosts = (float) $costs->sum('amount');
        $outstandingDues = max($totalBilled - $this->paidForInvoices($invoices), 0);
        $netProfit = $totalRevenue - $totalCosts;

        $reconciliation = $invoices->map(function (Invoice $invoice) {
            $paid = (float) $invoice->payments->sum('amount_paid');
            $amount = (float) $invoice->amount;

            return [
                'invoice' => $invoice,
                'paid' => $paid,
                'balance' => max($amount - $paid, 0),
                'status' => $paid >= $amount ? 'Reconciled' : ($invoice->due_date && $invoice->due_date->isBefore(now()->startOfDay()) ? 'Overdue' : 'Pending'),
            ];
        });

        $chartData = [
            'revenue' => $totalRevenue,
            'costs' => $totalCosts,
            'profit' => $netProfit,
            'outstanding' => $outstandingDues,
        ];

        $isSqlite = \Illuminate\Support\Facades\DB::getDriverName() === 'sqlite';
        $paymentSelectRaw = $isSqlite
            ? "strftime('%Y', payment_date) as year, CAST(strftime('%m', payment_date) as integer) as month, SUM(amount_paid) as total"
            : "YEAR(payment_date) as year, MONTH(payment_date) as month, SUM(amount_paid) as total";

        // 1. 12-Month Payment Collections History Sparkline
        $twelveMonthsAgo = now()->subMonths(11)->startOfMonth();
        $monthlyCollections = Payment::where('payment_date', '>=', $twelveMonthsAgo)
            ->whereHas('invoice', fn ($query) => $query->whereIn('project_id', $visibleProjectIds))
            ->selectRaw($paymentSelectRaw)
            ->groupBy('year', 'month')
            ->get()
            ->keyBy(function ($item) {
                return $item->year . '-' . (int)$item->month;
            });

        $collectionLabels = [];
        $collectionData = [];
        for ($i = 11; $i >= 0; $i--) {
            $date = now()->subMonths($i);
            $key = $date->year . '-' . $date->month;
            $collectionLabels[] = $date->format('M Y');
            $collectionData[] = isset($monthlyCollections[$key]) ? (float) $monthlyCollections[$key]->total : 0.0;
        }

        // 2. 6-Month Comparative Revenue vs Outstanding Chart
        $sixMonthsAgo = now()->subMonths(5)->startOfMonth();
        $monthlyPaymentsQuery = Payment::where('payment_date', '>=', $sixMonthsAgo)
            ->whereHas('invoice', fn ($query) => $query->whereIn('project_id', $visibleProjectIds))
            ->selectRaw($paymentSelectRaw)
            ->groupBy('year', 'month')
            ->get()
            ->keyBy(function ($item) { return $item->year . '-' . (int)$item->month; });

        $invoiceSelectRaw = $isSqlite
            ? "strftime('%Y', invoice_date) as year, CAST(strftime('%m', invoice_date) as integer) as month, SUM(amount) as total"
            : "YEAR(invoice_date) as year, MONTH(invoice_date) as month, SUM(amount) as total";

        $monthlyInvoicesQuery = Invoice::where('invoice_date', '>=', $sixMonthsAgo)
            ->whereIn('project_id', $visibleProjectIds)
            ->selectRaw($invoiceSelectRaw)
            ->groupBy('year', 'month')
            ->get()
            ->keyBy(function ($item) { return $item->year . '-' . (int)$item->month; });

        $revenueVsOutstandingLabels = [];
        $revenueChartData = [];
        $outstandingChartData = [];

        for ($i = 5; $i >= 0; $i--) {
            $date = now()->subMonths($i);
            $key = $date->year . '-' . (int)$date->month;
            $revenueVsOutstandingLabels[] = $date->format('M Y');
            
            $rev = isset($monthlyPaymentsQuery[$key]) ? (float) $monthlyPaymentsQuery[$key]->total : 0.0;
            $inv = isset($monthlyInvoicesQuery[$key]) ? (float) $monthlyInvoicesQuery[$key]->total : 0.0;
            
            $revenueChartData[] = $rev;
            $outstandingChartData[] = max($inv - $rev, 0.0);
        }

        // 3. Invoice Status breakdowns
        $invoicePaidCount = $invoices->where('payment_status', 'Paid')->count();
        $invoiceOverdueCount = $invoices->filter(function ($invoice) {
            return $invoice->payment_status !== 'Paid' && $invoice->due_date !== null && $invoice->due_date->isBefore(now()->startOfDay());
        })->count();
        $invoicePendingCount = $invoices->filter(function ($invoice) {
            return $invoice->payment_status !== 'Paid' && ($invoice->due_date === null || $invoice->due_date->isAfter(now()) || $invoice->due_date->isToday());
        })->count();
        $invoiceCancelledCount = $invoices->where('payment_status', 'Cancelled')->count();

        // 4. Financial Health scorecards
        $collectionRate = $totalBilled > 0 ? round(($totalRevenue / $totalBilled) * 100, 1) : 0;
        $collectionRate = min(100, $collectionRate);
        $outstandingRate = $totalBilled > 0 ? round(($outstandingDues / $totalBilled) * 100, 1) : 0;
        $outstandingRate = min(100, $outstandingRate);
        $profitMargin = $totalRevenue > 0 ? round(($netProfit / $totalRevenue) * 100, 1) : 0;
        $paymentRecoveryScore = max(0, 100 - $outstandingRate);

        $financialHealth = [
            'collectionRate' => $collectionRate,
            'outstandingRate' => $outstandingRate,
            'profitMargin' => $profitMargin,
            'recoveryScore' => $paymentRecoveryScore,
        ];

        // 5. Financial Rankings
        $highestRevenueProj = $projectReports->sortByDesc('paid')->first();
        $highestProfitProj = $projectReports->sortByDesc('profit')->first();
        $largestOutstandingInvoice = $reconciliation->sortByDesc('balance')->first();

        $clientPaymentsGrouped = [];
        foreach ($payments as $p) {
            $cName = $p->invoice->client->name ?? ($p->invoice->project->client->name ?? 'N/A');
            if ($cName !== 'N/A') {
                $clientPaymentsGrouped[$cName] = ($clientPaymentsGrouped[$cName] ?? 0) + $p->amount_paid;
            }
        }
        arsort($clientPaymentsGrouped);
        $topClientName = count($clientPaymentsGrouped) > 0 ? key($clientPaymentsGrouped) : 'N/A';
        $topClientPaid = count($clientPaymentsGrouped) > 0 ? current($clientPaymentsGrouped) : 0.0;

        $rankings = [
            'highestRevenueProj' => $highestRevenueProj,
            'highestProfitProj' => $highestProfitProj,
            'largestOutstandingInvoice' => $largestOutstandingInvoice,
            'topClientName' => $topClientName,
            'topClientPaid' => $topClientPaid,
        ];

        // 6. Chronological Financial Activity Feed
        $recentFinancialActivity = collect()
            ->merge(
                Invoice::with('project.client')
                    ->whereIn('project_id', $visibleProjectIds)
                    ->latest('invoice_date')->take(5)->get()->map(function ($inv) {
                    return [
                        'type' => 'invoice',
                        'title' => 'Invoice Created',
                        'icon' => 'bi bi-file-earmark-text',
                        'color' => '#3b82f6',
                        'message' => ($inv->invoice_number ?: 'INV-' . str_pad($inv->id, 4, '0', STR_PAD_LEFT)) . ' for ' . ($inv->project->project_name ?? 'Project') . ' (Rs ' . number_format($inv->amount, 2) . ')',
                        'time' => $inv->invoice_date ?? $inv->created_at,
                    ];
                })
            )
            ->merge(
                Payment::with('invoice.project')
                    ->whereHas('invoice', fn ($query) => $query->whereIn('project_id', $visibleProjectIds))
                    ->latest('payment_date')->take(5)->get()->map(function ($pay) {
                    return [
                        'type' => 'payment',
                        'title' => 'Payment Received',
                        'icon' => 'bi bi-cash-stack',
                        'color' => '#10b981',
                        'message' => 'Rs ' . number_format($pay->amount_paid, 2) . ' received for ' . ($pay->invoice->invoice_number ?: 'INV-' . $pay->invoice_id),
                        'time' => $pay->payment_date ?? $pay->created_at,
                    ];
                })
            )
            ->merge(
                ProjectCost::with('project')
                    ->whereIn('project_id', $visibleProjectIds)
                    ->latest('cost_date')->take(5)->get()->map(function ($cost) {
                    return [
                        'type' => 'cost',
                        'title' => 'Cost Logged',
                        'icon' => 'bi bi-tags',
                        'color' => '#ef4444',
                        'message' => 'Rs ' . number_format($cost->amount, 2) . ' logged under ' . $cost->category . ' (' . ($cost->project->project_name ?? 'Project') . ')',
                        'time' => $cost->cost_date ?? $cost->created_at,
                    ];
                })
            )
            ->sortByDesc('time')
            ->take(6)
            ->values();

        return view('pages.accountant.index', compact(
            'projects',
            'filters',
            'projectReports',
            'reconciliation',
            'costs',
            'totalBilled',
            'totalRevenue',
            'totalCosts',
            'outstandingDues',
            'netProfit',
            'chartData',
            'collectionLabels',
            'collectionData',
            'revenueVsOutstandingLabels',
            'revenueChartData',
            'outstandingChartData',
            'invoicePaidCount',
            'invoiceOverdueCount',
            'invoicePendingCount',
            'invoiceCancelledCount',
            'financialHealth',
            'rankings',
            'recentFinancialActivity'
        ));
    }

    public function storeCost(Request $request)
    {
        $data = $request->validate([
            'project_id' => ['required', 'exists:projects,id'],
            'category' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:1000'],
            'amount' => ['required', 'numeric', 'min:0'],
            'cost_date' => ['required', 'date'],
        ]);

        $data['created_by'] = auth()->id();

        ProjectCost::create($data);

        return redirect()->route('accountant')->with('success', 'Project cost recorded successfully.');
    }

    public function destroyCost(ProjectCost $projectCost)
    {
        $projectCost->delete();

        return redirect()->route('accountant')->with('success', 'Project cost deleted successfully.');
    }

    private function projectReports($projects, ?string $projectId, ?string $startDate, ?string $endDate)
    {
        return $projects
            ->when($projectId, fn ($collection) => $collection->where('id', (int) $projectId))
            ->map(function (Project $project) use ($startDate, $endDate) {
                $invoices = $project->invoices()
                    ->with('payments')
                    ->when($startDate, fn ($query) => $query->whereDate('invoice_date', '>=', $startDate))
                    ->when($endDate, fn ($query) => $query->whereDate('invoice_date', '<=', $endDate))
                    ->get();

                $costs = $project->costs()
                    ->when($startDate, fn ($query) => $query->whereDate('cost_date', '>=', $startDate))
                    ->when($endDate, fn ($query) => $query->whereDate('cost_date', '<=', $endDate))
                    ->sum('amount');

                $billed = (float) $invoices->sum('amount');
                $paid = $this->paidForInvoices($invoices);
                $profit = $paid - (float) $costs;

                return [
                    'project' => $project,
                    'budget' => (float) ($project->budget ?? 0),
                    'billed' => $billed,
                    'paid' => $paid,
                    'costs' => (float) $costs,
                    'outstanding' => max($billed - $paid, 0),
                    'profit' => $profit,
                    'margin' => $paid > 0 ? round(($profit / $paid) * 100, 2) : 0,
                ];
            })
            ->values();
    }

    private function paidForInvoices($invoices): float
    {
        return (float) $invoices->sum(fn (Invoice $invoice) => $invoice->payments->sum('amount_paid'));
    }
}
