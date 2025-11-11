<?php

namespace App\Http\Controllers;

use App\Models\Member;
use App\Models\Faculty;
use App\Models\Department;
use App\Models\Donation;
use App\Models\Event;
use App\Models\EventAttendance;
use App\Models\Mentorship;
use App\Models\JobPosting;
use App\Models\JobApplication;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AnalyticsController extends Controller
{
    /**
     * Display analytics dashboard
     */
    public function index()
    {
        $this->authorize('viewAnalytics');

        // Overall statistics
        $totalAlumni = Member::verified()->count();
        $activeAlumni = Member::verified()->active()->count();
        $newAlumniThisMonth = Member::verified()
            ->whereMonth('alumni_registration_date', now()->month)
            ->whereYear('alumni_registration_date', now()->year)
            ->count();

        $totalDonations = Donation::sum('amount');
        $donationsThisYear = Donation::whereYear('donation_date', now()->year)->sum('amount');

        // Alumni by graduation year
        $alumniByYear = Member::verified()
            ->selectRaw('graduation_year, COUNT(*) as count')
            ->groupBy('graduation_year')
            ->orderBy('graduation_year', 'desc')
            ->limit(10)
            ->get();

        // Alumni by department
        $alumniByDepartment = Member::verified()
            ->selectRaw('department, COUNT(*) as count')
            ->groupBy('department')
            ->orderBy('count', 'desc')
            ->limit(10)
            ->get();

        // Alumni by faculty
        $alumniByFaculty = Member::verified()
            ->selectRaw('faculty, COUNT(*) as count')
            ->groupBy('faculty')
            ->orderBy('count', 'desc')
            ->get();

        // Geographic distribution
        $alumniByLocation = Member::verified()
            ->selectRaw('city, COUNT(*) as count')
            ->whereNotNull('city')
            ->groupBy('city')
            ->orderBy('count', 'desc')
            ->limit(15)
            ->get();

        // Employment statistics
        $employmentStats = [
            'employed' => Member::verified()->whereNotNull('employer')->count(),
            'unemployed' => Member::verified()->whereNull('employer')->count(),
            'entrepreneurs' => Member::verified()->where('occupation', 'like', '%entrepreneur%')->count()
        ];

        // Top employers
        $topEmployers = Member::verified()
            ->selectRaw('employer, COUNT(*) as count')
            ->whereNotNull('employer')
            ->groupBy('employer')
            ->orderBy('count', 'desc')
            ->limit(10)
            ->get();

        // Mentorship statistics
        $mentorshipStats = [
            'active_mentorships' => Mentorship::active()->count(),
            'completed_mentorships' => Mentorship::completed()->count(),
            'available_mentors' => Member::willingToMentor()->verified()->count(),
            'seeking_mentorship' => Member::seekingMentorship()->verified()->count()
        ];

        // Event participation
        $eventStats = [
            'total_events' => Event::count(),
            'events_this_year' => Event::whereYear('event_date', now()->year)->count(),
            'total_attendances' => EventAttendance::count(),
            'average_attendance' => EventAttendance::selectRaw('event_id, COUNT(*) as count')
                ->groupBy('event_id')
                ->avg('count')
        ];

        // Job board statistics
        $jobStats = [
            'active_jobs' => JobPosting::active()->count(),
            'total_applications' => JobApplication::count(),
            'applications_this_month' => JobApplication::whereMonth('applied_at', now()->month)->count()
        ];

        return view('analytics.dashboard', compact(
            'totalAlumni', 'activeAlumni', 'newAlumniThisMonth',
            'totalDonations', 'donationsThisYear',
            'alumniByYear', 'alumniByDepartment', 'alumniByFaculty',
            'alumniByLocation', 'employmentStats', 'topEmployers',
            'mentorshipStats', 'eventStats', 'jobStats'
        ));
    }

    /**
     * Alumni demographics report
     */
    public function demographics()
    {
        $this->authorize('viewAnalytics');

        // Gender distribution
        $genderStats = Member::verified()
            ->selectRaw('gender, COUNT(*) as count')
            ->groupBy('gender')
            ->get();

        // Age distribution
        $ageGroups = Member::verified()
            ->selectRaw('
                CASE 
                    WHEN TIMESTAMPDIFF(YEAR, date_of_birth, CURDATE()) < 25 THEN "Under 25"
                    WHEN TIMESTAMPDIFF(YEAR, date_of_birth, CURDATE()) BETWEEN 25 AND 34 THEN "25-34"
                    WHEN TIMESTAMPDIFF(YEAR, date_of_birth, CURDATE()) BETWEEN 35 AND 44 THEN "35-44"
                    WHEN TIMESTAMPDIFF(YEAR, date_of_birth, CURDATE()) BETWEEN 45 AND 54 THEN "45-54"
                    ELSE "55+"
                END as age_group,
                COUNT(*) as count
            ')
            ->whereNotNull('date_of_birth')
            ->groupBy('age_group')
            ->get();

        // Marital status distribution
        $maritalStats = Member::verified()
            ->selectRaw('marital_status, COUNT(*) as count')
            ->whereNotNull('marital_status')
            ->groupBy('marital_status')
            ->get();

        // Degree type distribution
        $degreeStats = Member::verified()
            ->selectRaw('degree_type, COUNT(*) as count')
            ->whereNotNull('degree_type')
            ->groupBy('degree_type')
            ->get();

        return view('analytics.demographics', compact(
            'genderStats', 'ageGroups', 'maritalStats', 'degreeStats'
        ));
    }

    /**
     * Financial analytics
     */
    public function financial()
    {
        $this->authorize('viewAnalytics');

        // Monthly donations for the past year
        $monthlyDonations = Donation::selectRaw('
                YEAR(donation_date) as year,
                MONTH(donation_date) as month,
                SUM(amount) as total_amount,
                COUNT(*) as donation_count
            ')
            ->where('donation_date', '>=', now()->subYear())
            ->groupBy('year', 'month')
            ->orderBy('year', 'desc')
            ->orderBy('month', 'desc')
            ->get();

        // Donations by graduation year
        $donationsByYear = Member::join('donations', 'members.id', '=', 'donations.member_id')
            ->selectRaw('members.graduation_year, SUM(donations.amount) as total_amount, COUNT(donations.id) as donation_count')
            ->where('members.is_verified', true)
            ->groupBy('members.graduation_year')
            ->orderBy('total_amount', 'desc')
            ->get();

        // Top donors
        $topDonors = Member::join('donations', 'members.id', '=', 'donations.member_id')
            ->selectRaw('members.id, members.first_name, members.last_name, members.graduation_year, SUM(donations.amount) as total_donated')
            ->where('members.is_verified', true)
            ->groupBy('members.id', 'members.first_name', 'members.last_name', 'members.graduation_year')
            ->orderBy('total_donated', 'desc')
            ->limit(20)
            ->get();

        // Dues payment compliance
        $duesCompliance = [
            'up_to_date' => Member::verified()->whereNotNull('last_dues_payment')
                ->where('last_dues_payment', '>=', now()->subYear())->count(),
            'overdue' => Member::verified()->where(function($query) {
                $query->whereNull('last_dues_payment')
                      ->orWhere('last_dues_payment', '<', now()->subYear());
            })->count()
        ];

        // Payment methods distribution
        $paymentMethods = Donation::selectRaw('payment_method, COUNT(*) as count, SUM(amount) as total_amount')
            ->groupBy('payment_method')
            ->get();

        return view('analytics.financial', compact(
            'monthlyDonations', 'donationsByYear', 'topDonors', 
            'duesCompliance', 'paymentMethods'
        ));
    }

    /**
     * Career progression analytics
     */
    public function careers()
    {
        $this->authorize('viewAnalytics');

        // Industry distribution
        $industryStats = Member::verified()
            ->selectRaw('industry, COUNT(*) as count')
            ->whereNotNull('industry')
            ->groupBy('industry')
            ->orderBy('count', 'desc')
            ->get();

        // Career progression by years since graduation
        $careerProgression = Member::verified()
            ->selectRaw('
                CASE 
                    WHEN (YEAR(CURDATE()) - graduation_year) <= 2 THEN "0-2 years"
                    WHEN (YEAR(CURDATE()) - graduation_year) BETWEEN 3 AND 5 THEN "3-5 years"
                    WHEN (YEAR(CURDATE()) - graduation_year) BETWEEN 6 AND 10 THEN "6-10 years"
                    WHEN (YEAR(CURDATE()) - graduation_year) BETWEEN 11 AND 15 THEN "11-15 years"
                    ELSE "15+ years"
                END as years_since_graduation,
                AVG(CASE WHEN current_position LIKE "%manager%" OR current_position LIKE "%director%" OR current_position LIKE "%head%" THEN 1 ELSE 0 END) * 100 as leadership_percentage
            ')
            ->whereNotNull('graduation_year')
            ->whereNotNull('current_position')
            ->groupBy('years_since_graduation')
            ->get();

        // Salary ranges (if available)
        $salaryRanges = Member::verified()
            ->selectRaw('
                CASE 
                    WHEN graduation_year >= (YEAR(CURDATE()) - 5) THEN "Recent Graduates (0-5 years)"
                    WHEN graduation_year >= (YEAR(CURDATE()) - 10) THEN "Mid-Career (6-10 years)"
                    ELSE "Senior (10+ years)"
                END as career_stage,
                COUNT(*) as count
            ')
            ->whereNotNull('graduation_year')
            ->groupBy('career_stage')
            ->get();

        // Employment by department
        $employmentByDept = Member::verified()
            ->selectRaw('
                department,
                COUNT(*) as total_alumni,
                SUM(CASE WHEN employer IS NOT NULL THEN 1 ELSE 0 END) as employed,
                (SUM(CASE WHEN employer IS NOT NULL THEN 1 ELSE 0 END) / COUNT(*)) * 100 as employment_rate
            ')
            ->whereNotNull('department')
            ->groupBy('department')
            ->orderBy('employment_rate', 'desc')
            ->get();

        return view('analytics.careers', compact(
            'industryStats', 'careerProgression', 'salaryRanges', 'employmentByDept'
        ));
    }

    /**
     * Engagement analytics
     */
    public function engagement()
    {
        $this->authorize('viewAnalytics');

        // Event participation trends
        $eventParticipation = Event::selectRaw('
                YEAR(event_date) as year,
                MONTH(event_date) as month,
                COUNT(DISTINCT events.id) as event_count,
                COUNT(event_attendances.id) as total_attendances,
                COUNT(DISTINCT event_attendances.member_id) as unique_attendees
            ')
            ->leftJoin('event_attendances', 'events.id', '=', 'event_attendances.event_id')
            ->where('events.event_date', '>=', now()->subYear())
            ->groupBy('year', 'month')
            ->orderBy('year', 'desc')
            ->orderBy('month', 'desc')
            ->get();

        // Most active alumni (by event attendance)
        $mostActiveAlumni = Member::join('event_attendances', 'members.id', '=', 'event_attendances.member_id')
            ->selectRaw('members.id, members.first_name, members.last_name, members.graduation_year, COUNT(event_attendances.id) as events_attended')
            ->where('members.is_verified', true)
            ->groupBy('members.id', 'members.first_name', 'members.last_name', 'members.graduation_year')
            ->orderBy('events_attended', 'desc')
            ->limit(20)
            ->get();

        // Communication preferences
        $commPreferences = [
            'newsletter' => Member::verified()->where('receive_newsletter', true)->count(),
            'sms' => Member::verified()->where('receive_sms', true)->count(),
            'job_alerts' => Member::verified()->where('receive_job_alerts', true)->count(),
            'event_invites' => Member::verified()->where('receive_event_invites', true)->count()
        ];

        // Profile completeness
        $profileCompleteness = Member::verified()
            ->selectRaw('
                CASE 
                    WHEN (
                        student_id IS NOT NULL AND 
                        graduation_year IS NOT NULL AND 
                        program IS NOT NULL AND 
                        department IS NOT NULL AND
                        occupation IS NOT NULL AND
                        phone IS NOT NULL
                    ) THEN "Complete"
                    ELSE "Incomplete"
                END as completeness,
                COUNT(*) as count
            ')
            ->groupBy('completeness')
            ->get();

        return view('analytics.engagement', compact(
            'eventParticipation', 'mostActiveAlumni', 'commPreferences', 'profileCompleteness'
        ));
    }

    /**
     * Export analytics data
     */
    public function export(Request $request)
    {
        $this->authorize('exportAnalytics');

        $type = $request->input('type', 'overview');
        
        // Generate Excel export based on type
        switch ($type) {
            case 'alumni_list':
                return $this->exportAlumniList();
            case 'financial':
                return $this->exportFinancialData();
            case 'engagement':
                return $this->exportEngagementData();
            default:
                return $this->exportOverview();
        }
    }

    private function exportAlumniList()
    {
        // Implementation for alumni list export
        // This would use Maatwebsite\Excel package
    }

    private function exportFinancialData()
    {
        // Implementation for financial data export
    }

    private function exportEngagementData()
    {
        // Implementation for engagement data export
    }

    private function exportOverview()
    {
        // Implementation for overview export
    }
}
