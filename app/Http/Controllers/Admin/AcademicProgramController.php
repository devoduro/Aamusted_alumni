<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AcademicProgram;
use App\Models\Department;
use App\Models\Faculty;
use Illuminate\Http\Request;

class AcademicProgramController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = AcademicProgram::with(['department.faculty'])->withCount('members');
        
        // Search
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('code', 'like', "%{$search}%");
            });
        }
        
        // Filter by department
        if ($request->filled('department_id')) {
            $query->where('department_id', $request->department_id);
        }
        
        // Filter by degree type
        if ($request->filled('degree_type')) {
            $query->where('degree_type', $request->degree_type);
        }
        
        // Filter by status
        if ($request->filled('status')) {
            $query->where('is_active', $request->status === 'active');
        }
        
        $programs = $query->orderBy('name')->paginate(15);
        $departments = Department::active()->with('faculty')->orderBy('name')->get();
        
        return view('admin.academic-programs.index', compact('programs', 'departments'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $faculties = Faculty::active()->orderBy('name')->get();
        $departments = Department::active()->orderBy('name')->get();
        return view('admin.academic-programs.create', compact('faculties', 'departments'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:academic_programs,name',
            'code' => 'required|string|max:10|unique:academic_programs,code',
            'department_id' => 'required|exists:departments,id',
            'degree_type' => 'required|in:certificate,diploma,bachelor,master,phd',
            'duration_years' => 'required|integer|min:1|max:10',
            'description' => 'nullable|string',
            'is_active' => 'boolean'
        ]);
        
        $validated['is_active'] = $request->has('is_active');
        
        AcademicProgram::create($validated);
        
        return redirect()->route('admin.academic-programs.index')
                        ->with('success', 'Program created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(AcademicProgram $program)
    {
        $program->load(['department.faculty', 'members']);
        
        $totalAlumni = $program->members()->count();
        $verifiedAlumni = $program->members()->where('is_verified', true)->count();
        $recentGraduates = $program->members()->where('graduation_year', '>=', now()->year - 5)->count();
        
        return view('admin.academic-programs.show', compact('program', 'totalAlumni', 'verifiedAlumni', 'recentGraduates'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(AcademicProgram $program)
    {
        $faculties = Faculty::active()->orderBy('name')->get();
        $departments = Department::active()->orderBy('name')->get();
        return view('admin.academic-programs.edit', compact('program', 'faculties', 'departments'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, AcademicProgram $program)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:academic_programs,name,' . $program->id,
            'code' => 'required|string|max:10|unique:academic_programs,code,' . $program->id,
            'department_id' => 'required|exists:departments,id',
            'degree_type' => 'required|in:certificate,diploma,bachelor,master,phd',
            'duration_years' => 'required|integer|min:1|max:10',
            'description' => 'nullable|string',
            'is_active' => 'boolean'
        ]);
        
        $validated['is_active'] = $request->has('is_active');
        
        $program->update($validated);
        
        return redirect()->route('admin.academic-programs.index')
                        ->with('success', 'Program updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(AcademicProgram $program)
    {
        $program->delete();
        
        return redirect()->route('admin.academic-programs.index')
                        ->with('success', 'Program deleted successfully.');
    }
}
