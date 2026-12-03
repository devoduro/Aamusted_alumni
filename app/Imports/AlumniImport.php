<?php

namespace App\Imports;

use App\Models\Member;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\WithValidation;
use Maatwebsite\Excel\Concerns\Importable;
use Maatwebsite\Excel\Concerns\WithBatchInserts;
use Maatwebsite\Excel\Concerns\WithChunkReading;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Carbon\Carbon;

class AlumniImport implements ToModel, WithHeadingRow, WithValidation, WithBatchInserts, WithChunkReading
{
    use Importable;

    private $currentMemberNumber = null;

    /**
     * Initialize the member number counter
     */
    public function __construct()
    {
        // Start after the highest number already used by either id format, so new ids never collide with existing members.
        $year = date('Y');
        $last = fn ($col, $prefix) => (int) substr((string) Member::withTrashed()->where($col, 'like', $prefix . '%')->orderBy($col, 'desc')->value($col), -4);
        $this->currentMemberNumber = max($last('member_id', 'ALM' . $year), $last('digital_id_number', 'USTED' . $year));
    }

    /**
     * Parse date from various formats
     */
    private function parseDate($date)
    {
        if (empty($date)) {
            return null;
        }

        // If it's already a Carbon instance or valid date object
        if ($date instanceof \DateTime) {
            return Carbon::parse($date)->format('Y-m-d');
        }

        // Try common date formats
        $formats = [
            'd/m/Y',     // 15/05/1998
            'd-m-Y',     // 15-05-1998
            'm/d/Y',     // 05/15/1998
            'Y-m-d',     // 1998-05-15
            'd/m/y',     // 15/05/98
            'd-m-y',     // 15-05-98
        ];

        foreach ($formats as $format) {
            try {
                $parsed = Carbon::createFromFormat($format, $date);
                if ($parsed) {
                    return $parsed->format('Y-m-d');
                }
            } catch (\Exception $e) {
                continue;
            }
        }

        // Last attempt: let Carbon try to parse it
        try {
            return Carbon::parse($date)->format('Y-m-d');
        } catch (\Exception $e) {
            return null;
        }
    }

    /**
    * @param array $row
    *
    * @return \Illuminate\Database\Eloquent\Model|null
    */
    public function model(array $row)
    {
        // Next free number; skip any that already exist (member ids and digital ids are both unique).
        do {
            $this->currentMemberNumber++;
            $newNumber = str_pad($this->currentMemberNumber, 4, '0', STR_PAD_LEFT);
            $memberId = 'ALM' . date('Y') . $newNumber;
            $digitalId = 'USTED' . date('Y') . $newNumber;
        } while (Member::withTrashed()->where('member_id', $memberId)->orWhere('digital_id_number', $digitalId)->exists());
        
        // Generate default password: student_id or random if not provided
        $defaultPassword = !empty($row['student_id']) 
            ? (string)$row['student_id'] 
            : 'USTED' . rand(1000, 9999);

        // Keep the id columns and the readable names in step: the rest of the app shows the names.
        $faculty = isset($row['faculty_id']) ? \App\Models\Faculty::find($row['faculty_id']) : null;
        $dept = isset($row['department_id']) ? \App\Models\Department::find($row['department_id']) : null;
        $program = isset($row['academic_program_id']) ? \App\Models\AcademicProgram::find($row['academic_program_id']) : null;
        $faculty ??= $dept?->faculty;
        $hall = ! empty($row['hall_residence'])
            ? (\App\Models\Hall::options()->first(fn ($h) => strcasecmp($h, trim($row['hall_residence'])) === 0) ?? trim($row['hall_residence']))
            : null;

        return new Member([
            'first_name' => $row['first_name'] ?? '',
            'middle_name' => $row['middle_name'] ?? null,
            'last_name' => $row['last_name'] ?? '',
            'email' => $row['email'] ?? null,
            'phone' => (string)($row['phone'] ?? ''),
            'student_id' => (string)($row['student_id'] ?? ''),
            'graduation_year' => $row['graduation_year'] ?? date('Y'),
            'faculty_id' => $row['faculty_id'] ?? null,
            'department_id' => $row['department_id'] ?? null,
            'academic_program_id' => $row['academic_program_id'] ?? null,
            'faculty' => $faculty?->name ?? ($row['faculty'] ?? null),
            'department' => $dept?->name ?? ($row['department'] ?? null),
            'program' => $program?->name ?? ($row['program'] ?? null),
            'campus' => $faculty?->campus,
            'hall_residence' => $hall,
            'cgpa' => $row['cgpa'] ?? null,
            'class_of_degree' => $row['class_of_degree'] ?? 'second_class_lower',
            'current_position' => $row['current_position'] ?? '',
            'employer' => $row['employer'] ?? '',
            'industry' => $row['industry'] ?? '',
            'city' => $row['city'] ?? '',
            'country' => $row['country'] ?? 'Ghana',
            'linkedin_profile' => $row['linkedin_profile'] ?? '',
            'date_of_birth' => $this->parseDate($row['date_of_birth'] ?? null),
            'gender' => $row['gender'] ?? 'male',
            'marital_status' => $row['marital_status'] ?? 'single',
            'skills' => !empty($row['skills']) ? explode(',', $row['skills']) : [],
            'member_id' => $memberId,
            'digital_id_number' => $digitalId,
            'is_verified' => true, // Auto-verified for bulk imports
            'is_active' => true,
            'profile_public' => $row['profile_public'] ?? true,
            'willing_to_mentor' => $row['willing_to_mentor'] ?? false,
            'seeking_mentorship' => $row['seeking_mentorship'] ?? false,
            'allow_networking' => $row['allow_networking'] ?? true,
            'receive_newsletter' => $row['receive_newsletter'] ?? true,
            'receive_job_alerts' => $row['receive_job_alerts'] ?? true,
            'receive_event_invites' => $row['receive_event_invites'] ?? true,
            'alumni_registration_date' => now(),
            'alumni_status' => 'active',
            'password' => bcrypt($defaultPassword), // Use bcrypt for faster hashing
            // The starting password is the index number, so make the member choose their own at first login.
            'is_first_login' => true,
            'force_password_change' => true,
        ]);
    }

    /**
     * Define validation rules for each row
     */
    public function rules(): array
    {
        return [
            'first_name' => 'required|string|max:255',
            'middle_name' => 'nullable|string|max:255',
            'last_name' => 'required|string|max:255',
            'email' => 'nullable|email|unique:members,email',
            'phone' => 'nullable',
            'student_id' => 'required|unique:members,student_id',
            'graduation_year' => 'required|integer|min:1950|max:' . (date('Y') + 1),
            // Active records only, and the three must belong together (program -> department -> faculty).
            'faculty_id' => ['nullable', \Illuminate\Validation\Rule::exists('faculties', 'id')->where('is_active', true)->whereNull('deleted_at')],
            'department_id' => ['nullable', \Illuminate\Validation\Rule::exists('departments', 'id')->where('is_active', true)->whereNull('deleted_at')],
            'academic_program_id' => ['nullable', \Illuminate\Validation\Rule::exists('academic_programs', 'id')->where('is_active', true)->whereNull('deleted_at')],
            'faculty' => 'nullable|string',
            'department' => 'nullable|string',
            'program' => 'nullable|string',
        ];
    }

    /**
     * Cross-field check: the program must belong to the department, and the department to the faculty.
     */
    public function withValidator($validator): void
    {
        $validator->after(function ($v) {
            // Laravel Excel validates all rows at once, keyed by row index.
            foreach ($v->getData() as $i => $d) {
                $dept = ! empty($d['department_id']) ? \App\Models\Department::find($d['department_id']) : null;
                $prog = ! empty($d['academic_program_id']) ? \App\Models\AcademicProgram::find($d['academic_program_id']) : null;

                if ($dept && ! empty($d['faculty_id']) && (int) $dept->faculty_id !== (int) $d['faculty_id']) {
                    $v->errors()->add("$i.department_id", "Department {$dept->id} does not belong to faculty {$d['faculty_id']}.");
                }
                if ($prog && $dept && (int) $prog->department_id !== (int) $dept->id) {
                    $v->errors()->add("$i.academic_program_id", "Program {$prog->id} does not belong to department {$dept->id}.");
                }
            }
        });
    }

    /**
     * Custom validation messages
     */
    public function customValidationMessages()
    {
        return [
            'email.unique' => 'The email :input is already registered.',
            'student_id.unique' => 'The student ID :input is already registered.',
        ];
    }

    /**
     * Batch size for inserts
     */
    public function batchSize(): int
    {
        return 100; // Insert 100 records at a time
    }

    /**
     * Chunk size for reading
     */
    public function chunkSize(): int
    {
        return 100; // Read 100 rows at a time
    }
}
