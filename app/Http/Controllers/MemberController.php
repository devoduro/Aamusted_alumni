<?php

namespace App\Http\Controllers;

use App\Models\Member;
use App\Models\Family;
use App\Models\Ministry;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Storage;
use Maatwebsite\Excel\Facades\Excel;
use Barryvdh\DomPDF\Facade\Pdf;
use App\Exports\MembersExport;

class MemberController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = Member::where('is_active', true);
        
        // Search functionality
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('first_name', 'like', "%{$search}%")
                  ->orWhere('last_name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('phone', 'like', "%{$search}%")
                  ->orWhere('member_id', 'like', "%{$search}%")
                  // Full index numbers are not discoverable by search unless the viewer may see them.
                  ->when(auth()->guard('web')->user()?->hasRole(['admin', 'super-admin']), fn ($w) => $w->orWhere('student_id', 'like', "%{$search}%"));
            });
        }
        
        // Filter by alumni status
        if ($request->filled('status')) {
            $query->where('alumni_status', $request->status);
        }
        
        // Filter by verification status
        if ($request->filled('verification')) {
            if ($request->verification === 'verified') {
                $query->where('is_verified', true);
            } else {
                $query->where('is_verified', false);
            }
        }
        
        // Filter by gender
        if ($request->filled('gender')) {
            $query->where('gender', $request->gender);
        }
        
        // Filter by graduation year
        if ($request->filled('graduation_year')) {
            $query->where('graduation_year', $request->graduation_year);
        }
        
        // Filter by faculty
        if ($request->filled('faculty_id')) {
            $query->where('faculty_id', $request->faculty_id);
        }
        
        // Filter by department
        if ($request->filled('department_id')) {
            $query->where('department_id', $request->department_id);
        }
        
        // Filter by program
        if ($request->filled('program_id')) {
            $query->where('academic_program_id', $request->program_id);
        }
        
        // Filter by campus
        if ($request->filled('campus')) {
            $query->where('campus', $request->campus);
        }
        
        // Filter by industry
        if ($request->filled('industry')) {
            $query->where('industry', $request->industry);
        }
        
        // Sorting
        $sortBy = $request->get('sort', 'first_name');
        $sortDirection = $request->get('direction', 'asc');
        
        if ($sortBy === 'name') {
            $query->orderBy('first_name', $sortDirection)->orderBy('last_name', $sortDirection);
        } elseif ($sortBy === 'graduation_year') {
            $query->orderBy('graduation_year', $sortDirection);
        } elseif ($sortBy === 'alumni_registration_date') {
            $query->orderBy('alumni_registration_date', $sortDirection);
        } else {
            $query->orderBy($sortBy, $sortDirection);
        }
        
        $members = $query->paginate(20)->withQueryString();
        
        // Calculate alumni statistics
        $stats = [
            'total_alumni' => Member::where('is_active', true)->count(),
            'verified_alumni' => Member::where('is_verified', true)->where('is_active', true)->count(),
            'pending_registrations' => Member::where('is_verified', false)->where('is_active', true)->count(),
            'new_registrations' => Member::whereMonth('alumni_registration_date', now()->month)
                                        ->whereYear('alumni_registration_date', now()->year)
                                        ->count(),
            'active_mentorships' => Member::where('willing_to_mentor', true)->where('is_active', true)->count(),
            'job_postings' => 0, // Will be updated when job posting system is implemented
            'faculty_stats' => [
                'Technology' => Member::where('faculty', 'Technology')->where('is_active', true)->count(),
                'Business' => Member::where('faculty', 'Business')->where('is_active', true)->count(),
                'Engineering' => Member::where('faculty', 'Engineering')->where('is_active', true)->count(),
                'Health' => Member::where('faculty', 'Health Sciences')->where('is_active', true)->count(),
            ],
        ];
        
        // Get filter options from database tables
        $faculties = \App\Models\Faculty::active()->orderBy('name')->get();
        $departments = \App\Models\Department::active()->orderBy('name')->get();
        $programs = \App\Models\AcademicProgram::active()->orderBy('name')->get();
                      
        $industries = Member::where('is_active', true)
                           ->whereNotNull('industry')
                           ->distinct()
                           ->pluck('industry')
                           ->sort();
                           
        $graduationYears = Member::where('is_active', true)
                                ->whereNotNull('graduation_year')
                                ->distinct()
                                ->orderBy('graduation_year', 'desc')
                                ->pluck('graduation_year');
        
        // Get pending registrations for admin approval
        $pendingMembers = Member::where('is_verified', false)
                               ->where('is_active', true)
                               ->orderBy('created_at', 'desc')
                               ->limit(10)
                               ->get();
        
        return view('members.index', compact('members', 'stats', 'faculties', 'departments', 'programs', 'industries', 'graduationYears', 'pendingMembers'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        try {
            $families = \App\Models\Family::where('is_active', true)->orderBy('family_name')->get();
        } catch (\Exception $e) {
            $families = collect();
        }
        
        try {
            $ministries = \App\Models\Ministry::where('is_active', true)->orderBy('name')->get();
        } catch (\Exception $e) {
            $ministries = collect();
        }
        
        return view('members.create', compact('families', 'ministries'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'middle_name' => 'nullable|string|max:255',
            'title' => 'nullable|string|max:50',
            'email' => 'nullable|email|unique:members,email',
            'phone' => 'nullable|string|max:20',
            'whatsapp_phone' => 'nullable|string|max:20',
            'alternate_phone' => 'nullable|string|max:20',
            'date_of_birth' => 'nullable|date|before:today',
            'gender' => 'nullable|in:male,female',
            'marital_status' => 'nullable|in:single,married,divorced,widowed',
            'church_affiliation' => 'nullable|string|max:255',
            'address' => 'nullable|string',
            'city' => 'nullable|string|max:255',
            'state' => 'nullable|string|max:255',
            'postal_code' => 'nullable|string|max:20',
            'country' => 'nullable|string|max:255',
            'occupation' => 'nullable|string|max:255',
            'employer' => 'nullable|string|max:255',
            'membership_date' => 'nullable|date',
            'membership_status' => 'required|in:active,inactive,transferred,deceased',
            'membership_type' => 'nullable|in:member,visitor,friend,associate',
            'chapter' => 'required|in:ACCRA,KUMASI,NEW JESSY,STUDENTS',
            'family_id' => 'nullable|exists:families,id',
            'relationship_to_head' => 'nullable|string|max:50',
            'emergency_contact_name' => 'nullable|string',
            'emergency_contact_phone' => 'nullable|string|max:20',
            'medical_conditions' => 'nullable|string',
            'special_needs' => 'nullable|string',
            'notes' => 'nullable|string',
            'is_baptized' => 'boolean',
            'baptism_date' => 'nullable|date',
            'is_confirmed' => 'boolean',
            'confirmation_date' => 'nullable|date',
            'skills_talents' => 'nullable|string',
            'interests' => 'nullable|string',
            'receive_newsletter' => 'boolean',
            'receive_sms' => 'boolean',
            'photo' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'ministries' => 'nullable|array',
            'ministries.*' => 'exists:ministries,id'
        ]);
        
        // Handle photo upload
        if ($request->hasFile('photo')) {
            $validated['photo_path'] = $request->file('photo')->store('members/photos', 'public');
        }
        
        $member = Member::create($validated);
        
        // Attach ministries if provided
        if ($request->filled('ministries')) {
            foreach ($request->ministries as $ministryId) {
                $member->ministries()->attach($ministryId, [
                    'role' => 'member',
                    'joined_date' => now(),
                    'is_active' => true
                ]);
            }
        }
        
        return redirect()->route('members.show', $member)
                        ->with('success', 'Member created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Member $member)
    {
        $member->load([
            'family',
            'ministries' => function ($query) {
                $query->withPivot(['role', 'joined_date', 'left_date', 'is_active', 'notes']);
            },
            'donations' => function ($query) {
                $query->orderBy('donation_date', 'desc')->limit(10);
            },
            'eventAttendances.event',
            'organizedEvents' => function ($query) {
                $query->upcoming()->limit(5);
            }
        ]);
        
        return view('members.show', compact('member'));
    }

    /**
     * Printable account statement: dues and contributions for one member.
     * Admins can print anyone's; a member can print only their own.
     */
    public function statement(Request $request, Member $member)
    {
        $admin = auth()->guard('web')->check() && auth()->guard('web')->user()->role === 'admin';
        $self = auth()->guard('member')->check() && auth()->guard('member')->id() === $member->id;
        abort_unless($admin || $self, 403);

        $data = $request->validate(['from' => ['nullable', 'date'], 'to' => ['nullable', 'date', 'after_or_equal:from']]);
        $from = $data['from'] ?? null;
        $to = $data['to'] ?? now()->toDateString();

        $range = fn ($q, $col) => $q->when($from, fn ($q) => $q->whereDate($col, '>=', $from))->whereDate($col, '<=', $to);

        $payments = $range(\App\Models\MemberPayment::where('member_id', $member->id)->where('status', 'confirmed'), 'payment_date')->orderBy('payment_date')->get();
        $dues = $payments->where('payment_type', 'alumni_dues')->values();
        $otherPayments = $payments->where('payment_type', '!=', 'alumni_dues')->values();
        $donations = $range(\App\Models\Donation::where('member_id', $member->id)->where('status', 'confirmed'), 'donation_date')->orderBy('donation_date')->get();
        $outstanding = \App\Models\DuesInvoice::with('plan:id,name')->where('member_id', $member->id)->outstanding()->orderBy('created_at')->get();

        $totals = [
            'dues' => (float) $dues->sum('amount'),
            'contributions' => (float) $otherPayments->sum('amount') + (float) $donations->sum('amount'),
            'outstanding' => (float) $outstanding->sum('amount'),
        ];

        return view('members.statement', compact('member', 'dues', 'otherPayments', 'donations', 'outstanding', 'totals', 'from', 'to'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Member $member)
    {
        // Get available options for form dropdowns from academic structure
        $faculties = \App\Models\Faculty::active()->orderBy('name')->get();
        $departments = \App\Models\Department::active()->orderBy('name')->get();
        $programs = \App\Models\AcademicProgram::active()->orderBy('name')->get();
        $halls = \App\Models\Hall::options($member->hall_residence);
        
        // Get member's current faculty and department IDs for pre-selection
        $memberFaculty = null;
        $memberDepartment = null;
        if ($member->faculty) {
            $memberFaculty = \App\Models\Faculty::where('name', $member->faculty)->first();
        }
        if ($member->department) {
            $memberDepartment = \App\Models\Department::where('name', $member->department)->first();
        }
        
        return view('members.edit', compact('member', 'faculties', 'departments', 'programs', 'halls', 'memberFaculty', 'memberDepartment'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Member $member)
    {
        $validated = $request->validate([
            // Personal Information
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'email' => ['nullable', 'email', Rule::unique('members')->ignore($member->id)],
            'phone' => 'nullable|string|max:20',
            'whatsapp_phone' => 'nullable|string|max:20',
            'date_of_birth' => 'nullable|date|before:today',
            'gender' => 'nullable|in:male,female,other',
            'marital_status' => 'nullable|in:single,married,divorced,widowed',
            
            // Academic Information
            'student_id' => 'required|string|max:50',
            'graduation_year' => 'nullable|integer|min:1950|max:' . date('Y'),
            'faculty' => 'nullable|string|max:255',
            'department' => 'nullable|string|max:255',
            'program' => 'nullable|string|max:255',
            'hall_residence' => 'nullable|string|max:255',
            'campus' => 'nullable|in:Kumasi,Mampong',
            'cgpa' => 'nullable|numeric|min:0|max:4',
            'class_of_degree' => 'nullable|in:first_class,second_class_upper,second_class_lower,third_class,pass',
            
            // Professional Information
            'current_position' => 'nullable|string|max:255',
            'employer' => 'nullable|string|max:255',
            'industry' => 'nullable|string|max:255',
            'work_address' => 'nullable|string|max:500',
            'linkedin_profile' => 'nullable|url|max:500',
            
            // Location Information
            'address' => 'nullable|string|max:500',
            'city' => 'nullable|string|max:255',
            'country' => 'nullable|string|max:255',
            
            // Alumni Settings & Preferences
            'profile_public' => 'boolean',
            'allow_networking' => 'boolean',
            'willing_to_mentor' => 'boolean',
            'seeking_mentorship' => 'boolean',
            'receive_newsletter' => 'boolean',
            'receive_job_alerts' => 'boolean',
            'receive_event_invites' => 'boolean',
            'skills_talents' => 'nullable|string|max:1000',
            
            // System Fields
            'is_active' => 'boolean',
            'photo' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048'
        ]);
        
        // Handle photo upload
        if ($request->hasFile('photo')) {
            // Delete old photo if exists
            if ($member->photo_path) {
                Storage::disk('public')->delete($member->photo_path);
            }
            $validated['photo_path'] = $request->file('photo')->store('members/photos', 'public');
        }
        
        // Process skills_talents as array if provided as comma-separated string
        if (isset($validated['skills_talents']) && is_string($validated['skills_talents'])) {
            $skills = array_map('trim', explode(',', $validated['skills_talents']));
            $skills = array_filter($skills); // Remove empty values
            $validated['skills_talents'] = $skills;
        }
        
        // Set default values for boolean fields if not provided
        $validated['profile_public'] = $request->has('profile_public');
        $validated['allow_networking'] = $request->has('allow_networking');
        $validated['willing_to_mentor'] = $request->has('willing_to_mentor');
        $validated['seeking_mentorship'] = $request->has('seeking_mentorship');
        $validated['receive_newsletter'] = $request->has('receive_newsletter');
        $validated['receive_job_alerts'] = $request->has('receive_job_alerts');
        $validated['receive_event_invites'] = $request->has('receive_event_invites');
        $validated['is_active'] = $request->has('is_active') ? true : $member->is_active; // Preserve existing if not provided
        
        $member->update($validated);
        
        return redirect()->route('members.show', $member)
                        ->with('success', 'Alumni profile updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Member $member)
    {
        // Delete photo if exists
        if ($member->photo_path) {
            Storage::disk('public')->delete($member->photo_path);
        }
        
        $member->delete();
        
        return redirect()->route('members.index')
                        ->with('success', 'Member deleted successfully.');
    }

    /**
     * Export members data in multiple formats
     */
    public function export(Request $request)
    {
        $format = $request->get('format', 'csv'); // Default to CSV
        
        $query = Member::where('is_active', true);
        
        // Apply same filters as index method
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('first_name', 'like', "%{$search}%")
                  ->orWhere('last_name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('phone', 'like', "%{$search}%")
                  ->orWhere('member_id', 'like', "%{$search}%")
                  // Full index numbers are not discoverable by search unless the viewer may see them.
                  ->when(auth()->guard('web')->user()?->hasRole(['admin', 'super-admin']), fn ($w) => $w->orWhere('student_id', 'like', "%{$search}%"));
            });
        }
        
        // Alumni-specific filters
        if ($request->filled('verification')) {
            if ($request->verification === 'verified') {
                $query->where('is_verified', true);
            } else {
                $query->where('is_verified', false);
            }
        }
        
        if ($request->filled('graduation_year')) {
            $query->where('graduation_year', $request->graduation_year);
        }
        
        if ($request->filled('faculty')) {
            $query->where('faculty', $request->faculty);
        }
        
        if ($request->filled('department')) {
            $query->where('department', $request->department);
        }
        
        if ($request->filled('hall')) {
            $query->where('hall_residence', $request->hall);
        }
        
        if ($request->filled('industry')) {
            $query->where('industry', $request->industry);
        }
        
        // Legacy filters
        if ($request->filled('status')) {
            $query->where('membership_status', $request->status);
        }
        
        if ($request->filled('gender')) {
            $query->where('gender', $request->gender);
        }
        
        $members = $query->orderBy('first_name')->orderBy('last_name')->get();
        
        $timestamp = now()->format('Y-m-d_H-i-s');
        
        switch ($format) {
            case 'excel':
                return Excel::download(new MembersExport($members), "members_export_{$timestamp}.xlsx");
                
            case 'pdf':
                // Use alumni-specific PDF template
                $pdf = Pdf::loadView('exports.alumni-pdf', compact('members'))
                    ->setPaper('a4', 'landscape')
                    ->setOptions([
                        'defaultFont' => 'sans-serif',
                        'isRemoteEnabled' => true,
                        'isHtml5ParserEnabled' => true,
                    ]);
                return $pdf->download("USTED_alumni_export_{$timestamp}.pdf");
                
            case 'csv':
            default:
                $filename = "members_export_{$timestamp}.csv";
                
                $headers = [
                    'Content-Type' => 'text/csv',
                    'Content-Disposition' => 'attachment; filename="' . $filename . '"',
                ];
                
                $callback = function() use ($members) {
                    $file = fopen('php://output', 'w');
                    
                    // CSV Headers
                    fputcsv($file, [
                        'Member ID',
                        'First Name',
                        'Last Name',
                        'Email',
                        'Phone',
                        'Gender',
                        'Date of Birth',
                        'Age',
                        'Address',
                        'City',
                        'State',
                        'Postal Code',
                        'Family Name',
                        'Chapter',
                        'Membership Status',
                        'Membership Type',
                        'Membership Date',
                        'Ministries',
                        'Created At'
                    ]);
                    
                    // CSV Data
                    foreach ($members as $member) {
                        $age = $member->date_of_birth ? \Carbon\Carbon::parse($member->date_of_birth)->age : '';
                        $ministries = $member->ministries->pluck('name')->join(', ');
                        
                        fputcsv($file, [
                            $member->member_id,
                            $member->first_name,
                            $member->last_name,
                            $member->email,
                            $member->phone,
                            ucfirst($member->gender ?? ''),
                            $member->date_of_birth ? \Carbon\Carbon::parse($member->date_of_birth)->format('Y-m-d') : '',
                            $age,
                            $member->address,
                            $member->city,
                            $member->state,
                            $member->postal_code,
                            $member->family ? $member->family->family_name : '',
                            $member->chapter ?? 'ACCRA',
                            ucfirst($member->membership_status),
                            ucfirst($member->membership_type),
                            $member->membership_date ? \Carbon\Carbon::parse($member->membership_date)->format('Y-m-d') : '',
                            $ministries,
                            $member->created_at->format('Y-m-d H:i:s')
                        ]);
                    }
                    
                    fclose($file);
                };
                
                return response()->stream($callback, 200, $headers);
        }
    }

    /**
     * Generate member ID card
     */
    public function generateIdCard(Member $member)
    {
        // This would generate a PDF ID card
        // For now, return a simple response
        return response()->json(['message' => 'ID card generation to be implemented']);
    }

    /**
     * Get member statistics
     */
    public function statistics()
    {
        $stats = [
            'total_members' => Member::count(),
            'active_members' => Member::active()->count(),
            'new_this_month' => Member::whereMonth('created_at', now()->month)->count(),
            'by_gender' => Member::selectRaw('gender, COUNT(*) as count')
                                ->groupBy('gender')
                                ->pluck('count', 'gender'),
            'by_age_group' => [
                'children' => Member::byAgeRange(0, 12)->count(),
                'youth' => Member::byAgeRange(13, 25)->count(),
                'adults' => Member::byAgeRange(26, 59)->count(),
                'seniors' => Member::byAgeRange(60, 120)->count(),
            ],
            'by_membership_status' => Member::selectRaw('membership_status, COUNT(*) as count')
                                          ->groupBy('membership_status')
                                          ->pluck('count', 'membership_status'),
        ];
        
        return response()->json($stats);
    }
}
