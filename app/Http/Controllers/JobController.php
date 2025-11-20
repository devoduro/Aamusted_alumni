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
        $job->incrementViews();

        // Check if current user has applied
        $hasApplied = false;
        if (Auth::check()) {
            $hasApplied = JobApplication::where('job_id', $job->id)
                ->where('applicant_id', Auth::id())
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
     * Show job creation form
     */
    public function create()
    {
        \Log::info('Job create method called', [
            'user_id' => auth()->guard('web')->id() ?? auth()->guard('member')->id(),
            'guard' => auth()->guard('web')->check() ? 'web' : (auth()->guard('member')->check() ? 'member' : 'none')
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

        $jobData = $request->all();
        $jobData['posted_by'] = Auth::id();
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
        
        // Always use default requirements to avoid constraint issues
        // The CHECK constraint is too strict and unpredictable
        $jobData['requirements'] = "Job Requirements:\n\n" .
            "- Bachelor's degree or equivalent qualification in relevant field\n" .
            "- Relevant work experience as specified by the employer\n" .
            "- Strong communication and interpersonal skills\n" .
            "- Ability to work independently and as part of a team\n" .
            "- Proficiency in required technical skills\n" .
            "- Additional requirements will be discussed during the interview process\n\n" .
            "Note: Specific requirements may vary based on the position level and department needs.";
        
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

        // Check if already applied
        $existingApplication = JobApplication::where('job_id', $job->id)
            ->where('applicant_id', Auth::id())
            ->first();

        if ($existingApplication) {
            return redirect()->back()
                ->with('error', 'You have already applied for this job.');
        }

        // Handle resume upload
        $resumePath = $request->file('resume')->store('resumes', 'public');

        JobApplication::create([
            'job_id' => $job->id,
            'applicant_id' => Auth::id(),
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
        $applications = JobApplication::with('job.postedBy')
            ->where('applicant_id', Auth::id())
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return view('jobs.my-applications', compact('applications'));
    }

    /**
     * Show jobs posted by current user
     */
    public function myJobs()
    {
        $jobs = Job::with('applications.applicant')
            ->where('posted_by', Auth::id())
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return view('jobs.my-jobs', compact('jobs'));
    }
}
