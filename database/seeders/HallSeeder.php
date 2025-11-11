<?php

namespace Database\Seeders;

use App\Models\Hall;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class HallSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $halls = [
            // Male Halls
            [
                'name' => 'Unity Hall',
                'type' => 'hall',
                'gender' => 'male',
                'capacity' => 500,
                'current_occupancy' => 0,
                'location' => 'North Campus',
                'description' => 'One of the premier male halls at AAMUSTED, known for academic excellence and leadership development.',
                'facilities' => ['Library', 'Computer Lab', 'Recreation Room', 'Dining Hall', 'Laundry'],
                'year_established' => 1995,
                'hall_master_name' => 'Dr. Kwame Asante',
                'hall_master_contact' => '+233 24 123 4567',
                'is_active' => true,
            ],
            [
                'name' => 'Excellence Hall',
                'type' => 'hall',
                'gender' => 'male',
                'capacity' => 400,
                'current_occupancy' => 0,
                'location' => 'South Campus',
                'description' => 'A hall dedicated to fostering excellence in academics and character development.',
                'facilities' => ['Study Rooms', 'Sports Facility', 'Common Room', 'Kitchen'],
                'year_established' => 2000,
                'hall_master_name' => 'Prof. Samuel Osei',
                'hall_master_contact' => '+233 24 234 5678',
                'is_active' => true,
            ],
            
            // Female Halls
            [
                'name' => 'Grace Hall',
                'type' => 'hall',
                'gender' => 'female',
                'capacity' => 450,
                'current_occupancy' => 0,
                'location' => 'East Campus',
                'description' => 'A prestigious female hall known for nurturing future female leaders and entrepreneurs.',
                'facilities' => ['Beauty Salon', 'Library', 'Computer Lab', 'Dining Hall', 'Garden'],
                'year_established' => 1998,
                'hall_master_name' => 'Dr. Akosua Mensah',
                'hall_master_contact' => '+233 24 345 6789',
                'is_active' => true,
            ],
            [
                'name' => 'Wisdom Hall',
                'type' => 'hall',
                'gender' => 'female',
                'capacity' => 380,
                'current_occupancy' => 0,
                'location' => 'West Campus',
                'description' => 'A hall that emphasizes wisdom, knowledge, and personal development for young women.',
                'facilities' => ['Study Center', 'Fitness Room', 'Common Area', 'Kitchenette'],
                'year_established' => 2002,
                'hall_master_name' => 'Mrs. Abena Adjei',
                'hall_master_contact' => '+233 24 456 7890',
                'is_active' => true,
            ],
            
            // Mixed/Graduate Halls
            [
                'name' => 'Innovation Hall',
                'type' => 'hall',
                'gender' => 'mixed',
                'capacity' => 300,
                'current_occupancy' => 0,
                'location' => 'Central Campus',
                'description' => 'A modern mixed hall for graduate students and final year undergraduates.',
                'facilities' => ['Research Center', 'Conference Room', 'Café', 'Parking'],
                'year_established' => 2010,
                'hall_master_name' => 'Dr. Kofi Amponsah',
                'hall_master_contact' => '+233 24 567 8901',
                'is_active' => true,
            ],
            
            // Hostels
            [
                'name' => 'Sunrise Hostel',
                'type' => 'hostel',
                'gender' => 'mixed',
                'capacity' => 200,
                'current_occupancy' => 0,
                'location' => 'Off-Campus East',
                'description' => 'A private hostel facility providing comfortable accommodation for students.',
                'facilities' => ['Wi-Fi', 'Security', 'Parking', 'Laundry Service'],
                'year_established' => 2015,
                'hall_master_name' => 'Mr. Joseph Boateng',
                'hall_master_contact' => '+233 24 678 9012',
                'is_active' => true,
            ],
            [
                'name' => 'Moonlight Hostel',
                'type' => 'hostel',
                'gender' => 'female',
                'capacity' => 150,
                'current_occupancy' => 0,
                'location' => 'Off-Campus West',
                'description' => 'An exclusive female hostel with modern amenities and 24/7 security.',
                'facilities' => ['24/7 Security', 'Gym', 'Study Lounge', 'Cafeteria'],
                'year_established' => 2018,
                'hall_master_name' => 'Ms. Gifty Asare',
                'hall_master_contact' => '+233 24 789 0123',
                'is_active' => true,
            ],
            [
                'name' => 'Victory Hostel',
                'type' => 'hostel',
                'gender' => 'male',
                'capacity' => 180,
                'current_occupancy' => 0,
                'location' => 'Off-Campus North',
                'description' => 'A male hostel focused on creating a conducive environment for academic success.',
                'facilities' => ['Game Room', 'Study Hall', 'Barbershop', 'Mini Market'],
                'year_established' => 2017,
                'hall_master_name' => 'Mr. Kwaku Darko',
                'hall_master_contact' => '+233 24 890 1234',
                'is_active' => true,
            ],
        ];

        foreach ($halls as $hallData) {
            Hall::create($hallData);
        }

        $this->command->info('Hall data seeded successfully!');
    }
}
