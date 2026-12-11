<?php

namespace App\Http\Controllers;

use App\Models\Member;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class MemberAuthController extends Controller
{
    /**
     * Show the member login form
     */
    public function showLoginForm()
    {
        return view('member.auth.login');
    }

    /**
     * Handle member login
     */
    public function login(Request $request)
    {
        $request->validate([
            'login' => 'required|string',
            'password' => 'required|string',
        ]);

        $loginField = $request->login;
        $password = $request->password;

        // Determine if login field is email or member ID
        $member = Member::where(function ($query) use ($loginField) {
            $query->where('email', $loginField)
                  ->orWhere('member_id', $loginField);
        })
        ->where('is_active', true)
        ->first();

        if (!$member || !Hash::check($password, $member->password)) {
            \App\Models\ActivityLog::create([
                'user_id' => $member?->id ?? 0, 'user_type' => \App\Models\Member::class, 'action' => 'login_failed',
                'description' => 'Failed member sign-in for "' . \Illuminate\Support\Str::limit($loginField, 80) . '"' . ($member ? ' (wrong password)' : ' (no active account)'),
                'ip_address' => $request->ip(), 'user_agent' => $request->userAgent(),
            ]);
            throw ValidationException::withMessages([
                'login' => ['The provided credentials are incorrect.'],
            ]);
        }

        Auth::guard('member')->login($member, $request->boolean('remember'));

        $request->session()->regenerate();
        \App\Services\ActivityLogger::log('login', "Member signed in ({$member->email})");

        return redirect()->intended(route('member.dashboard'));
    }

    /**
     * Handle member logout
     */
    public function logout(Request $request)
    {
        \App\Services\ActivityLogger::log('logout', 'Member signed out');
        Auth::guard('member')->logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('member.login');
    }

    /**
     * Show member dashboard
     */
    public function dashboard()
    {
        $member = Auth::guard('member')->user();
        
        // Get member statistics (with safe defaults for missing relationships)
        $stats = [
            'total_donations' => 0, // $member->donations()->sum('amount') ?? 0,
            'yearly_donations' => 0, // $member->donations()->whereYear('donation_date', now()->year)->sum('amount') ?? 0,
            'donation_count' => 0, // $member->donations()->count() ?? 0,
            'events_attended' => 0, // $member->eventAttendances()->count() ?? 0,
            'active_ministries' => 0, // $member->activeMinistries()->count() ?? 0,
        ];

        // Get recent activities (with safe defaults)
        $recentDonations = collect(); // Empty collection for now
        $recentEvents = collect(); // Empty collection for now

        // Get upcoming events (with safe defaults)
        $upcomingEvents = collect(); // Empty collection for now
        
        // Try to get events if they exist
        try {
            if (class_exists('\App\Models\Event')) {
                $upcomingEvents = \App\Models\Event::where('start_datetime', '>=', now())
                                              ->where('status', 'published')
                                              ->orderBy('start_datetime')
                                              ->take(3)
                                              ->get();
            }
        } catch (\Exception $e) {
            $upcomingEvents = collect();
        }

        // Get active programs (with safe defaults)
        $activePrograms = collect(); // Empty collection for now
        
        // Try to get programs if the model exists
        try {
            if (class_exists('\App\Models\Program')) {
                $activePrograms = \App\Models\Program::where('status', 'published')
                                               ->where('end_date', '>=', now())
                                               ->orderBy('start_date')
                                               ->take(3)
                                               ->get();
            }
        } catch (\Exception $e) {
            $activePrograms = collect();
        }

        return view('member.dashboard', compact(
            'member', 
            'stats', 
            'recentDonations', 
            'recentEvents', 
            'upcomingEvents',
            'activePrograms'
        ));
    }

    /**
     * Show member profile
     */
    public function profile()
    {
        $member = Auth::guard('member')->user();
        return view('member.profile', compact('member'));
    }

    /**
     * Update member profile
     */
    public function updateProfile(Request $request)
    {
        $member = Auth::guard('member')->user();

        // Phone numbers are stored the way Speso wants them (0241234567) so SMS, pay links and SMS password reset all work.
        foreach (['phone', 'whatsapp_phone', 'emergency_contact_phone'] as $f) {
            if ($request->filled($f)) {
                $request->merge([$f => \App\Support\Phone::clean($request->input($f))]);
            }
        }
        $mobile = ['nullable', 'regex:/^0\d{9}$/'];

        $validated = $request->validate([
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'middle_name' => 'nullable|string|max:255',
            'email' => 'required|email|max:255|unique:members,email,' . $member->id,
            'phone' => $mobile,
            'whatsapp_phone' => $mobile,
            'address' => 'nullable|string',
            'city' => 'nullable|string|max:255',
            'state' => 'nullable|string|max:255',
            'postal_code' => 'nullable|string|max:20',
            'occupation' => 'nullable|string|max:255',
            'employer' => 'nullable|string|max:255',
            'emergency_contact_name' => 'nullable|string|max:255',
            'emergency_contact_phone' => $mobile,
            'current_password' => 'nullable|string',
        ], [
            'phone.regex' => 'Enter a 10-digit mobile number, e.g. 0241234567.',
            'whatsapp_phone.regex' => 'Enter a 10-digit mobile number, e.g. 0241234567.',
            'emergency_contact_phone.regex' => 'Enter a 10-digit mobile number, e.g. 0241234567.',
        ]);

        // One number, one member: SMS password reset refuses numbers shared by two accounts.
        if (! empty($validated['phone'])) {
            $p = $validated['phone'];
            $taken = Member::where('id', '!=', $member->id)
                ->whereRaw("REPLACE(REPLACE(REPLACE(REPLACE(REPLACE(phone,' ',''),'+',''),'-',''),'(',''),')','') IN (?,?,?)", [$p, '233' . substr($p, 1), substr($p, 1)])
                ->exists();
            if ($taken) {
                return back()->withInput()->withErrors(['phone' => 'This phone number is already registered to another member. Contact the alumni office if it is yours.']);
            }
        }

        // Email and phone receive password-reset links and pay links, so changing them needs the current password.
        $cleanPhone = fn ($v) => \App\Support\Phone::clean((string) $v);
        $contactChanged = strcasecmp((string) $member->email, $validated['email']) !== 0
            || $cleanPhone($member->phone) !== $cleanPhone($validated['phone'] ?? null);
        if ($contactChanged && ! \Illuminate\Support\Facades\Hash::check((string) ($validated['current_password'] ?? ''), (string) $member->password)) {
            return back()->withInput()->withErrors(['current_password' => 'Enter your current password to change your email or phone number.']);
        }
        unset($validated['current_password']);

        // Unticked checkboxes are not sent at all, so read them explicitly or a member could never opt out.
        $validated['receive_newsletter'] = $request->boolean('receive_newsletter');
        $validated['receive_sms'] = $request->boolean('receive_sms');

        $member->update($validated);

        return back()->with('success', 'Profile updated successfully.');
    }

    /**
     * Change member password
     */
    public function changePassword(Request $request)
    {
        $request->validate([
            'current_password' => 'required',
            'password' => 'required|string|min:8|confirmed',
        ]);

        $member = Auth::guard('member')->user();

        if (!Hash::check($request->current_password, $member->password)) {
            throw ValidationException::withMessages([
                'current_password' => ['The current password is incorrect.'],
            ]);
        }

        $member->update([
            'password' => Hash::make($request->password),
        ]);

        return back()->with('success', 'Password changed successfully.');
    }

    /**
     * Enable mentoring for the authenticated member
     */
    public function enableMentoring(Request $request)
    {
        $member = Auth::guard('member')->user();

        $member->update([
            'willing_to_mentor' => true,
        ]);

        return redirect()->route('dashboard')
            ->with('success', 'Congratulations! You are now a mentor. Mentees can now request your guidance.');
    }
}
