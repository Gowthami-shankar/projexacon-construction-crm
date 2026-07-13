<?php

namespace Tests\Feature;

use App\Models\Client;
use App\Models\Project;
use App\Models\ProjectEmployee;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class EmployeeProjectVisibilityTest extends TestCase
{
    use RefreshDatabase;

    protected function createEmployeeUser(string $email = 'employee@example.com'): User
    {
        return User::create([
            'name' => 'Employee User',
            'email' => $email,
            'password' => 'password',
            'role' => User::ROLE_EMPLOYEE,
            'status' => User::STATUS_ACTIVE,
        ]);
    }

    protected function createAdminUser(): User
    {
        return User::create([
            'name' => 'Admin User',
            'email' => 'admin@example.com',
            'password' => 'password',
            'role' => User::ROLE_ADMIN,
            'status' => User::STATUS_ACTIVE,
        ]);
    }

    public function test_employee_can_only_see_assigned_projects_in_index()
    {
        $employee = $this->createEmployeeUser();

        $client = Client::create([
            'name' => 'Client One',
            'email' => 'client@example.com',
            'phone' => '1234567890',
            'address' => 'Test Address',
        ]);

        $project1 = Project::create([
            'project_name' => 'Assigned Project',
            'client_id' => $client->id,
            'status' => 'In Progress',
            'progress' => 30,
        ]);

        $project2 = Project::create([
            'project_name' => 'Unassigned Project',
            'client_id' => $client->id,
            'status' => 'Planning',
            'progress' => 10,
        ]);

        // Assign employee to project1
        ProjectEmployee::create([
            'project_id' => $project1->id,
            'employee_id' => $employee->id,
            'assignment_role' => 'Site Engineer',
            'assigned_date' => now()->toDateString(),
            'status' => 'Active',
        ]);

        $response = $this->actingAs($employee)->get(route('projects.index'));
        $response->assertStatus(200);
        $response->assertSee('Assigned Project');
        $response->assertDontSee('Unassigned Project');
    }

    public function test_employee_empty_state_message()
    {
        $employee = $this->createEmployeeUser();

        $response = $this->actingAs($employee)->get(route('projects.index'));
        $response->assertStatus(200);
        $response->assertSee('No projects have been assigned to you yet.');
    }

    public function test_employee_cannot_view_unassigned_project_details()
    {
        $employee = $this->createEmployeeUser();

        $client = Client::create([
            'name' => 'Client One',
            'email' => 'client@example.com',
            'phone' => '1234567890',
            'address' => 'Test Address',
        ]);

        $project = Project::create([
            'project_name' => 'Unassigned Project',
            'client_id' => $client->id,
            'status' => 'Planning',
            'progress' => 10,
        ]);

        $response = $this->actingAs($employee)->get(route('projects.show', $project));
        $response->assertStatus(403);
    }

    public function test_employee_cannot_submit_daily_update_for_unassigned_project()
    {
        $employee = $this->createEmployeeUser();

        $client = Client::create([
            'name' => 'Client One',
            'email' => 'client@example.com',
            'phone' => '1234567890',
            'address' => 'Test Address',
        ]);

        $project = Project::create([
            'project_name' => 'Unassigned Project',
            'client_id' => $client->id,
            'status' => 'Planning',
            'progress' => 10,
        ]);

        $response = $this->actingAs($employee)->post(route('site_updates.daily.store'), [
            'project_id' => $project->id,
            'update_date' => now()->toDateString(),
            'work_done' => 'Excavation complete.',
            'engineer_id' => $employee->id,
            'status' => 'Ongoing',
        ]);

        $response->assertSessionHasErrors(['project_id']);
    }

    public function test_employee_cannot_report_issue_for_unassigned_project()
    {
        $employee = $this->createEmployeeUser();

        $client = Client::create([
            'name' => 'Client One',
            'email' => 'client@example.com',
            'phone' => '1234567890',
            'address' => 'Test Address',
        ]);

        $project = Project::create([
            'project_name' => 'Unassigned Project',
            'client_id' => $client->id,
            'status' => 'Planning',
            'progress' => 10,
        ]);

        $response = $this->actingAs($employee)->post(route('site_updates.issues.store'), [
            'project_id' => $project->id,
            'issue_title' => 'Material delay',
            'issue_description' => 'Bricks did not arrive.',
            'status' => 'Open',
            'issue_date' => now()->toDateString(),
            'engineer_id' => $employee->id,
        ]);

        $response->assertSessionHasErrors(['project_id']);
    }

    public function test_admin_can_see_all_projects()
    {
        $admin = $this->createAdminUser();

        $client = Client::create([
            'name' => 'Client One',
            'email' => 'client@example.com',
            'phone' => '1234567890',
            'address' => 'Test Address',
        ]);

        Project::create([
            'project_name' => 'Project A',
            'client_id' => $client->id,
            'status' => 'Ongoing',
            'progress' => 20,
        ]);

        Project::create([
            'project_name' => 'Project B',
            'client_id' => $client->id,
            'status' => 'Planning',
            'progress' => 5,
        ]);

        $response = $this->actingAs($admin)->get(route('projects.index'));
        $response->assertStatus(200);
        $response->assertSee('Project A');
        $response->assertSee('Project B');
    }

    public function test_employee_dashboard_shows_assigned_data_only()
    {
        $employee = $this->createEmployeeUser();

        $client = Client::create([
            'name' => 'Client One',
            'email' => 'client@example.com',
            'phone' => '1234567890',
            'address' => 'Test Address',
        ]);

        $project1 = Project::create([
            'project_name' => 'Assigned Project',
            'client_id' => $client->id,
            'status' => 'Ongoing',
            'progress' => 45,
        ]);

        $project2 = Project::create([
            'project_name' => 'Unassigned Project',
            'client_id' => $client->id,
            'status' => 'Ongoing',
            'progress' => 85,
        ]);

        // Assign employee to project1
        ProjectEmployee::create([
            'project_id' => $project1->id,
            'employee_id' => $employee->id,
            'assignment_role' => 'Site Engineer',
            'assigned_date' => now()->toDateString(),
            'status' => 'Active',
        ]);

        // Create a meeting for project1 and project2
        \App\Models\Meeting::create([
            'project_id' => $project1->id,
            'client_id' => $client->id,
            'topic' => 'Assigned Meeting',
            'meeting_date' => now()->addDays(1)->toDateTimeString(),
            'status' => 'Scheduled',
        ]);

        \App\Models\Meeting::create([
            'project_id' => $project2->id,
            'client_id' => $client->id,
            'topic' => 'Unassigned Meeting',
            'meeting_date' => now()->addDays(2)->toDateTimeString(),
            'status' => 'Scheduled',
        ]);

        // Create a work update for project1 and project2
        \App\Models\SiteUpdate::create([
            'project_id' => $project1->id,
            'update_date' => now()->toDateString(),
            'work_done' => 'Assigned Update Done',
            'engineer' => 'Site Engineer',
            'engineer_id' => $employee->id,
            'status' => 'Ongoing',
        ]);

        \App\Models\SiteUpdate::create([
            'project_id' => $project2->id,
            'update_date' => now()->toDateString(),
            'work_done' => 'Unassigned Update Done',
            'engineer' => 'Site Engineer',
            'engineer_id' => $employee->id,
            'status' => 'Ongoing',
        ]);

        $response = $this->actingAs($employee)->get(route('dashboards.employee'));
        $response->assertStatus(200);

        // Verify count metrics
        $response->assertViewHas('assignedProjectsCount', 1);
        $response->assertViewHas('activeProjectsCount', 1);
        $response->assertViewHas('meetingsScheduledCount', 1);

        // Verify that list shows assigned meeting and project, not unassigned ones
        $response->assertSee('Assigned Project');
        $response->assertDontSee('Unassigned Project');

        $response->assertSee('Assigned Meeting');
        $response->assertDontSee('Unassigned Meeting');

        $response->assertSee('Assigned Update Done');
        $response->assertDontSee('Unassigned Update Done');
    }
}

