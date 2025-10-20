<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Services\OtpService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;

class OtpController extends Controller
{
    protected $otpService;

    public function __construct(OtpService $otpService)
    {
        $this->otpService = $otpService;
    }

    /**
     * Show OTP verification form.
     */
    public function showVerifyForm(Request $request)
    {
        $email = $request->get('email');
        $type = $request->get('type', 'registration');

        if (!$email) {
            return redirect()->route('login')->with('error', 'Invalid verification request.');
        }

        return view('auth.verify-otp', compact('email', 'type'));
    }

    /**
     * Verify OTP.
     */
    public function verifyOtp(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'email' => 'required|email',
            'otp' => 'required|string|size:6',
            'type' => 'required|in:registration,login,password_reset',
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        $email = $request->email;
        $otp = $request->otp;
        $type = $request->type;

        if (!$this->otpService->verifyOtp($email, $otp, $type)) {
            return back()->with('error', 'Invalid or expired OTP code.');
        }

        $user = User::where('email', $email)->first();

        if (!$user) {
            return redirect()->route('login')->with('error', 'User not found.');
        }

        // Handle different verification types
        switch ($type) {
            case 'registration':
                $user->update([
                    'is_verified' => true,
                    'email_verified_at' => now(),
                ]);
                
                Auth::login($user);
                return redirect()->route('role.select')
                               ->with('success', 'Email verified successfully! Please select your role.');

            case 'login':
                $user->update(['is_verified' => true]);
                Auth::login($user);
                
                if (!$user->role_selected) {
                    return redirect()->route('role.select');
                }
                
                return redirect()->route('dashboard')
                               ->with('success', 'Login successful!');

            case 'password_reset':
                // For password reset, redirect to password reset form
                return redirect()->route('password.reset.form', ['email' => $email])
                               ->with('success', 'OTP verified! You can now reset your password.');

            default:
                return redirect()->route('login')->with('error', 'Invalid verification type.');
        }
    }

    /**
     * Resend OTP.
     */
    public function resendOtp(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'email' => 'required|email',
            'type' => 'required|in:registration,login,password_reset',
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator);
        }

        $email = $request->email;
        $type = $request->type;

        $user = User::where('email', $email)->first();

        if (!$user) {
            return back()->with('error', 'User not found.');
        }

        if ($this->otpService->generateAndSendOtp($email, $type)) {
            return back()->with('success', 'New OTP code sent to your email.');
        }

        return back()->with('error', 'Failed to send OTP. Please try again.');
    }
}
