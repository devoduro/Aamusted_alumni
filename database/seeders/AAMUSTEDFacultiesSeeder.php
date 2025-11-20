<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Faculty;
use Illuminate\Support\Str;

class AAMUSTEDFacultiesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Kumasi Campus Faculties
        $kumasiFaculties = [
            [
                'name' => 'Faculty of Applied Sciences and Mathematics Education',
                'code' => 'FASME',
                'description' => 'The Faculty of Applied Sciences and Mathematics Education offers programs in applied sciences and mathematics education.',
                'campus' => 'Kumasi',
                'is_active' => true,
            ],
            [
                'name' => 'Faculty of Business Education',
                'code' => 'FBE',
                'description' => 'The Faculty of Business Education provides quality education in business and entrepreneurship.',
                'campus' => 'Kumasi',
                'is_active' => true,
            ],
            [
                'name' => 'Faculty of Technical Education',
                'code' => 'FTE',
                'description' => 'The Faculty of Technical Education trains students in various technical and vocational fields.',
                'campus' => 'Kumasi',
                'is_active' => true,
            ],
            [
                'name' => 'Faculty of Engineering and Technology',
                'code' => 'FET',
                'description' => 'The Faculty of Engineering and Technology offers programs in engineering and technology education.',
                'campus' => 'Kumasi',
                'is_active' => true,
            ],
            [
                'name' => 'Faculty of Education and Communication Sciences',
                'code' => 'FECS',
                'description' => 'The Faculty of Education and Communication Sciences focuses on education and communication studies.',
                'campus' => 'Kumasi',
                'is_active' => true,
            ],
            [
                'name' => 'Faculty of Vocational Education',
                'code' => 'FVE',
                'description' => 'The Faculty of Vocational Education provides training in vocational and technical skills.',
                'campus' => 'Kumasi',
                'is_active' => true,
            ],
            [
                'name' => 'School of Graduate Studies',
                'code' => 'SGS',
                'description' => 'The School of Graduate Studies offers postgraduate programs across various disciplines.',
                'campus' => 'Kumasi',
                'is_active' => true,
            ],
        ];

        // Mampong Campus Faculties
        $mampongFaculties = [
            [
                'name' => 'Faculty of Agriculture Education',
                'code' => 'FAE',
                'description' => 'The Faculty of Agriculture Education trains students in agricultural sciences and education.',
                'campus' => 'Mampong',
                'is_active' => true,
            ],
            [
                'name' => 'Faculty of Science Education',
                'code' => 'FSE',
                'description' => 'The Faculty of Science Education offers programs in science education and research.',
                'campus' => 'Mampong',
                'is_active' => true,
            ],
            [
                'name' => 'Faculty of Environment And Health Education',
                'code' => 'FEHE',
                'description' => 'The Faculty of Environment And Health Education focuses on environmental and health sciences.',
                'campus' => 'Mampong',
                'is_active' => true,
            ],
            [
                'name' => 'Faculty of Education and General Studies',
                'code' => 'FEGS',
                'description' => 'The Faculty of Education and General Studies provides comprehensive education programs.',
                'campus' => 'Mampong',
                'is_active' => true,
            ],
        ];

        // Combine all faculties
        $allFaculties = array_merge($kumasiFaculties, $mampongFaculties);

        // Insert or update faculties
        foreach ($allFaculties as $faculty) {
            // Check if faculty exists (including soft deleted)
            $existing = Faculty::withTrashed()->where('code', $faculty['code'])->first();
            
            if ($existing) {
                // Restore if soft deleted and update
                if ($existing->trashed()) {
                    $existing->restore();
                }
                $existing->update($faculty);
            } else {
                // Create new faculty
                Faculty::create($faculty);
            }
        }

        $this->command->info('AAMUSTED Faculties seeded successfully!');
        $this->command->info('Kumasi Campus: ' . count($kumasiFaculties) . ' faculties');
        $this->command->info('Mampong Campus: ' . count($mampongFaculties) . ' faculties');
        $this->command->info('Total: ' . count($allFaculties) . ' faculties');
    }
}
