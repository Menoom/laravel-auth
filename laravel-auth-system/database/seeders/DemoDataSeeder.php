<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Role;
use App\Models\Employee;
use App\Models\Task;
use Illuminate\Support\Facades\Hash;

class DemoDataSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Get roles
        $userRole = Role::where('name', 'user')->first();
        $managerRole = Role::where('name', 'manager')->first();
        $adminRole = Role::where('name', 'admin')->first();

        // Create Admin User
        $admin = User::create([
            'name' => 'System Administrator',
            'email' => 'admin@example.com',
            'password' => Hash::make('password123'),
            'phone' => '+1-555-0001',
            'is_verified' => true,
            'email_verified_at' => now(),
            'current_role' => 'admin',
            'role_selected' => true,
        ]);
        $admin->roles()->attach($adminRole->id, ['is_active' => true]);

        // Create Manager User
        $manager = User::create([
            'name' => 'John Manager',
            'email' => 'manager@example.com',
            'password' => Hash::make('password123'),
            'phone' => '+1-555-0002',
            'is_verified' => true,
            'email_verified_at' => now(),
            'current_role' => 'manager',
            'role_selected' => true,
        ]);
        $manager->roles()->attach($managerRole->id, ['is_active' => true]);

        // Create Regular Users
        $users = [];
        for ($i = 1; $i <= 5; $i++) {
            $user = User::create([
                'name' => "User {$i}",
                'email' => "user{$i}@example.com",
                'password' => Hash::make('password123'),
                'phone' => "+1-555-000" . (2 + $i),
                'is_verified' => true,
                'email_verified_at' => now(),
                'current_role' => 'user',
                'role_selected' => true,
            ]);
            $user->roles()->attach($userRole->id, ['is_active' => true]);
            $users[] = $user;
        }

        // Create Employee records
        Employee::create([
            'user_id' => $admin->id,
            'employee_id' => 'EMP001',
            'department' => 'IT Administration',
            'position' => 'System Administrator',
            'hire_date' => now()->subYears(2),
            'salary' => 85000.00,
            'status' => 'active',
        ]);

        Employee::create([
            'user_id' => $manager->id,
            'employee_id' => 'EMP002',
            'department' => 'Operations',
            'position' => 'Operations Manager',
            'hire_date' => now()->subYear(),
            'salary' => 75000.00,
            'status' => 'active',
        ]);

        foreach ($users as $index => $user) {
            Employee::create([
                'user_id' => $user->id,
                'employee_id' => 'EMP' . str_pad(3 + $index, 3, '0', STR_PAD_LEFT),
                'department' => ['Engineering', 'Marketing', 'Sales', 'HR', 'Finance'][array_rand(['Engineering', 'Marketing', 'Sales', 'HR', 'Finance'])],
                'position' => ['Developer', 'Analyst', 'Specialist', 'Associate', 'Coordinator'][array_rand(['Developer', 'Analyst', 'Specialist', 'Associate', 'Coordinator'])],
                'hire_date' => now()->subMonths(rand(1, 18)),
                'salary' => rand(45000, 65000),
                'status' => 'active',
            ]);
        }

        // Create Sample Tasks
        $taskTitles = [
            'Complete project documentation',
            'Review code changes',
            'Update user interface',
            'Fix reported bugs',
            'Prepare monthly report',
            'Conduct team meeting',
            'Test new features',
            'Update database schema',
            'Create user training materials',
            'Optimize system performance',
        ];

        $taskDescriptions = [
            'Please complete the project documentation by the end of the week.',
            'Review the latest code changes and provide feedback.',
            'Update the user interface according to the new design specifications.',
            'Fix the bugs reported by the QA team.',
            'Prepare and submit the monthly performance report.',
            'Conduct the weekly team meeting and document action items.',
            'Test the new features before the release.',
            'Update the database schema to support new requirements.',
            'Create comprehensive training materials for new users.',
            'Optimize system performance and identify bottlenecks.',
        ];

        $priorities = ['low', 'medium', 'high'];
        $statuses = ['pending', 'in_progress', 'completed'];

        foreach ($taskTitles as $index => $title) {
            $assignedUser = $users[array_rand($users)];
            $assignedBy = rand(0, 1) ? $manager : $admin;
            
            Task::create([
                'title' => $title,
                'description' => $taskDescriptions[$index],
                'assigned_to' => $assignedUser->id,
                'assigned_by' => $assignedBy->id,
                'priority' => $priorities[array_rand($priorities)],
                'status' => $statuses[array_rand($statuses)],
                'due_date' => rand(0, 1) ? now()->addDays(rand(1, 30)) : null,
                'completed_at' => rand(0, 2) === 0 ? now()->subDays(rand(1, 10)) : null,
                'created_at' => now()->subDays(rand(1, 30)),
            ]);
        }

        $this->command->info('Demo data created successfully!');
        $this->command->info('Login credentials:');
        $this->command->info('Admin: admin@example.com / password123');
        $this->command->info('Manager: manager@example.com / password123');
        $this->command->info('Users: user1@example.com to user5@example.com / password123');
    }
}