<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use App\Models\User;
use App\Models\Employee;

class ForgotPasswordController extends Controller
{
    // Step 1: Show email input form
    public function showForgotForm()
    {
        return view('auth.forgot');
    }

    // Step 2: Generate OTP and send mail
    public function sendOtp(Request $request)
    {
        $request->validate(['email' => 'required|email']);

        $user = Employee::where('email', $request->email)->first();
        if (!$user) {
            return response()->json(['status' => false, 'message' => 'Email not found'], 404);
        }

        $otp = rand(100000, 999999);

        DB::table('password_resets')->updateOrInsert(
            ['email' => $request->email],
            ['otp' => $otp, 'created_at' => now()]
        );

        // Store email in session for later steps
        session(['reset_email' => $request->email]);

        // Log OTP locally for debugging
        Log::info("OTP for {$request->email} is {$otp}");

        // Send OTP via mail
        Mail::raw("Your OTP for password reset is: $otp", function ($message) use ($request) {
            $message->to($request->email)
                    ->subject('Password Reset OTP');
        });

        // Return JSON (no redirect)
        return response()->json([
            'status' => true,
            'message' => 'OTP sent successfully!',
            'redirect_url' => route('forgot.verifyForm')
        ]);
    }

    // Step 3: Show OTP verify form
    public function showVerifyForm()
    {
        $email = session('reset_email');
        if (!$email) {
            return redirect()->route('forgot.form')->withErrors(['email' => 'Session expired, please try again.']);
        }

        return view('auth.verify_otp', compact('email'));
    }

    // Step 4: Verify OTP
    public function verifyOtp(Request $request)
    {
        $email = session('reset_email');

        $request->validate([
            'otp' => 'required|digits:6'
        ]);

        $record = DB::table('password_resets')
            ->where('email', $email)
            ->where('otp', $request->otp)
            ->first();

        if (!$record) {
            return response()->json(['status' => false, 'message' => 'Invalid OTP'], 400);
        }

        return response()->json([
            'status' => true,
            'message' => 'OTP verified successfully!',
            'redirect_url' => route('forgot.resetForm')
        ]);
    }

    // Step 5: Show reset password form
    public function showResetForm()
    {
        $email = session('reset_email');
        if (!$email) {
            return redirect()->route('forgot.form')->withErrors(['email' => 'Session expired, please try again.']);
        }

        return view('auth.reset_password', compact('email'));
    }

    // Step 6: Update password
    public function resetPassword(Request $request)
    {
        $email = session('reset_email');

        $request->validate([
            'password' => 'required|confirmed|min:6',
        ]);

        $user = Employee::where('email', $email)->first();
        if (!$user) {
            return response()->json(['status' => false, 'message' => 'Invalid email'], 404);
        }

        $user->update(['password' => Hash::make($request->password)]);
        DB::table('password_resets')->where('email', $email)->delete();

        // Clear session email
        session()->forget('reset_email');

        return response()->json([
            'status' => true,
            'message' => 'Password reset successfully!',
            'redirect_url' => route('login')
        ]);
    }
}
