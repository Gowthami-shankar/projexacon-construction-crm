<?php

namespace Tests\Feature;

use App\Models\Client;
use App\Models\Project;
use App\Models\ProjectEmployee;
use App\Models\SiteUpdate;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DailyUpdatesRBACModuleTest extends TestCase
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

    protected function createSiteManagerUser(string $email = 'sitemanager@example.com'): User
    {
        return User::create([
            'name' => 'Site Manager User',
            'email' => $email,
            'password' => 'password',
            'role' => User::ROLE_SITE_MANAGER,
            'status' => User::STATUS_ACTIVE,
        ]);
    }

    protected function createProjectManagerUser(string $email = 'pm@example.com'): User
    {
        return User::create([
            'name' => 'Project Manager User',
            'email' => $email,
            'password' => 'password',
            'role' => User::ROLE_PROJECT_MANAGER,
            'status' => User::STATUS_ACTIVE,
        ]);
    }

    protected function createClientUser(string $email = 'client@example.com'): User
    {
        return User::create([
            'name' => 'Client User',
            'email' => $email,
            'password' => 'password',
            'role' => User::ROLE_CLIENT,
            'status' => User::STATUS_ACTIVE,
        ]);
    }

    protected function setupProject(User $siteManager = null)
    {
        $unique = uniqid();
        $client = Client::create([
            'name' => 'Client ' . $unique,
            'email' => 'client_' . $unique . '@example.com',
            'phone' => '1234567890',
            'address' => 'Test Address',
        ]);

        return Project::create([
            'project_name' => 'Test Project ' . $unique,
            'client_id' => $client->id,
            'status' => 'In Progress',
            'progress' => 30,
            'site_manager_id' => $siteManager ? $siteManager->id : null,
        ]);
    }

    public function test_employee_can_only_see_daily_updates_for_assigned_projects()
    {
        $employee = $this->createEmployeeUser();
        $assignedProject = $this->setupProject();
        $unassignedProject = $this->setupProject();
        $unassignedProject->update(['project_name' => 'Unassigned Project']);

        ProjectEmployee::create([
            'project_id' => $assignedProject->id,
            'employee_id' => $employee->id,
            'assignment_role' => 'Site Engineer',
            'assigned_date' => now()->toDateString(),
            'status' => 'Active',
        ]);

        $update1 = SiteUpdate::create([
            'project_id' => $assignedProject->id,
            'engineer_id' => $employee->id,
            'update_date' => now()->toDateString(),
            'work_done' => 'Assigned project work done.',
            'status' => 'Ongoing',
            'approval_status' => 'Pending',
        ]);

        $update2 = SiteUpdate::create([
            'project_id' => $unassignedProject->id,
            'engineer_id' => $employee->id,
            'update_date' => now()->toDateString(),
            'work_done' => 'Unassigned project work done.',
            'status' => 'Ongoing',
            'approval_status' => 'Pending',
        ]);

        $response = $this->actingAs($employee)->get(route('site_updates.daily'));
        $response->assertStatus(200);
        $response->assertSee('Assigned project work done.');
        $response->assertDontSee('Unassigned project work done.');
    }

    public function test_employee_can_create_daily_update_for_assigned_project()
    {
        $employee = $this->createEmployeeUser();
        $project = $this->setupProject();

        ProjectEmployee::create([
            'project_id' => $project->id,
            'employee_id' => $employee->id,
            'assignment_role' => 'Site Engineer',
            'assigned_date' => now()->toDateString(),
            'status' => 'Active',
        ]);

        $response = $this->actingAs($employee)->post(route('site_updates.daily.store'), [
            'project_id' => $project->id,
            'update_date' => now()->toDateString(),
            'work_done' => 'Excavation completed.',
            'status' => 'Ongoing',
        ]);

        $response->assertRedirect(route('site_updates.daily'));
        $this->assertDatabaseHas('site_updates', [
            'project_id' => $project->id,
            'work_done' => 'Excavation completed.',
            'engineer_id' => $employee->id,
            'approval_status' => 'Pending',
        ]);
    }

    public function test_employee_can_edit_own_update_before_approval()
    {
        $employee = $this->createEmployeeUser();
        $project = $this->setupProject();

        ProjectEmployee::create([
            'project_id' => $project->id,
            'employee_id' => $employee->id,
            'assignment_role' => 'Site Engineer',
            'assigned_date' => now()->toDateString(),
            'status' => 'Active',
        ]);

        $update = SiteUpdate::create([
            'project_id' => $project->id,
            'engineer_id' => $employee->id,
            'update_date' => now()->toDateString(),
            'work_done' => 'Initial work description.',
            'status' => 'Ongoing',
            'approval_status' => 'Pending',
        ]);

        $response = $this->actingAs($employee)->put(route('site_updates.daily.update', $update), [
            'project_id' => $project->id,
            'update_date' => now()->toDateString(),
            'work_done' => 'Updated work description.',
            'status' => 'Completed',
        ]);

        $response->assertRedirect(route('site_updates.daily'));
        $this->assertDatabaseHas('site_updates', [
            'id' => $update->id,
            'work_done' => 'Updated work description.',
            'status' => 'Completed',
        ]);
    }

    public function test_employee_cannot_edit_own_update_after_approval()
    {
        $employee = $this->createEmployeeUser();
        $project = $this->setupProject();

        ProjectEmployee::create([
            'project_id' => $project->id,
            'employee_id' => $employee->id,
            'assignment_role' => 'Site Engineer',
            'assigned_date' => now()->toDateString(),
            'status' => 'Active',
        ]);

        $update = SiteUpdate::create([
            'project_id' => $project->id,
            'engineer_id' => $employee->id,
            'update_date' => now()->toDateString(),
            'work_done' => 'Initial work description.',
            'status' => 'Ongoing',
            'approval_status' => 'Approved',
        ]);

        $response = $this->actingAs($employee)->put(route('site_updates.daily.update', $update), [
            'project_id' => $project->id,
            'update_date' => now()->toDateString(),
            'work_done' => 'Updated work description.',
            'status' => 'Completed',
        ]);

        $response->assertStatus(403);
    }

    public function test_site_manager_can_approve_updates_for_assigned_project_with_remarks()
    {
        $sm = $this->createSiteManagerUser();
        $project = $this->setupProject($sm);
        $employee = $this->createEmployeeUser();

        $update = SiteUpdate::create([
            'project_id' => $project->id,
            'engineer_id' => $employee->id,
            'update_date' => now()->toDateString(),
            'work_done' => 'Work description.',
            'status' => 'Ongoing',
            'approval_status' => 'Pending',
        ]);

        $response = $this->actingAs($sm)->post(route('site_updates.daily.approve', $update), [
            'remarks' => 'Good work, approved.',
        ]);

        $response->assertRedirect(route('site_updates.daily'));
        $this->assertDatabaseHas('site_updates', [
            'id' => $update->id,
            'approval_status' => 'Approved',
            'remarks' => 'Good work, approved.',
        ]);
    }

    public function test_site_manager_cannot_approve_updates_for_unassigned_projects()
    {
        $sm = $this->createSiteManagerUser();
        $project = $this->setupProject(); // unassigned
        $employee = $this->createEmployeeUser();

        $update = SiteUpdate::create([
            'project_id' => $project->id,
            'engineer_id' => $employee->id,
            'update_date' => now()->toDateString(),
            'work_done' => 'Work description.',
            'status' => 'Ongoing',
            'approval_status' => 'Pending',
        ]);

        $response = $this->actingAs($sm)->post(route('site_updates.daily.approve', $update), [
            'remarks' => 'Unauthorized approval.',
        ]);

        $response->assertStatus(403);
    }

    public function test_project_manager_can_view_updates_but_cannot_approve_or_edit()
    {
        $pm = $this->createProjectManagerUser();
        $project = $this->setupProject();
        $project->update(['assigned_project_manager_id' => $pm->id]);

        $employee = $this->createEmployeeUser();

        $update = SiteUpdate::create([
            'project_id' => $project->id,
            'engineer_id' => $employee->id,
            'update_date' => now()->toDateString(),
            'work_done' => 'Important updates.',
            'status' => 'Ongoing',
            'approval_status' => 'Pending',
        ]);

        // View checks
        $response = $this->actingAs($pm)->get(route('site_updates.daily'));
        $response->assertStatus(200);
        $response->assertSee('Important updates.');

        // Edit check
        $response = $this->actingAs($pm)->put(route('site_updates.daily.update', $update), [
            'project_id' => $project->id,
            'update_date' => now()->toDateString(),
            'work_done' => 'Hack update.',
            'status' => 'Completed',
        ]);
        $response->assertStatus(403);

        // Approve check
        $response = $this->actingAs($pm)->post(route('site_updates.daily.approve', $update), [
            'remarks' => 'Hack approve.',
        ]);
        $response->assertStatus(403);
    }

    public function test_client_cannot_access_daily_updates()
    {
        $client = $this->createClientUser();
        $project = $this->setupProject();

        $response = $this->actingAs($client)->get(route('site_updates.daily'));
        $response->assertStatus(403);
    }
}
