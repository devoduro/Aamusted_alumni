<?php

namespace Database\Seeders;

use App\Models\AcademicProgram;
use App\Models\Department;
use App\Models\Faculty;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

/**
 * Adds the programmes USTED publishes for 2026/27 (undergraduate PDF + School of Graduate Studies list) to the
 * faculty > department > programme lists used by the registration form, for both campuses.
 *
 * Sources (read 2026-12-15): usted.edu.gh/departments, USTED_Undergraduate_Programmes_2026-2027.pdf, aamusted.edu.gh/sgs/programmes.
 * Safe to re-run and never deletes: older programmes stay so earlier graduates can still pick the one they studied.
 * The PDF lists programmes per faculty, not per department, so the department of each one is our mapping.
 */
class UstedProgrammes2026Seeder extends Seeder
{
    public function run(): void
    {
        $rows = json_decode(file_get_contents(__DIR__ . '/data/usted_programmes_2026.json'), true);

        DB::transaction(function () use ($rows) {
            $this->ensureFacultyAndDepartments();

            $faculties = Faculty::pluck('id', 'code');
            $depts = Department::pluck('id', 'name');
            $added = 0;

            foreach ($rows as $r) {
                $deptId = $depts[$r['dept']] ?? null;
                if (! $deptId) {
                    $this->command?->warn("Department missing, skipped: {$r['dept']} ({$r['name']})");
                    continue;
                }
                $facultyDeptIds = Department::where('faculty_id', $faculties[$r['faculty']] ?? 0)->pluck('id');
                $key = $this->key($r['name']);
                $exists = AcademicProgram::withTrashed()->whereIn('department_id', $facultyDeptIds->push($deptId))->get(['name'])
                    ->contains(fn ($p) => $this->key($p->name) === $key);
                if ($exists) {
                    continue;
                }

                AcademicProgram::create([
                    'name' => $r['name'],
                    'code' => 'P26-' . strtoupper(substr(md5($r['dept'] . '|' . $r['name']), 0, 8)),
                    'department_id' => $deptId,
                    'degree_type' => $r['degree'],
                    'duration_years' => $r['years'],
                    'description' => 'Listed in the USTED 2026/2027 programme list.',
                    'is_active' => true,
                ]);
                $added++;
            }

            $this->command?->info("Programmes added: {$added}");
        });
    }

    /** The Faculty of Engineering and Technology and the two institutes that offer programmes have no department on the website. */
    private function ensureFacultyAndDepartments(): void
    {
        $institutes = [
            ['IEDEI', 'Institute of Entrepreneurial Development Education and Innovation', 'Kumasi', 'DIEDE', 'Department of Entrepreneurship Education'],
            ['ICBTR', 'Institute for Competency-Based Training and Research', 'Kumasi', 'DCBT', 'Department of Competency-Based Training'],
        ];
        foreach ($institutes as [$code, $name, $campus, $dCode, $dName]) {
            $f = Faculty::withTrashed()->firstOrNew(['code' => $code]);
            $f->fill(['name' => $name, 'campus' => $campus, 'is_active' => true])->save();
            $this->department($dCode, $dName, $f->id);
        }

        $fet = Faculty::where('code', 'FET')->first();
        if ($fet) {
            $this->department('DET', 'Department of Engineering and Technology', $fet->id);
        }
    }

    private function department(string $code, string $name, int $facultyId): void
    {
        $d = Department::withTrashed()->firstOrNew(['code' => $code]);
        $d->fill(['name' => $name, 'faculty_id' => $facultyId, 'is_active' => true])->save();
    }

    private function key(string $name): string
    {
        return preg_replace('/[^a-z0-9]/', '', Str::lower($name));
    }
}
