<?php

namespace Database\Seeders;

use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call([
            // Core system seeders
            AdminUserSeeder::class,
            
            // Academic structure seeders
            FacultySeeder::class,
            AcademicProgramSeeder::class,
            
            // Member and alumni data
            MemberSeeder::class,
            
            // Career and networking features
            JobSeeder::class,
            JobApplicationSeeder::class,
            MentorshipSeeder::class,
        ]);

        $this->command->info('🎓 AAMUSTED Alumni Database Seeded Successfully!');
        $this->command->info('📊 Database contains:');
        $this->command->info('   • 100+ Alumni profiles with Ghanaian names');
        $this->command->info('   • 4 Faculties with academic programs');
        $this->command->info('   • 30+ Academic programs across all faculties');
        $this->command->info('   • 50 Job opportunities from various companies');
        $this->command->info('   • 200+ Job applications with cover letters');
        $this->command->info('   • 40 Mentorship relationships and requests');
        $this->command->info('   • Admin users for system management');
        $this->command->info('');
        $this->command->info('🔑 Default Admin Credentials:');
        $this->command->info('   Email: admin@aamusted.edu.gh');
        $this->command->info('   Password: admin123');
        $this->command->info('');
        $this->command->info('   Email: registrar@aamusted.edu.gh');
        $this->command->info('   Password: registrar123');
        $this->command->info('');
        $this->command->info('🌐 Access the system at: http://127.0.0.1:8000');
    }
}
