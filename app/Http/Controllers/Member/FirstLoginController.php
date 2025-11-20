<?php

namespace App\Http\Controllers\Member;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;

class FirstLoginController extends Controller
{
    /**
     * Show the email setup form
     */
    public function showEmailForm()
    {
        $member = Auth::guard('member')->user();
        return view('member.first-login.email', compact('member'));
    }

    /**
     * Update member email
     */
    public function updateEmail(Request $request)
    {
        $request->validate([
            'email' => ['required', 'email', 'unique:members,email', 'unique:users,email'],
        ]);

        $member = Auth::guard('member')->user();
        $member->update([
            'email' => $request->email,
        ]);

        return redirect()->route('member.first-login.password')
            ->with('success', 'Email updated successfully! Now please change your password.');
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

        // Update password and clear first login flags
        $member->update([
            'password' => Hash::make($request->password),
            'is_first_login' => false,
            'force_password_change' => false,
            'last_password_change' => now(),
        ]);

        return redirect()->route('dashboard')
            ->with('success', 'Password changed successfully! Welcome to AAMUSTED Alumni Portal.');
    }
}
