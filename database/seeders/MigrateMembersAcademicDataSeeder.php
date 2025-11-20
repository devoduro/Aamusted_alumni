<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Member;
use App\Models\Faculty;
use App\Models\Department;
use App\Models\AcademicProgram;
use Illuminate\Support\Facades\DB;

class MigrateMembersAcademicDataSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $this->command->info('Starting migration of members academic data...');
        
        $members = Member::whereNull('academic_program_id')->get();
        $updated = 0;
        $skipped = 0;
        
        foreach ($members as $member) {
            $programId = null;
            $departmentId = null;
            $facultyId = null;
            
            // Try to find academic program by name or code
            if ($member->program) {
                $program = AcademicProgram::where('name', 'LIKE', '%' . $member->program . '%')
                    ->orWhere('code', $member->program)
                    ->first();
                
                if ($program) {
                    $programId = $program->id;
                    $departmentId = $program->department_id;
                    $facultyId = $program->department->faculty_id ?? null;
                }
            }
            
            // If program not found, try to find department
            if (!$departmentId && $member->department) {
                $department = Department::where('name', 'LIKE', '%' . $member->department . '%')
                    ->orWhere('code', $member->department)
                    ->first();
                
                if ($department) {
                    $departmentId = $department->id;
                    $facultyId = $department->faculty_id;
                }
            }
            
            // If department not found, try to find faculty
            if (!$facultyId && $member->faculty) {
                $faculty = Faculty::where('name', 'LIKE', '%' . $member->faculty . '%')
                    ->orWhere('code', $member->faculty)
                    ->first();
                
                if ($faculty) {
                    $facultyId = $faculty->id;
                }
            }
            
            // Update member if we found any matches
            if ($programId || $departmentId || $facultyId) {
                $member->update([
                    'academic_program_id' => $programId,
                    'department_id' => $departmentId,
                    'faculty_id' => $facultyId,
                ]);
                $updated++;
            } else {
                $skipped++;
                $this->command->warn("Could not find match for member {$member->member_id}: Program='{$member->program}', Dept='{$member->department}', Faculty='{$member->faculty}'");
            }
        }
        
        $this->command->info("Migration complete!");
        $this->command->info("Updated: {$updated} members");
        $this->command->info("Skipped: {$skipped} members (no match found)");
        
        // Show summary statistics
        $withProgram = Member::whereNotNull('academic_program_id')->count();
        $withDepartment = Member::whereNotNull('department_id')->count();
        $withFaculty = Member::whereNotNull('faculty_id')->count();
        $total = Member::count();
        
        $this->command->info("\nCurrent Statistics:");
        $this->command->info("Total Members: {$total}");
        $this->command->info("With Program: {$withProgram}");
        $this->command->info("With Department: {$withDepartment}");
        $this->command->info("With Faculty: {$withFaculty}");
    }
}
