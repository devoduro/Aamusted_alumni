<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class MemberFirstLogin
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @return mixed
     */
    public function handle(Request $request, Closure $next)
    {
        // Only check for members
        if (Auth::guard('member')->check()) {
            $member = Auth::guard('member')->user();
            
            $firstLogin = empty($member->email) || empty($member->phone) || $member->force_password_change
                || (!empty($member->student_id) && Hash::check($member->student_id, $member->password));

            // Anyone can know a classmate's index number, so an unclaimed profile cannot be edited
            // (no contact details, no new password) until the activation dues are paid.
            if ($firstLogin && !$member->isActivated()) {
                if (!$request->routeIs('member.first-login.activate', 'member.activation.pay', 'member.logout', 'logout')) {
                    return redirect()->route('member.first-login.activate');
                }

                return $next($request);
            }

            // Check if member still has to give their email and phone number (we do not hold them for imported alumni)
            if (empty($member->email) || empty($member->phone)) {
                // Allow access to the email setup route
                if (!$request->routeIs('member.first-login.email') && !$request->routeIs('member.first-login.email.update')) {
                    return redirect()->route('member.first-login.email')
                        ->with('info', 'Please set your email address to continue.');
                }
            }
            // Check if member needs to change password (password is still default student_id)
            elseif ($member->force_password_change || (!empty($member->student_id) && Hash::check($member->student_id, $member->password))) {
                // Allow access to the password change route
                if (!$request->routeIs('member.first-login.password') && !$request->routeIs('member.first-login.password.update')) {
                    return redirect()->route('member.first-login.password')
                        ->with('info', 'Please change your password to continue.');
                }
            }
        }
        
        return $next($request);
    }
}
