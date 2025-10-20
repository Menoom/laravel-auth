<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class RoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $roles = [
            [
                'name' => 'user',
                'display_name' => 'User',
                'description' => 'Regular user with basic permissions',
                'permissions' => json_encode(['view_own_profile', 'view_own_tasks', 'update_task_status']),
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'manager',
                'display_name' => 'Manager',
                'description' => 'Manager with user management and task assignment permissions',
                'permissions' => json_encode([
                    'view_own_profile', 'view_own_tasks', 'update_task_status',
                    'create_tasks', 'assign_tasks', 'view_users', 'update_users',
                    'view_employees', 'update_employees'
                ]),
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'admin',
                'display_name' => 'Administrator',
                'description' => 'Full system administrator with all permissions',
                'permissions' => json_encode([
                    'view_own_profile', 'view_own_tasks', 'update_task_status',
                    'create_tasks', 'assign_tasks', 'view_users', 'create_users', 
                    'update_users', 'delete_users', 'view_employees', 'create_employees',
                    'update_employees', 'delete_employees', 'delete_tasks', 'view_roles',
                    'manage_roles'
                ]),
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ];

        DB::table('roles')->insert($roles);
    }
}
