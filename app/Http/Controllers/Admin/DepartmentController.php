<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Department;
use App\Models\Faculty;
use Illuminate\Http\Request;

class DepartmentController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = Department::with('faculty')->withCount(['programs', 'members']);
        
        // Search
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('code', 'like', "%{$search}%")
                  ->orWhere('head_of_department', 'like', "%{$search}%");
            });
        }
        
        // Filter by faculty
        if ($request->filled('faculty_id')) {
            $query->where('faculty_id', $request->faculty_id);
        }
        
        // Filter by status
        if ($request->filled('status')) {
            $query->where('is_active', $request->status === 'active');
        }
        
        $departments = $query->orderBy('name')->paginate(15);
        $faculties = Faculty::active()->orderBy('name')->get();
        
        return view('admin.departments.index', compact('departments', 'faculties'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $faculties = Faculty::active()->orderBy('name')->get();
        return view('admin.departments.create', compact('faculties'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:departments,name',
            'code' => 'required|string|max:10|unique:departments,code',
            'faculty_id' => 'required|exists:faculties,id',
            'description' => 'nullable|string',
            'head_of_department' => 'nullable|string|max:255',
            'contact_email' => 'nullable|email|max:255',
            'contact_phone' => 'nullable|string|max:20',
            'is_active' => 'boolean'
        ]);
        
        $validated['is_active'] = $request->has('is_active');
        
        Department::create($validated);
        
        return redirect()->route('admin.departments.index')
                        ->with('success', 'Department created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Department $department)
    {
        $department->load(['faculty', 'programs', 'members']);
        
        $totalPrograms = $department->programs()->count();
        $activePrograms = $department->programs()->where('is_active', true)->count();
        $totalAlumni = $department->members()->count();
        $verifiedAlumni = $department->members()->where('is_verified', true)->count();
        
        return view('admin.departments.show', compact('department', 'totalPrograms', 'activePrograms', 'totalAlumni', 'verifiedAlumni'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Department $department)
    {
        $faculties = Faculty::active()->orderBy('name')->get();
        return view('admin.departments.edit', compact('department', 'faculties'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Department $department)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:departments,name,' . $department->id,
            'code' => 'required|string|max:10|unique:departments,code,' . $department->id,
            'faculty_id' => 'required|exists:faculties,id',
            'description' => 'nullable|string',
            'head_of_department' => 'nullable|string|max:255',
            'contact_email' => 'nullable|email|max:255',
            'contact_phone' => 'nullable|string|max:20',
            'is_active' => 'boolean'
        ]);
        
        $validated['is_active'] = $request->has('is_active');
        
        $department->update($validated);
        
        return redirect()->route('admin.departments.index')
                        ->with('success', 'Department updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Department $department)
    {
        // Check if department has programs
        if ($department->programs()->count() > 0) {
            return back()->with('error', 'Cannot delete department with existing programs. Please delete or reassign programs first.');
        }
        
        $department->delete();
        
        return redirect()->route('admin.departments.index')
                        ->with('success', 'Department deleted successfully.');
    }
}
