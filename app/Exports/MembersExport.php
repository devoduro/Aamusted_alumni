<?php

namespace App\Exports;

use App\Models\Member;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Font;
use PhpOffice\PhpSpreadsheet\Style\Fill;

class MembersExport implements FromCollection, WithHeadings, WithMapping, WithStyles, ShouldAutoSize
{
    protected $members;

    public function __construct($members)
    {
        $this->members = $members;
    }

    /**
     * @return \Illuminate\Support\Collection
     */
    public function collection()
    {
        return $this->members;
    }

    /**
     * @return array
     */
    public function headings(): array
    {
        return [
            'Student ID',
            'Member ID',
            'First Name',
            'Last Name',
            'Email',
            'Phone',
            'Gender',
            'Date of Birth',
            'Graduation Year',
            'Faculty',
            'Department',
            'Program',
            'Current Position',
            'Employer',
            'Industry',
            'City',
            'Country',
            'Verified',
            'Registration Date'
        ];
    }

    /**
     * @param Member $member
     * @return array
     */
    public function map($member): array
    {
        return [
            $member->student_id ?? 'N/A',
            $member->member_id ?? 'N/A',
            $member->first_name,
            $member->last_name,
            $member->email ?? 'N/A',
            $member->phone ?? 'N/A',
            ucfirst($member->gender ?? 'N/A'),
            $member->date_of_birth ? \Carbon\Carbon::parse($member->date_of_birth)->format('Y-m-d') : 'N/A',
            $member->graduation_year ?? 'N/A',
            $member->faculty ?? 'N/A',
            $member->department ?? 'N/A',
            $member->program ?? 'N/A',
            $member->current_position ?? 'N/A',
            $member->employer ?? 'N/A',
            $member->industry ?? 'N/A',
            $member->city ?? 'N/A',
            $member->country ?? 'N/A',
            $member->is_verified ? 'Yes' : 'No',
            $member->alumni_registration_date ? \Carbon\Carbon::parse($member->alumni_registration_date)->format('Y-m-d') : ($member->created_at ? $member->created_at->format('Y-m-d') : 'N/A')
        ];
    }

    /**
     * @param Worksheet $sheet
     * @return array
     */
    public function styles(Worksheet $sheet)
    {
        return [
            // Style the first row as bold text with AAMUSTED colors
            1 => [
                'font' => [
                    'bold' => true,
                    'size' => 12,
                    'color' => ['argb' => 'FFFFFFFF'], // White text
                ],
                'fill' => [
                    'fillType' => Fill::FILL_SOLID,
                    'startColor' => [
                        'argb' => 'FF9E1C60', // AAMUSTED Primary Color
                    ],
                ],
                'alignment' => [
                    'horizontal' => Alignment::HORIZONTAL_CENTER,
                ],
            ],
        ];
    }
}
