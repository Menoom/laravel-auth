<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Role;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $user = Auth::user();
        
        // Only managers and admins can view users
        if (!in_array($user->current_role, ['manager', 'admin'])) {
            abort(403, 'Unauthorized to view users.');
        }

        $users = User::with('employee', 'roles')->get();
        
        return view('users.index', compact('users'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $user = Auth::user();
        
        // Only admins can create users
        if ($user->current_role !== 'admin') {
            abort(403, 'Unauthorized to create users.');
        }

        $roles = Role::all();
        
        return view('users.create', compact('roles'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $user = Auth::user();
        
        // Only admins can create users
        if ($user->current_role !== 'admin') {
            abort(403, 'Unauthorized to create users.');
        }

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8|confirmed',
            'phone' => 'nullable|string|max:20',
            'current_role' => 'required|in:user,manager,admin',
        ]);

        $newUser = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'phone' => $request->phone,
            'current_role' => $request->current_role,
            'is_verified' => true, // Admin created users are auto-verified
            'role_selected' => true,
        ]);

        // Assign role to user
        $role = Role::where('name', $request->current_role)->first();
        if ($role) {
            $newUser->roles()->attach($role->id, ['is_active' => true]);
        }

        return redirect()->route('users.index')->with('success', 'User created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(User $user)
    {
        $currentUser = Auth::user();
        
        // Only managers and admins can view user details
        if (!in_array($currentUser->current_role, ['manager', 'admin'])) {
            abort(403, 'Unauthorized to view user details.');
        }

        $user->load('employee', 'roles', 'assignedTasks', 'createdTasks');
        
        return view('users.show', compact('user'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(User $user)
    {
        $currentUser = Auth::user();
        
        // Only managers and admins can edit users
        if (!in_array($currentUser->current_role, ['manager', 'admin'])) {
            abort(403, 'Unauthorized to edit users.');
        }

        $roles = Role::all();
        
        return view('users.edit', compact('user', 'roles'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, User $user)
    {
        $currentUser = Auth::user();
        
        // Only managers and admins can update users
        if (!in_array($currentUser->current_role, ['manager', 'admin'])) {
            abort(403, 'Unauthorized to update users.');
        }

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email,' . $user->id,
            'phone' => 'nullable|string|max:20',
            'current_role' => 'required|in:user,manager,admin',
            'password' => 'nullable|string|min:8|confirmed',
        ]);

        $updateData = [
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
            'current_role' => $request->current_role,
        ];

        if ($request->filled('password')) {
            $updateData['password'] = Hash::make($request->password);
        }

        $user->update($updateData);

        // Update role assignment
        $role = Role::where('name', $request->current_role)->first();
        if ($role) {
            $user->roles()->sync([$role->id => ['is_active' => true]]);
        }

        return redirect()->route('users.index')->with('success', 'User updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(User $user)
    {
        $currentUser = Auth::user();
        
        // Only admins can delete users
        if ($currentUser->current_role !== 'admin') {
            abort(403, 'Unauthorized to delete users.');
        }

        // Prevent deleting self
        if ($user->id === $currentUser->id) {
            return redirect()->route('users.index')->with('error', 'You cannot delete your own account.');
        }

        $user->delete();

        return redirect()->route('users.index')->with('success', 'User deleted successfully.');
    }

    /**
     * Assign role to user.
     */
    public function assignRole(Request $request, User $user)
    {
        $currentUser = Auth::user();
        
        // Only managers and admins can assign roles
        if (!in_array($currentUser->current_role, ['manager', 'admin'])) {
            abort(403, 'Unauthorized to assign roles.');
        }

        $request->validate([
            'role_id' => 'required|exists:roles,id',
        ]);

        $role = Role::findOrFail($request->role_id);
        
        // Sync the role (this will replace existing roles)
        $user->roles()->sync([$role->id => ['is_active' => true]]);
        
        // Update user's current role
        $user->update(['current_role' => $role->name]);

        return back()->with('success', 'Role assigned successfully.');
    }
}
