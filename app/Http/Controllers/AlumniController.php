<?php

namespace App\Http\Controllers;

use App\Models\Member;
use App\Imports\AlumniImport;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Storage;
use SimpleSoftwareIO\QrCode\Facades\QrCode;
use Maatwebsite\Excel\Facades\Excel;

class AlumniController extends Controller
{
    /**
     * Display alumni directory
     */
    public function index(Request $request)
    {
        $query = Member::query()
            ->with(['hall'])
            ->where('is_active', true)
            ->where('is_verified', true)
            ->where('profile_public', true);

        // Apply filters
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('first_name', 'like', "%{$search}%")
                  ->orWhere('last_name', 'like', "%{$search}%");
            });
        }

        if ($request->filled('graduation_year')) {
            $query->where('graduation_year', $request->graduation_year);
        }

        if ($request->filled('faculty_id')) {
            $query->where('faculty_id', $request->faculty_id);
        }

        if ($request->filled('department_id')) {
            $query->where('department_id', $request->department_id);
        }

        if ($request->filled('program_id')) {
            $query->where('academic_program_id', $request->program_id);
        }

        if ($request->filled('industry')) {
            $query->where('industry', $request->industry);
        }

        if ($request->filled('location')) {
            $query->where('city', 'like', "%{$request->location}%");
        }

        // Sorting
        $sortBy = $request->get('sort', 'graduation_year');
        $sortDirection = $request->get('direction', 'desc');
        
        if ($sortBy === 'name') {
            $query->orderBy('first_name', $sortDirection)->orderBy('last_name', $sortDirection);
        } else {
            $query->orderBy($sortBy, $sortDirection);
        }

        $alumni = $query->paginate(24);

        // Calculate statistics
        $stats = [
            'total_alumni' => Member::where('is_active', true)->where('is_verified', true)->count(),
            'public_profiles' => Member::where('is_active', true)->where('is_verified', true)->where('profile_public', true)->count(),
            'mentors_available' => Member::where('is_active', true)->where('is_verified', true)->where('willing_to_mentor', true)->count(),
            'countries_represented' => Member::where('is_active', true)->where('is_verified', true)->whereNotNull('country')->distinct('country')->count(),
            'recent_graduates' => Member::where('is_active', true)->where('is_verified', true)->where('graduation_year', '>=', date('Y') - 5)->count(),
        ];

        // Get filter options from database tables
        $faculties = \App\Models\Faculty::active()->orderBy('name')->get();
        $departments = \App\Models\Department::active()->orderBy('name')->get();
        $programs = \App\Models\AcademicProgram::active()->orderBy('name')->get();

        $industries = Member::where('is_active', true)
                           ->where('is_verified', true)
                           ->where('profile_public', true)
                           ->whereNotNull('industry')
                           ->distinct()
                           ->pluck('industry')
                           ->sort();

        $graduationYears = Member::where('is_active', true)
                                ->where('is_verified', true)
                                ->where('profile_public', true)
                                ->whereNotNull('graduation_year')
                                ->selectRaw('graduation_year, COUNT(*) as count')
                                ->groupBy('graduation_year')
                                ->orderBy('graduation_year', 'desc')
                                ->get();

        $locations = Member::where('is_active', true)
                          ->where('is_verified', true)
                          ->where('profile_public', true)
                          ->whereNotNull('city')
                          ->distinct()
                          ->pluck('city')
                          ->sort();

        return view('alumni.index', compact('alumni', 'stats', 'faculties', 'departments', 'programs', 'industries', 'graduationYears', 'locations'));
    }

    /**
     * Show alumni registration form
     */
    public function create()
    {
        // Get available options for form dropdowns from academic structure
        // Only faculties that have at least one active department: Department is required on the form.
        $faculties = \App\Models\Faculty::active()->whereHas('departments', fn ($q) => $q->active())->orderBy('name')->get();
        $departments = \App\Models\Department::active()->orderBy('name')->get();
        $programs = \App\Models\AcademicProgram::active()->orderBy('name')->get();
        $halls = \App\Models\Hall::options();
        
        return view('alumni.register', compact('faculties', 'departments', 'programs', 'halls'));
    }

    /**
     * Store new alumni registration
     */
    /** Live check from the registration form: is this index number already in the system? Status only, no personal data. */
    public function checkIndex(Request $request)
    {
        $id = $this->normalizeIndex((string) $request->query('student_id'));
        if (! preg_match(self::INDEX_PATTERN, $id)) {
            return response()->json(['status' => 'invalid']);
        }

        return response()->json(['status' => Member::withTrashed()->where('student_id', $id)->exists() ? 'exists' : 'new']);
    }

    private const INDEX_PATTERN = '/^[A-Za-z0-9\/\-]{5,20}$/';

    private function normalizeIndex(string $v): string
    {
        return strtoupper(preg_replace('/\s+/', '', trim($v)));
    }

    public function store(Request $request)
    {
        $request->merge(['student_id' => $this->normalizeIndex((string) $request->input('student_id'))]);

        $validator = Validator::make($request->all(), [
            'student_id' => ['required', 'string', 'regex:' . self::INDEX_PATTERN, 'unique:members,student_id'],
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'email' => 'required|email|unique:members,email',
            'phone' => 'required|string',
            'graduation_year' => 'required|integer|min:1950|max:' . (date('Y') + 1),
            'program' => 'required|string',
            'department' => 'required|string',
            'faculty' => 'required|string',
            'campus' => 'nullable|in:Kumasi,Mampong',
            'hall_residence' => ['nullable', 'string', 'max:255', \Illuminate\Validation\Rule::in(\App\Models\Hall::options())],
            'password' => ['required', 'string', 'confirmed', \Illuminate\Validation\Rules\Password::min(8)->letters()->numbers()],
            'date_of_birth' => 'required|date',
            'gender' => 'required|in:male,female',
            'occupation' => 'nullable|string',
            'employer' => 'nullable|string',
            'city' => 'nullable|string',
            'country' => 'required|string',
            'photo' => 'nullable|image|mimes:jpeg,png,jpg|max:2048'
        ], [
            'student_id.unique' => 'This index number is already in the system. Please sign in instead, or use "Forgot password" (you can reset by SMS with your phone number).',
            'student_id.regex' => 'Enter a valid index number: 5-20 letters, digits, "/" or "-".',
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        $data = $request->all();
        // Not on the register (the unique rule above proves it): an admin must confirm the index number before approval.
        $data['index_on_register'] = false;
        $data['password'] = Hash::make($request->password);
        $data['alumni_registration_date'] = now();
        $data['membership_status'] = 'active';
        $data['alumni_status'] = 'active';
        $data['is_verified'] = false; // Requires admin verification

        // Handle photo upload
        if ($request->hasFile('photo')) {
            $photoPath = $request->file('photo')->store('alumni/photos', 'public');
            $data['photo_path'] = $photoPath;
        }

        $alumni = Member::create($data);

        // Generate QR code for digital ID
        $this->generateDigitalIdCard($alumni);

        // Registration is completed by paying the annual dues (GHS 50 by default), which activates the account.
        $invoice = app(\App\Services\DuesService::class)->activationInvoice($alumni);
        $payUrl = $invoice->status !== 'paid' ? $invoice->payUrl() : null;

        // Send registration success email (immediate, not queued)
        $emailSent = false;
        try {
            \Illuminate\Support\Facades\Mail::send('emails.alumni-registration-success', ['alumni' => $alumni, 'payUrl' => $payUrl, 'fee' => $invoice->amount], function ($message) use ($alumni) {
                $message->to($alumni->email, $alumni->first_name . ' ' . $alumni->last_name)
                        ->subject('Registration Successful - USTED Alumni Association');
            });
            
            $emailSent = true;
            \Log::info('Registration email sent successfully to: ' . $alumni->email);
        } catch (\Exception $e) {
            \Log::error('Failed to send registration email to ' . $alumni->email . ': ' . $e->getMessage());
            // Continue even if email fails - don't block registration
        }

        // Welcome SMS (SpesoClient never throws; a failure is logged and must not block registration).
        $sms = \App\Services\SpesoClient::make()->sendSms(
            $alumni->phone,
            "Hello {$alumni->first_name}, welcome to the USTED Alumni Association! " . ($payUrl
                ? 'To activate your account, pay the annual dues of GHS ' . number_format((float) $invoice->amount, 2) . " here: {$payUrl} . Your details will also be verified by our admin."
                : 'Your registration is pending verification by our admin; we will notify you once it is approved.')
        );
        if (! $sms['success']) {
            \Log::warning('Registration SMS not sent to member ' . $alumni->id . ': ' . $sms['message']);
        }

        if ($invoice->status !== 'paid') {
            return redirect($invoice->payUrl());
        }

        return redirect()->route('alumni.show', $alumni)
            ->with('success', 'Registration successful!' . (($sms['success'] || $emailSent) ? ' We have sent you a confirmation by ' . implode(' and ', array_filter([$sms['success'] ? 'SMS' : null, $emailSent ? 'email' : null])) . '.' : '') . ' Your index number was not found on the alumni register, so an administrator will confirm it before your account is approved.');
    }

    /**
     * Display specific alumni profile
     */
    public function show(Member $alumni)
    {
        // Check if profile is public or user has permission to view
        if (!$alumni->profile_public && 
            (!auth()->check() || 
             (auth()->id() !== $alumni->id && !auth()->user()->hasRole(['admin', 'super-admin'])))) {
            abort(403, 'This profile is private.');
        }

        $alumni->load(['hall']);
        
        // Get batch mates (alumni from same graduation year)
        $batchMates = Member::where('graduation_year', $alumni->graduation_year)
                           ->where('id', '!=', $alumni->id)
                           ->where('is_active', true)
                           ->where('is_verified', true)
                           ->where('profile_public', true)
                           ->limit(6)
                           ->get();

        // Get potential mentors (senior alumni willing to mentor)
        $potentialMentors = [];
        $potentialMentees = [];
        
        if (auth()->check()) {
            $potentialMentors = Member::where('willing_to_mentor', true)
                                    ->where('graduation_year', '<', $alumni->graduation_year)
                                    ->where('id', '!=', $alumni->id)
                                    ->where('is_active', true)
                                    ->where('is_verified', true)
                                    ->where('profile_public', true)
                                    ->limit(4)
                                    ->get();
                                    
            $potentialMentees = Member::where('seeking_mentorship', true)
                                    ->where('graduation_year', '>', $alumni->graduation_year)
                                    ->where('id', '!=', $alumni->id)
                                    ->where('is_active', true)
                                    ->where('is_verified', true)
                                    ->where('profile_public', true)
                                    ->limit(4)
                                    ->get();
        }

        return view('alumni.show', compact('alumni', 'batchMates', 'potentialMentors', 'potentialMentees'));
    }

    /**
     * Show edit form for alumni profile
     */
    public function edit(Member $alumni)
    {
        $this->authorize('update', $alumni);
        
        // Get available options for form dropdowns
        $faculties = Member::whereNotNull('faculty')->distinct()->pluck('faculty')->sort();
        $departments = Member::whereNotNull('department')->distinct()->pluck('department')->sort();
        $halls = Member::whereNotNull('hall_residence')->distinct()->pluck('hall_residence')->sort();
        
        return view('alumni.edit', compact('alumni', 'faculties', 'departments', 'halls'));
    }

    /**
     * Update alumni profile
     */
    public function update(Request $request, Member $alumni)
    {
        $this->authorize('update', $alumni);

        $validator = Validator::make($request->all(), [
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'email' => 'required|email|unique:members,email,' . $alumni->id,
            'phone' => 'required|string',
            'occupation' => 'nullable|string',
            'employer' => 'nullable|string',
            'current_position' => 'nullable|string',
            'industry' => 'nullable|string',
            'linkedin_profile' => 'nullable|url',
            'facebook_profile' => 'nullable|url',
            'twitter_handle' => 'nullable|string',
            'instagram_handle' => 'nullable|string',
            'city' => 'nullable|string',
            'country' => 'required|string',
            'photo' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'willing_to_mentor' => 'boolean',
            'seeking_mentorship' => 'boolean',
            'profile_public' => 'boolean',
            'allow_networking' => 'boolean'
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        $data = $request->except(['student_id', 'graduation_year', 'program', 'department', 'faculty']);

        // Handle photo upload
        if ($request->hasFile('photo')) {
            // Delete old photo
            if ($alumni->photo_path) {
                Storage::disk('public')->delete($alumni->photo_path);
            }
            
            $photoPath = $request->file('photo')->store('alumni/photos', 'public');
            $data['photo_path'] = $photoPath;
        }

        $alumni->update($data);

        return redirect()->route('alumni.show', $alumni)
            ->with('success', 'Profile updated successfully!');
    }

    /**
     * Verify alumni account (Admin only)
     */
    public function verify(Member $alumni)
    {
        $this->authorize('verify', $alumni);

        $alumni->update([
            'is_verified' => true,
            'index_on_register' => true, // approving confirms the index number
            'verification_date' => now(),
            'verified_by' => auth()->user()->full_name
        ]);

        // Create User account for login if it doesn't exist
        $user = \App\Models\User::where('email', $alumni->email)->first();
        if (!$user && $alumni->password) {
            try {
                \App\Models\User::create([
                    'name' => $alumni->first_name . ' ' . $alumni->last_name,
                    'email' => $alumni->email,
                    'password' => $alumni->password, // Already hashed during registration
                    'role' => 'alumni', // Set role as alumni
                    'email_verified_at' => now(),
                ]);
                \Log::info('User account created for alumni: ' . $alumni->email);
            } catch (\Exception $e) {
                \Log::error('Failed to create user account for alumni ' . $alumni->email . ': ' . $e->getMessage());
            }
        }

        // Generate digital ID card after verification
        $this->generateDigitalIdCard($alumni);

        // Send approval email (immediate, not queued)
        $emailSent = false;
        try {
            $totalAlumni = Member::where('is_verified', true)->count();
            
            \Illuminate\Support\Facades\Mail::send('emails.alumni-registration-approved', [
                'alumni' => $alumni,
                'totalAlumni' => $totalAlumni
            ], function ($message) use ($alumni) {
                $message->to($alumni->email, $alumni->first_name . ' ' . $alumni->last_name)
                        ->subject('Account Approved - Welcome to USTED Alumni!');
            });
            
            $emailSent = true;
            \Log::info('Approval email sent successfully to: ' . $alumni->email);
        } catch (\Exception $e) {
            \Log::error('Failed to send approval email to ' . $alumni->email . ': ' . $e->getMessage());
            // Continue even if email fails
        }

        $sms = \App\Services\SpesoClient::make()->sendSms($alumni->phone, "Hello {$alumni->first_name}, your USTED Alumni Association membership has been verified. You can now sign in with your index number. Welcome aboard!");
        if (! $sms['success']) {
            \Log::warning('Approval SMS not sent to member ' . $alumni->id . ': ' . $sms['message']);
        }

        $sent = array_filter([$sms['success'] ? 'SMS' : null, $emailSent ? 'email' : null]);

        return back()->with('success', 'Member verified.' . ($sent ? ' They have been notified by ' . implode(' and ', $sent) . '.' : ' No notification could be sent (check the email and SMS settings).'));
    }

    /**
     * Batch lookup by graduation year
     */
    public function batchLookup(Request $request)
    {
        $year = $request->input('year');
        
        if (!$year) {
            return redirect()->route('alumni.index');
        }

        $alumni = Member::byGraduationYear($year)
            ->verified()
            ->active()
            ->publicProfile()
            ->with(['faculty', 'department'])
            ->paginate(20);

        $batchStats = [
            'total_alumni' => $alumni->total(),
            'departments' => Member::byGraduationYear($year)->verified()
                ->selectRaw('department, COUNT(*) as count')
                ->groupBy('department')
                ->get(),
            'top_employers' => Member::byGraduationYear($year)->verified()
                ->whereNotNull('employer')
                ->selectRaw('employer, COUNT(*) as count')
                ->groupBy('employer')
                ->orderBy('count', 'desc')
                ->limit(10)
                ->get()
        ];

        return view('alumni.batch', compact('alumni', 'year', 'batchStats'));
    }

    /**
     * Generate digital ID card with QR code
     */
    private function generateDigitalIdCard(Member $alumni)
    {
        if (!$alumni->digital_id_number) {
            $alumni->digital_id_number = $alumni->generateDigitalId();
        }

        // Generate QR code data
        $qrData = [
            'id' => $alumni->digital_id_number,
            'name' => $alumni->full_name,
            'student_id' => $alumni->student_id,
            'graduation_year' => $alumni->graduation_year,
            'department' => $alumni->department,
            'verified' => $alumni->is_verified
        ];

        $alumni->qr_code_data = json_encode($qrData);
        $alumni->save();

        // Generate and save QR code image (using SVG to avoid Imagick dependency)
        try {
            $qrCode = QrCode::format('svg')
                ->size(300)
                ->generate(json_encode($qrData));

            $qrPath = 'alumni/qr_codes/' . $alumni->digital_id_number . '.svg';
            Storage::disk('public')->put($qrPath, $qrCode);

            return $qrPath;
        } catch (\Exception $e) {
            \Log::error('Failed to generate QR code for alumni ' . $alumni->digital_id_number . ': ' . $e->getMessage());
            // Continue without QR code - don't block registration
            return null;
        }
    }

    /**
     * Download digital ID card
     */
    public function downloadDigitalId(Member $alumni)
    {
        $this->authorize('view', $alumni);

        if (!$alumni->is_verified) {
            return back()->with('error', 'Digital ID is only available for verified alumni.');
        }

        // Generate PDF digital ID card
        $pdf = app('dompdf.wrapper');
        $pdf->loadView('alumni.digital-id', compact('alumni'));
        
        return $pdf->download($alumni->digital_id_number . '_digital_id.pdf');
    }

    /**
     * Show bulk import form
     */
    public function showBulkImport()
    {
        // Only what the importer accepts: active records. Inactive ones are rejected, so listing them would mislead.
        $faculties = \App\Models\Faculty::active()->orderBy('name')->get();
        $departments = \App\Models\Department::active()->with('faculty')->orderBy('name')->get();
        $programs = \App\Models\AcademicProgram::active()->with('department')->orderBy('name')->get();
        $halls = \App\Models\Hall::options();

        return view('alumni.bulk-import', compact('faculties', 'departments', 'programs', 'halls'));
    }

    /**
     * Handle bulk import of alumni from Excel file
     */
    public function bulkImport(Request $request)
    {
        $request->validate([
            'excel_file' => 'required|file|mimes:xlsx,xls,csv|max:10240', // 10MB max
        ]);

        // Increase execution time and memory for large imports
        set_time_limit(300); // 5 minutes
        ini_set('memory_limit', '512M');

        try {
            $import = new AlumniImport();
            Excel::import($import, $request->file('excel_file'));

            return redirect()->route('alumni.bulk-import')
                ->with('success', 'Alumni imported and verified successfully! All members are now active in the system.');
        } catch (\Maatwebsite\Excel\Validators\ValidationException $e) {
            $failures = $e->failures();
            $errorMessages = [];
            
            foreach ($failures as $failure) {
                $errorMessages[] = "Row {$failure->row()}: " . implode(', ', $failure->errors());
            }
            
            return redirect()->route('alumni.bulk-import')
                ->with('error', 'Import failed with validation errors:')
                ->with('errors', $errorMessages);
        } catch (\Exception $e) {
            \Log::error('Bulk import failed: ' . $e->getMessage(), [
                'trace' => $e->getTraceAsString()
            ]);
            
            return redirect()->route('alumni.bulk-import')
                ->with('error', 'Import failed: ' . $e->getMessage());
        }
    }

    /**
     * Download Excel template for bulk import
     */
    public function downloadTemplate()
    {
        $headers = [
            'first_name',
            'middle_name',
            'last_name', 
            'email',
            'phone',
            'student_id',
            'graduation_year',
            'faculty_id',
            'department_id',
            'academic_program_id',
            'hall_residence',
            'cgpa',
            'class_of_degree',
            'current_position',
            'employer',
            'industry',
            'city',
            'country',
            'linkedin_profile',
            'date_of_birth',
            'gender',
            'marital_status',
            'skills',
            'profile_public',
            'willing_to_mentor',
            'seeking_mentorship',
            'allow_networking',
            'receive_newsletter',
            'receive_job_alerts',
            'receive_event_invites'
        ];

        // Sample row built from live data so the example IDs and hall name really exist.
        $dept = \App\Models\Department::active()->with('faculty')->orderBy('id')->first();
        $prog = $dept ? \App\Models\AcademicProgram::active()->where('department_id', $dept->id)->orderBy('id')->first() : null;
        $sampleHall = \App\Models\Hall::options()->first() ?? '';

        // Create sample data
        $sampleData = [
            [
                'John',
                'Kwame',
                'Doe',
                'john.doe@example.com',
                '+233 24 123 4567',
                '5131040000',
                '2020',
                (string) ($dept->faculty_id ?? ''),
                (string) ($dept->id ?? ''),
                (string) ($prog->id ?? ''),
                $sampleHall,
                '3.45',
                'second_class_upper',
                'Software Engineer',
                'MTN Ghana',
                'Technology',
                'Accra',
                'Ghana',
                'https://linkedin.com/in/johndoe',
                '1998-05-15',
                'male',
                'single',
                'PHP,Laravel,JavaScript,MySQL',
                'true',
                'true',
                'false',
                'true',
                'true',
                'true',
                'true'
            ]
        ];

        // Create CSV content
        $csvContent = implode(',', $headers) . "\n";
        foreach ($sampleData as $row) {
            $csvContent .= implode(',', array_map(function($field) {
                return '"' . str_replace('"', '""', $field) . '"';
            }, $row)) . "\n";
        }

        return response($csvContent)
            ->header('Content-Type', 'text/csv')
            ->header('Content-Disposition', 'attachment; filename="alumni_import_template.csv"');
    }
}
