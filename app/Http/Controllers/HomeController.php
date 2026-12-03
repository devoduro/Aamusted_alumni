<?php

namespace App\Http\Controllers;

use App\Models\Story;

class HomeController extends Controller
{
    public function index()
    {
        $verified = fn () => \App\Models\Member::where('is_active', true)->where('is_verified', true);
        $stats = [
            'total_alumni' => $verified()->count(),
            'public_profiles' => $verified()->where('profile_public', true)->count(),
            'mentors_available' => $verified()->where('willing_to_mentor', true)->count(),
            'countries_represented' => $verified()->whereNotNull('country')->distinct('country')->count(),
            'recent_graduates' => $verified()->where('graduation_year', '>=', date('Y') - 5)->count(),
        ];
        $slides = \App\Models\HomeSlide::where('is_active', true)->orderBy('sort_order')->orderBy('id')->get();
        $tiles = \App\Models\HomeTile::where('is_active', true)->orderBy('sort_order')->orderBy('id')->get();
        $stories = Story::live()->latest('published_at')->latest('id')->limit(4)->get();
        // Upcoming programmes first; when there are fewer than 4, fill with the Association's most recent past ones.
        $events = \App\Models\Event::published()->upcoming()->orderBy('start_datetime')->limit(4)->get();
        if ($events->count() < 4) {
            $events = $events->concat(\App\Models\Event::published()->where('start_datetime', '<', now())->orderByDesc('start_datetime')->limit(4 - $events->count())->get());
        }

        return view('home.index', compact('stats', 'slides', 'tiles', 'stories', 'events'));
    }

    public function stories()
    {
        return view('home.stories', ['stories' => Story::live()->latest('published_at')->latest('id')->paginate(9)]);
    }

    public function story(Story $story)
    {
        abort_unless(Story::live()->whereKey($story->id)->exists(), 404);

        return view('home.story', ['story' => $story, 'more' => Story::live()->whereKeyNot($story->id)->latest('published_at')->limit(3)->get()]);
    }

    /** Public status check by index number. Reveals only a masked first name and the status, never contact or money details. */
    public function membershipStatus(\Illuminate\Http\Request $request)
    {
        $id = strtoupper(preg_replace('/\s+/', '', trim((string) $request->input('student_id'))));
        if (! preg_match('/^[A-Za-z0-9\/\-]{5,20}$/', $id)) {
            return response()->json(['status' => 'invalid', 'message' => 'Enter a valid index number.'], 422);
        }

        $m = \App\Models\Member::where('student_id', $id)->first(['first_name', 'is_verified', 'is_active']);
        if (! $m) {
            return response()->json(['status' => 'not_found', 'message' => 'No membership found for this index number. You can register now.']);
        }
        $name = mb_substr($m->first_name, 0, 1) . str_repeat('*', max(mb_strlen($m->first_name) - 1, 2));

        if (! $m->is_active) {
            return response()->json(['status' => 'inactive', 'name' => $name, 'message' => 'Your membership is inactive. Please contact the alumni office.']);
        }

        return response()->json($m->is_verified
            ? ['status' => 'active', 'name' => $name, 'message' => 'Your membership is active and verified. Sign in to view your account.']
            : ['status' => 'pending', 'name' => $name, 'message' => 'You are registered. Your membership is awaiting verification by the alumni office.']);
    }
}
