<?php

namespace App\Services;

use App\Models\Otp;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;

class OtpService
{
    /**
     * Generate and send OTP to email.
     */
    public function generateAndSendOtp(string $email, string $type = 'registration'): bool
    {
        try {
            $otpRecord = Otp::generateOtp($email, $type);
            
            // Send OTP via email
            $this->sendOtpEmail($email, $otpRecord->otp, $type);
            
            return true;
        } catch (\Exception $e) {
            Log::error('Failed to generate and send OTP: ' . $e->getMessage());
            return false;
        }
    }

    /**
     * Verify OTP.
     */
    public function verifyOtp(string $email, string $otp, string $type = 'registration'): bool
    {
        return Otp::verifyOtp($email, $otp, $type);
    }

    /**
     * Send OTP email.
     */
    private function sendOtpEmail(string $email, string $otp, string $type): void
    {
        $subject = $this->getEmailSubject($type);
        $message = $this->getEmailMessage($otp, $type);

        Mail::raw($message, function ($mail) use ($email, $subject) {
            $mail->to($email)
                 ->subject($subject);
        });
    }

    /**
     * Get email subject based on type.
     */
    private function getEmailSubject(string $type): string
    {
        return match($type) {
            'registration' => 'Email Verification - OTP Code',
            'login' => 'Login Verification - OTP Code',
            'password_reset' => 'Password Reset - OTP Code',
            default => 'Verification Code'
        };
    }

    /**
     * Get email message based on type.
     */
    private function getEmailMessage(string $otp, string $type): string
    {
        $action = match($type) {
            'registration' => 'complete your registration',
            'login' => 'complete your login',
            'password_reset' => 'reset your password',
            default => 'verify your account'
        };

        return "Your OTP code is: {$otp}\n\nUse this code to {$action}.\n\nThis code will expire in 10 minutes.\n\nIf you didn't request this code, please ignore this email.";
    }
}