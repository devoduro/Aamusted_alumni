<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Member;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Password;

class ForgotPasswordController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Password Reset Controller
    |--------------------------------------------------------------------------
    |
    | This controller is responsible for handling password reset emails and
    | includes methods for sending these notifications from your application
    | to your users.
    |
    */

    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('guest');
    }
    
    /**
     * Display the form to request a password reset link.
     *
     * @return \Illuminate\View\View
     */
    public function showLinkRequestForm()
    {
        return view('auth.passwords.email');
    }
    
    /**
     * Send a reset link to the given user.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function sendResetLinkEmail(Request $request)
    {
        $request->validate(['email' => 'required|email']);

        $email = $request->email;
        
        // Check if email exists in members table first (alumni/members)
        $member = Member::where('email', $email)->first();
        
        if ($member) {
            // Send reset link for member
            $status = Password::broker('members')->sendResetLink(
                $request->only('email')
            );
        } else {
            // Check if email exists in users table (admin/staff)
            $user = User::where('email', $email)->first();
            
            if ($user) {
                // Send reset link for user
                $status = Password::broker('users')->sendResetLink(
                    $request->only('email')
                );
            } else {
                // Email not found in either table
                $status = Password::INVALID_USER;
            }
        }

        return $status == Password::RESET_LINK_SENT
                    ? back()->with('status', 'We have emailed your password reset link!')
                    : back()->withInput($request->only('email'))
                            ->withErrors(['email' => __($status)]);
    }
}
