<?php

namespace App\Http\Controllers\Member;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Validation\Rules\Password;
use App\Services\MNotifyService;

class FirstLoginController extends Controller
{
    /** Step 1 of a first sign-in: unclaimed profiles must pay the activation dues before anything can be edited. */
    public function showActivate(\Illuminate\Http\Request $request)
    {
        $member = $request->user('member');
        if ($member->isActivated()) {
            return redirect()->route('member.first-login.email');
        }

        return view('member.first-login.activate', [
            'member' => $member,
            'fee' => number_format((float) \App\Models\DuesPlan::activation()->amount, 2),
        ]);
    }

    /**
     * Show the email setup form
     */
    public function showEmailForm()
    {
        $member = Auth::guard('member')->user();
        return view('member.first-login.email', compact('member'));
    }

    /**
     * Update member email and phone
     */
    public function updateEmail(Request $request)
    {
        $request->merge(['phone' => \App\Support\Phone::clean($request->input('phone'))]);
        $member = Auth::guard('member')->user();
        $request->validate([
            'email' => ['required', 'email', 'max:255', 'unique:members,email,' . $member->id, 'unique:users,email'],
            'phone' => ['required', 'regex:/^0\d{9}$/', 'unique:members,phone,' . $member->id],
        ], [
            'phone.regex' => 'Enter a 10-digit mobile number, e.g. 0241234567.',
            'phone.unique' => 'This phone number is already registered to another member. Contact the alumni office if it is yours.',
        ]);

        $member->update([
            'email' => $request->email,
            'phone' => $request->phone,
        ]);

        // Send welcome SMS
        $this->sendWelcomeSMS($member);

        return redirect()->route('member.first-login.password')
            ->with('success', 'Email and phone updated successfully! A welcome SMS has been sent. Now please change your password.');
    }

    /**
     * Send welcome SMS to member
     */
    private function sendWelcomeSMS($member)
    {
        try {
            $message = "Welcome to USTED Alumni Connect, {$member->first_name}! "
                     . "Member ID: {$member->member_id}. "
                     . "Login: " . url('/login') . " "
                     . "Sign in with your index number. "
                     . "Next, pay your annual dues of GHS " . number_format(\App\Models\DuesPlan::activationFee(), 2) . " from your dashboard to activate your account.";

            // Use MNotify SMS service
            $smsService = app(MNotifyService::class);
            $result = $smsService->sendSMS($member->phone, $message);

            if ($result['success']) {
                \Log::info('Welcome SMS sent successfully', [
                    'member_id' => $member->member_id,
                    'phone' => $member->phone,
                    'message_id' => $result['message_id'] ?? null
                ]);
            } else {
                \Log::warning('Welcome SMS failed', [
                    'member_id' => $member->member_id,
                    'phone' => $member->phone,
                    'error' => $result['error'] ?? 'Unknown error'
                ]);
            }

        } catch (\Exception $e) {
            \Log::error('Failed to send welcome SMS to ' . $member->phone . ': ' . $e->getMessage());
            // Don't block the process if SMS fails
        }
    }

    /**
     * Show the password change form
     */
    public function showPasswordForm()
    {
        $member = Auth::guard('member')->user();
        return view('member.first-login.password', compact('member'));
    }

    /**
     * Update member password
     */
    public function updatePassword(Request $request)
    {
        $request->validate([
            'current_password' => ['required'],
            'password' => ['required', 'confirmed', Password::min(8)->mixedCase()->numbers()],
        ]);

        $member = Auth::guard('member')->user();

        // Verify current password
        if (!Hash::check($request->current_password, $member->password)) {
            return back()->withErrors(['current_password' => 'The current password is incorrect.']);
        }

        // Update password
        $member->update([
            'password' => Hash::make($request->password),
            'force_password_change' => false,
            'is_first_login' => false,
            'last_password_change' => now(),
        ]);

        // Send welcome email
        try {
            Mail::send('emails.alumni-welcome', ['member' => $member], function ($message) use ($member) {
                $message->to($member->email, $member->first_name . ' ' . $member->last_name)
                        ->subject('Welcome to USTED Alumni Association! 🎓');
            });
            
            \Log::info('Welcome email sent successfully to: ' . $member->email);
        } catch (\Exception $e) {
            \Log::error('Failed to send welcome email to ' . $member->email . ': ' . $e->getMessage());
            // Continue even if email fails - don't block the user
        }

        return redirect()->route('dashboard')
            ->with('success', 'Password changed successfully! Welcome to USTED Alumni Portal. A welcome email has been sent to your inbox.');
    }
}
