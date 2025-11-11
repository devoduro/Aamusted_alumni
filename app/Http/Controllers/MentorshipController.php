<?php

namespace App\Http\Controllers;

use App\Models\Member;
use App\Models\Mentorship;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class MentorshipController extends Controller
{
    /**
     * Display mentorship dashboard
     */
    public function index()
    {
        $user = auth()->user();
        
        // Get user's mentorships as mentor
        $asMentor = Mentorship::where('mentor_id', $user->id)
            ->with('mentee')
            ->orderBy('created_at', 'desc')
            ->get();

        // Get user's mentorships as mentee
        $asMentee = Mentorship::where('mentee_id', $user->id)
            ->with('mentor')
            ->orderBy('created_at', 'desc')
            ->get();

        // Get potential mentors if user is seeking mentorship
        $potentialMentors = [];
        if ($user->seeking_mentorship) {
            $potentialMentors = $user->getPotentialMentors()->take(10);
        }

        // Get potential mentees if user is willing to mentor
        $potentialMentees = [];
        if ($user->willing_to_mentor) {
            $potentialMentees = $user->getPotentialMentees()->take(10);
        }

        return view('mentorship.index', compact('asMentor', 'asMentee', 'potentialMentors', 'potentialMentees'));
    }

    /**
     * Show mentors directory
     */
    public function mentors(Request $request)
    {
        $query = Member::willingToMentor()
            ->verified()
            ->active();

        // Apply filters
        if ($request->filled('department')) {
            $query->byDepartment($request->department);
        }

        if ($request->filled('graduation_year_from')) {
            $query->where('graduation_year', '>=', $request->graduation_year_from);
        }

        if ($request->filled('graduation_year_to')) {
            $query->where('graduation_year', '<=', $request->graduation_year_to);
        }

        if ($request->filled('industry')) {
            $query->where('industry', 'like', "%{$request->industry}%");
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('first_name', 'like', "%{$search}%")
                  ->orWhere('last_name', 'like', "%{$search}%")
                  ->orWhere('occupation', 'like', "%{$search}%")
                  ->orWhere('employer', 'like', "%{$search}%");
            });
        }

        $mentors = $query->paginate(20);

        return view('mentorship.mentors', compact('mentors'));
    }

    /**
     * Request mentorship
     */
    public function requestMentorship(Request $request, Member $mentor)
    {
        $validator = Validator::make($request->all(), [
            'goals' => 'required|array|min:1',
            'goals.*' => 'required|string|max:255',
            'message' => 'nullable|string|max:1000'
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        $mentee = auth()->user();

        // Check if mentorship request already exists
        $existingRequest = Mentorship::where('mentor_id', $mentor->id)
            ->where('mentee_id', $mentee->id)
            ->whereIn('status', ['pending', 'active'])
            ->first();

        if ($existingRequest) {
            return back()->with('error', 'You already have a pending or active mentorship with this mentor.');
        }

        // Create mentorship request
        Mentorship::create([
            'mentor_id' => $mentor->id,
            'mentee_id' => $mentee->id,
            'status' => 'pending',
            'goals' => $request->goals,
            'notes' => $request->message
        ]);

        // TODO: Send notification to mentor

        return back()->with('success', 'Mentorship request sent successfully!');
    }

    /**
     * Respond to mentorship request
     */
    public function respondToRequest(Request $request, Mentorship $mentorship)
    {
        $this->authorize('respond', $mentorship);

        $validator = Validator::make($request->all(), [
            'action' => 'required|in:accept,decline',
            'message' => 'nullable|string|max:1000'
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        if ($request->action === 'accept') {
            $mentorship->activate();
            $message = 'Mentorship request accepted!';
        } else {
            $mentorship->update([
                'status' => 'cancelled',
                'notes' => $request->message
            ]);
            $message = 'Mentorship request declined.';
        }

        // TODO: Send notification to mentee

        return back()->with('success', $message);
    }

    /**
     * Show mentorship details
     */
    public function show(Mentorship $mentorship)
    {
        $this->authorize('view', $mentorship);

        $mentorship->load(['mentor', 'mentee']);

        return view('mentorship.show', compact('mentorship'));
    }

    /**
     * Update mentorship goals or notes
     */
    public function update(Request $request, Mentorship $mentorship)
    {
        $this->authorize('update', $mentorship);

        $validator = Validator::make($request->all(), [
            'goals' => 'nullable|array',
            'goals.*' => 'required|string|max:255',
            'notes' => 'nullable|string|max:2000'
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        $mentorship->update($request->only(['goals', 'notes']));

        return back()->with('success', 'Mentorship updated successfully!');
    }

    /**
     * Complete mentorship
     */
    public function complete(Request $request, Mentorship $mentorship)
    {
        $this->authorize('complete', $mentorship);

        $validator = Validator::make($request->all(), [
            'rating' => 'required|integer|min:1|max:5',
            'feedback' => 'nullable|string|max:1000'
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        $user = auth()->user();

        // Update rating and feedback based on user role
        if ($user->id === $mentorship->mentor_id) {
            $mentorship->update([
                'rating_mentee' => $request->rating,
                'feedback_mentee' => $request->feedback
            ]);
        } else {
            $mentorship->update([
                'rating_mentor' => $request->rating,
                'feedback_mentor' => $request->feedback
            ]);
        }

        // Mark as completed if both parties have provided feedback
        if ($mentorship->rating_mentor && $mentorship->rating_mentee) {
            $mentorship->markAsCompleted();
        }

        return back()->with('success', 'Thank you for your feedback!');
    }

    /**
     * Cancel mentorship
     */
    public function cancel(Request $request, Mentorship $mentorship)
    {
        $this->authorize('cancel', $mentorship);

        $validator = Validator::make($request->all(), [
            'reason' => 'required|string|max:500'
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        $mentorship->update([
            'status' => 'cancelled',
            'notes' => $request->reason,
            'end_date' => now()
        ]);

        return redirect()->route('mentorship.index')
            ->with('success', 'Mentorship cancelled successfully.');
    }

    /**
     * Mentorship statistics
     */
    public function statistics()
    {
        $stats = [
            'total_mentorships' => Mentorship::count(),
            'active_mentorships' => Mentorship::active()->count(),
            'completed_mentorships' => Mentorship::completed()->count(),
            'pending_requests' => Mentorship::pending()->count(),
            'available_mentors' => Member::willingToMentor()->verified()->active()->count(),
            'seeking_mentorship' => Member::seekingMentorship()->verified()->active()->count(),
            'average_rating_mentors' => Mentorship::whereNotNull('rating_mentor')->avg('rating_mentor'),
            'average_rating_mentees' => Mentorship::whereNotNull('rating_mentee')->avg('rating_mentee'),
        ];

        // Mentorship by department
        $departmentStats = Mentorship::join('members as mentors', 'mentorships.mentor_id', '=', 'mentors.id')
            ->selectRaw('mentors.department, COUNT(*) as count')
            ->groupBy('mentors.department')
            ->orderBy('count', 'desc')
            ->get();

        // Monthly mentorship trends
        $monthlyTrends = Mentorship::selectRaw('YEAR(created_at) as year, MONTH(created_at) as month, COUNT(*) as count')
            ->where('created_at', '>=', now()->subYear())
            ->groupBy('year', 'month')
            ->orderBy('year', 'desc')
            ->orderBy('month', 'desc')
            ->get();

        return view('mentorship.statistics', compact('stats', 'departmentStats', 'monthlyTrends'));
    }
}
