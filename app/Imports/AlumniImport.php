<?php

namespace App\Imports;

use App\Models\Member;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\WithValidation;
use Maatwebsite\Excel\Concerns\Importable;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Carbon\Carbon;

class AlumniImport implements ToModel, WithHeadingRow, WithValidation
{
    use Importable;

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
        // Generate member ID and digital ID
        $memberIdPrefix = 'ALM' . date('Y');
        $lastMember = Member::where('member_id', 'like', $memberIdPrefix . '%')
                          ->orderBy('member_id', 'desc')
                          ->first();
        
        if ($lastMember) {
            $lastNumber = (int) substr($lastMember->member_id, -4);
            $newNumber = str_pad($lastNumber + 1, 4, '0', STR_PAD_LEFT);
        } else {
            $newNumber = '0001';
        }
        
        $memberId = $memberIdPrefix . $newNumber;
        $digitalId = 'AAMUSTED' . date('Y') . $newNumber;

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
            'faculty' => $row['faculty'] ?? null,
            'department' => $row['department'] ?? null,
            'program' => $row['program'] ?? null,
            'hall_residence' => $row['hall_residence'] ?? null,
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
            'faculty_id' => 'nullable|exists:faculties,id',
            'department_id' => 'nullable|exists:departments,id',
            'academic_program_id' => 'nullable|exists:academic_programs,id',
            'faculty' => 'nullable|string',
            'department' => 'nullable|string',
            'program' => 'nullable|string',
        ];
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
}
