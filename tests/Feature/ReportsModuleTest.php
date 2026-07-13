<?php

namespace Tests\Feature;

use App\Models\Client;
use App\Models\Invoice;
use App\Models\Payment;
use App\Models\Project;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ReportsModuleTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_view_reports_with_analytics(): void
    {
        $admin = User::factory()->create([
            'role' => User::ROLE_ADMIN,
            'status' => User::STATUS_ACTIVE,
        ]);
        $this->financeFixture();

        $this->actingAs($admin)
            ->get(route('reports.index', ['type' => 'projects']))
            ->assertOk()
            ->assertSee('Reports & Exports', false)
            ->assertSee('Total Projects')
            ->assertSee('Report Project');
    }

    public function test_reports_export_excel_and_pdf(): void
    {
        $accountant = User::factory()->create([
            'role' => User::ROLE_ACCOUNTANT,
            'status' => User::STATUS_ACTIVE,
        ]);
        $this->financeFixture();

        $this->actingAs($accountant)
            ->get(route('reports.export', ['format' => 'excel', 'type' => 'billing']))
            ->assertOk()
            ->assertHeader('Content-Type', 'application/vnd.ms-excel; charset=UTF-8');

        $this->actingAs($accountant)
            ->get(route('reports.export', ['format' => 'pdf', 'type' => 'financial']))
            ->assertOk()
            ->assertHeader('Content-Type', 'application/pdf');
    }

    public function test_print_view_is_available(): void
    {
        $manager = User::factory()->create([
            'role' => User::ROLE_PROJECT_MANAGER,
            'status' => User::STATUS_ACTIVE,
        ]);
        $this->financeFixture();

        $this->actingAs($manager)
            ->get(route('reports.print', ['type' => 'payments']))
            ->assertOk()
            ->assertSee('Payment Report')
            ->assertSee('Print Report');
    }

    public function test_reports_respect_role_permissions(): void
    {
        $employee = User::factory()->create([
            'role' => User::ROLE_EMPLOYEE,
            'status' => User::STATUS_ACTIVE,
        ]);

        $this->actingAs($employee)
            ->get(route('reports.index', ['type' => 'financial']))
            ->assertForbidden();
    }

    private function financeFixture(): void
    {
        $client = Client::create([
            'name' => 'Report Client',
            'email' => uniqid('report-client') . '@example.com',
        ]);

        $project = Project::create([
            'project_name' => 'Report Project',
            'client_id' => $client->id,
            'status' => 'In Progress',
            'budget' => 50000,
            'start_date' => '2026-05-01',
        ]);

        $invoice = Invoice::create([
            'project_id' => $project->id,
            'client_id' => $client->id,
            'invoice_number' => 'INV-REPORT-001',
            'amount' => 25000,
            'payment_status' => 'Pending',
            'invoice_date' => '2026-05-10',
            'due_date' => '2026-05-25',
        ]);

        Payment::create([
            'invoice_id' => $invoice->id,
            'amount_paid' => 10000,
            'payment_date' => '2026-05-12',
            'payment_method' => 'Cash',
        ]);
    }
}
