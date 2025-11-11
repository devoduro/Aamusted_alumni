<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create admin user for AAMUSTED Alumni System
        if (!User::where('email', 'admin@aamusted-alumni.org')->exists()) {
            User::create([
                'name' => 'AAMUSTED Alumni Administrator',
                'email' => 'admin@aamusted-alumni.org',
                'password' => Hash::make('admin123'),
                'role' => User::ROLE_ADMIN,
                'email_verified_at' => now(),
            ]);
            $this->command->info('Alumni admin user created successfully!');
        } else {
            $this->command->info('Alumni admin user already exists.');
        }

        // Create staff user for alumni management
        if (!User::where('email', 'staff@aamusted-alumni.org')->exists()) {
            User::create([
                'name' => 'Alumni Management Staff',
                'email' => 'staff@aamusted-alumni.org',
                'password' => Hash::make('staff123'),
                'role' => User::ROLE_STAFF,
                'email_verified_at' => now(),
            ]);
            $this->command->info('Alumni staff user created successfully!');
        } else {
            $this->command->info('Alumni staff user already exists.');
        }

        // Update existing admin user if it exists and we haven't created the new one
        $existingAdmin = User::where('email', 'admin@church.com')->first();
        if ($existingAdmin && !User::where('email', 'admin@aamusted-alumni.org')->exists()) {
            $existingAdmin->update([
                'name' => 'AAMUSTED Alumni Administrator',
                'email' => 'admin@aamusted-alumni.org',
            ]);
            $this->command->info('Updated existing admin user for alumni system.');
        } elseif ($existingAdmin) {
            // If both exist, just update the name of the old one
            $existingAdmin->update([
                'name' => 'Legacy Church Administrator (Inactive)',
            ]);
            $this->command->info('Updated legacy admin user name.');
        }
    }
}
