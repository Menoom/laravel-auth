<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Role;
use App\Services\OtpService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;

class AuthController extends Controller
{
    protected $otpService;

    public function __construct(OtpService $otpService)
    {
        $this->otpService = $otpService;
    }

    /**
     * Show login form.
     */
    public function showLogin()
    {
        return view('auth.login');
    }

    /**
     * Show registration form.
     */
    public function showRegister()
    {
        return view('auth.register');
    }

    /**
     * Handle registration.
     */
    public function register(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8|confirmed',
            'phone' => 'nullable|string|max:20',
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        // Create user but don't verify yet
        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'phone' => $request->phone,
            'is_verified' => false,
        ]);

        // Send OTP for email verification
        if ($this->otpService->generateAndSendOtp($user->email, 'registration')) {
            return redirect()->route('otp.verify.form', ['email' => $user->email])
                           ->with('success', 'Registration successful! Please check your email for verification code.');
        }

        return back()->with('error', 'Failed to send verification email. Please try again.');
    }

    /**
     * Handle login.
     */
    public function login(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'email' => 'required|email',
            'password' => 'required',
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        $user = User::where('email', $request->email)->first();

        if (!$user || !Hash::check($request->password, $user->password)) {
            return back()->with('error', 'Invalid credentials.');
        }

        if (!$user->is_verified) {
            // Send OTP for login verification
            if ($this->otpService->generateAndSendOtp($user->email, 'login')) {
                return redirect()->route('otp.verify.form', ['email' => $user->email, 'type' => 'login'])
                               ->with('success', 'Please check your email for verification code.');
            }
            return back()->with('error', 'Account not verified. Failed to send verification email.');
        }

        Auth::login($user);

        // Check if user has selected a role
        if (!$user->role_selected) {
            return redirect()->route('role.select');
        }

        return redirect()->route('dashboard');
    }

    /**
     * Show role selection page.
     */
    public function showRoleSelection()
    {
        $roles = Role::all();
        return view('auth.role-selection', compact('roles'));
    }

    /**
     * Handle role selection.
     */
    public function selectRole(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'role' => 'required|in:user,manager,admin',
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator);
        }

        $user = Auth::user();
        $role = Role::where('name', $request->role)->first();

        if (!$role) {
            return back()->with('error', 'Invalid role selected.');
        }

        // Update user's current role and mark role as selected
        $user->update([
            'current_role' => $request->role,
            'role_selected' => true,
        ]);

        // Assign role to user
        $user->roles()->syncWithoutDetaching([$role->id => ['is_active' => true]]);

        return redirect()->route('dashboard')->with('success', 'Role selected successfully!');
    }

    /**
     * Handle logout.
     */
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')->with('success', 'Logged out successfully.');
    }
}
