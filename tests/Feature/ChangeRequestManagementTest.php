<?php

namespace Tests\Feature;

use App\Models\ChangeRequest;
use App\Models\Client;
use App\Models\Project;
use App\Models\ProjectEmployee;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ChangeRequestManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_allowed_roles_can_create_change_request(): void
    {
        $employee = User::factory()->create([
            'role' => User::ROLE_EMPLOYEE,
            'status' => User::STATUS_ACTIVE,
        ]);
        [$client, $project] = $this->projectWithClient();
        $this->assign($employee, $project);

        $this->actingAs($employee)
            ->post(route('change_requests.store'), [
                'client_id' => $client->id,
                'project_id' => $project->id,
                'title' => 'Add parking space',
                'description' => 'Client requested one extra parking bay.',
                'requested_date' => now()->format('Y-m-d'),
                'priority' => 'High',
                'status' => ChangeRequest::STATUS_PENDING,
                'notes' => 'Discussed during site visit.',
            ])
            ->assertRedirect(route('change_requests.index'));

        $this->assertDatabaseHas('change_requests', [
            'title' => 'Add parking space',
            'client_id' => $client->id,
            'project_id' => $project->id,
            'requested_by' => $employee->id,
            'priority' => 'High',
            'status' => ChangeRequest::STATUS_PENDING,
        ]);
    }

    public function test_project_manager_can_approve_and_reject_change_request(): void
    {
        $manager = User::factory()->create([
            'role' => User::ROLE_PROJECT_MANAGER,
            'status' => User::STATUS_ACTIVE,
        ]);
        $changeRequest = $this->changeRequest($manager);

        $this->actingAs($manager)
            ->post(route('change_requests.approve', $changeRequest))
            ->assertRedirect(route('change_requests.index'));

        $this->assertDatabaseHas('change_requests', [
            'id' => $changeRequest->id,
            'status' => ChangeRequest::STATUS_APPROVED,
            'reviewed_by' => $manager->id,
        ]);

        $this->actingAs($manager)
            ->post(route('change_requests.reject', $changeRequest))
            ->assertRedirect(route('change_requests.index'));

        $this->assertDatabaseHas('change_requests', [
            'id' => $changeRequest->id,
            'status' => ChangeRequest::STATUS_REJECTED,
            'reviewed_by' => $manager->id,
        ]);
    }

    public function test_accountant_cannot_access_change_requests(): void
    {
        $accountant = User::factory()->create([
            'role' => User::ROLE_ACCOUNTANT,
            'status' => User::STATUS_ACTIVE,
        ]);

        $this->actingAs($accountant)
            ->get(route('change_requests.index'))
            ->assertForbidden();
    }

    public function test_employee_cannot_approve_change_request(): void
    {
        $employee = User::factory()->create([
            'role' => User::ROLE_EMPLOYEE,
            'status' => User::STATUS_ACTIVE,
        ]);
        $changeRequest = $this->changeRequest();

        $this->actingAs($employee)
            ->post(route('change_requests.approve', $changeRequest))
            ->assertForbidden();
    }

    private function projectWithClient(?User $manager = null): array
    {
        $client = Client::create([
            'name' => 'Test Client',
            'email' => uniqid('client') . '@example.com',
        ]);

        $project = Project::create([
            'project_name' => 'Villa Project',
            'client_id' => $client->id,
            'status' => 'In Progress',
            'assigned_project_manager_id' => $manager?->id,
        ]);

        return [$client, $project];
    }

    private function changeRequest(?User $manager = null): ChangeRequest
    {
        [$client, $project] = $this->projectWithClient($manager);

        return ChangeRequest::create([
            'client_id' => $client->id,
            'project_id' => $project->id,
            'title' => 'Extra balcony design',
            'description' => 'Add an additional balcony extension.',
            'requested_date' => now(),
            'status' => ChangeRequest::STATUS_PENDING,
        ]);
    }

    private function assign(User $user, Project $project): void
    {
        ProjectEmployee::create([
            'project_id' => $project->id,
            'employee_id' => $user->id,
            'assignment_role' => 'Assigned Role',
            'assigned_date' => now()->toDateString(),
            'status' => 'Active',
        ]);
    }
}
