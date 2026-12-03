<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Member;
use App\Models\Job;
use App\Models\JobApplication;
use App\Models\Mentorship;
use App\Models\Donation;
use App\Models\Document;
use App\Models\DocumentCategory;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('auth');
    }
    /**
     * Display the dashboard with key metrics and analytics.
     *
     * @param Request $request
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        // Check if user is a Member (alumni) or Admin/Staff
        $user = auth()->guard('web')->user() ?? auth()->guard('member')->user();
        
        // If logged in as a member, show member dashboard
        if (auth()->guard('member')->check()) {
            return $this->memberDashboard($user);
        }
        
        // Otherwise show admin dashboard
        // Get Alumni System Statistics
        $alumniStats = [
            // Alumni Statistics
            'total_alumni' => Member::count(),
            'verified_alumni' => Member::where('is_verified', true)->count(),
            'active_alumni' => Member::where('is_active', true)->count(),
            'new_alumni_this_month' => Member::whereYear('created_at', now()->year)
                ->whereMonth('created_at', now()->month)
                ->count(),
            
            // Job Board Statistics
            'total_jobs' => Job::count(),
            'active_jobs' => Job::where('is_active', true)->count(),
            'featured_jobs' => Job::where('is_featured', true)->where('is_active', true)->count(),
            'jobs_this_month' => Job::whereYear('created_at', now()->year)
                ->whereMonth('created_at', now()->month)
                ->count(),
            
            // Job Applications Statistics
            'total_applications' => JobApplication::count(),
            'pending_applications' => JobApplication::where('status', 'pending')->count(),
            'shortlisted_applications' => JobApplication::where('status', 'shortlisted')->count(),
            'applications_this_month' => JobApplication::whereYear('created_at', now()->year)
                ->whereMonth('created_at', now()->month)
                ->count(),
            
            // Mentorship Statistics
            'total_mentorships' => Mentorship::count(),
            'active_mentorships' => Mentorship::where('status', 'active')->count(),
            'pending_mentorship_requests' => Mentorship::where('status', 'pending')->count(),
            'completed_mentorships' => Mentorship::where('status', 'completed')->count(),
            
            // Alumni Contributions Statistics
            'total_contributions' => Donation::count(),
            'contributions_this_year' => Donation::whereYear('created_at', now()->year)->sum('amount'),
            'contributions_this_month' => Donation::whereYear('created_at', now()->year)
                ->whereMonth('created_at', now()->month)
                ->sum('amount'),
            'active_contributors' => Donation::distinct('member_id')->count('member_id'),
            
            // Networking Statistics
            'willing_mentors' => Member::where('willing_to_mentor', true)->count(),
            'seeking_mentorship' => Member::where('seeking_mentorship', true)->count(),
            'public_profiles' => Member::where('profile_public', true)->count(),
            'networking_enabled' => Member::where('allow_networking', true)->count(),
            
            // Birthday Statistics
            'birthdays_this_month' => Member::whereNotNull('date_of_birth')
                ->whereRaw('MONTH(date_of_birth) = ?', [now()->month])
                ->count(),
            'birthdays_this_week' => Member::whereNotNull('date_of_birth')
                ->whereRaw('WEEK(date_of_birth) = ?', [now()->week])
                ->count(),
                
            // Graduation Year Statistics by Decade
            'alumni_2020s' => Member::whereBetween('graduation_year', [2020, 2029])->count(),
            'alumni_2010s' => Member::whereBetween('graduation_year', [2010, 2019])->count(),
            'alumni_2000s' => Member::where('graduation_year', '<', 2010)->count(),
        ];
        
        // Dues collection (pay links sent to members)
        $duesStats = [
            'collected_month' => (float) \App\Models\DuesInvoice::where('status', 'paid')->whereYear('paid_at', now()->year)->whereMonth('paid_at', now()->month)->sum('amount'),
            'collected_year' => (float) \App\Models\DuesInvoice::where('status', 'paid')->whereYear('paid_at', now()->year)->sum('amount'),
            'outstanding' => (float) \App\Models\DuesInvoice::outstanding()->sum('amount'),
            'outstanding_count' => \App\Models\DuesInvoice::outstanding()->count(),
            'paid_count' => \App\Models\DuesInvoice::where('status', 'paid')->count(),
        ];
        $duesStats['rate'] = ($duesStats['paid_count'] + $duesStats['outstanding_count']) > 0
            ? round($duesStats['paid_count'] / ($duesStats['paid_count'] + $duesStats['outstanding_count']) * 100) : 0;
        $recentDues = \App\Models\DuesInvoice::with('member:id,first_name,last_name')->where('status', 'paid')->latest('paid_at')->limit(5)->get();

        // Get recent alumni activities
        $recentAlumni = Member::orderBy('created_at', 'desc')
            ->limit(5)
            ->get();
            
        $recentJobs = Job::with('postedBy')
            ->where('is_active', true)
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get();
            
        $recentApplications = JobApplication::with(['job', 'applicant'])
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get();
            
        $recentMentorships = Mentorship::with(['mentor', 'mentee'])
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get();
            
        $recentContributions = Donation::with('member')
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get();
        
        // Get monthly contribution statistics
        $monthlyContributions = Donation::selectRaw('MONTH(created_at) as month, SUM(amount) as total')
            ->whereYear('created_at', now()->year)
            ->groupBy('month')
            ->orderBy('month')
            ->get()
            ->pluck('total', 'month')
            ->toArray();
        
        // Fill missing months with 0
        for ($i = 1; $i <= 12; $i++) {
            if (!isset($monthlyContributions[$i])) {
                $monthlyContributions[$i] = 0;
            }
        }
        ksort($monthlyContributions);
        
        // Get alumni registration growth statistics
        $alumniGrowth = Member::selectRaw('MONTH(created_at) as month, COUNT(*) as total')
            ->whereYear('created_at', now()->year)
            ->groupBy('month')
            ->orderBy('month')
            ->get()
            ->pluck('total', 'month')
            ->toArray();
            
        // Fill missing months with 0
        for ($i = 1; $i <= 12; $i++) {
            if (!isset($alumniGrowth[$i])) {
                $alumniGrowth[$i] = 0;
            }
        }
        ksort($alumniGrowth);
        
        // Get job application statistics by month
        $monthlyApplications = JobApplication::selectRaw('MONTH(created_at) as month, COUNT(*) as total')
            ->whereYear('created_at', now()->year)
            ->groupBy('month')
            ->orderBy('month')
            ->get()
            ->pluck('total', 'month')
            ->toArray();
            
        // Fill missing months with 0
        for ($i = 1; $i <= 12; $i++) {
            if (!isset($monthlyApplications[$i])) {
                $monthlyApplications[$i] = 0;
            }
        }
        ksort($monthlyApplications);
        
        // Get faculty/department statistics
        $facultyStats = Member::selectRaw('faculty, COUNT(*) as total')
            ->whereNotNull('faculty')
            ->groupBy('faculty')
            ->orderBy('total', 'desc')
            ->get()
            ->pluck('total', 'faculty')
            ->toArray();
            
        // Get graduation year statistics
        $graduationYearStats = Member::selectRaw('graduation_year, COUNT(*) as total')
            ->whereNotNull('graduation_year')
            ->groupBy('graduation_year')
            ->orderBy('graduation_year', 'desc')
            ->limit(10)
            ->get()
            ->pluck('total', 'graduation_year')
            ->toArray();
        
        $alumniStats['pending_verification'] = Member::where('is_verified', false)->count();
        $pendingVerifications = Member::where('is_verified', false)->latest()->limit(5)->get();

        return view('dashboard', compact(
            'pendingVerifications',
            'alumniStats',
            'duesStats',
            'recentDues',
            'recentAlumni',
            'recentJobs',
            'recentApplications',
            'recentMentorships',
            'recentContributions',
            'monthlyContributions',
            'alumniGrowth',
            'monthlyApplications',
            'facultyStats',
            'graduationYearStats'
        ));
    }
    
    /**
     * Display the member/alumni dashboard
     */
    protected function memberDashboard($member)
    {
        // Get member's personal statistics
        $memberStats = [
            'profile_completion' => $this->calculateProfileCompletion($member),
            'total_applications' => JobApplication::where('applicant_id', $member->id)->count(),
            'pending_applications' => JobApplication::where('applicant_id', $member->id)->where('status', 'pending')->count(),
            'shortlisted_applications' => JobApplication::where('applicant_id', $member->id)->where('status', 'shortlisted')->count(),
            'total_donations' => Donation::where('member_id', $member->id)->where('status', 'confirmed')->sum('amount'),
            'donations_this_year' => Donation::where('member_id', $member->id)->where('status', 'confirmed')->whereYear('created_at', now()->year)->sum('amount'),
        ];
        
        // Get member's mentorship info
        $asMentor = Mentorship::where('mentor_id', $member->id)->count();
        $asMentee = Mentorship::where('mentee_id', $member->id)->count();
        $activeMentorships = Mentorship::where(function($q) use ($member) {
            $q->where('mentor_id', $member->id)->orWhere('mentee_id', $member->id);
        })->where('status', 'active')->count();
        
        // Get active mentorship connections with details
        $myMentors = Mentorship::with('mentor')
            ->where('mentee_id', $member->id)
            ->where('status', 'active')
            ->get();
            
        $myMentees = Mentorship::with('mentee')
            ->where('mentor_id', $member->id)
            ->where('status', 'active')
            ->get();
            
        // Get pending mentorship requests
        $pendingRequests = Mentorship::with(['mentor', 'mentee'])
            ->where(function($q) use ($member) {
                $q->where('mentor_id', $member->id)->orWhere('mentee_id', $member->id);
            })
            ->where('status', 'pending')
            ->get();
        
        // Get available jobs
        $availableJobs = Job::where('is_active', true)
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get();
        
        // Get member's recent applications
        $recentApplications = JobApplication::with('job')
            ->where('applicant_id', $member->id)
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get();
        
        // Get batch mates (same graduation year and department)
        $batchMates = Member::where('graduation_year', $member->graduation_year)
            ->where('department_id', $member->department_id)
            ->where('id', '!=', $member->id)
            ->where('is_active', true)
            ->orderBy('last_name')
            ->limit(12)
            ->get();
        
        // Get total batch mates count
        $totalBatchMates = Member::where('graduation_year', $member->graduation_year)
            ->where('department_id', $member->department_id)
            ->where('id', '!=', $member->id)
            ->where('is_active', true)
            ->count();
        
        // Get potential mentors
        $potentialMentors = Member::where('willing_to_mentor', true)
            ->where('department_id', $member->department_id)
            ->where('graduation_year', '<', $member->graduation_year)
            ->where('is_active', true)
            ->limit(6)
            ->get();
        
        // Get recent confirmed donations only
        $recentDonations = Donation::where('member_id', $member->id)
            ->where('status', 'confirmed')
            ->orderBy('donation_date', 'desc')
            ->limit(5)
            ->get();
        
        return view('member-dashboard', compact(
            'member',
            'memberStats',
            'asMentor',
            'asMentee',
            'activeMentorships',
            'myMentors',
            'myMentees',
            'pendingRequests',
            'availableJobs',
            'recentApplications',
            'batchMates',
            'totalBatchMates',
            'potentialMentors',
            'recentDonations'
        ));
    }
    
    /**
     * Calculate profile completion percentage
     */
    protected function calculateProfileCompletion($member)
    {
        $fields = [
            'first_name', 'last_name', 'email', 'phone', 'date_of_birth',
            'gender', 'address', 'city', 'country', 'graduation_year',
            'department_id', 'faculty_id', 'academic_program_id',
            'current_position', 'employer', 'industry', 'linkedin_profile'
        ];
        
        $completed = 0;
        foreach ($fields as $field) {
            if (!empty($member->$field)) {
                $completed++;
            }
        }
        
        return round(($completed / count($fields)) * 100);
    }
}
