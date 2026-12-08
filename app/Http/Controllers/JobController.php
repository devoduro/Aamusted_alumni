<?php

namespace App\Http\Controllers;

use App\Models\Job;
use App\Models\JobApplication;
use App\Models\Member;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;

class JobController extends Controller
{
    /**
     * Get the current authenticated member ID
     * Handles both member and web guard authentication
     * For admins, creates or retrieves a default admin member profile
     */
    protected function getCurrentMemberId()
    {
        if (Auth::guard('member')->check()) {
            return Auth::guard('member')->id();
        } elseif (Auth::guard('web')->check()) {
            $user = Auth::guard('web')->user();
            
            // For admins, create or get a default admin member profile
            if ($user->isAdmin()) {
                $member = Member::firstOrCreate(
                    ['email' => $user->email],
                    [
                        'first_name' => explode(' ', $user->name)[0] ?? 'System',
                        'last_name' => explode(' ', $user->name)[1] ?? 'Administrator',
                        'member_id' => 'ADMIN-' . $user->id,
                        'student_id' => 'ADMIN-' . $user->id,
                        'graduation_year' => date('Y'), // Current year as default
                        'is_admin' => true,
                        'is_verified' => true,
                        'membership_status' => 'active',
                        'alumni_status' => 'active', // Valid values: active, inactive, life_member, honorary
                        'membership_type' => 'honorary', // Valid values: regular, life_member, honorary, associate, student_member
                        'profile_public' => false,
                        'allow_networking' => false,
                        'is_active' => true,
                        'password' => bcrypt('admin123'), // Default password
                        'alumni_registration_date' => now()
                    ]
                );
                return $member->id;
            }
            
            // For non-admins, try to find their member profile
            $member = Member::where('email', $user->email)->first();
            return $member ? $member->id : null;
        }
        return null;
    }

    /**
     * Display job board listing
     */
    public function index(Request $request)
    {
        $query = Job::with('postedBy')->active();

        // Search functionality
        if ($request->filled('search')) {
            $query->search($request->search);
        }

        // Filter by job type
        if ($request->filled('job_type')) {
            $query->byJobType($request->job_type);
        }

        // Filter by industry
        if ($request->filled('industry')) {
            $query->byIndustry($request->industry);
        }

        // Filter by experience level
        if ($request->filled('experience_level')) {
            $query->byExperienceLevel($request->experience_level);
        }

        // Filter by location
        if ($request->filled('location')) {
            $query->where('location', 'like', '%' . $request->location . '%');
        }

        // Filter by remote jobs
        if ($request->filled('remote') && $request->remote == '1') {
            $query->remote();
        }

        // Sort options
        $sortBy = $request->get('sort', 'created_at');
        $sortOrder = $request->get('order', 'desc');
        
        if ($sortBy === 'featured') {
            $query->orderBy('is_featured', 'desc')->orderBy('created_at', 'desc');
        } else {
            $query->orderBy($sortBy, $sortOrder);
        }

        $jobs = $query->paginate(12);

        // Get filter options
        $industries = Job::distinct()->pluck('industry')->filter()->sort();
        $jobTypes = Job::distinct()->pluck('job_type')->filter()->sort();
        $experienceLevels = Job::distinct()->pluck('experience_level')->filter()->sort();
        $locations = Job::distinct()->pluck('location')->filter()->sort();

        // Statistics
        $stats = [
            'total_jobs' => Job::active()->count(),
            'featured_jobs' => Job::active()->featured()->count(),
            'remote_jobs' => Job::active()->remote()->count(),
            'companies' => Job::active()->distinct('company')->count('company')
        ];

        return view('jobs.index', compact(
            'jobs', 
            'industries', 
            'jobTypes', 
            'experienceLevels', 
            'locations', 
            'stats'
        ));
    }

    /**
     * Show job details
     */
    public function show(Job $job)
    {
        $job->load('postedBy', 'applications.applicant');
        // $job->incrementViews(); // Disabled: views_count column doesn't exist

        // Check if current user has applied
        $hasApplied = false;
        $memberId = $this->getCurrentMemberId();
        if ($memberId) {
            $hasApplied = JobApplication::where('job_posting_id', $job->id)
                ->where('applicant_id', $memberId)
                ->exists();
        }

        // Related jobs
        $relatedJobs = Job::active()
            ->where('id', '!=', $job->id)
            ->where(function($query) use ($job) {
                $query->where('industry', $job->industry)
                      ->orWhere('job_type', $job->job_type);
            })
            ->limit(3)
            ->get();

        return view('jobs.show', compact('job', 'hasApplied', 'relatedJobs'));
    }

    /**
     * Show job creation form (Admin only)
     */
    public function create()
    {
        // Check if user is admin
        $user = Auth::guard('web')->user();
        if (!$user || !$user->isAdmin()) {
            return redirect()->route('jobs.index')
                ->withErrors(['error' => 'Only administrators can post jobs.']);
        }
        
        \Log::info('Job create method called', [
            'user_id' => $user->id,
            'user_name' => $user->name,
            'is_admin' => $user->isAdmin()
        ]);
        
        try {
            return view('jobs.create');
        } catch (\Exception $e) {
            \Log::error('Error loading jobs.create view', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            throw $e;
        }
    }

    /**
     * Store new job
     */
    public function store(Request $request)
    {
        // Jobs are posted by administrators only (from the dashboard).
        if (! Auth::guard('web')->user()?->isAdmin()) {
            abort(403, 'Only administrators can post jobs.');
        }

        $validator = Validator::make($request->all(), [
            'title' => 'required|string|max:255',
            'company' => 'required|string|max:255',
            'job_flyer' => 'nullable|mimes:jpeg,png,jpg,gif,pdf|max:5120',
            'location' => 'required|string|max:255',
            'job_type' => 'required|string|max:50',
            'experience_level' => 'required|string|max:50',
            'industry' => 'required|string|max:255',
            'description' => 'required|string|min:20',
            'requirements' => 'nullable|string',
            'application_deadline' => 'required|date|after:today',
            'application_url' => 'nullable|url',
            'contact_email' => 'required|email',
            'is_remote' => 'boolean',
            'is_featured' => 'boolean'
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        // Check if user is admin
        $user = Auth::guard('web')->user();
        if (!$user || !$user->isAdmin()) {
            return redirect()->back()
                ->withErrors(['error' => 'Only administrators can post jobs.'])
                ->withInput();
        }
        
        $jobData = $request->all();
        
        // Get the member ID (will auto-create for admins)
        $memberId = $this->getCurrentMemberId();
        if (!$memberId) {
            return redirect()->back()
                ->withErrors(['error' => 'Unable to create job posting. Please contact support.'])
                ->withInput();
        }
        
        $jobData['posted_by'] = $memberId;
        $jobData['is_active'] = true;
        
        // Store job_type and experience_level in salary_range field temporarily
        // since the ENUM columns are too restrictive
        if (isset($jobData['job_type']) && isset($jobData['experience_level'])) {
            $jobData['salary_range'] = $jobData['job_type'] . ' | ' . $jobData['experience_level'];
        }
        
        // Clean description and requirements fields from emojis and special characters
        // The DB has very strict CHECK constraints
        if (!empty($jobData['description'])) {
            $jobData['description'] = preg_replace('/[\x{1F300}-\x{1F9FF}]/u', '', $jobData['description']);
            $jobData['description'] = preg_replace('/[\x{2600}-\x{26FF}]/u', '', $jobData['description']);
            $jobData['description'] = preg_replace('/[\x{2700}-\x{27BF}]/u', '', $jobData['description']);
            $jobData['description'] = trim($jobData['description']);
        }
        
        // Convert requirements to JSON array format as expected by the database
        if (!empty($jobData['requirements'])) {
            // Split by newlines and filter empty lines
            $requirementsList = array_filter(
                array_map('trim', explode("\n", $jobData['requirements'])),
                function($item) { return !empty($item); }
            );
            $jobData['requirements'] = $requirementsList;
        } else {
            // Use default requirements if none provided
            $jobData['requirements'] = [
                "Bachelor's degree or equivalent qualification in relevant field",
                "Relevant work experience as specified by the employer",
                "Strong communication and interpersonal skills",
                "Ability to work independently and as part of a team",
                "Proficiency in required technical skills",
                "Additional requirements will be discussed during the interview process"
            ];
        }
        
        // Remove problematic ENUM fields
        unset($jobData['job_type']);
        unset($jobData['experience_level']);

        // Handle job flyer upload
        if ($request->hasFile('job_flyer')) {
            $flyerPath = $request->file('job_flyer')->store('job-flyers', 'public');
            $jobData['job_flyer'] = $flyerPath;
            
            \Log::info('Job flyer uploaded', [
                'path' => $flyerPath,
                'original_name' => $request->file('job_flyer')->getClientOriginalName()
            ]);
        }

        Job::create($jobData);

        return redirect()->route('jobs.index')
            ->with('success', 'Job posted successfully!');
    }

    /**
     * Apply for a job
     */
    public function apply(Request $request, Job $job)
    {
        $validator = Validator::make($request->all(), [
            'cover_letter' => 'required|string|max:2000',
            'resume' => 'required|file|mimes:pdf,doc,docx|max:5120'
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        // Get member ID
        $memberId = $this->getCurrentMemberId();
        if (!$memberId) {
            return redirect()->route('login')
                ->withErrors(['error' => 'You must be logged in to apply for jobs.']);
        }

        // Check if already applied
        $existingApplication = JobApplication::where('job_posting_id', $job->id)
            ->where('applicant_id', $memberId)
            ->first();

        if ($existingApplication) {
            return redirect()->back()
                ->with('error', 'You have already applied for this job.');
        }

        // Handle resume upload
        $resumePath = $request->file('resume')->store('resumes', 'public');

        JobApplication::create([
            'job_posting_id' => $job->id,
            'applicant_id' => $memberId,
            'cover_letter' => $request->cover_letter,
            'resume_path' => $resumePath,
            'status' => 'pending',
            'applied_at' => now()
        ]);

        $job->incrementApplications();

        return redirect()->back()
            ->with('success', 'Application submitted successfully!');
    }

    /**
     * Show user's job applications
     */
    public function myApplications()
    {
        $memberId = $this->getCurrentMemberId();
        if (!$memberId) {
            return redirect()->route('login');
        }

        $applications = JobApplication::with('job.postedBy')
            ->where('applicant_id', $memberId)
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return view('jobs.my-applications', compact('applications'));
    }

    /**
     * Show jobs posted by current user
     */
    public function myJobs()
    {
        $memberId = $this->getCurrentMemberId();
        if (!$memberId) {
            return redirect()->route('login');
        }

        $jobs = Job::with('applications.applicant')
            ->where('posted_by', $memberId)
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return view('jobs.my-jobs', compact('jobs'));
    }

    /**
     * Show the form for editing a job
     */
    public function edit(Job $job)
    {
        // Check if user is admin
        $user = Auth::guard('web')->user();
        if (!$user || !$user->isAdmin()) {
            return redirect()->route('jobs.index')
                ->with('error', 'Only administrators can edit jobs.');
        }

        // Check if user owns this job
        $memberId = $this->getCurrentMemberId();
        if ($job->posted_by != $memberId) {
            return redirect()->route('jobs.index')
                ->with('error', 'You can only edit jobs you posted.');
        }

        return view('jobs.edit', compact('job'));
    }

    /**
     * Update the specified job
     */
    public function update(Request $request, Job $job)
    {
        // Check if user is admin
        $user = Auth::guard('web')->user();
        if (!$user || !$user->isAdmin()) {
            return redirect()->route('jobs.index')
                ->with('error', 'Only administrators can update jobs.');
        }

        // Check if user owns this job
        $memberId = $this->getCurrentMemberId();
        if ($job->posted_by != $memberId) {
            return redirect()->route('jobs.index')
                ->with('error', 'You can only update jobs you posted.');
        }

        $validator = Validator::make($request->all(), [
            'title' => 'required|string|max:255',
            'company' => 'required|string|max:255',
            'job_flyer' => 'nullable|mimes:jpeg,png,jpg,gif,pdf|max:5120',
            'location' => 'required|string|max:255',
            'job_type' => 'required|string|max:50',
            'experience_level' => 'required|string|max:50',
            'industry' => 'required|string|max:255',
            'description' => 'required|string|min:20',
            'requirements' => 'nullable|string',
            'application_deadline' => 'required|date',
            'application_url' => 'nullable|url',
            'contact_email' => 'required|email',
            'is_remote' => 'boolean',
            'is_featured' => 'boolean',
            'is_active' => 'boolean'
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        $jobData = $request->all();

        // Store job_type and experience_level in salary_range field
        if (isset($jobData['job_type']) && isset($jobData['experience_level'])) {
            $jobData['salary_range'] = $jobData['job_type'] . ' | ' . $jobData['experience_level'];
        }

        // Clean description
        if (!empty($jobData['description'])) {
            $jobData['description'] = preg_replace('/[\x{1F300}-\x{1F9FF}]/u', '', $jobData['description']);
            $jobData['description'] = preg_replace('/[\x{2600}-\x{26FF}]/u', '', $jobData['description']);
            $jobData['description'] = preg_replace('/[\x{2700}-\x{27BF}]/u', '', $jobData['description']);
            $jobData['description'] = trim($jobData['description']);
        }

        // Convert requirements to JSON array
        if (!empty($jobData['requirements'])) {
            $requirementsList = array_filter(
                array_map('trim', explode("\n", $jobData['requirements'])),
                function($item) { return !empty($item); }
            );
            $jobData['requirements'] = $requirementsList;
        }

        // Remove ENUM fields
        unset($jobData['job_type']);
        unset($jobData['experience_level']);

        // Handle job flyer upload
        if ($request->hasFile('job_flyer')) {
            // Delete old flyer if exists
            if ($job->job_flyer) {
                Storage::disk('public')->delete($job->job_flyer);
            }
            $flyerPath = $request->file('job_flyer')->store('job-flyers', 'public');
            $jobData['job_flyer'] = $flyerPath;
        }

        $job->update($jobData);

        return redirect()->route('jobs.show', $job)
            ->with('success', 'Job updated successfully!');
    }

    /**
     * Remove the specified job
     */
    public function destroy(Job $job)
    {
        // Check if user is admin
        $user = Auth::guard('web')->user();
        if (!$user || !$user->isAdmin()) {
            return redirect()->route('jobs.index')
                ->with('error', 'Only administrators can delete jobs.');
        }

        // Check if user owns this job
        $memberId = $this->getCurrentMemberId();
        if ($job->posted_by != $memberId) {
            return redirect()->route('jobs.index')
                ->with('error', 'You can only delete jobs you posted.');
        }

        // Delete job flyer if exists
        if ($job->job_flyer) {
            Storage::disk('public')->delete($job->job_flyer);
        }

        // Soft delete the job
        $job->delete();

        return redirect()->route('jobs.index')
            ->with('success', 'Job deleted successfully!');
    }

    /**
     * Toggle job active status
     */
    public function toggleStatus(Job $job)
    {
        // Check if user is admin
        $user = Auth::guard('web')->user();
        if (!$user || !$user->isAdmin()) {
            return response()->json(['error' => 'Unauthorized'], 403);
        }

        // Check if user owns this job
        $memberId = $this->getCurrentMemberId();
        if ($job->posted_by != $memberId) {
            return response()->json(['error' => 'Unauthorized'], 403);
        }

        $job->is_active = !$job->is_active;
        $job->save();

        return response()->json([
            'success' => true,
            'is_active' => $job->is_active,
            'message' => $job->is_active ? 'Job activated successfully!' : 'Job deactivated successfully!'
        ]);
    }

    /** Admin: send this job opportunity to alumni by email and/or SMS. */
    public function broadcast(\Illuminate\Http\Request $request, Job $job)
    {
        $email = $request->boolean('email');
        $sms = $request->boolean('sms');
        if (! $email && ! $sms) {
            return back()->with('error', 'Choose email, SMS or both.');
        }
        $r = app(\App\Services\MemberBroadcaster::class)->job($job, $email, $sms);

        return back()->with('success', "Job opportunity sent: {$r['emailed']} email(s), {$r['texted']} SMS" . ($r['failed'] ? ", {$r['failed']} failed." : '.'));
    }
}
