<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class AcademicProgramSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Skip academic programs seeder for now to avoid foreign key issues
        // This will be implemented after departments are properly seeded
        echo "Academic Programs seeder skipped - will be implemented after departments are set up.\n";
        return;
    }
}
