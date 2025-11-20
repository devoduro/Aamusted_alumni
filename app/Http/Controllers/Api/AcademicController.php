<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Faculty;
use App\Models\Department;
use App\Models\AcademicProgram;
use Illuminate\Http\Request;

class AcademicController extends Controller
{
    /**
     * Get all active faculties
     */
    public function getFaculties()
    {
        $faculties = Faculty::active()
            ->orderBy('name')
            ->get(['id', 'name', 'code']);
            
        return response()->json($faculties);
    }

    /**
     * Get departments by faculty
     */
    public function getDepartmentsByFaculty($facultyId)
    {
        $departments = Department::where('faculty_id', $facultyId)
            ->active()
            ->orderBy('name')
            ->get(['id', 'name', 'code']);
            
        return response()->json($departments);
    }

    /**
     * Get programs by department
     */
    public function getProgramsByDepartment($departmentId)
    {
        $programs = AcademicProgram::where('department_id', $departmentId)
            ->active()
            ->orderBy('name')
            ->get(['id', 'name', 'code', 'degree_type']);
            
        return response()->json($programs);
    }

    /**
     * Get all active departments
     */
    public function getDepartments()
    {
        $departments = Department::active()
            ->with('faculty:id,name')
            ->orderBy('name')
            ->get(['id', 'name', 'code', 'faculty_id']);
            
        return response()->json($departments);
    }

    /**
     * Get all active programs
     */
    public function getPrograms()
    {
        $programs = AcademicProgram::active()
            ->with('department:id,name')
            ->orderBy('name')
            ->get(['id', 'name', 'code', 'department_id', 'degree_type']);
            
        return response()->json($programs);
    }
}
