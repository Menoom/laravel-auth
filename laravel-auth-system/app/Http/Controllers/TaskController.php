<?php

namespace App\Http\Controllers;

use App\Models\Task;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TaskController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $user = Auth::user();
        
        if ($user->current_role === 'admin') {
            $tasks = Task::with('assignedUser', 'assignedByUser')->latest()->get();
        } elseif ($user->current_role === 'manager') {
            $tasks = Task::where('assigned_by', $user->id)
                        ->orWhere('assigned_to', $user->id)
                        ->with('assignedUser', 'assignedByUser')
                        ->latest()
                        ->get();
        } else {
            $tasks = Task::where('assigned_to', $user->id)
                        ->with('assignedByUser')
                        ->latest()
                        ->get();
        }

        return view('tasks.index', compact('tasks'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $user = Auth::user();
        
        // Only managers and admins can create tasks
        if (!in_array($user->current_role, ['manager', 'admin'])) {
            abort(403, 'Unauthorized to create tasks.');
        }

        $users = User::where('current_role', 'user')->get();
        
        return view('tasks.create', compact('users'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $user = Auth::user();
        
        // Only managers and admins can create tasks
        if (!in_array($user->current_role, ['manager', 'admin'])) {
            abort(403, 'Unauthorized to create tasks.');
        }

        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'assigned_to' => 'required|exists:users,id',
            'priority' => 'required|in:low,medium,high',
            'due_date' => 'nullable|date|after:today',
        ]);

        Task::create([
            'title' => $request->title,
            'description' => $request->description,
            'assigned_to' => $request->assigned_to,
            'assigned_by' => $user->id,
            'priority' => $request->priority,
            'due_date' => $request->due_date,
            'status' => 'pending',
        ]);

        return redirect()->route('tasks.index')->with('success', 'Task created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Task $task)
    {
        $user = Auth::user();
        
        // Check if user can view this task
        if ($user->current_role === 'user' && $task->assigned_to !== $user->id) {
            abort(403, 'Unauthorized to view this task.');
        }

        $task->load('assignedUser', 'assignedByUser');
        
        return view('tasks.show', compact('task'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Task $task)
    {
        $user = Auth::user();
        
        // Only managers and admins can edit tasks, or task creator
        if ($user->current_role === 'user' || 
            ($user->current_role === 'manager' && $task->assigned_by !== $user->id)) {
            abort(403, 'Unauthorized to edit this task.');
        }

        $users = User::where('current_role', 'user')->get();
        
        return view('tasks.edit', compact('task', 'users'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Task $task)
    {
        $user = Auth::user();
        
        // Check permissions
        if ($user->current_role === 'user') {
            // Users can only update status
            $request->validate([
                'status' => 'required|in:pending,in_progress,completed',
            ]);
            
            $updateData = ['status' => $request->status];
            
            if ($request->status === 'completed') {
                $updateData['completed_at'] = now();
            }
            
            $task->update($updateData);
            
            return redirect()->route('tasks.index')->with('success', 'Task status updated successfully.');
        }
        
        // Managers and admins can update full task details
        if ($user->current_role === 'manager' && $task->assigned_by !== $user->id) {
            abort(403, 'Unauthorized to edit this task.');
        }

        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'assigned_to' => 'required|exists:users,id',
            'priority' => 'required|in:low,medium,high',
            'status' => 'required|in:pending,in_progress,completed,cancelled',
            'due_date' => 'nullable|date',
        ]);

        $updateData = [
            'title' => $request->title,
            'description' => $request->description,
            'assigned_to' => $request->assigned_to,
            'priority' => $request->priority,
            'status' => $request->status,
            'due_date' => $request->due_date,
        ];

        if ($request->status === 'completed' && $task->status !== 'completed') {
            $updateData['completed_at'] = now();
        } elseif ($request->status !== 'completed') {
            $updateData['completed_at'] = null;
        }

        $task->update($updateData);

        return redirect()->route('tasks.index')->with('success', 'Task updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Task $task)
    {
        $user = Auth::user();
        
        // Only admins can delete tasks
        if ($user->current_role !== 'admin') {
            abort(403, 'Unauthorized to delete tasks.');
        }

        $task->delete();

        return redirect()->route('tasks.index')->with('success', 'Task deleted successfully.');
    }

    /**
     * Update task status (for AJAX requests).
     */
    public function updateStatus(Request $request, Task $task)
    {
        $user = Auth::user();
        
        // Users can only update their own assigned tasks
        if ($user->current_role === 'user' && $task->assigned_to !== $user->id) {
            abort(403, 'Unauthorized to update this task.');
        }

        $request->validate([
            'status' => 'required|in:pending,in_progress,completed',
        ]);

        $updateData = ['status' => $request->status];
        
        if ($request->status === 'completed') {
            $updateData['completed_at'] = now();
        }
        
        $task->update($updateData);

        return response()->json(['success' => true, 'message' => 'Task status updated successfully.']);
    }
}
