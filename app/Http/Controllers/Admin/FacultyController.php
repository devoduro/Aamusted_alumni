<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Faculty;
use Illuminate\Http\Request;

class FacultyController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = Faculty::withCount(['departments', 'members']);
        
        // Search
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('code', 'like', "%{$search}%")
                  ->orWhere('dean', 'like', "%{$search}%");
            });
        }
        
        // Filter by campus
        if ($request->filled('campus')) {
            $query->where('campus', $request->campus);
        }
        
        // Filter by status
        if ($request->filled('status')) {
            $query->where('is_active', $request->status === 'active');
        }
        
        $faculties = $query->orderBy('name')->paginate(15);
        
        return view('admin.faculties.index', compact('faculties'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.faculties.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:faculties,name',
            'code' => 'required|string|max:10|unique:faculties,code',
            'description' => 'nullable|string',
            'dean' => 'nullable|string|max:255',
            'contact_email' => 'nullable|email|max:255',
            'contact_phone' => 'nullable|string|max:20',
            'is_active' => 'boolean'
        ]);
        
        $validated['is_active'] = $request->has('is_active');
        
        Faculty::create($validated);
        
        return redirect()->route('admin.faculties.index')
                        ->with('success', 'Faculty created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Faculty $faculty)
    {
        $faculty->load(['departments.programs', 'members']);
        
        $stats = [
            'total_departments' => $faculty->departments()->count(),
            'active_departments' => $faculty->departments()->active()->count(),
            'total_programs' => $faculty->departments()->withCount('programs')->get()->sum('programs_count'),
            'total_alumni' => $faculty->members()->count(),
            'verified_alumni' => $faculty->members()->where('is_verified', true)->count(),
        ];
        
        return view('admin.faculties.show', compact('faculty', 'stats'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Faculty $faculty)
    {
        return view('admin.faculties.edit', compact('faculty'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Faculty $faculty)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:faculties,name,' . $faculty->id,
            'code' => 'required|string|max:10|unique:faculties,code,' . $faculty->id,
            'description' => 'nullable|string',
            'dean' => 'nullable|string|max:255',
            'contact_email' => 'nullable|email|max:255',
            'contact_phone' => 'nullable|string|max:20',
            'is_active' => 'boolean'
        ]);
        
        $validated['is_active'] = $request->has('is_active');
        
        $faculty->update($validated);
        
        return redirect()->route('admin.faculties.index')
                        ->with('success', 'Faculty updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Faculty $faculty)
    {
        // Check if faculty has departments
        if ($faculty->departments()->count() > 0) {
            return back()->with('error', 'Cannot delete faculty with existing departments. Please delete or reassign departments first.');
        }
        
        $faculty->delete();
        
        return redirect()->route('admin.faculties.index')
                        ->with('success', 'Faculty deleted successfully.');
    }
}
