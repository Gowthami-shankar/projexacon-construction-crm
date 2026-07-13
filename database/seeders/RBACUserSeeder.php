<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class RBACUserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $users = [
            [
                'name' => 'CRM Admin',
                'email' => 'admin@crm.com',
                'password' => Hash::make('password123'),
                'role' => User::ROLE_ADMIN,
                'status' => User::STATUS_ACTIVE,
            ],
            [
                'name' => 'Test Client',
                'email' => 'client@crm.com',
                'password' => Hash::make('password123'),
                'role' => User::ROLE_CLIENT,
                'status' => User::STATUS_ACTIVE,
            ],
            [
                'name' => 'Project Manager',
                'email' => 'pm@crm.com',
                'password' => Hash::make('password123'),
                'role' => User::ROLE_PROJECT_MANAGER,
                'status' => User::STATUS_ACTIVE,
            ],
            [
                'name' => 'Site Manager',
                'email' => 'site@crm.com',
                'password' => Hash::make('password123'),
                'role' => User::ROLE_SITE_MANAGER,
                'status' => User::STATUS_ACTIVE,
            ],
            [
                'name' => 'CRM Accountant',
                'email' => 'accountant@crm.com',
                'password' => Hash::make('password123'),
                'role' => User::ROLE_ACCOUNTANT,
                'status' => User::STATUS_ACTIVE,
            ],
            [
                'name' => 'CRM Employee',
                'email' => 'employee@crm.com',
                'password' => Hash::make('password123'),
                'role' => User::ROLE_EMPLOYEE,
                'status' => User::STATUS_ACTIVE,
            ],
        ];

        foreach ($users as $userData) {
            User::updateOrCreate(['email' => $userData['email']], $userData);
        }
    }
}
