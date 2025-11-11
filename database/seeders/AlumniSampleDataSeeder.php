<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Member;
use App\Models\Faculty;
use App\Models\Department;
use App\Models\AcademicProgram;
use App\Models\JobPosting;
use App\Models\Mentorship;
use Illuminate\Support\Facades\Hash;
use Faker\Factory as Faker;

class AlumniSampleDataSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $faker = Faker::create();
        
        // Get existing faculties and departments
        $faculties = Faculty::all();
        $departments = Department::all();
        $programs = AcademicProgram::all();
        
        if ($faculties->isEmpty() || $departments->isEmpty()) {
            $this->command->info('Please run AmmusteedAcademicStructureSeeder first!');
            return;
        }

        // Create sample alumni
        $this->createSampleAlumni($faker, $departments, $programs);
        
        // Create sample job postings
        $this->createSampleJobPostings($faker);
        
        // Create sample mentorships
        $this->createSampleMentorships($faker);
        
        $this->command->info('Sample alumni data created successfully!');
    }

    private function createSampleAlumni($faker, $departments, $programs)
    {
        $industries = [
            'Information Technology', 'Banking & Finance', 'Healthcare', 'Education',
            'Manufacturing', 'Construction', 'Telecommunications', 'Government',
            'Non-Profit', 'Consulting', 'Real Estate', 'Agriculture', 'Mining',
            'Transportation', 'Media & Entertainment', 'Retail', 'Energy'
        ];

        $positions = [
            'Software Engineer', 'Project Manager', 'Business Analyst', 'Data Scientist',
            'Marketing Manager', 'Financial Analyst', 'Operations Manager', 'HR Manager',
            'Sales Executive', 'Product Manager', 'Quality Assurance Engineer',
            'Network Administrator', 'Database Administrator', 'System Analyst',
            'Research Scientist', 'Consultant', 'Team Lead', 'Senior Developer'
        ];

        $companies = [
            'MTN Ghana', 'Vodafone Ghana', 'AirtelTigo', 'Ecobank Ghana', 'GCB Bank',
            'Standard Chartered Bank', 'Stanbic Bank', 'Fidelity Bank', 'CAL Bank',
            'Ghana Commercial Bank', 'Tullow Oil', 'AngloGold Ashanti', 'Newmont Ghana',
            'KPMG Ghana', 'PwC Ghana', 'Deloitte Ghana', 'EY Ghana', 'IBM Ghana',
            'Microsoft Ghana', 'Google Ghana', 'Unilever Ghana', 'Nestle Ghana',
            'Coca-Cola Ghana', 'Guinness Ghana', 'Fan Milk Ghana', 'Kasapreko',
            'Ghana National Petroleum Corporation', 'Electricity Company of Ghana',
            'Ghana Water Company', 'Ministry of Education', 'Ministry of Health',
            'Ghana Revenue Authority', 'Social Security & National Insurance Trust'
        ];

        $cities = [
            'Accra', 'Kumasi', 'Tamale', 'Cape Coast', 'Sekondi-Takoradi', 'Sunyani',
            'Ho', 'Koforidua', 'Wa', 'Bolgatanga', 'Techiman', 'Obuasi', 'Tema',
            'Tarkwa', 'Dunkwa-on-Offin', 'Nkawkaw', 'Winneba', 'Saltpond'
        ];

        // Create 200 sample alumni
        for ($i = 0; $i < 200; $i++) {
            $department = $departments->random();
            $program = $programs->where('department_id', $department->id)->first() ?? $programs->random();
            $graduationYear = $faker->numberBetween(2000, 2024);
            
            $alumni = Member::create([
                'member_id' => 'MEM' . str_pad($i + 1, 6, '0', STR_PAD_LEFT),
                'student_id' => $this->generateStudentId($graduationYear),
                'first_name' => $faker->firstName,
                'last_name' => $faker->lastName,
                'middle_name' => $faker->optional(0.3)->firstName,
                'title' => $faker->optional(0.4)->randomElement(['Mr.', 'Mrs.', 'Ms.', 'Dr.', 'Prof.', 'Eng.']),
                'email' => $faker->unique()->safeEmail,
                'phone' => '+233' . $faker->numerify('#########'),
                'whatsapp_phone' => $faker->optional(0.7)->numerify('+233#########'),
                'date_of_birth' => $faker->dateTimeBetween('-45 years', '-22 years'),
                'gender' => $faker->randomElement(['male', 'female']),
                'marital_status' => $faker->randomElement(['single', 'married', 'divorced', 'widowed']),
                'address' => $faker->address,
                'city' => $faker->randomElement($cities),
                'state' => $faker->randomElement(['Greater Accra', 'Ashanti', 'Northern', 'Western', 'Central', 'Eastern', 'Volta', 'Upper East', 'Upper West', 'Brong Ahafo']),
                'country' => 'Ghana',
                'graduation_year' => $graduationYear,
                'program' => $program->name,
                'department' => $department->name,
                'faculty' => $department->faculty->name,
                'hall_residence' => $faker->optional(0.8)->randomElement(['Unity Hall', 'Independence Hall', 'Republic Hall', 'Freedom Hall', 'Victory Hall', 'Excellence Hall']),
                'degree_type' => $program->degree_type,
                'cgpa' => $faker->optional(0.9)->randomFloat(2, 2.0, 4.0),
                'occupation' => $faker->randomElement($positions),
                'employer' => $faker->optional(0.85)->randomElement($companies),
                'current_position' => $faker->randomElement($positions),
                'industry' => $faker->randomElement($industries),
                'work_address' => $faker->optional(0.7)->address,
                'linkedin_profile' => $faker->optional(0.6)->url,
                'facebook_profile' => $faker->optional(0.4)->url,
                'twitter_handle' => $faker->optional(0.3)->userName,
                'instagram_handle' => $faker->optional(0.5)->userName,
                'membership_date' => $faker->dateTimeBetween($graduationYear . '-01-01', 'now'),
                'alumni_registration_date' => $faker->dateTimeBetween($graduationYear . '-06-01', 'now'),
                'membership_status' => $faker->randomElement(['active', 'inactive']),
                'alumni_status' => $faker->randomElement(['active', 'inactive', 'life_member']),
                'membership_type' => $faker->randomElement(['regular', 'life_member', 'honorary']),
                'total_dues_paid' => $faker->randomFloat(2, 0, 5000),
                'last_dues_payment' => $faker->optional(0.7)->dateTimeBetween('-2 years', 'now'),
                'skills_talents' => $faker->optional(0.8)->randomElements([
                    'Leadership', 'Project Management', 'Public Speaking', 'Programming',
                    'Data Analysis', 'Marketing', 'Sales', 'Teaching', 'Research',
                    'Writing', 'Design', 'Photography', 'Music', 'Sports'
                ], $faker->numberBetween(1, 4)),
                'interests' => $faker->optional(0.9)->randomElements([
                    'Technology', 'Business', 'Education', 'Healthcare', 'Environment',
                    'Sports', 'Music', 'Travel', 'Reading', 'Volunteering',
                    'Entrepreneurship', 'Innovation', 'Community Service'
                ], $faker->numberBetween(1, 5)),
                'mentorship_areas' => $faker->optional(0.6)->randomElements([
                    'Career Development', 'Entrepreneurship', 'Leadership', 'Technical Skills',
                    'Business Strategy', 'Personal Development', 'Industry Knowledge'
                ], $faker->numberBetween(1, 3)),
                'career_interests' => $faker->optional(0.7)->randomElements([
                    'Management', 'Technical Leadership', 'Consulting', 'Entrepreneurship',
                    'Research & Development', 'Sales & Marketing', 'Operations'
                ], $faker->numberBetween(1, 3)),
                'is_verified' => $faker->boolean(85), // 85% verified
                'verification_date' => $faker->optional(0.85)->dateTimeBetween('-1 year', 'now'),
                'verified_by' => $faker->optional(0.85)->name,
                'willing_to_mentor' => $faker->boolean(40), // 40% willing to mentor
                'seeking_mentorship' => $faker->boolean(25), // 25% seeking mentorship
                'receive_newsletter' => $faker->boolean(90),
                'receive_sms' => $faker->boolean(80),
                'receive_job_alerts' => $faker->boolean(85),
                'receive_event_invites' => $faker->boolean(95),
                'profile_public' => $faker->boolean(80),
                'allow_networking' => $faker->boolean(85),
                'is_active' => $faker->boolean(90),
                'password' => Hash::make('password123'),
                'created_at' => $faker->dateTimeBetween('-2 years', 'now'),
                'updated_at' => $faker->dateTimeBetween('-6 months', 'now')
            ]);

            // Generate digital ID for verified alumni
            if ($alumni->is_verified && $alumni->student_id && $alumni->graduation_year) {
                $alumni->digital_id_number = $alumni->generateDigitalId();
                $alumni->save();
            }
        }
    }

    private function createSampleJobPostings($faker)
    {
        $jobTitles = [
            'Software Developer', 'Project Manager', 'Business Analyst', 'Data Scientist',
            'Marketing Manager', 'Financial Analyst', 'Operations Manager', 'HR Manager',
            'Sales Executive', 'Product Manager', 'Quality Assurance Engineer',
            'Network Administrator', 'Database Administrator', 'System Analyst',
            'Research Scientist', 'Consultant', 'Team Lead', 'Senior Developer',
            'Mobile App Developer', 'Web Developer', 'DevOps Engineer', 'UI/UX Designer'
        ];

        $companies = [
            'MTN Ghana', 'Vodafone Ghana', 'Ecobank Ghana', 'GCB Bank', 'KPMG Ghana',
            'PwC Ghana', 'Deloitte Ghana', 'IBM Ghana', 'Microsoft Ghana', 'Unilever Ghana'
        ];

        $locations = ['Accra', 'Kumasi', 'Tamale', 'Cape Coast', 'Tema'];

        $verifiedAlumni = Member::verified()->active()->get();

        // Create 50 job postings
        for ($i = 0; $i < 50; $i++) {
            JobPosting::create([
                'title' => $faker->randomElement($jobTitles),
                'company' => $faker->randomElement($companies),
                'location' => $faker->randomElement($locations),
                'job_type' => $faker->randomElement(['full_time', 'part_time', 'contract', 'internship', 'remote']),
                'experience_level' => $faker->randomElement(['entry', 'mid', 'senior', 'executive']),
                'salary_range' => $faker->optional(0.7)->randomElement([
                    'GHS 2,000 - 4,000', 'GHS 4,000 - 8,000', 'GHS 8,000 - 15,000',
                    'GHS 15,000 - 25,000', 'GHS 25,000+', 'Negotiable'
                ]),
                'description' => $faker->paragraphs(3, true),
                'requirements' => $faker->randomElements([
                    'Bachelor\'s degree in relevant field',
                    'Minimum 2 years experience',
                    'Strong communication skills',
                    'Proficiency in Microsoft Office',
                    'Team player with leadership skills',
                    'Problem-solving abilities',
                    'Attention to detail'
                ], $faker->numberBetween(3, 6)),
                'application_deadline' => $faker->dateTimeBetween('now', '+3 months'),
                'application_url' => $faker->optional(0.5)->url,
                'contact_email' => $faker->optional(0.8)->companyEmail,
                'posted_by' => $verifiedAlumni->random()->id,
                'is_active' => $faker->boolean(85),
                'is_featured' => $faker->boolean(20),
                'created_at' => $faker->dateTimeBetween('-3 months', 'now')
            ]);
        }
    }

    private function createSampleMentorships($faker)
    {
        $mentors = Member::willingToMentor()->verified()->active()->get();
        $mentees = Member::seekingMentorship()->verified()->active()->get();

        if ($mentors->isEmpty() || $mentees->isEmpty()) {
            return;
        }

        // Create 30 mentorships
        for ($i = 0; $i < 30; $i++) {
            $mentor = $mentors->random();
            $mentee = $mentees->random();

            // Avoid duplicate mentorships
            if (Mentorship::where('mentor_id', $mentor->id)
                          ->where('mentee_id', $mentee->id)
                          ->exists()) {
                continue;
            }

            $status = $faker->randomElement(['pending', 'active', 'completed', 'cancelled']);
            $startDate = $status !== 'pending' ? $faker->dateTimeBetween('-1 year', 'now') : null;
            $endDate = $status === 'completed' ? $faker->dateTimeBetween($startDate, 'now') : null;

            Mentorship::create([
                'mentor_id' => $mentor->id,
                'mentee_id' => $mentee->id,
                'status' => $status,
                'start_date' => $startDate,
                'end_date' => $endDate,
                'goals' => $faker->randomElements([
                    'Career advancement',
                    'Skill development',
                    'Leadership training',
                    'Industry knowledge',
                    'Networking',
                    'Personal growth'
                ], $faker->numberBetween(1, 3)),
                'notes' => $faker->optional(0.7)->paragraph,
                'rating_mentor' => $status === 'completed' ? $faker->numberBetween(3, 5) : null,
                'rating_mentee' => $status === 'completed' ? $faker->numberBetween(3, 5) : null,
                'feedback_mentor' => $status === 'completed' ? $faker->optional(0.8)->paragraph : null,
                'feedback_mentee' => $status === 'completed' ? $faker->optional(0.8)->paragraph : null,
                'created_at' => $faker->dateTimeBetween('-1 year', 'now')
            ]);
        }
    }

    private function generateStudentId($graduationYear)
    {
        $yearSuffix = substr($graduationYear, -2);
        $randomNumber = str_pad(rand(1000, 9999), 4, '0', STR_PAD_LEFT);
        return $yearSuffix . $randomNumber;
    }
}
