<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class FacultySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $faculties = [
            [
                'name' => 'Faculty of Education and Communication Sciences',
                'code' => 'FECS',
                'description' => 'Specializes in educational leadership, curriculum development, and communication sciences',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Faculty of Applied Sciences and Mathematics Education',
                'code' => 'FASME',
                'description' => 'Focuses on mathematics education, information technology, and applied sciences',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Faculty of Technical Education',
                'code' => 'FTE',
                'description' => 'Covers technical education in engineering, construction, and automotive technology',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Faculty of Vocational Education',
                'code' => 'FVE',
                'description' => 'Specializes in vocational training including fashion design, textiles, and hospitality',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ];

        foreach ($faculties as $faculty) {
            DB::table('faculties')->insertOrIgnore($faculty);
        }
    }
}
