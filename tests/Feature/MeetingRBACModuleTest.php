<?php

namespace Tests\Feature;

use App\Models\Client;
use App\Models\Meeting;
use App\Models\Project;
use App\Models\ProjectEmployee;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class MeetingRBACModuleTest extends TestCase
{
    use RefreshDatabase;

    // ─── Helpers ────────────────────────────────────────────────────────────────

    protected function createUser(string $role, string $email = null): User
    {
        return User::create([
            'name'     => ucfirst(strtolower($role)) . ' User',
            'email'    => $email ?? strtolower(str_replace(' ', '_', $role)) . '@test.com',
            'password' => 'password',
            'role'     => $role,
            'status'   => User::STATUS_ACTIVE,
        ]);
    }

    protected function createClient(User $user): Client
    {
        return Client::create([
            'user_id'               => $user->id,
            'name'                  => $user->name,
            'email'                 => $user->email,
            'phone'                 => '1234567890',
            'address'               => 'Test Address',
            'portal_access_status'  => 'Active',
        ]);
    }

    protected function createProject(Client $client, string $name = 'Test Project'): Project
    {
        return Project::create([
            'project_name' => $name,
            'client_id'    => $client->id,
            'status'       => 'Ongoing',
            'progress'     => 40,
        ]);
    }

    protected function assignUserToProject(User $user, Project $project): ProjectEmployee
    {
        return ProjectEmployee::create([
            'project_id'      => $project->id,
            'employee_id'     => $user->id,
            'assignment_role' => 'Test Role',
            'assigned_date'   => now()->toDateString(),
            'status'          => 'Active',
        ]);
    }

    protected function createMeeting(Project $project, Client $client, string $status = 'Scheduled'): Meeting
    {
        return Meeting::create([
            'project_id'   => $project->id,
            'client_id'    => $client->id,
            'topic'        => 'Site Inspection',
            'meeting_date' => now()->addDays(2)->toDateString(),
            'status'       => $status,
            'minutes'      => 'Initial notes.',
        ]);
    }

    // ─── Admin Tests ─────────────────────────────────────────────────────────────

    public function test_admin_can_view_all_meetings()
    {
        $admin       = $this->createUser(User::ROLE_ADMIN, 'admin@test.com');
        $clientUser  = $this->createUser(User::ROLE_CLIENT, 'client@test.com');
        $client      = $this->createClient($clientUser);
        $project     = $this->createProject($client);
        $meeting     = $this->createMeeting($project, $client);

        $response = $this->actingAs($admin)->get(route('meetings.index'));
        $response->assertStatus(200);
        $response->assertSee('Site Inspection');
    }

    public function test_admin_can_create_meeting()
    {
        $admin       = $this->createUser(User::ROLE_ADMIN, 'admin@test.com');
        $clientUser  = $this->createUser(User::ROLE_CLIENT, 'client@test.com');
        $client      = $this->createClient($clientUser);
        $project     = $this->createProject($client);

        $response = $this->actingAs($admin)->post(route('meetings.store'), [
            'project_id'   => $project->id,
            'topic'        => 'Admin Meeting',
            'meeting_date' => now()->addDays(5)->toDateString(),
            'status'       => 'Scheduled',
            'minutes'      => '',
        ]);

        $response->assertRedirect(route('meetings.index'));
        $this->assertDatabaseHas('meetings', ['topic' => 'Admin Meeting']);
    }

    public function test_admin_can_update_any_meeting()
    {
        $admin       = $this->createUser(User::ROLE_ADMIN, 'admin@test.com');
        $clientUser  = $this->createUser(User::ROLE_CLIENT, 'client@test.com');
        $client      = $this->createClient($clientUser);
        $project     = $this->createProject($client);
        $meeting     = $this->createMeeting($project, $client);

        $response = $this->actingAs($admin)->put(route('meetings.update', $meeting->id), [
            'project_id'   => $project->id,
            'topic'        => 'Updated Topic',
            'meeting_date' => now()->addDays(3)->toDateString(),
            'status'       => 'Completed',
            'minutes'      => 'Meeting done.',
        ]);

        $response->assertRedirect(route('meetings.index'));
        $this->assertDatabaseHas('meetings', ['id' => $meeting->id, 'status' => 'Completed', 'topic' => 'Updated Topic']);
    }

    public function test_admin_can_delete_any_meeting()
    {
        $admin       = $this->createUser(User::ROLE_ADMIN, 'admin@test.com');
        $clientUser  = $this->createUser(User::ROLE_CLIENT, 'client@test.com');
        $client      = $this->createClient($clientUser);
        $project     = $this->createProject($client);
        $meeting     = $this->createMeeting($project, $client);

        $response = $this->actingAs($admin)->delete(route('meetings.destroy', $meeting->id));
        $response->assertRedirect(route('meetings.index'));
        $this->assertDatabaseMissing('meetings', ['id' => $meeting->id]);
    }

    // ─── Project Manager Tests ───────────────────────────────────────────────────

    public function test_project_manager_sees_only_assigned_project_meetings()
    {
        $pm          = $this->createUser(User::ROLE_PROJECT_MANAGER, 'pm@test.com');
        $clientUser  = $this->createUser(User::ROLE_CLIENT, 'client@test.com');
        $client      = $this->createClient($clientUser);
        $project1    = $this->createProject($client, 'Assigned Project');
        $project2    = $this->createProject($client, 'Other Project');

        $this->assignUserToProject($pm, $project1);

        $meeting1 = $this->createMeeting($project1, $client);
        $meeting2 = Meeting::create([
            'project_id'   => $project2->id,
            'client_id'    => $client->id,
            'topic'        => 'Private Meeting',
            'meeting_date' => now()->addDays(3)->toDateString(),
            'status'       => 'Scheduled',
        ]);

        $response = $this->actingAs($pm)->get(route('meetings.index'));
        $response->assertStatus(200);
        $response->assertSee('Site Inspection');
        $response->assertDontSee('Private Meeting');
    }

    public function test_project_manager_can_create_meeting_for_assigned_project()
    {
        $pm          = $this->createUser(User::ROLE_PROJECT_MANAGER, 'pm@test.com');
        $clientUser  = $this->createUser(User::ROLE_CLIENT, 'client@test.com');
        $client      = $this->createClient($clientUser);
        $project     = $this->createProject($client);
        $this->assignUserToProject($pm, $project);

        $response = $this->actingAs($pm)->post(route('meetings.store'), [
            'project_id'   => $project->id,
            'topic'        => 'PM Meeting',
            'meeting_date' => now()->addDays(2)->toDateString(),
            'status'       => 'Scheduled',
            'minutes'      => '',
        ]);

        $response->assertRedirect(route('meetings.index'));
        $this->assertDatabaseHas('meetings', ['topic' => 'PM Meeting']);
    }

    public function test_project_manager_cannot_create_meeting_for_unassigned_project()
    {
        $pm          = $this->createUser(User::ROLE_PROJECT_MANAGER, 'pm@test.com');
        $clientUser  = $this->createUser(User::ROLE_CLIENT, 'client@test.com');
        $client      = $this->createClient($clientUser);
        $project     = $this->createProject($client);
        // No assignment

        $response = $this->actingAs($pm)->post(route('meetings.store'), [
            'project_id'   => $project->id,
            'topic'        => 'PM Unauth Meeting',
            'meeting_date' => now()->addDays(2)->toDateString(),
            'status'       => 'Scheduled',
            'minutes'      => '',
        ]);

        $response->assertStatus(403);
        $this->assertDatabaseMissing('meetings', ['topic' => 'PM Unauth Meeting']);
    }

    public function test_project_manager_can_approve_client_meeting_request()
    {
        $pm          = $this->createUser(User::ROLE_PROJECT_MANAGER, 'pm@test.com');
        $clientUser  = $this->createUser(User::ROLE_CLIENT, 'client@test.com');
        $client      = $this->createClient($clientUser);
        $project     = $this->createProject($client);
        $this->assignUserToProject($pm, $project);
        $meeting     = $this->createMeeting($project, $client, 'Requested');

        $response = $this->actingAs($pm)->put(route('meetings.update', $meeting->id), [
            'project_id'   => $project->id,
            'topic'        => $meeting->topic,
            'meeting_date' => now()->addDays(2)->toDateString(),
            'status'       => 'Scheduled',
            'minutes'      => $meeting->minutes,
        ]);

        $response->assertRedirect(route('meetings.index'));
        $this->assertDatabaseHas('meetings', ['id' => $meeting->id, 'status' => 'Scheduled']);
    }

    public function test_project_manager_can_reject_client_meeting_request()
    {
        $pm          = $this->createUser(User::ROLE_PROJECT_MANAGER, 'pm@test.com');
        $clientUser  = $this->createUser(User::ROLE_CLIENT, 'client@test.com');
        $client      = $this->createClient($clientUser);
        $project     = $this->createProject($client);
        $this->assignUserToProject($pm, $project);
        $meeting     = $this->createMeeting($project, $client, 'Requested');

        $response = $this->actingAs($pm)->put(route('meetings.update', $meeting->id), [
            'project_id'   => $project->id,
            'topic'        => $meeting->topic,
            'meeting_date' => now()->addDays(2)->toDateString(),
            'status'       => 'Cancelled',
            'minutes'      => $meeting->minutes,
        ]);

        $response->assertRedirect(route('meetings.index'));
        $this->assertDatabaseHas('meetings', ['id' => $meeting->id, 'status' => 'Cancelled']);
    }

    public function test_project_manager_can_delete_meeting_for_assigned_project()
    {
        $pm          = $this->createUser(User::ROLE_PROJECT_MANAGER, 'pm@test.com');
        $clientUser  = $this->createUser(User::ROLE_CLIENT, 'client@test.com');
        $client      = $this->createClient($clientUser);
        $project     = $this->createProject($client);
        $this->assignUserToProject($pm, $project);
        $meeting     = $this->createMeeting($project, $client);

        $response = $this->actingAs($pm)->delete(route('meetings.destroy', $meeting->id));
        $response->assertRedirect(route('meetings.index'));
        $this->assertDatabaseMissing('meetings', ['id' => $meeting->id]);
    }

    public function test_project_manager_cannot_delete_meeting_for_unassigned_project()
    {
        $pm          = $this->createUser(User::ROLE_PROJECT_MANAGER, 'pm@test.com');
        $clientUser  = $this->createUser(User::ROLE_CLIENT, 'client@test.com');
        $client      = $this->createClient($clientUser);
        $project     = $this->createProject($client);
        // No assignment
        $meeting     = $this->createMeeting($project, $client);

        $response = $this->actingAs($pm)->delete(route('meetings.destroy', $meeting->id));
        $response->assertStatus(403);
        $this->assertDatabaseHas('meetings', ['id' => $meeting->id]);
    }

    // ─── Site Manager Tests ───────────────────────────────────────────────────────

    public function test_site_manager_sees_only_assigned_project_meetings()
    {
        $sm          = $this->createUser(User::ROLE_SITE_MANAGER, 'sm@test.com');
        $clientUser  = $this->createUser(User::ROLE_CLIENT, 'client@test.com');
        $client      = $this->createClient($clientUser);
        $project1    = $this->createProject($client, 'SM Project');
        $project2    = $this->createProject($client, 'Other Project');

        $this->assignUserToProject($sm, $project1);

        $meeting1 = $this->createMeeting($project1, $client);
        $meeting2 = Meeting::create([
            'project_id'   => $project2->id,
            'client_id'    => $client->id,
            'topic'        => 'Hidden Meeting',
            'meeting_date' => now()->addDays(3)->toDateString(),
            'status'       => 'Scheduled',
        ]);

        $response = $this->actingAs($sm)->get(route('meetings.index'));
        $response->assertStatus(200);
        $response->assertSee('Site Inspection');
        $response->assertDontSee('Hidden Meeting');
    }

    public function test_site_manager_cannot_create_meetings()
    {
        $sm          = $this->createUser(User::ROLE_SITE_MANAGER, 'sm@test.com');
        $clientUser  = $this->createUser(User::ROLE_CLIENT, 'client@test.com');
        $client      = $this->createClient($clientUser);
        $project     = $this->createProject($client);
        $this->assignUserToProject($sm, $project);

        $response = $this->actingAs($sm)->post(route('meetings.store'), [
            'project_id'   => $project->id,
            'topic'        => 'SM Meeting',
            'meeting_date' => now()->addDays(2)->toDateString(),
            'status'       => 'Scheduled',
            'minutes'      => '',
        ]);

        $response->assertStatus(403);
        $this->assertDatabaseMissing('meetings', ['topic' => 'SM Meeting']);
    }

    public function test_site_manager_can_update_only_minutes_of_assigned_meeting()
    {
        $sm          = $this->createUser(User::ROLE_SITE_MANAGER, 'sm@test.com');
        $clientUser  = $this->createUser(User::ROLE_CLIENT, 'client@test.com');
        $client      = $this->createClient($clientUser);
        $project     = $this->createProject($client);
        $this->assignUserToProject($sm, $project);
        $meeting     = $this->createMeeting($project, $client);
        $originalTopic = $meeting->topic;

        $response = $this->actingAs($sm)->put(route('meetings.update', $meeting->id), [
            'minutes' => 'Site Manager added notes from site visit.',
        ]);

        $response->assertRedirect(route('meetings.index'));
        $this->assertDatabaseHas('meetings', [
            'id'      => $meeting->id,
            'minutes' => 'Site Manager added notes from site visit.',
            'topic'   => $originalTopic, // topic unchanged
        ]);
    }

    public function test_site_manager_cannot_update_meeting_for_unassigned_project()
    {
        $sm          = $this->createUser(User::ROLE_SITE_MANAGER, 'sm@test.com');
        $clientUser  = $this->createUser(User::ROLE_CLIENT, 'client@test.com');
        $client      = $this->createClient($clientUser);
        $project     = $this->createProject($client);
        // No assignment
        $meeting     = $this->createMeeting($project, $client);

        $response = $this->actingAs($sm)->put(route('meetings.update', $meeting->id), [
            'minutes' => 'Unauthorized note.',
        ]);

        $response->assertStatus(403);
    }

    public function test_site_manager_cannot_delete_meetings()
    {
        $sm          = $this->createUser(User::ROLE_SITE_MANAGER, 'sm@test.com');
        $clientUser  = $this->createUser(User::ROLE_CLIENT, 'client@test.com');
        $client      = $this->createClient($clientUser);
        $project     = $this->createProject($client);
        $this->assignUserToProject($sm, $project);
        $meeting     = $this->createMeeting($project, $client);

        $response = $this->actingAs($sm)->delete(route('meetings.destroy', $meeting->id));
        $response->assertStatus(403);
        $this->assertDatabaseHas('meetings', ['id' => $meeting->id]);
    }

    // ─── Employee Tests ───────────────────────────────────────────────────────────

    public function test_employee_sees_only_assigned_project_meetings()
    {
        $employee    = $this->createUser(User::ROLE_EMPLOYEE, 'emp@test.com');
        $clientUser  = $this->createUser(User::ROLE_CLIENT, 'client@test.com');
        $client      = $this->createClient($clientUser);
        $project1    = $this->createProject($client, 'Emp Project');
        $project2    = $this->createProject($client, 'Unrelated Project');

        $this->assignUserToProject($employee, $project1);

        $this->createMeeting($project1, $client);
        Meeting::create([
            'project_id'   => $project2->id,
            'client_id'    => $client->id,
            'topic'        => 'Unrelated Meeting',
            'meeting_date' => now()->addDays(3)->toDateString(),
            'status'       => 'Scheduled',
        ]);

        $response = $this->actingAs($employee)->get(route('meetings.index'));
        $response->assertStatus(200);
        $response->assertSee('Site Inspection');
        $response->assertDontSee('Unrelated Meeting');
    }

    public function test_employee_cannot_create_meetings()
    {
        $employee    = $this->createUser(User::ROLE_EMPLOYEE, 'emp@test.com');
        $clientUser  = $this->createUser(User::ROLE_CLIENT, 'client@test.com');
        $client      = $this->createClient($clientUser);
        $project     = $this->createProject($client);
        $this->assignUserToProject($employee, $project);

        $response = $this->actingAs($employee)->post(route('meetings.store'), [
            'project_id'   => $project->id,
            'topic'        => 'Emp Meeting',
            'meeting_date' => now()->addDays(2)->toDateString(),
            'status'       => 'Scheduled',
            'minutes'      => '',
        ]);

        $response->assertStatus(403);
        $this->assertDatabaseMissing('meetings', ['topic' => 'Emp Meeting']);
    }

    public function test_employee_cannot_update_meetings()
    {
        $employee    = $this->createUser(User::ROLE_EMPLOYEE, 'emp@test.com');
        $clientUser  = $this->createUser(User::ROLE_CLIENT, 'client@test.com');
        $client      = $this->createClient($clientUser);
        $project     = $this->createProject($client);
        $this->assignUserToProject($employee, $project);
        $meeting     = $this->createMeeting($project, $client);

        $response = $this->actingAs($employee)->put(route('meetings.update', $meeting->id), [
            'minutes' => 'Employee trying to update.',
        ]);

        $response->assertStatus(403);
    }

    public function test_employee_cannot_delete_meetings()
    {
        $employee    = $this->createUser(User::ROLE_EMPLOYEE, 'emp@test.com');
        $clientUser  = $this->createUser(User::ROLE_CLIENT, 'client@test.com');
        $client      = $this->createClient($clientUser);
        $project     = $this->createProject($client);
        $this->assignUserToProject($employee, $project);
        $meeting     = $this->createMeeting($project, $client);

        $response = $this->actingAs($employee)->delete(route('meetings.destroy', $meeting->id));
        $response->assertStatus(403);
        $this->assertDatabaseHas('meetings', ['id' => $meeting->id]);
    }

    // ─── Visibility Isolation Tests ───────────────────────────────────────────────

    public function test_unassigned_pm_cannot_see_unrelated_project_meetings()
    {
        $pm          = $this->createUser(User::ROLE_PROJECT_MANAGER, 'pm@test.com');
        $clientUser  = $this->createUser(User::ROLE_CLIENT, 'client@test.com');
        $client      = $this->createClient($clientUser);
        $project     = $this->createProject($client);
        // No assignment to PM
        $this->createMeeting($project, $client);

        $response = $this->actingAs($pm)->get(route('meetings.index'));
        $response->assertStatus(200);
        $response->assertDontSee('Site Inspection');
    }

    public function test_unassigned_employee_sees_no_meetings()
    {
        $employee    = $this->createUser(User::ROLE_EMPLOYEE, 'emp@test.com');
        $clientUser  = $this->createUser(User::ROLE_CLIENT, 'client@test.com');
        $client      = $this->createClient($clientUser);
        $project     = $this->createProject($client);
        // No assignment
        $this->createMeeting($project, $client);

        $response = $this->actingAs($employee)->get(route('meetings.index'));
        $response->assertStatus(200);
        $response->assertDontSee('Site Inspection');
    }

    public function test_admin_sees_all_meetings_including_client_requests()
    {
        $admin       = $this->createUser(User::ROLE_ADMIN, 'admin@test.com');
        $clientUser  = $this->createUser(User::ROLE_CLIENT, 'client@test.com');
        $client      = $this->createClient($clientUser);
        $project1    = $this->createProject($client, 'Project A');
        $project2    = $this->createProject($client, 'Project B');

        Meeting::create([
            'project_id'   => $project1->id,
            'client_id'    => $client->id,
            'topic'        => 'Scheduled Meeting',
            'meeting_date' => now()->addDays(2)->toDateString(),
            'status'       => 'Scheduled',
        ]);
        Meeting::create([
            'project_id'   => $project2->id,
            'client_id'    => $client->id,
            'topic'        => 'Requested Meeting',
            'meeting_date' => now()->addDays(5)->toDateString(),
            'status'       => 'Requested',
        ]);

        $response = $this->actingAs($admin)->get(route('meetings.index'));
        $response->assertStatus(200);
        $response->assertSee('Scheduled Meeting');
        $response->assertSee('Requested Meeting');
    }
}
