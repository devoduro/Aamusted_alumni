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
        return view('jobs.create');
    }

    /**
     * Store new job
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'title' => 'required|string|max:255',
            'company' => 'required|string|max:255',
            'company_logo' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'location' => 'required|string|max:255',
            'job_type' => 'required|in:full-time,part-time,contract,freelance,internship',
            'employment_type' => 'required|in:permanent,temporary,contract',
            'salary_min' => 'nullable|numeric|min:0',
            'salary_max' => 'nullable|numeric|min:0|gte:salary_min',
            'currency' => 'required|string|max:10',
            'description' => 'required|string',
            'requirements' => 'required|string',
            'benefits' => 'nullable|string',
            'skills_required' => 'nullable|string',
            'experience_level' => 'required|in:entry,mid,senior,executive',
            'industry' => 'required|string|max:255',
            'application_deadline' => 'required|date|after:today',
            'application_url' => 'nullable|url',
            'contact_email' => 'required|email',
            'contact_phone' => 'nullable|string|max:20',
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

        // Handle company logo upload
        if ($request->hasFile('company_logo')) {
            $logoPath = $request->file('company_logo')->store('company-logos', 'public');
            $jobData['company_logo'] = $logoPath;
        }

        // Process skills and benefits as arrays
        if ($request->filled('skills_required')) {
            $jobData['skills_required'] = array_map('trim', explode(',', $request->skills_required));
        }

        if ($request->filled('benefits')) {
            $jobData['benefits'] = array_map('trim', explode(',', $request->benefits));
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
