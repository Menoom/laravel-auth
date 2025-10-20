<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class EmployeeController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $user = Auth::user();
        
        // Only managers and admins can view employees
        if (!in_array($user->current_role, ['manager', 'admin'])) {
            abort(403, 'Unauthorized to view employees.');
        }

        $employees = Employee::with('user')->get();
        
        return view('employees.index', compact('employees'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $user = Auth::user();
        
        // Only managers and admins can create employees
        if (!in_array($user->current_role, ['manager', 'admin'])) {
            abort(403, 'Unauthorized to create employees.');
        }

        // Get users who don't have employee records yet
        $users = User::whereDoesntHave('employee')->get();
        
        return view('employees.create', compact('users'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $user = Auth::user();
        
        // Only managers and admins can create employees
        if (!in_array($user->current_role, ['manager', 'admin'])) {
            abort(403, 'Unauthorized to create employees.');
        }

        $request->validate([
            'user_id' => 'required|exists:users,id|unique:employees,user_id',
            'employee_id' => 'required|string|unique:employees,employee_id',
            'department' => 'nullable|string|max:255',
            'position' => 'nullable|string|max:255',
            'hire_date' => 'nullable|date',
            'salary' => 'nullable|numeric|min:0',
            'status' => 'required|in:active,inactive,terminated',
        ]);

        Employee::create($request->all());

        return redirect()->route('employees.index')->with('success', 'Employee created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Employee $employee)
    {
        $user = Auth::user();
        
        // Only managers and admins can view employee details
        if (!in_array($user->current_role, ['manager', 'admin'])) {
            abort(403, 'Unauthorized to view employee details.');
        }

        $employee->load('user');
        
        return view('employees.show', compact('employee'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Employee $employee)
    {
        $user = Auth::user();
        
        // Only managers and admins can edit employees
        if (!in_array($user->current_role, ['manager', 'admin'])) {
            abort(403, 'Unauthorized to edit employees.');
        }

        $users = User::whereDoesntHave('employee')
                    ->orWhere('id', $employee->user_id)
                    ->get();
        
        return view('employees.edit', compact('employee', 'users'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Employee $employee)
    {
        $user = Auth::user();
        
        // Only managers and admins can update employees
        if (!in_array($user->current_role, ['manager', 'admin'])) {
            abort(403, 'Unauthorized to update employees.');
        }

        $request->validate([
            'user_id' => 'required|exists:users,id|unique:employees,user_id,' . $employee->id,
            'employee_id' => 'required|string|unique:employees,employee_id,' . $employee->id,
            'department' => 'nullable|string|max:255',
            'position' => 'nullable|string|max:255',
            'hire_date' => 'nullable|date',
            'salary' => 'nullable|numeric|min:0',
            'status' => 'required|in:active,inactive,terminated',
        ]);

        $employee->update($request->all());

        return redirect()->route('employees.index')->with('success', 'Employee updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Employee $employee)
    {
        $user = Auth::user();
        
        // Only admins can delete employees
        if ($user->current_role !== 'admin') {
            abort(403, 'Unauthorized to delete employees.');
        }

        $employee->delete();

        return redirect()->route('employees.index')->with('success', 'Employee deleted successfully.');
    }
}
