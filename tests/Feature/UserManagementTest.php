<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class UserManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_access_user_management(): void
    {
        $admin = User::factory()->create([
            'role' => User::ROLE_ADMIN,
            'status' => User::STATUS_ACTIVE,
        ]);

        $this->actingAs($admin)
            ->get(route('users.index'))
            ->assertOk()
            ->assertSee('User Management');
    }

    public function test_non_admin_cannot_access_user_management(): void
    {
        $employee = User::factory()->create([
            'role' => User::ROLE_EMPLOYEE,
            'status' => User::STATUS_ACTIVE,
        ]);

        $this->actingAs($employee)
            ->get(route('users.index'))
            ->assertForbidden();
    }

    public function test_admin_can_create_update_and_delete_user(): void
    {
        $admin = User::factory()->create([
            'role' => User::ROLE_ADMIN,
            'status' => User::STATUS_ACTIVE,
        ]);

        $this->actingAs($admin)
            ->post(route('users.store'), [
                'name' => 'New Employee',
                'email' => 'new.employee@example.com',
                'password' => 'password123',
                'password_confirmation' => 'password123',
                'role' => User::ROLE_EMPLOYEE,
                'status' => User::STATUS_ACTIVE,
            ])
            ->assertRedirect(route('users.index'));

        $user = User::where('email', 'new.employee@example.com')->firstOrFail();

        $this->actingAs($admin)
            ->put(route('users.update', $user), [
                'name' => 'Updated Employee',
                'email' => 'updated.employee@example.com',
                'password' => '',
                'password_confirmation' => '',
                'role' => User::ROLE_ACCOUNTANT,
                'status' => User::STATUS_INACTIVE,
            ])
            ->assertRedirect(route('users.index'));

        $this->assertDatabaseHas('users', [
            'id' => $user->id,
            'name' => 'Updated Employee',
            'email' => 'updated.employee@example.com',
            'role' => User::ROLE_ACCOUNTANT,
            'status' => User::STATUS_INACTIVE,
        ]);

        $this->actingAs($admin)
            ->delete(route('users.destroy', $user))
            ->assertRedirect(route('users.index'));

        $this->assertDatabaseMissing('users', [
            'id' => $user->id,
        ]);
    }
}
