<?php

namespace App\Http\Controllers;

use App\Models\JobPosting;
use App\Models\JobApplication;
use App\Models\Member;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Storage;

class JobBoardController extends Controller
{
    /**
     * Display job listings
     */
    public function index(Request $request)
    {
        $query = JobPosting::active()->with('poster');

        // Apply filters
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('company', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%");
            });
        }

        if ($request->filled('job_type')) {
            $query->byJobType($request->job_type);
        }

        if ($request->filled('experience_level')) {
            $query->byExperienceLevel($request->experience_level);
        }

        if ($request->filled('industry')) {
            $query->byIndustry($request->industry);
        }

        if ($request->filled('location')) {
            $query->where('location', 'like', "%{$request->location}%");
        }

        // Sort by featured first, then by creation date
        $query->orderBy('is_featured', 'desc')
              ->orderBy('created_at', 'desc');

        $jobs = $query->paginate(20);

        // Get filter options
        $jobTypes = JobPosting::select('job_type')
            ->distinct()
            ->pluck('job_type');

        $experienceLevels = JobPosting::select('experience_level')
            ->distinct()
            ->pluck('experience_level');

        $industries = JobPosting::select('industry')
            ->distinct()
            ->whereNotNull('industry')
            ->pluck('industry');

        // Get statistics for the header
        $stats = [
            'total_jobs' => JobPosting::count(),
            'featured_jobs' => JobPosting::where('is_featured', true)->count(),
            'remote_jobs' => JobPosting::where('is_remote', true)->count(),
            'companies' => JobPosting::distinct('company')->count('company')
        ];

        return view('jobs.index', compact('jobs', 'jobTypes', 'experienceLevels', 'industries', 'stats'));
    }

    /**
     * Show job posting form
     */
    public function create()
    {
        $this->authorize('create', JobPosting::class);

        return view('jobs.create');
    }

    /**
     * Store new job posting
     */
    public function store(Request $request)
    {
        $this->authorize('create', JobPosting::class);

        $validator = Validator::make($request->all(), [
            'title' => 'required|string|max:255',
            'company' => 'required|string|max:255',
            'industry' => 'nullable|string|max:255',
            'location' => 'required|string|max:255',
            'job_type' => 'required|in:full_time,part_time,contract,internship,remote',
            'experience_level' => 'required|in:entry,mid,senior,executive',
            'salary_range' => 'nullable|string|max:100',
            'description' => 'required|string',
            'requirements' => 'nullable|array',
            'requirements.*' => 'string|max:255',
            'application_deadline' => 'required|date|after:today',
            'application_url' => 'nullable|url',
            'contact_email' => 'nullable|email',
            'is_remote' => 'nullable|boolean',
            'department_preference' => 'nullable|array',
            'graduation_year_preference' => 'nullable|array'
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        $data = $request->all();
        $data['posted_by'] = auth()->id();

        JobPosting::create($data);

        return redirect()->route('jobs.index')
            ->with('success', 'Job posting created successfully!');
    }

    /**
     * Display specific job posting
     */
    public function show(JobPosting $job)
    {
        $job->load('poster');

        $userApplication = null;
        if (auth()->check()) {
            $userApplication = JobApplication::where('job_posting_id', $job->id)
                ->where('applicant_id', auth()->id())
                ->first();
        }

        $relatedJobs = JobPosting::active()
            ->where('id', '!=', $job->id)
            ->where(function($query) use ($job) {
                $query->where('company', $job->company)
                      ->orWhere('job_type', $job->job_type);
            })
            ->limit(5)
            ->get();

        return view('jobs.show', compact('job', 'userApplication', 'relatedJobs'));
    }

    /**
     * Apply for job
     */
    public function apply(Request $request, JobPosting $job)
    {
        $user = auth()->user();

        if (!$job->canApply($user)) {
            return back()->with('error', 'You cannot apply for this job.');
        }

        $validator = Validator::make($request->all(), [
            'cover_letter' => 'required|string|max:2000',
            'resume' => 'nullable|file|mimes:pdf,doc,docx|max:5120' // 5MB max
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        $data = [
            'job_posting_id' => $job->id,
            'applicant_id' => $user->id,
            'cover_letter' => $request->cover_letter,
            'status' => 'pending',
            'applied_at' => now()
        ];

        // Handle resume upload
        if ($request->hasFile('resume')) {
            $resumePath = $request->file('resume')->store('job_applications/resumes', 'public');
            $data['resume_path'] = $resumePath;
        }

        JobApplication::create($data);

        // TODO: Send notification to job poster

        return back()->with('success', 'Application submitted successfully!');
    }

    /**
     * Show job applications (for job poster)
     */
    public function applications(JobPosting $job)
    {
        $this->authorize('viewApplications', $job);

        $applications = JobApplication::where('job_posting_id', $job->id)
            ->with('applicant')
            ->orderBy('applied_at', 'desc')
            ->paginate(20);

        return view('jobs.applications', compact('job', 'applications'));
    }

    /**
     * Update application status
     */
    public function updateApplicationStatus(Request $request, JobApplication $application)
    {
        $this->authorize('updateStatus', $application);

        $validator = Validator::make($request->all(), [
            'status' => 'required|in:pending,reviewed,shortlisted,rejected',
            'notes' => 'nullable|string|max:1000'
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        $application->update([
            'status' => $request->status,
            'notes' => $request->notes,
            'reviewed_at' => now()
        ]);

        // TODO: Send notification to applicant

        return back()->with('success', 'Application status updated successfully!');
    }

    /**
     * Show user's job applications
     */
    public function myApplications()
    {
        $applications = JobApplication::where('applicant_id', auth()->id())
            ->with('jobPosting')
            ->orderBy('applied_at', 'desc')
            ->paginate(20);

        return view('jobs.my-applications', compact('applications'));
    }

    /**
     * Show user's job postings
     */
    public function myPostings()
    {
        $postings = JobPosting::where('posted_by', auth()->id())
            ->withCount('applications')
            ->orderBy('created_at', 'desc')
            ->paginate(20);

        return view('jobs.my-postings', compact('postings'));
    }

    /**
     * Edit job posting
     */
    public function edit(JobPosting $job)
    {
        $this->authorize('update', $job);

        return view('jobs.edit', compact('job'));
    }

    /**
     * Update job posting
     */
    public function update(Request $request, JobPosting $job)
    {
        $this->authorize('update', $job);

        $validator = Validator::make($request->all(), [
            'title' => 'required|string|max:255',
            'company' => 'required|string|max:255',
            'location' => 'required|string|max:255',
            'job_type' => 'required|in:full_time,part_time,contract,internship,remote',
            'experience_level' => 'required|in:entry,mid,senior,executive',
            'salary_range' => 'nullable|string|max:100',
            'description' => 'required|string',
            'requirements' => 'nullable|array',
            'requirements.*' => 'string|max:255',
            'application_deadline' => 'required|date|after:today',
            'application_url' => 'nullable|url',
            'contact_email' => 'nullable|email',
            'department_preference' => 'nullable|array',
            'graduation_year_preference' => 'nullable|array',
            'is_active' => 'boolean'
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        $job->update($request->all());

        return redirect()->route('jobs.show', $job)
            ->with('success', 'Job posting updated successfully!');
    }

    /**
     * Delete job posting
     */
    public function destroy(JobPosting $job)
    {
        $this->authorize('delete', $job);

        $job->delete();

        return redirect()->route('jobs.my-postings')
            ->with('success', 'Job posting deleted successfully!');
    }

    /**
     * Job board statistics
     */
    public function statistics()
    {
        $this->authorize('viewStatistics', JobPosting::class);

        $stats = [
            'total_jobs' => JobPosting::count(),
            'active_jobs' => JobPosting::active()->count(),
            'total_applications' => JobApplication::count(),
            'applications_this_month' => JobApplication::whereMonth('applied_at', now()->month)->count(),
            'top_companies' => JobPosting::selectRaw('company, COUNT(*) as job_count')
                ->groupBy('company')
                ->orderBy('job_count', 'desc')
                ->limit(10)
                ->get(),
            'jobs_by_type' => JobPosting::selectRaw('job_type, COUNT(*) as count')
                ->groupBy('job_type')
                ->get(),
            'applications_by_status' => JobApplication::selectRaw('status, COUNT(*) as count')
                ->groupBy('status')
                ->get()
        ];

        return view('jobs.statistics', compact('stats'));
    }

    /**
     * Download resume
     */
    public function downloadResume(JobApplication $application)
    {
        $this->authorize('downloadResume', $application);

        if (!$application->resume_path || !Storage::disk('public')->exists($application->resume_path)) {
            return back()->with('error', 'Resume not found.');
        }

        return Storage::disk('public')->download(
            $application->resume_path,
            $application->applicant->full_name . '_resume.pdf'
        );
    }
}
