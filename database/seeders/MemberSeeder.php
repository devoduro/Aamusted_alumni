<?php

namespace Database\Seeders;

use App\Models\Member;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Faker\Factory as Faker;

class MemberSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $faker = Faker::create();

        // Ghanaian first names
        $ghanaianFirstNames = [
            // Male names
            'Kwame', 'Kofi', 'Kwaku', 'Yaw', 'Kwadwo', 'Kwabena', 'Akwasi',
            'Emmanuel', 'Samuel', 'Daniel', 'Michael', 'Joseph', 'Francis',
            'Isaac', 'Benjamin', 'Abraham', 'David', 'Stephen', 'Paul',
            'John', 'Peter', 'Andrew', 'Matthew', 'Mark', 'Luke', 'James',
            'Nana', 'Opoku', 'Osei', 'Mensah', 'Adjei', 'Boateng', 'Asante',
            'Agyeman', 'Frimpong', 'Owusu', 'Appiah', 'Gyasi', 'Danso',
            
            // Female names
            'Akosua', 'Adwoa', 'Abenaa', 'Yaa', 'Ama', 'Efua', 'Esi',
            'Grace', 'Mary', 'Elizabeth', 'Sarah', 'Rebecca', 'Ruth',
            'Esther', 'Hannah', 'Deborah', 'Abigail', 'Lydia', 'Priscilla',
            'Joyce', 'Patricia', 'Linda', 'Sandra', 'Angela', 'Victoria',
            'Comfort', 'Patience', 'Mercy', 'Faith', 'Hope', 'Charity',
            'Akua', 'Adjoa', 'Araba', 'Ekua', 'Aba', 'Afua'
        ];

        // Ghanaian surnames
        $ghanaianSurnames = [
            'Asante', 'Boateng', 'Mensah', 'Owusu', 'Osei', 'Appiah',
            'Agyeman', 'Frimpong', 'Adjei', 'Opoku', 'Gyasi', 'Danso',
            'Amoah', 'Acheampong', 'Akoto', 'Antwi', 'Baffour', 'Darko',
            'Ofori', 'Sarfo', 'Wiredu', 'Yeboah', 'Addai', 'Adomako',
            'Afriyie', 'Amponsah', 'Asiedu', 'Bonsu', 'Dankwa', 'Duah',
            'Fosu', 'Gyan', 'Henaku', 'Kusi', 'Manu', 'Ntim', 'Obeng',
            'Poku', 'Quansah', 'Sarpong', 'Tawiah', 'Yirenkyi', 'Asamoah',
            'Boadu', 'Donkor', 'Essien', 'Fofie', 'Kwarteng', 'Larbi',
            'Nyarko', 'Okyere', 'Prempeh', 'Sekyere', 'Twum', 'Wiafe'
        ];

        // Academic programs from AAMUSTED
        $programs = [
            // Faculty of Education and Communication Sciences
            'PhD Educational Leadership',
            'M.Phil. English',
            'M.Phil. Educational Leadership (Curriculum Development)',
            'M.Phil. Educational Leadership (Instructional Design and Technology)',
            'M.Phil. Educational Leadership (Organisational Behaviour and Management)',
            'M.Phil. Teaching and Learning',
            'M.A. Educational Leadership',
            'Postgraduate Diploma in Teaching and Learning in Higher Education',
            'Postgraduate Diploma in Education (PGDE)',
            'Postgraduate Diploma in Professional Educational Leadership (PGDEL)',

            // Faculty of Applied Sciences and Mathematics Education
            'PhD Mathematics Education',
            'M.Phil. Mathematics Education',
            'M.Phil. Information Technology',
            'M.Sc. Information Technology Education',
            'M.Ed. Mathematics',

            // Faculty of Technical Education
            'PhD Wood Science and Technology',
            'PhD Construction Technology',
            'PhD Construction Management',
            'M.Phil. Wood Science and Technology',
            'M.Phil. Construction Technology',
            'M.Phil. Construction Management',
            'M.Phil. Electrical Power Systems Engineering',
            'M.Phil. Automotive Engineering Technology',
            'M.Phil. Mechanical Engineering Technology',
            'M.Tech. Wood Science and Technology',
            'M.Tech. Construction Technology',
            'M.Tech. Construction Management',
            'M.Tech. Electrical and Electronics Engineering',
            'M.Tech. Mechanical Engineering Technology',
            'M.Tech. Automotive Engineering',

            // Faculty of Vocational Education
            'M.Phil. Fashion Design and Textiles',
            'M.Phil. Catering and Hospitality',
            'M.Tech. Catering and Hospitality',
            'M.Tech. Fashion Design and Textiles',
        ];

        // Departments mapped to faculties
        $departmentsByFaculty = [
            'Faculty of Education and Communication Sciences' => [
                'Educational Leadership', 'English', 'Teaching and Learning', 'Education'
            ],
            'Faculty of Applied Sciences and Mathematics Education' => [
                'Mathematics Education', 'Information Technology'
            ],
            'Faculty of Technical Education' => [
                'Wood Science and Technology', 'Construction Technology', 'Construction Management',
                'Electrical Engineering', 'Automotive Engineering', 'Mechanical Engineering'
            ],
            'Faculty of Vocational Education' => [
                'Fashion Design and Textiles', 'Catering and Hospitality'
            ]
        ];

        // Professional positions and industries
        $positions = [
            'Senior Lecturer', 'Associate Professor', 'Professor', 'Research Fellow',
            'Principal', 'Vice Principal', 'Headmaster', 'Headmistress',
            'Educational Consultant', 'Curriculum Developer', 'Instructional Designer',
            'Software Engineer', 'IT Manager', 'Systems Analyst', 'Database Administrator',
            'Project Manager', 'Construction Manager', 'Site Engineer', 'Quantity Surveyor',
            'Mechanical Engineer', 'Electrical Engineer', 'Automotive Technician',
            'Fashion Designer', 'Hotel Manager', 'Chef', 'Restaurant Owner',
            'Entrepreneur', 'Business Analyst', 'Marketing Manager', 'HR Manager',
            'Financial Analyst', 'Accountant', 'Auditor', 'Banking Officer',
            'Government Official', 'Policy Analyst', 'NGO Director', 'Consultant'
        ];

        $industries = [
            'Education', 'Information Technology', 'Construction', 'Engineering',
            'Hospitality', 'Fashion & Textiles', 'Banking & Finance', 'Government',
            'Non-Profit', 'Consulting', 'Manufacturing', 'Telecommunications',
            'Healthcare', 'Agriculture', 'Mining', 'Oil & Gas', 'Real Estate'
        ];

        $employers = [
            'University of Ghana', 'KNUST', 'University of Cape Coast', 'GIMPA',
            'Ghana Education Service', 'Ministry of Education', 'WAEC', 'NABPTEX',
            'MTN Ghana', 'Vodafone Ghana', 'AirtelTigo', 'Scancom (MTN)',
            'Ecobank Ghana', 'GCB Bank', 'Standard Chartered Bank', 'Fidelity Bank',
            'Ghana Commercial Bank', 'Zenith Bank', 'CAL Bank', 'UBA Ghana',
            'Tullow Oil', 'AngloGold Ashanti', 'Newmont Ghana', 'Golden Star Resources',
            'SSNIT', 'Social Security Bank', 'Ghana Revenue Authority', 'Bank of Ghana',
            'Accra Technical University', 'Ho Technical University', 'Tamale Technical University',
            'Self-Employed', 'Freelancer', 'Own Business', 'Consultant'
        ];

        $skills = [
            'Leadership', 'Project Management', 'Research', 'Data Analysis', 'Programming',
            'Web Development', 'Database Management', 'Network Administration', 'Cybersecurity',
            'Construction Management', 'AutoCAD', 'Project Planning', 'Quality Control',
            'Mechanical Design', 'Electrical Systems', 'Automotive Repair', 'Welding',
            'Fashion Design', 'Pattern Making', 'Textile Design', 'Culinary Arts',
            'Hotel Management', 'Event Planning', 'Customer Service', 'Marketing',
            'Financial Analysis', 'Accounting', 'Auditing', 'Budget Management',
            'Public Speaking', 'Training & Development', 'Curriculum Development',
            'Educational Technology', 'E-Learning', 'Assessment & Evaluation'
        ];

        $halls = [
            'Unity Hall', 'Excellence Hall', 'Innovation Hall', 'Leadership Hall',
            'Pioneer Hall', 'Victory Hall', 'Success Hall', 'Achievement Hall',
            'Progress Hall', 'Development Hall', 'Knowledge Hall', 'Wisdom Hall'
        ];

        $ghanaianCities = [
            'Accra', 'Kumasi', 'Tamale', 'Cape Coast', 'Sekondi-Takoradi', 'Sunyani',
            'Ho', 'Koforidua', 'Wa', 'Bolgatanga', 'Techiman', 'Obuasi',
            'Tema', 'Tarkwa', 'Nkawkaw', 'Dunkwa', 'Winneba', 'Saltpond',
            'Elmina', 'Axim', 'Berekum', 'Dormaa Ahenkro', 'Goaso', 'Kintampo',
            'Ejura', 'Mampong', 'Konongo', 'Agogo', 'Wenchi', 'Nkoranza'
        ];

        // Create 100 sample alumni
        for ($i = 1; $i <= 100; $i++) {
            $firstName = $faker->randomElement($ghanaianFirstNames);
            $lastName = $faker->randomElement($ghanaianSurnames);
            $program = $faker->randomElement($programs);
            
            // Determine faculty and department based on program
            $faculty = '';
            $department = '';
            
            if (str_contains($program, 'Educational Leadership') || str_contains($program, 'English') || 
                str_contains($program, 'Teaching and Learning') || str_contains($program, 'Education')) {
                $faculty = 'Faculty of Education and Communication Sciences';
                if (str_contains($program, 'Educational Leadership')) {
                    $department = 'Educational Leadership';
                } elseif (str_contains($program, 'English')) {
                    $department = 'English';
                } elseif (str_contains($program, 'Teaching and Learning')) {
                    $department = 'Teaching and Learning';
                } else {
                    $department = 'Education';
                }
            } elseif (str_contains($program, 'Mathematics') || str_contains($program, 'Information Technology')) {
                $faculty = 'Faculty of Applied Sciences and Mathematics Education';
                $department = str_contains($program, 'Mathematics') ? 'Mathematics Education' : 'Information Technology';
            } elseif (str_contains($program, 'Wood Science') || str_contains($program, 'Construction') || 
                      str_contains($program, 'Electrical') || str_contains($program, 'Automotive') || 
                      str_contains($program, 'Mechanical')) {
                $faculty = 'Faculty of Technical Education';
                if (str_contains($program, 'Wood Science')) {
                    $department = 'Wood Science and Technology';
                } elseif (str_contains($program, 'Construction Technology')) {
                    $department = 'Construction Technology';
                } elseif (str_contains($program, 'Construction Management')) {
                    $department = 'Construction Management';
                } elseif (str_contains($program, 'Electrical')) {
                    $department = 'Electrical Engineering';
                } elseif (str_contains($program, 'Automotive')) {
                    $department = 'Automotive Engineering';
                } elseif (str_contains($program, 'Mechanical')) {
                    $department = 'Mechanical Engineering';
                }
            } elseif (str_contains($program, 'Fashion') || str_contains($program, 'Catering')) {
                $faculty = 'Faculty of Vocational Education';
                $department = str_contains($program, 'Fashion') ? 'Fashion Design and Textiles' : 'Catering and Hospitality';
            }

            $graduationYear = $faker->numberBetween(2010, 2024);
            $gender = $faker->randomElement(['Male', 'Female']);
            
            // Generate realistic email
            $emailPrefix = strtolower($firstName . '.' . $lastName);
            $emailDomains = ['gmail.com', 'yahoo.com', 'hotmail.com', 'outlook.com', 'aamusted.edu.gh'];
            $email = $emailPrefix . $faker->numberBetween(1, 99) . '@' . $faker->randomElement($emailDomains);

            // Generate student ID
            $studentId = 'AMMU' . $graduationYear . str_pad($i, 4, '0', STR_PAD_LEFT);

            // Generate phone numbers (Ghana format)
            $phonePrefix = $faker->randomElement(['024', '054', '055', '026', '027', '057', '056', '050']);
            $phone = '+233 ' . $phonePrefix . ' ' . $faker->numerify('### ####');
            
            $whatsappPhone = $faker->boolean(70) ? $phone : null;

            Member::create([
                'first_name' => $firstName,
                'last_name' => $lastName,
                'email' => $email,
                'email_verified_at' => now(),
                'password' => Hash::make('password123'),
                'phone' => $phone,
                'whatsapp_phone' => $whatsappPhone,
                'date_of_birth' => $faker->dateTimeBetween('-45 years', '-25 years'),
                'gender' => $gender,
                'marital_status' => $faker->randomElement(['Single', 'Married', 'Divorced', 'Widowed']),
                
                // Academic Information
                'student_id' => $studentId,
                'graduation_year' => $graduationYear,
                'faculty' => $faculty,
                'department' => $department,
                'program' => $program,
                'hall_residence' => $faker->randomElement($halls),
                'cgpa' => $faker->randomFloat(2, 2.5, 4.0),
                'class_of_degree' => $faker->randomElement(['First Class', 'Second Class Upper', 'Second Class Lower', 'Third Class', 'Pass']),
                
                // Professional Information
                'current_position' => $faker->randomElement($positions),
                'employer' => $faker->randomElement($employers),
                'industry' => $faker->randomElement($industries),
                'work_address' => $faker->address,
                'linkedin_profile' => $faker->boolean(60) ? 'https://linkedin.com/in/' . strtolower($firstName . '-' . $lastName) : null,
                
                // Location Information
                'address' => $faker->streetAddress,
                'city' => $faker->randomElement($ghanaianCities),
                'country' => 'Ghana',
                
                // Skills (as JSON array)
                'skills' => $faker->randomElements($skills, $faker->numberBetween(3, 8)),
                
                // Alumni Settings
                'profile_public' => $faker->boolean(80),
                'allow_networking' => $faker->boolean(85),
                'willing_to_mentor' => $faker->boolean(40),
                'seeking_mentorship' => $faker->boolean(30),
                
                // Communication Preferences
                'receive_newsletter' => $faker->boolean(70),
                'receive_job_alerts' => $faker->boolean(80),
                'receive_event_invites' => $faker->boolean(75),
                
                // Status
                'is_verified' => $faker->boolean(90),
                'is_active' => true,
                'created_at' => $faker->dateTimeBetween('-2 years', 'now'),
                'updated_at' => now(),
            ]);
        }

        // Create a few admin users with known credentials
        Member::create([
            'first_name' => 'Kwame',
            'last_name' => 'Asante',
            'email' => 'admin@aamusted.edu.gh',
            'email_verified_at' => now(),
            'password' => Hash::make('admin123'),
            'phone' => '+233 24 123 4567',
            'whatsapp_phone' => '+233 24 123 4567',
            'date_of_birth' => '1980-05-15',
            'gender' => 'Male',
            'marital_status' => 'Married',
            
            'student_id' => 'AMMU2005001',
            'graduation_year' => 2005,
            'faculty' => 'Faculty of Education and Communication Sciences',
            'department' => 'Educational Leadership',
            'program' => 'PhD Educational Leadership',
            'hall_residence' => 'Leadership Hall',
            'cgpa' => 3.85,
            'class_of_degree' => 'First Class',
            
            'current_position' => 'Vice Chancellor',
            'employer' => 'AAMUSTED',
            'industry' => 'Education',
            'work_address' => 'AAMUSTED Campus, Kumasi',
            'linkedin_profile' => 'https://linkedin.com/in/kwame-asante',
            
            'address' => 'University Campus',
            'city' => 'Kumasi',
            'country' => 'Ghana',
            
            'skills' => ['Leadership', 'Educational Administration', 'Strategic Planning', 'Research', 'Public Speaking'],
            
            'profile_public' => true,
            'allow_networking' => true,
            'willing_to_mentor' => true,
            'seeking_mentorship' => false,
            
            'receive_newsletter' => true,
            'receive_job_alerts' => true,
            'receive_event_invites' => true,
            
            'is_verified' => true,
            'is_active' => true,
            'is_admin' => true,
            'created_at' => now()->subYears(2),
            'updated_at' => now(),
        ]);

        Member::create([
            'first_name' => 'Akosua',
            'last_name' => 'Mensah',
            'email' => 'registrar@aamusted.edu.gh',
            'email_verified_at' => now(),
            'password' => Hash::make('registrar123'),
            'phone' => '+233 24 987 6543',
            'whatsapp_phone' => '+233 24 987 6543',
            'date_of_birth' => '1975-08-22',
            'gender' => 'Female',
            'marital_status' => 'Married',
            
            'student_id' => 'AMMU2000002',
            'graduation_year' => 2000,
            'faculty' => 'Faculty of Education and Communication Sciences',
            'department' => 'Educational Leadership',
            'program' => 'M.Phil. Educational Leadership (Organisational Behaviour and Management)',
            'hall_residence' => 'Excellence Hall',
            'cgpa' => 3.92,
            'class_of_degree' => 'First Class',
            
            'current_position' => 'Registrar',
            'employer' => 'AAMUSTED',
            'industry' => 'Education',
            'work_address' => 'AAMUSTED Registry, Kumasi',
            'linkedin_profile' => 'https://linkedin.com/in/akosua-mensah',
            
            'address' => 'East Legon, Accra',
            'city' => 'Accra',
            'country' => 'Ghana',
            
            'skills' => ['Administration', 'Records Management', 'Policy Development', 'Leadership', 'Communication'],
            
            'profile_public' => true,
            'allow_networking' => true,
            'willing_to_mentor' => true,
            'seeking_mentorship' => false,
            
            'receive_newsletter' => true,
            'receive_job_alerts' => false,
            'receive_event_invites' => true,
            
            'is_verified' => true,
            'is_active' => true,
            'is_admin' => true,
            'created_at' => now()->subYears(3),
            'updated_at' => now(),
        ]);
    }
}
