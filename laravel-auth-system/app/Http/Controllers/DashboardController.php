<?php

namespace App\Http\Controllers;

use App\Models\Task;
use App\Models\User;
use App\Models\Employee;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    /**
     * Show dashboard based on user role.
     */
    public function index()
    {
        $user = Auth::user();
        $role = $user->current_role;

        switch ($role) {
            case 'admin':
                return $this->adminDashboard();
            case 'manager':
                return $this->managerDashboard();
            case 'user':
            default:
                return $this->userDashboard();
        }
    }

    /**
     * User dashboard.
     */
    private function userDashboard()
    {
        $user = Auth::user();
        $tasks = $user->assignedTasks()->with('assignedByUser')->latest()->get();
        $completedTasks = $tasks->where('status', 'completed')->count();
        $pendingTasks = $tasks->where('status', 'pending')->count();
        $inProgressTasks = $tasks->where('status', 'in_progress')->count();

        return view('dashboard.user', compact('user', 'tasks', 'completedTasks', 'pendingTasks', 'inProgressTasks'));
    }

    /**
     * Manager dashboard.
     */
    private function managerDashboard()
    {
        $user = Auth::user();
        $myTasks = $user->assignedTasks()->with('assignedByUser')->latest()->get();
        $assignedTasks = $user->createdTasks()->with('assignedUser')->latest()->get();
        $users = User::where('current_role', 'user')->with('employee')->get();
        $employees = Employee::with('user')->get();

        $stats = [
            'total_users' => $users->count(),
            'total_tasks_assigned' => $assignedTasks->count(),
            'completed_tasks' => $assignedTasks->where('status', 'completed')->count(),
            'pending_tasks' => $assignedTasks->where('status', 'pending')->count(),
        ];

        return view('dashboard.manager', compact('user', 'myTasks', 'assignedTasks', 'users', 'employees', 'stats'));
    }

    /**
     * Admin dashboard.
     */
    private function adminDashboard()
    {
        $user = Auth::user();
        $allUsers = User::with('employee', 'roles')->get();
        $allTasks = Task::with('assignedUser', 'assignedByUser')->latest()->get();
        $employees = Employee::with('user')->get();

        $stats = [
            'total_users' => $allUsers->count(),
            'total_employees' => $employees->count(),
            'total_tasks' => $allTasks->count(),
            'completed_tasks' => $allTasks->where('status', 'completed')->count(),
            'pending_tasks' => $allTasks->where('status', 'pending')->count(),
            'admins' => $allUsers->where('current_role', 'admin')->count(),
            'managers' => $allUsers->where('current_role', 'manager')->count(),
            'users' => $allUsers->where('current_role', 'user')->count(),
        ];

        return view('dashboard.admin', compact('user', 'allUsers', 'allTasks', 'employees', 'stats'));
    }

    /**
     * Show user profile.
     */
    public function profile()
    {
        $user = Auth::user()->load('employee', 'roles');
        return view('dashboard.profile', compact('user'));
    }

    /**
     * Update user profile.
     */
    public function updateProfile(Request $request)
    {
        $user = Auth::user();

        $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'nullable|string|max:20',
        ]);

        $user->update([
            'name' => $request->name,
            'phone' => $request->phone,
        ]);

        return back()->with('success', 'Profile updated successfully.');
    }
}
