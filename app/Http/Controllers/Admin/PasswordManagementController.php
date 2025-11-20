<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Member;
use App\Models\PasswordResetLog;
use App\Models\Faculty;
use App\Models\Department;
use App\Models\AcademicProgram;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\DB;
use App\Mail\PasswordResetMail;

class PasswordManagementController extends Controller
{
    /**
     * Display password management dashboard
     */
    public function index()
    {
        $recentResets = PasswordResetLog::with(['member', 'resetBy'])
            ->latest()
            ->take(20)
            ->get();
        
        $stats = [
            'total_resets_today' => PasswordResetLog::whereDate('created_at', today())->count(),
            'total_resets_this_week' => PasswordResetLog::whereBetween('created_at', [now()->startOfWeek(), now()->endOfWeek()])->count(),
            'total_resets_this_month' => PasswordResetLog::whereMonth('created_at', now()->month)->count(),
            'bulk_resets_count' => PasswordResetLog::where('reset_type', 'bulk')->count(),
        ];
        
        return view('admin.password-management.index', compact('recentResets', 'stats'));
    }

    /**
     * Show form for individual password reset
     */
    public function resetIndividual($memberId)
    {
        $member = Member::findOrFail($memberId);
        return view('admin.password-management.reset-individual', compact('member'));
    }

    /**
     * Process individual password reset
     */
    public function processIndividualReset(Request $request, $memberId)
    {
        $request->validate([
            'notification_method' => 'required|in:email,sms,both,none',
            'notes' => 'nullable|string|max:500'
        ]);

        $member = Member::findOrFail($memberId);
        
        // Generate random password
        $newPassword = $this->generatePassword();
        
        // Update member password
        $member->update([
            'password' => Hash::make($newPassword)
        ]);
        
        // Log the reset
        // Get the member ID of the authenticated user if they are also a member
        $resetBy = null;
        if (auth()->check()) {
            $authenticatedMember = Member::where('email', auth()->user()->email)->first();
            $resetBy = $authenticatedMember ? $authenticatedMember->id : null;
        }
        
        $log = PasswordResetLog::create([
            'member_id' => $member->id,
            'reset_by' => $resetBy,
            'reset_type' => 'individual',
            'new_password_plain' => $newPassword,
            'notification_method' => $request->notification_method,
            'notes' => $request->notes
        ]);
        
        // Send notifications
        $this->sendNotifications($member, $newPassword, $request->notification_method, $log);
        
        return redirect()->route('admin.password-management.index')
            ->with('success', "Password reset successfully for {$member->full_name}. New password has been sent via {$request->notification_method}.");
    }

    /**
     * Show bulk password reset form
     */
    public function bulkResetForm()
    {
        $faculties = Faculty::active()->orderBy('name')->get();
        $departments = Department::active()->orderBy('name')->get();
        $programs = AcademicProgram::active()->orderBy('name')->get();
        
        return view('admin.password-management.bulk-reset', compact('faculties', 'departments', 'programs'));
    }

    /**
     * Process bulk password reset
     */
    public function processBulkReset(Request $request)
    {
        $request->validate([
            'filter_type' => 'required|in:all,faculty,department,program,graduation_year,custom',
            'faculty_id' => 'required_if:filter_type,faculty|exists:faculties,id',
            'department_id' => 'required_if:filter_type,department|exists:departments,id',
            'academic_program_id' => 'required_if:filter_type,program|exists:academic_programs,id',
            'graduation_year' => 'required_if:filter_type,graduation_year|integer',
            'member_ids' => 'required_if:filter_type,custom|array',
            'member_ids.*' => 'exists:members,id',
            'notification_method' => 'required|in:email,sms,both,none',
            'notes' => 'nullable|string|max:500'
        ]);

        // Get members based on filter
        $query = Member::query()->active();
        
        switch ($request->filter_type) {
            case 'all':
                // All active members
                break;
            case 'faculty':
                $query->where('faculty_id', $request->faculty_id);
                break;
            case 'department':
                $query->where('department_id', $request->department_id);
                break;
            case 'program':
                $query->where('academic_program_id', $request->academic_program_id);
                break;
            case 'graduation_year':
                $query->where('graduation_year', $request->graduation_year);
                break;
            case 'custom':
                $query->whereIn('id', $request->member_ids);
                break;
        }
        
        $members = $query->get();
        
        if ($members->isEmpty()) {
            return back()->with('error', 'No members found matching the selected criteria.');
        }
        
        // Confirm before processing
        if (!$request->has('confirmed')) {
            return view('admin.password-management.bulk-confirm', [
                'members' => $members,
                'filter_type' => $request->filter_type,
                'notification_method' => $request->notification_method,
                'notes' => $request->notes,
                'request_data' => $request->all()
            ]);
        }
        
        // Process bulk reset
        $resetCount = 0;
        $errors = [];
        
        DB::beginTransaction();
        try {
            foreach ($members as $member) {
                // Generate random password
                $newPassword = $this->generatePassword();
                
                // Update member password
                $member->update([
                    'password' => Hash::make($newPassword)
                ]);
                
                // Log the reset
                // Get the member ID of the authenticated user if they are also a member
                $resetBy = null;
                if (auth()->check()) {
                    $authenticatedMember = Member::where('email', auth()->user()->email)->first();
                    $resetBy = $authenticatedMember ? $authenticatedMember->id : null;
                }
                
                $log = PasswordResetLog::create([
                    'member_id' => $member->id,
                    'reset_by' => $resetBy,
                    'reset_type' => 'bulk',
                    'new_password_plain' => $newPassword,
                    'notification_method' => $request->notification_method,
                    'notes' => $request->notes
                ]);
                
                // Send notifications
                try {
                    $this->sendNotifications($member, $newPassword, $request->notification_method, $log);
                    $resetCount++;
                } catch (\Exception $e) {
                    $errors[] = "Failed to send notification to {$member->full_name}: " . $e->getMessage();
                }
            }
            
            DB::commit();
            
            $message = "Successfully reset passwords for {$resetCount} members.";
            if (!empty($errors)) {
                $message .= " However, some notifications failed to send.";
            }
            
            return redirect()->route('admin.password-management.index')
                ->with('success', $message)
                ->with('errors', $errors);
                
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'An error occurred during bulk password reset: ' . $e->getMessage());
        }
    }

    /**
     * View password reset history
     */
    public function history(Request $request)
    {
        $query = PasswordResetLog::with(['member', 'resetBy']);
        
        // Filter by reset type
        if ($request->filled('reset_type')) {
            $query->where('reset_type', $request->reset_type);
        }
        
        // Filter by date range
        if ($request->filled('start_date')) {
            $query->whereDate('created_at', '>=', $request->start_date);
        }
        if ($request->filled('end_date')) {
            $query->whereDate('created_at', '<=', $request->end_date);
        }
        
        // Filter by member
        if ($request->filled('member_id')) {
            $query->where('member_id', $request->member_id);
        }
        
        $resets = $query->latest()->paginate(50);
        
        return view('admin.password-management.history', compact('resets'));
    }

    /**
     * Generate a random password
     */
    private function generatePassword($length = 10)
    {
        return Str::random($length);
    }

    /**
     * Send password reset notifications
     */
    private function sendNotifications($member, $password, $method, $log)
    {
        if ($method === 'email' || $method === 'both') {
            if ($member->email) {
                try {
                    Mail::to($member->email)->send(new PasswordResetMail($member, $password));
                    $log->update([
                        'email_sent' => true,
                        'email_sent_at' => now()
                    ]);
                } catch (\Exception $e) {
                    \Log::error("Failed to send password reset email to {$member->email}: " . $e->getMessage());
                }
            }
        }
        
        if ($method === 'sms' || $method === 'both') {
            if ($member->phone) {
                try {
                    $this->sendSMS($member, $password);
                    $log->update([
                        'sms_sent' => true,
                        'sms_sent_at' => now()
                    ]);
                } catch (\Exception $e) {
                    \Log::error("Failed to send password reset SMS to {$member->phone}: " . $e->getMessage());
                }
            }
        }
    }

    /**
     * Send SMS notification
     */
    private function sendSMS($member, $password)
    {
        // Integrate with your SMS provider (e.g., MNotify, Twilio, etc.)
        $message = "Hello {$member->first_name}, your AAMUSTED Alumni password has been reset. Your new password is: {$password}. Please login and change it immediately.";
        
        // Example using MNotify (adjust based on your SMS service)
        // You'll need to implement this based on your SMS provider
        // For now, we'll just log it
        \Log::info("SMS to {$member->phone}: {$message}");
        
        // TODO: Implement actual SMS sending
        // Example:
        // $smsService = app(SmsService::class);
        // $smsService->send($member->phone, $message);
    }
}
