<?php

namespace App\Services;

use App\Mail\VerificationCodeMail;
use App\Mail\ResetPasswordMail;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class EmailService
{
    public function sendVerificationCode($email, $code, $name)
    {
        try {
            Mail::to($email)->send(new VerificationCodeMail($code, $name));
            
            Log::info("Verification email sent to {$email}");
            return true;
        } catch (\Exception $e) {
            Log::error("Failed to send verification email to {$email}: " . $e->getMessage());
            Log::error("Error class: " . get_class($e));
            Log::error("Stack trace: " . $e->getTraceAsString());
            return false;
        }
    }

    public function sendPasswordResetLink($email, $token, $name)
    {
        try {
            // Use url() helper to avoid route parameter issues
            $resetUrl = url('/reset-password/' . $token);
            Mail::to($email)->send(new ResetPasswordMail($resetUrl, $name));
            
            Log::info("Password reset email sent to {$email}");
            return true;
        } catch (\Exception $e) {
            Log::error("Failed to send password reset email to {$email}: " . $e->getMessage());
            Log::error("Error class: " . get_class($e));
            Log::error("Stack trace: " . $e->getTraceAsString());
            return false;
        }
    }
}

