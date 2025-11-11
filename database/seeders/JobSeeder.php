<?php

namespace Database\Seeders;

use App\Models\Job;
use App\Models\Member;
use Illuminate\Database\Seeder;
use Faker\Factory as Faker;

class JobSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $faker = Faker::create();

        // Get some members to be job posters
        $members = Member::where('is_verified', true)->take(20)->get();

        $jobTitles = [
            'Senior Software Engineer',
            'Educational Technology Specialist',
            'Construction Project Manager',
            'Mechanical Engineer',
            'Fashion Designer',
            'Hotel Manager',
            'Mathematics Teacher',
            'IT Support Specialist',
            'Quality Assurance Engineer',
            'Business Analyst',
            'Marketing Manager',
            'Financial Analyst',
            'Human Resources Manager',
            'Operations Manager',
            'Research Assistant',
            'Database Administrator',
            'Web Developer',
            'Mobile App Developer',
            'Electrical Engineer',
            'Civil Engineer',
            'Automotive Technician',
            'Hospitality Coordinator',
            'Event Manager',
            'Training Coordinator',
            'Academic Coordinator',
            'Curriculum Developer',
            'Instructional Designer',
            'Technical Writer',
            'Project Coordinator',
            'Sales Manager'
        ];

        $companies = [
            'MTN Ghana',
            'Vodafone Ghana',
            'Ecobank Ghana',
            'GCB Bank Limited',
            'Standard Chartered Bank Ghana',
            'Fidelity Bank Ghana',
            'University of Ghana',
            'KNUST',
            'Ghana Education Service',
            'Ministry of Education',
            'Tullow Oil Ghana',
            'AngloGold Ashanti',
            'Newmont Ghana',
            'SSNIT',
            'Ghana Revenue Authority',
            'Accra Technical University',
            'Ho Technical University',
            'Tamale Technical University',
            'GIMPA',
            'University of Cape Coast',
            'Tema Oil Refinery',
            'Ghana Ports and Harbours Authority',
            'Electricity Company of Ghana',
            'Ghana Water Company Limited',
            'National Health Insurance Authority',
            'Social Security Bank',
            'CAL Bank',
            'UBA Ghana',
            'Zenith Bank Ghana',
            'Access Bank Ghana'
        ];

        $industries = [
            'Banking & Finance',
            'Telecommunications',
            'Education',
            'Oil & Gas',
            'Mining',
            'Government',
            'Healthcare',
            'Information Technology',
            'Construction',
            'Manufacturing',
            'Hospitality',
            'Agriculture',
            'Real Estate',
            'Consulting',
            'Non-Profit'
        ];

        $locations = [
            'Accra, Ghana',
            'Kumasi, Ghana',
            'Tamale, Ghana',
            'Cape Coast, Ghana',
            'Sekondi-Takoradi, Ghana',
            'Sunyani, Ghana',
            'Ho, Ghana',
            'Koforidua, Ghana',
            'Tema, Ghana',
            'Obuasi, Ghana'
        ];

        $skills = [
            ['JavaScript', 'React', 'Node.js', 'MongoDB', 'Git'],
            ['Python', 'Django', 'PostgreSQL', 'Docker', 'AWS'],
            ['Project Management', 'AutoCAD', 'MS Project', 'Leadership', 'Budgeting'],
            ['Mechanical Design', 'SolidWorks', 'MATLAB', 'Quality Control', 'Manufacturing'],
            ['Fashion Design', 'Pattern Making', 'Textile Knowledge', 'Adobe Creative Suite'],
            ['Hotel Management', 'Customer Service', 'Event Planning', 'Revenue Management'],
            ['Mathematics', 'Curriculum Development', 'Classroom Management', 'Assessment'],
            ['Network Administration', 'Windows Server', 'Active Directory', 'Troubleshooting'],
            ['Quality Assurance', 'Test Planning', 'Bug Tracking', 'Automation Testing'],
            ['Business Analysis', 'Requirements Gathering', 'Process Improvement', 'SQL'],
            ['Digital Marketing', 'Social Media', 'Content Creation', 'Analytics'],
            ['Financial Analysis', 'Excel', 'Financial Modeling', 'Budgeting', 'Reporting'],
            ['HR Management', 'Recruitment', 'Employee Relations', 'Performance Management'],
            ['Operations Management', 'Process Optimization', 'Supply Chain', 'Logistics'],
            ['Research Methods', 'Data Analysis', 'Academic Writing', 'Literature Review']
        ];

        $benefits = [
            ['Health Insurance', 'Dental Coverage', 'Retirement Plan', 'Paid Time Off'],
            ['Flexible Working Hours', 'Remote Work Options', 'Professional Development'],
            ['Performance Bonuses', 'Transportation Allowance', 'Meal Allowance'],
            ['Training Opportunities', 'Conference Attendance', 'Certification Support'],
            ['Life Insurance', 'Disability Coverage', 'Employee Assistance Program'],
            ['Gym Membership', 'Wellness Programs', 'Mental Health Support'],
            ['Stock Options', 'Profit Sharing', 'Annual Salary Review'],
            ['Maternity/Paternity Leave', 'Childcare Support', 'Family Benefits']
        ];

        // Create 50 job postings
        for ($i = 0; $i < 50; $i++) {
            $member = $faker->randomElement($members);
            $title = $faker->randomElement($jobTitles);
            $company = $faker->randomElement($companies);
            $industry = $faker->randomElement($industries);
            $location = $faker->randomElement($locations);
            $jobSkills = $faker->randomElement($skills);
            $jobBenefits = $faker->randomElement($benefits);

            $salaryMin = $faker->numberBetween(2000, 8000);
            $salaryMax = $salaryMin + $faker->numberBetween(1000, 5000);

            $jobDescription = $this->generateJobDescription($title, $company, $industry);
            $requirements = $this->generateRequirements($title, $industry);

            Job::create([
                'title' => $title,
                'company' => $company,
                'location' => $location,
                'job_type' => $faker->randomElement(['full-time', 'part-time', 'contract', 'freelance', 'internship']),
                'employment_type' => $faker->randomElement(['permanent', 'temporary', 'contract']),
                'salary_min' => $salaryMin,
                'salary_max' => $salaryMax,
                'currency' => $faker->randomElement(['GHS', 'USD']),
                'description' => $jobDescription,
                'requirements' => $requirements,
                'benefits' => $jobBenefits,
                'skills_required' => $jobSkills,
                'experience_level' => $faker->randomElement(['entry', 'mid', 'senior', 'executive']),
                'industry' => $industry,
                'application_deadline' => $faker->dateTimeBetween('now', '+3 months'),
                'contact_email' => $faker->companyEmail,
                'contact_phone' => '+233 ' . $faker->randomElement(['24', '54', '55', '26', '27']) . ' ' . $faker->numerify('### ####'),
                'is_remote' => $faker->boolean(30),
                'is_featured' => $faker->boolean(20),
                'is_active' => true,
                'posted_by' => $member->id,
                'views_count' => $faker->numberBetween(0, 500),
                'applications_count' => $faker->numberBetween(0, 50),
                'created_at' => $faker->dateTimeBetween('-2 months', 'now'),
                'updated_at' => now(),
            ]);
        }
    }

    private function generateJobDescription($title, $company, $industry): string
    {
        $descriptions = [
            'We are seeking a highly motivated and experienced professional to join our dynamic team. The successful candidate will be responsible for driving innovation and excellence in their field while contributing to our organization\'s continued growth and success.',
            
            'Join our team of dedicated professionals and make a meaningful impact in the ' . $industry . ' sector. We offer a collaborative work environment where your skills and expertise will be valued and developed.',
            
            'Are you passionate about making a difference? We are looking for a talented individual to fill the position of ' . $title . ' at ' . $company . '. This role offers excellent opportunities for professional growth and development.',
            
            'We are expanding our team and seeking a results-driven professional who thrives in a fast-paced environment. The ideal candidate will bring fresh perspectives and innovative solutions to our organization.',
            
            'This is an exciting opportunity to work with a leading organization in Ghana\'s ' . $industry . ' sector. We are committed to excellence and are looking for someone who shares our vision and values.'
        ];

        return $descriptions[array_rand($descriptions)] . "\n\nKey Responsibilities:\n• Lead and manage key projects and initiatives\n• Collaborate with cross-functional teams to achieve organizational goals\n• Develop and implement strategic plans and processes\n• Ensure compliance with industry standards and regulations\n• Mentor and guide junior team members\n• Contribute to continuous improvement initiatives";
    }

    private function generateRequirements($title, $industry): string
    {
        $baseRequirements = [
            "Bachelor's degree in relevant field (Master's preferred)",
            "Minimum 3-5 years of relevant work experience",
            "Strong analytical and problem-solving skills",
            "Excellent communication and interpersonal skills",
            "Proficiency in Microsoft Office Suite",
            "Ability to work independently and as part of a team",
            "Strong attention to detail and organizational skills"
        ];

        $specificRequirements = [
            'Software Engineer' => ["Programming experience in modern languages", "Knowledge of software development methodologies", "Experience with version control systems"],
            'Project Manager' => ["PMP certification preferred", "Experience with project management tools", "Strong leadership and team management skills"],
            'Financial Analyst' => ["CPA or ACCA qualification preferred", "Advanced Excel skills", "Knowledge of financial modeling"],
            'Teacher' => ["Teaching qualification required", "Classroom management experience", "Knowledge of curriculum development"],
            'Engineer' => ["Professional engineering license preferred", "Technical design experience", "Knowledge of industry standards"]
        ];

        $requirements = $baseRequirements;
        
        foreach ($specificRequirements as $role => $specs) {
            if (strpos($title, $role) !== false) {
                $requirements = array_merge($requirements, $specs);
                break;
            }
        }

        return "• " . implode("\n• ", $requirements);
    }
}
