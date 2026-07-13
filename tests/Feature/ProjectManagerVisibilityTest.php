<?php

namespace Tests\Feature;

use App\Models\Agreement;
use App\Models\Client;
use App\Models\Meeting;
use App\Models\Project;
use App\Models\ProjectEmployee;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProjectManagerVisibilityTest extends TestCase
{
    use RefreshDatabase;

    private function user(string $role, string $email): User
    {
        return User::create([
            'name' => $role . ' User',
            'email' => $email,
            'password' => 'password',
            'role' => $role,
            'status' => User::STATUS_ACTIVE,
        ]);
    }

    private function client(?User $user = null, string $email = 'client@example.com'): Client
    {
        return Client::create([
            'user_id' => $user?->id,
            'name' => 'Client ' . uniqid(),
            'email' => $user?->email ?? $email,
            'phone' => '1234567890',
            'address' => 'Test Address',
            'portal_access_status' => 'Active',
        ]);
    }

    private function project(Client $client, string $name, array $extra = []): Project
    {
        return Project::create(array_merge([
            'project_name' => $name,
            'client_id' => $client->id,
            'status' => 'Ongoing',
            'progress' => 25,
        ], $extra));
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

    public function test_project_manager_can_see_only_owned_projects_in_index(): void
    {
        $pm = $this->user(User::ROLE_PROJECT_MANAGER, 'pm@example.com');
        $client = $this->client();
        $owned = $this->project($client, 'Owned Project', ['assigned_project_manager_id' => $pm->id]);
        $hidden = $this->project($client, 'Hidden Project');

        $response = $this->actingAs($pm)->get(route('projects.index'));

        $response->assertOk();
        $response->assertViewHas('projects', fn ($projects) => $projects->pluck('id')->contains($owned->id)
            && !$projects->pluck('id')->contains($hidden->id));
    }

    public function test_project_manager_cannot_open_unowned_project_details(): void
    {
        $pm = $this->user(User::ROLE_PROJECT_MANAGER, 'pm@example.com');
        $project = $this->project($this->client(), 'Unowned Project');

        $this->actingAs($pm)
            ->get(route('projects.show', $project))
            ->assertForbidden();
    }

    public function test_project_manager_meetings_are_limited_to_visible_projects(): void
    {
        $pm = $this->user(User::ROLE_PROJECT_MANAGER, 'pm@example.com');
        $client = $this->client();
        $owned = $this->project($client, 'Owned Project', ['assigned_project_manager_id' => $pm->id]);
        $hidden = $this->project($client, 'Hidden Project');

        $visibleMeeting = Meeting::create([
            'project_id' => $owned->id,
            'client_id' => $client->id,
            'topic' => 'Visible Meeting',
            'meeting_date' => now()->addDay(),
            'status' => 'Scheduled',
        ]);
        $hiddenMeeting = Meeting::create([
            'project_id' => $hidden->id,
            'client_id' => $client->id,
            'topic' => 'Hidden Meeting',
            'meeting_date' => now()->addDay(),
            'status' => 'Scheduled',
        ]);

        $response = $this->actingAs($pm)->get(route('meetings.index'));

        $response->assertOk();
        $response->assertViewHas('meetings', fn ($meetings) => $meetings->pluck('id')->contains($visibleMeeting->id)
            && !$meetings->pluck('id')->contains($hiddenMeeting->id));
    }

    public function test_project_manager_agreements_are_limited_to_visible_projects(): void
    {
        $pm = $this->user(User::ROLE_PROJECT_MANAGER, 'pm@example.com');
        $client = $this->client();
        $owned = $this->project($client, 'Owned Project', ['assigned_project_manager_id' => $pm->id]);
        $hidden = $this->project($client, 'Hidden Project');

        $visibleAgreement = Agreement::create([
            'project_id' => $owned->id,
            'client_id' => $client->id,
            'title' => 'Visible Agreement',
            'agreement_type' => 'Contract',
            'agreement_date' => now()->toDateString(),
            'status' => 'Pending',
            'is_signed' => false,
        ]);
        $hiddenAgreement = Agreement::create([
            'project_id' => $hidden->id,
            'client_id' => $client->id,
            'title' => 'Hidden Agreement',
            'agreement_type' => 'Contract',
            'agreement_date' => now()->toDateString(),
            'status' => 'Pending',
            'is_signed' => false,
        ]);

        $response = $this->actingAs($pm)->get(route('agreements.index'));

        $response->assertOk();
        $response->assertViewHas('agreements', fn ($agreements) => $agreements->pluck('id')->contains($visibleAgreement->id)
            && !$agreements->pluck('id')->contains($hiddenAgreement->id));
    }

    public function test_project_manager_dropdowns_show_only_visible_projects(): void
    {
        $pm = $this->user(User::ROLE_PROJECT_MANAGER, 'pm@example.com');
        $client = $this->client();
        $owned = $this->project($client, 'Owned Project', ['assigned_project_manager_id' => $pm->id]);
        $hidden = $this->project($client, 'Hidden Project');

        $this->actingAs($pm)
            ->get(route('meetings.index'))
            ->assertViewHas('projects', fn ($projects) => $projects->pluck('id')->contains($owned->id)
                && !$projects->pluck('id')->contains($hidden->id));

        $this->actingAs($pm)
            ->get(route('agreements.index'))
            ->assertViewHas('projects', fn ($projects) => $projects->pluck('id')->contains($owned->id)
                && !$projects->pluck('id')->contains($hidden->id));
    }

    public function test_admin_continues_to_see_all_projects(): void
    {
        $admin = $this->user(User::ROLE_ADMIN, 'admin@example.com');
        $client = $this->client();
        $projectA = $this->project($client, 'Project A');
        $projectB = $this->project($client, 'Project B');

        $response = $this->actingAs($admin)->get(route('projects.index'));

        $response->assertOk();
        $response->assertViewHas('projects', fn ($projects) => $projects->pluck('id')->contains($projectA->id)
            && $projects->pluck('id')->contains($projectB->id));
    }

    public function test_site_manager_and_employee_see_only_active_assignments(): void
    {
        $siteManager = $this->user(User::ROLE_SITE_MANAGER, 'sm@example.com');
        $employee = $this->user(User::ROLE_EMPLOYEE, 'employee@example.com');
        $client = $this->client();
        $assigned = $this->project($client, 'Assigned Project');
        $hidden = $this->project($client, 'Hidden Project');

        $this->assign($siteManager, $assigned);
        $this->assign($employee, $assigned);

        $this->actingAs($siteManager)
            ->get(route('projects.index'))
            ->assertViewHas('projects', fn ($projects) => $projects->pluck('id')->contains($assigned->id)
                && !$projects->pluck('id')->contains($hidden->id));

        $this->actingAs($employee)
            ->get(route('projects.index'))
            ->assertViewHas('projects', fn ($projects) => $projects->pluck('id')->contains($assigned->id)
                && !$projects->pluck('id')->contains($hidden->id));
    }

    public function test_client_scope_sees_only_own_projects(): void
    {
        $clientUser = $this->user(User::ROLE_CLIENT, 'client-user@example.com');
        $client = $this->client($clientUser);
        $otherClient = $this->client(null, 'other-client@example.com');
        $ownProject = $this->project($client, 'Own Project');
        $otherProject = $this->project($otherClient, 'Other Project');

        $visibleProjectIds = Project::visibleTo($clientUser)->pluck('id');

        $this->assertTrue($visibleProjectIds->contains($ownProject->id));
        $this->assertFalse($visibleProjectIds->contains($otherProject->id));
    }
}
