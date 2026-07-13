<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;


class RoleDashboardRedirectTest extends TestCase
{
    use RefreshDatabase;

    public function test_login_redirects_each_role_to_its_dashboard(): void
    {
        $roles = [
            User::ROLE_ADMIN => 'dashboards.admin',
            User::ROLE_PROJECT_MANAGER => 'dashboards.project_manager',
            User::ROLE_SITE_MANAGER => 'dashboards.site_manager',
            User::ROLE_ACCOUNTANT => 'dashboards.accountant',
            User::ROLE_EMPLOYEE => 'dashboards.employee',
            User::ROLE_CLIENT => 'client.portal',
        ];

        foreach ($roles as $role => $routeName) {
            $user = User::factory()->create([
                'email' => strtolower(str_replace(' ', '.', $role)) . '@example.com',
                'password' => 'password123',
                'role' => $role,
                'status' => User::STATUS_ACTIVE,
            ]);

            $this->post('/login', [
                'email' => $user->email,
                'password' => 'password123',
            ])->assertRedirect(route($routeName));

            auth()->logout();
            $this->flushSession();
        }
    }

    public function test_dashboard_route_redirects_authenticated_users_by_role(): void
    {
        $siteManager = User::factory()->create([
            'role' => User::ROLE_SITE_MANAGER,
            'status' => User::STATUS_ACTIVE,
        ]);

        $this->actingAs($siteManager)
            ->get(route('dashboard'))
            ->assertRedirect(route('dashboards.site_manager'));
    }

    public function test_users_cannot_access_another_roles_dashboard(): void
    {
        $employee = User::factory()->create([
            'role' => User::ROLE_EMPLOYEE,
            'status' => User::STATUS_ACTIVE,
        ]);

        $this->actingAs($employee)
            ->get(route('dashboards.admin'))
            ->assertForbidden();
    }
}
