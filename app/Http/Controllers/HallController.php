<?php

namespace App\Http\Controllers;

use App\Models\Hall;
use App\Models\Member;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class HallController extends Controller
{
    /**
     * Display a listing of halls and hostels.
     */
    public function index(Request $request)
    {
        $query = Hall::query();

        // Filter by type
        if ($request->filled('type')) {
            $query->where('type', $request->type);
        }

        // Filter by gender
        if ($request->filled('gender')) {
            $query->where('gender', $request->gender);
        }

        // Search by name
        if ($request->filled('search')) {
            $query->where('name', 'like', '%' . $request->search . '%');
        }

        // Filter by active status
        if ($request->filled('status')) {
            $query->where('is_active', $request->status === 'active');
        }

        $halls = $query->withCount('alumni')->paginate(12);

        // Statistics
        $stats = [
            'total_halls' => Hall::count(),
            'active_halls' => Hall::active()->count(),
            'total_capacity' => Hall::active()->sum('capacity'),
            'halls_by_type' => [
                'hall' => Hall::active()->byType('hall')->count(),
                'hostel' => Hall::active()->byType('hostel')->count(),
            ],
            'halls_by_gender' => [
                'male' => Hall::active()->byGender('male')->count(),
                'female' => Hall::active()->byGender('female')->count(),
                'mixed' => Hall::active()->byGender('mixed')->count(),
            ]
        ];

        return view('halls.index', compact('halls', 'stats'));
    }

    /**
     * Show the form for creating a new hall.
     */
    public function create()
    {
        return view('halls.create');
    }

    /**
     * Store a newly created hall in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:halls,name',
            'type' => 'required|in:hall,hostel',
            'gender' => 'required|in:male,female,mixed',
            'capacity' => 'required|integer|min:1',
            'current_occupancy' => 'nullable|integer|min:0',
            'location' => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'facilities' => 'nullable|array',
            'year_established' => 'nullable|integer|min:1900|max:' . date('Y'),
            'hall_master_name' => 'nullable|string|max:255',
            'hall_master_contact' => 'nullable|string|max:255',
            'photo' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'notes' => 'nullable|string',
            'is_active' => 'boolean'
        ]);

        // Handle photo upload
        if ($request->hasFile('photo')) {
            $validated['photo_path'] = $request->file('photo')->store('halls', 'public');
        }

        // Ensure current occupancy doesn't exceed capacity
        if (isset($validated['current_occupancy']) && $validated['current_occupancy'] > $validated['capacity']) {
            $validated['current_occupancy'] = $validated['capacity'];
        }

        Hall::create($validated);

        return redirect()->route('halls.index')
            ->with('success', 'Hall created successfully!');
    }

    /**
     * Display the specified hall.
     */
    public function show(Hall $hall)
    {
        $hall->load(['alumni' => function($query) {
            $query->where('is_active', true)
                  ->where('alumni_status', 'verified')
                  ->orderBy('graduation_year', 'desc')
                  ->take(20);
        }]);

        $stats = [
            'total_alumni' => $hall->alumni()->count(),
            'verified_alumni' => $hall->activeAlumni()->count(),
            'occupancy_rate' => $hall->occupancy_percentage,
            'available_spaces' => $hall->available_spaces,
            'alumni_by_decade' => $hall->alumni()
                ->selectRaw('FLOOR(graduation_year/10)*10 as decade, COUNT(*) as count')
                ->groupBy('decade')
                ->orderBy('decade', 'desc')
                ->pluck('count', 'decade')
                ->toArray()
        ];

        return view('halls.show', compact('hall', 'stats'));
    }

    /**
     * Show the form for editing the specified hall.
     */
    public function edit(Hall $hall)
    {
        return view('halls.edit', compact('hall'));
    }

    /**
     * Update the specified hall in storage.
     */
    public function update(Request $request, Hall $hall)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:halls,name,' . $hall->id,
            'type' => 'required|in:hall,hostel',
            'gender' => 'required|in:male,female,mixed',
            'capacity' => 'required|integer|min:1',
            'current_occupancy' => 'nullable|integer|min:0',
            'location' => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'facilities' => 'nullable|array',
            'year_established' => 'nullable|integer|min:1900|max:' . date('Y'),
            'hall_master_name' => 'nullable|string|max:255',
            'hall_master_contact' => 'nullable|string|max:255',
            'photo' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'notes' => 'nullable|string',
            'is_active' => 'boolean'
        ]);

        // Handle photo upload
        if ($request->hasFile('photo')) {
            // Delete old photo
            if ($hall->photo_path) {
                Storage::disk('public')->delete($hall->photo_path);
            }
            $validated['photo_path'] = $request->file('photo')->store('halls', 'public');
        }

        // Ensure current occupancy doesn't exceed capacity
        if (isset($validated['current_occupancy']) && $validated['current_occupancy'] > $validated['capacity']) {
            $validated['current_occupancy'] = $validated['capacity'];
        }

        $hall->update($validated);

        return redirect()->route('halls.show', $hall)
            ->with('success', 'Hall updated successfully!');
    }

    /**
     * Remove the specified hall from storage.
     */
    public function destroy(Hall $hall)
    {
        // Check if hall has alumni associated
        if ($hall->alumni()->count() > 0) {
            return redirect()->route('halls.index')
                ->with('error', 'Cannot delete hall with associated alumni records.');
        }

        // Delete photo if exists
        if ($hall->photo_path) {
            Storage::disk('public')->delete($hall->photo_path);
        }

        $hall->delete();

        return redirect()->route('halls.index')
            ->with('success', 'Hall deleted successfully!');
    }

    /**
     * Toggle hall active status
     */
    public function toggleStatus(Hall $hall)
    {
        $hall->update(['is_active' => !$hall->is_active]);

        $status = $hall->is_active ? 'activated' : 'deactivated';
        
        return redirect()->back()
            ->with('success', "Hall {$status} successfully!");
    }

    /**
     * Get alumni for a specific hall
     */
    public function alumni(Hall $hall, Request $request)
    {
        $query = $hall->alumni()
            ->where('is_active', true)
            ->where('alumni_status', 'verified');

        // Filter by graduation year
        if ($request->filled('graduation_year')) {
            $query->where('graduation_year', $request->graduation_year);
        }

        // Search by name
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('first_name', 'like', "%{$search}%")
                  ->orWhere('last_name', 'like', "%{$search}%")
                  ->orWhere('student_id', 'like', "%{$search}%");
            });
        }

        $alumni = $query->orderBy('graduation_year', 'desc')
                       ->orderBy('last_name')
                       ->paginate(20);

        return view('halls.alumni', compact('hall', 'alumni'));
    }
}
