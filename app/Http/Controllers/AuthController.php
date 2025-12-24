<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Services\EmailService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('auth.login');
    }

    public function showSignup()
    {
        return view('auth.signup');
    }

    public function signup(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'first_name' => 'required|string|max:100',
            'last_name' => 'required|string|max:100',
            'email' => 'required|email:rfc,dns|unique:users,email',
            'phone' => 'required|string',
            'password' => 'required|string|min:8',
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        // Format phone number: ensure it starts with +964
        $phone = $request->phone;
        // Remove any existing +964 prefix and spaces
        $phone = preg_replace('/^\+964\s*/', '', $phone);
        $phone = preg_replace('/\s+/', '', $phone);
        
        // Validate Iraqi phone number format (10 digits starting with 7, e.g., 750, 770, 780, 790)
        if (!preg_match('/^7[0-9]{9}$/', $phone)) {
            return back()->withErrors(['phone' => 'Please enter a valid Iraqi mobile number (e.g., 750 123 4567)'])->withInput();
        }

        // Add +964 prefix
        $fullPhone = '+964' . $phone;

        // Check if phone already exists
        if (User::where('phone', $fullPhone)->exists()) {
            return back()->withErrors(['phone' => 'This phone number is already registered'])->withInput();
        }

        // Check if email already exists
        if (User::where('email', $request->email)->exists()) {
            return back()->withErrors(['email' => 'This email is already registered'])->withInput();
        }

        // Generate verification code (6 digits)
        $verificationCode = str_pad(random_int(0, 999999), 6, '0', STR_PAD_LEFT);

        // Sanitize inputs to prevent XSS attacks
        $firstName = strip_tags(trim($request->first_name));
        $lastName = strip_tags(trim($request->last_name));
        $email = strtolower(trim($request->email));
        $fullName = $firstName . ' ' . $lastName;

        // Store signup data in session (DO NOT create user yet)
        session([
            'signup_data' => [
                'name' => $fullName,
                'email' => $email,
                'phone' => $fullPhone,
                'password' => Hash::make($request->password), // Hash password here
            ],
            'verification_code' => $verificationCode,
            'last_resend_time' => time(),
        ]);

        // Send email verification code using Brevo
        $emailService = new EmailService();
        $emailSent = $emailService->sendVerificationCode($email, $verificationCode, $fullName);

        if (!$emailSent) {
            \Log::error("Failed to send verification email to {$request->email}");
            return back()->with('error', 'Failed to send verification code. Please check your email configuration and try again.')->withInput();
        }

        return redirect()->route('verify.email')->with('email', $email)->with('success', 'Verification code sent to your email!');
    }

    public function showVerify()
    {
        if (!session('signup_data')) {
            return redirect()->route('signup')->with('error', 'Please sign up first');
        }
        
        // Get resend cooldown time
        $lastResendTime = session('last_resend_time', 0);
        $cooldownSeconds = 60; // 60 seconds cooldown
        $canResend = (time() - $lastResendTime) >= $cooldownSeconds;
        $remainingSeconds = max(0, $cooldownSeconds - (time() - $lastResendTime));
        
        $email = session('signup_data')['email'] ?? session('email', 'your email');
        
        return view('auth.verify', compact('canResend', 'remainingSeconds', 'email'));
    }

    public function resendCode(Request $request)
    {
        if (!session('signup_data')) {
            return redirect()->route('signup')->with('error', 'Please sign up first');
        }

        // Rate limiting: Check if user can resend (60 seconds cooldown)
        $lastResendTime = session('last_resend_time', 0);
        $cooldownSeconds = 60;
        
        if ((time() - $lastResendTime) < $cooldownSeconds) {
            $remaining = $cooldownSeconds - (time() - $lastResendTime);
            return back()->with('error', "Please wait {$remaining} seconds before requesting a new code.");
        }

        $signupData = session('signup_data');
        $email = $signupData['email'];
        $name = $signupData['name'];

        // Generate new verification code
        $verificationCode = str_pad(random_int(0, 999999), 6, '0', STR_PAD_LEFT);
        
        // Check if mail is configured
        $mailHost = config('mail.mailers.smtp.host');
        
        // Update session with new code
        session([
            'verification_code' => $verificationCode,
            'last_resend_time' => time(),
        ]);

        // Send verification email
        $emailService = new EmailService();
        $emailSent = $emailService->sendVerificationCode($email, $verificationCode, $name);

        if (!$emailSent) {
            \Log::error("Failed to send verification email to {$email}");
            return back()->with('error', 'Failed to send verification code. Please check your email configuration and try again.');
        }

        return back()->with('success', 'Verification code has been resent to your email!');
    }

    public function verifyEmail(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'code' => 'required|string|size:6',
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator);
        }

        // Check if signup data exists in session
        $signupData = session('signup_data');
        if (!$signupData) {
            return redirect()->route('signup')->with('error', 'Session expired. Please sign up again.');
        }

        // Brute Force Protection for verification code
        $email = $signupData['email'];
        $ip = $request->ip();
        $lockoutKey = 'verify_lockout_' . md5($email . $ip);
        $attemptsKey = 'verify_attempts_' . md5($email . $ip);
        $maxAttempts = 5;
        $lockoutMinutes = 15;

        // Check if currently locked out
        if (Cache::has($lockoutKey)) {
            $lockoutExpires = Cache::get($lockoutKey);
            $remainingMinutes = ceil(($lockoutExpires - time()) / 60);
            return back()->with('error', "Too many failed attempts. Please try again in {$remainingMinutes} minute(s).");
        }

        // Verify the code
        $storedCode = session('verification_code');
        
        if (!$storedCode || $storedCode !== $request->code) {
            // Increment failed attempts
            $attempts = Cache::get($attemptsKey, 0) + 1;
            Cache::put($attemptsKey, $attempts, now()->addMinutes($lockoutMinutes));

            // Check if should lock out
            if ($attempts >= $maxAttempts) {
                Cache::put($lockoutKey, time() + ($lockoutMinutes * 60), now()->addMinutes($lockoutMinutes));
                Cache::forget($attemptsKey);
                \Log::warning("Verification blocked due to brute force attempt: {$email} from IP: {$ip}");
                return back()->with('error', "Too many failed attempts. Please try again in {$lockoutMinutes} minutes.");
            }

            $remainingAttempts = $maxAttempts - $attempts;
            return back()->with('error', "Invalid verification code. {$remainingAttempts} attempt(s) remaining.");
        }

        // Clear failed attempts on successful verification
        Cache::forget($attemptsKey);
        Cache::forget($lockoutKey);

        // Code is valid - NOW create the user in database
        $user = User::create([
            'name' => $signupData['name'],
            'username' => explode('@', $signupData['email'])[0], // Use email prefix as username
            'email' => $signupData['email'],
            'phone' => $signupData['phone'],
            'password' => $signupData['password'], // Use stored hashed password
            'email_verified_at' => now(),
            'role' => 'user',
        ]);

        // Clear session data
        session()->forget(['signup_data', 'verification_code', 'last_resend_time', 'email']);

        // Log the user in
        Auth::login($user);

        return redirect()->route('home')->with('success', 'Account created and verified successfully!');
    }

    public function login(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'email' => 'required|email:rfc,dns',
            'password' => 'required|string',
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        // Brute Force Protection - Check if account/IP is locked
        $email = strtolower($request->email);
        $ip = $request->ip();
        $lockoutKey = 'login_lockout_' . md5($email . $ip);
        $attemptsKey = 'login_attempts_' . md5($email . $ip);
        $maxAttempts = 5;
        $lockoutMinutes = 15;

        // Check if currently locked out
        if (Cache::has($lockoutKey)) {
            $lockoutExpires = Cache::get($lockoutKey);
            $remainingMinutes = ceil(($lockoutExpires - time()) / 60);
            return back()->with('error', "Too many failed login attempts. Please try again in {$remainingMinutes} minute(s).")->withInput();
        }

        $user = User::where('email', $email)->first();

        if (!$user || !Hash::check($request->password, $user->password)) {
            // Increment failed attempts
            $attempts = Cache::get($attemptsKey, 0) + 1;
            Cache::put($attemptsKey, $attempts, now()->addMinutes($lockoutMinutes));

            // Check if should lock out
            if ($attempts >= $maxAttempts) {
                Cache::put($lockoutKey, time() + ($lockoutMinutes * 60), now()->addMinutes($lockoutMinutes));
                Cache::forget($attemptsKey);
                \Log::warning("Account locked due to brute force attempt: {$email} from IP: {$ip}");
                return back()->with('error', "Too many failed login attempts. Your account is locked for {$lockoutMinutes} minutes.")->withInput();
            }

            $remainingAttempts = $maxAttempts - $attempts;
            return back()->with('error', "Invalid email or password. {$remainingAttempts} attempt(s) remaining.")->withInput();
        }

        if (!$user->email_verified_at) {
            return back()->with('error', 'Please verify your email address first');
        }

        // Clear failed attempts on successful credential verification
        Cache::forget($attemptsKey);
        Cache::forget($lockoutKey);

        // Generate verification code for login (6 digits)
        $verificationCode = str_pad(random_int(0, 999999), 6, '0', STR_PAD_LEFT);

        // Store login data in session
        session([
            'login_data' => [
                'user_id' => $user->id,
                'email' => $user->email,
                'name' => $user->name,
            ],
            'login_verification_code' => $verificationCode,
            'login_last_resend_time' => time(),
        ]);

        // Send verification email
        $emailService = new EmailService();
        $emailSent = $emailService->sendVerificationCode($user->email, $verificationCode, $user->name);

        if (!$emailSent) {
            \Log::error("Failed to send login verification email to {$user->email}");
            return back()->with('error', 'Failed to send verification code. Please try again.');
        }

        return redirect()->route('login.verify')->with('success', 'Verification code sent to your email!');
    }

    public function showLoginVerify()
    {
        if (!session('login_data')) {
            return redirect()->route('login')->with('error', 'Please login first');
        }
        
        // Get resend cooldown time
        $lastResendTime = session('login_last_resend_time', 0);
        $cooldownSeconds = 60; // 60 seconds cooldown
        $canResend = (time() - $lastResendTime) >= $cooldownSeconds;
        $remainingSeconds = max(0, $cooldownSeconds - (time() - $lastResendTime));
        
        $email = session('login_data')['email'] ?? 'your email';
        
        return view('auth.login-verify', compact('canResend', 'remainingSeconds', 'email'));
    }

    public function verifyLoginCode(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'code' => 'required|string|size:6',
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator);
        }

        // Check if login data exists in session
        $loginData = session('login_data');
        if (!$loginData) {
            return redirect()->route('login')->with('error', 'Session expired. Please login again.');
        }

        // Brute Force Protection for login verification code
        $email = $loginData['email'];
        $ip = $request->ip();
        $lockoutKey = 'login_verify_lockout_' . md5($email . $ip);
        $attemptsKey = 'login_verify_attempts_' . md5($email . $ip);
        $maxAttempts = 5;
        $lockoutMinutes = 15;

        // Check if currently locked out
        if (Cache::has($lockoutKey)) {
            $lockoutExpires = Cache::get($lockoutKey);
            $remainingMinutes = ceil(($lockoutExpires - time()) / 60);
            return back()->with('error', "Too many failed attempts. Please try again in {$remainingMinutes} minute(s).");
        }

        // Verify the code
        $storedCode = session('login_verification_code');
        
        if (!$storedCode || $storedCode !== $request->code) {
            // Increment failed attempts
            $attempts = Cache::get($attemptsKey, 0) + 1;
            Cache::put($attemptsKey, $attempts, now()->addMinutes($lockoutMinutes));

            // Check if should lock out
            if ($attempts >= $maxAttempts) {
                Cache::put($lockoutKey, time() + ($lockoutMinutes * 60), now()->addMinutes($lockoutMinutes));
                Cache::forget($attemptsKey);
                // Clear login session on lockout for security
                session()->forget(['login_data', 'login_verification_code', 'login_last_resend_time']);
                \Log::warning("Login verification blocked due to brute force attempt: {$email} from IP: {$ip}");
                return redirect()->route('login')->with('error', "Too many failed attempts. Please try again in {$lockoutMinutes} minutes.");
            }

            $remainingAttempts = $maxAttempts - $attempts;
            return back()->with('error', "Invalid verification code. {$remainingAttempts} attempt(s) remaining.");
        }

        // Clear failed attempts on successful verification
        Cache::forget($attemptsKey);
        Cache::forget($lockoutKey);

        // Code is valid - log the user in
        $user = User::find($loginData['user_id']);
        
        if (!$user) {
            return redirect()->route('login')->with('error', 'User not found. Please login again.');
        }

        // Clear session data
        session()->forget(['login_data', 'login_verification_code', 'login_last_resend_time']);

        // Log the user in
        Auth::login($user);

        return redirect()->route('home')->with('success', 'Logged in successfully!');
    }

    public function resendLoginCode(Request $request)
    {
        if (!session('login_data')) {
            return redirect()->route('login')->with('error', 'Please login first');
        }

        // Rate limiting: Check if user can resend (60 seconds cooldown)
        $lastResendTime = session('login_last_resend_time', 0);
        $cooldownSeconds = 60;
        
        if ((time() - $lastResendTime) < $cooldownSeconds) {
            $remaining = $cooldownSeconds - (time() - $lastResendTime);
            return back()->with('error', "Please wait {$remaining} seconds before requesting a new code.");
        }

        $loginData = session('login_data');
        $email = $loginData['email'];
        $name = $loginData['name'];

        // Generate new verification code
        $verificationCode = str_pad(random_int(0, 999999), 6, '0', STR_PAD_LEFT);
        
        // Update session with new code
        session([
            'login_verification_code' => $verificationCode,
            'login_last_resend_time' => time(),
        ]);

        // Send verification email
        $emailService = new EmailService();
        $emailSent = $emailService->sendVerificationCode($email, $verificationCode, $name);

        if (!$emailSent) {
            \Log::error("Failed to send login verification email to {$email}");
            return back()->with('error', 'Failed to send verification code. Please try again.');
        }

        return back()->with('success', 'Verification code has been resent to your email!');
    }

    public function logout()
    {
        Auth::logout();
        return redirect()->route('home');
    }

    public function showForgotPassword()
    {
        return view('auth.forgot-password');
    }

    public function forgotPassword(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'email' => 'required|email:rfc,dns|exists:users,email',
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        $user = User::where('email', $request->email)->first();

        if (!$user) {
            // Don't reveal if email exists or not for security
            return back()->with('success', 'If that email exists, we have sent a password reset link.');
        }

        // Generate reset token
        $token = Str::random(64);
        
        // Store token in password_reset_tokens table
        DB::table('password_reset_tokens')->updateOrInsert(
            ['email' => $request->email],
            [
                'token' => Hash::make($token),
                'created_at' => now()
            ]
        );

        // Send reset email
        $emailService = new EmailService();
        $emailSent = $emailService->sendPasswordResetLink($user->email, $token, $user->name);

        if (!$emailSent) {
            \Log::error("Failed to send password reset email to {$user->email}");
            return back()->with('error', 'Failed to send password reset email. Please try again later.');
        }

        return back()->with('success', 'Password reset link has been sent to your email!');
    }

    public function showResetPassword($token)
    {
        return view('auth.reset-password', ['token' => $token]);
    }

    public function resetPassword(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'token' => 'required',
            'email' => 'required|email:rfc,dns',
            'password' => 'required|string|min:8|confirmed',
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        // Check if token exists and is valid
        $passwordReset = DB::table('password_reset_tokens')
            ->where('email', $request->email)
            ->first();

        if (!$passwordReset) {
            return back()->with('error', 'Invalid or expired reset token.');
        }

        // Check if token matches
        if (!Hash::check($request->token, $passwordReset->token)) {
            return back()->with('error', 'Invalid reset token.');
        }

        // Check if token is expired (60 minutes)
        if (now()->diffInMinutes($passwordReset->created_at) > 60) {
            DB::table('password_reset_tokens')->where('email', $request->email)->delete();
            return back()->with('error', 'Reset token has expired. Please request a new one.');
        }

        // Update user password
        $user = User::where('email', $request->email)->first();
        if (!$user) {
            return back()->with('error', 'User not found.');
        }

        $user->update([
            'password' => Hash::make($request->password)
        ]);

        // Delete the reset token
        DB::table('password_reset_tokens')->where('email', $request->email)->delete();

        return redirect()->route('login')->with('success', 'Password has been reset successfully! You can now login with your new password.');
    }
}
