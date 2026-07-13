<?php

namespace Tests\Feature;

use App\Models\Client;
use App\Models\Invoice;
use App\Models\Payment;
use App\Models\Project;
use App\Models\ProjectCost;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AccountantModuleTest extends TestCase
{
    use RefreshDatabase;

    public function test_accountant_can_view_financial_dashboard_with_calculations(): void
    {
        $accountant = User::factory()->create([
            'role' => User::ROLE_ACCOUNTANT,
            'status' => User::STATUS_ACTIVE,
        ]);

        [$project, $invoice] = $this->financeFixture();
        Payment::create([
            'invoice_id' => $invoice->id,
            'amount_paid' => 60000,
            'payment_date' => '2026-05-10',
            'payment_method' => 'Bank Transfer',
        ]);
        ProjectCost::create([
            'project_id' => $project->id,
            'category' => 'Material',
            'amount' => 25000,
            'cost_date' => '2026-05-11',
        ]);

        $this->actingAs($accountant)
            ->get(route('accountant'))
            ->assertOk()
            ->assertSee('Financial Control Center')
            ->assertSee('Rs 100,000.00')
            ->assertSee('Rs 60,000.00')
            ->assertSee('Rs 40,000.00')
            ->assertSee('Rs 35,000.00');
    }

    public function test_accountant_dashboard_route_loads_financial_module(): void
    {
        $accountant = User::factory()->create([
            'role' => User::ROLE_ACCOUNTANT,
            'status' => User::STATUS_ACTIVE,
        ]);

        $this->actingAs($accountant)
            ->get(route('dashboards.accountant'))
            ->assertOk()
            ->assertSee('Financial Control Center');
    }

    public function test_admin_can_record_and_delete_project_cost(): void
    {
        $admin = User::factory()->create([
            'role' => User::ROLE_ADMIN,
            'status' => User::STATUS_ACTIVE,
        ]);
        [$project] = $this->financeFixture();

        $this->actingAs($admin)
            ->post(route('accountant.costs.store'), [
                'project_id' => $project->id,
                'category' => 'Labor',
                'description' => 'Site labor payment',
                'amount' => 15000,
                'cost_date' => '2026-05-12',
            ])
            ->assertRedirect(route('accountant'));

        $cost = ProjectCost::where('category', 'Labor')->firstOrFail();

        $this->assertDatabaseHas('project_costs', [
            'id' => $cost->id,
            'project_id' => $project->id,
            'amount' => 15000,
            'created_by' => $admin->id,
        ]);

        $this->actingAs($admin)
            ->delete(route('accountant.costs.destroy', $cost))
            ->assertRedirect(route('accountant'));

        $this->assertDatabaseMissing('project_costs', [
            'id' => $cost->id,
        ]);
    }

    public function test_non_accountant_roles_cannot_access_accountant_module(): void
    {
        $employee = User::factory()->create([
            'role' => User::ROLE_EMPLOYEE,
            'status' => User::STATUS_ACTIVE,
        ]);

        $this->actingAs($employee)
            ->get(route('accountant'))
            ->assertForbidden();
    }

    private function financeFixture(): array
    {
        $client = Client::create([
            'name' => 'Finance Client',
            'email' => uniqid('finance-client') . '@example.com',
        ]);

        $project = Project::create([
            'project_name' => 'Finance Project',
            'client_id' => $client->id,
            'budget' => 80000,
            'status' => 'In Progress',
        ]);

        $invoice = Invoice::create([
            'project_id' => $project->id,
            'client_id' => $client->id,
            'invoice_number' => 'INV-FIN-001',
            'amount' => 100000,
            'payment_status' => 'Pending',
            'invoice_date' => '2026-05-09',
            'due_date' => '2026-05-30',
        ]);

        return [$project, $invoice];
    }
}
