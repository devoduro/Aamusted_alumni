<?php

namespace Database\Seeders;

use App\Models\JobApplication;
use App\Models\Job;
use App\Models\Member;
use Illuminate\Database\Seeder;
use Faker\Factory as Faker;

class JobApplicationSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $faker = Faker::create();

        // Get all jobs and members
        $jobs = Job::where('is_active', true)->get();
        $members = Member::where('is_verified', true)->take(50)->get();

        if ($jobs->isEmpty() || $members->isEmpty()) {
            return;
        }

        $coverLetterTemplates = [
            "Dear Hiring Manager,\n\nI am writing to express my strong interest in the {position} position at {company}. As a graduate of AAMUSTED with a background in {field}, I am excited about the opportunity to contribute to your team.\n\nMy experience in {experience} has equipped me with the skills necessary to excel in this role. I am particularly drawn to {company} because of its reputation for excellence and innovation in the industry.\n\nI would welcome the opportunity to discuss how my skills and enthusiasm can contribute to your team's success. Thank you for considering my application.\n\nSincerely,\n{name}",
            
            "Dear Recruitment Team,\n\nI am pleased to submit my application for the {position} role at {company}. With my educational background from AAMUSTED and professional experience in {field}, I am confident I can make a valuable contribution to your organization.\n\nThroughout my career, I have developed strong skills in {skills} and have consistently demonstrated my ability to {achievement}. I am particularly excited about this opportunity because it aligns perfectly with my career goals and passion for {industry}.\n\nI look forward to the possibility of discussing my qualifications further. Thank you for your time and consideration.\n\nBest regards,\n{name}",
            
            "Dear Sir/Madam,\n\nI am writing to apply for the {position} position advertised by {company}. As an AAMUSTED alumnus with expertise in {field}, I believe I possess the qualifications and enthusiasm necessary to excel in this role.\n\nMy professional journey has been focused on {focus_area}, and I have gained valuable experience in {experience}. I am impressed by {company}'s commitment to {value} and would be honored to contribute to your continued success.\n\nI have attached my resume for your review and would appreciate the opportunity to discuss my candidacy in person. Thank you for considering my application.\n\nYours faithfully,\n{name}"
        ];

        // Create job applications
        foreach ($jobs as $job) {
            // Each job gets 0-8 applications
            $applicationCount = $faker->numberBetween(0, 8);
            
            for ($i = 0; $i < $applicationCount; $i++) {
                $applicant = $faker->randomElement($members);
                
                // Avoid duplicate applications
                $existingApplication = JobApplication::where('job_id', $job->id)
                    ->where('applicant_id', $applicant->id)
                    ->first();
                
                if ($existingApplication) {
                    continue;
                }
                
                // Generate personalized cover letter
                $coverLetterTemplate = $faker->randomElement($coverLetterTemplates);
                $coverLetter = str_replace([
                    '{position}', '{company}', '{field}', '{name}', '{experience}', 
                    '{skills}', '{achievement}', '{industry}', '{focus_area}', '{value}'
                ], [
                    $job->title,
                    $job->company,
                    $applicant->department ?? 'my field',
                    $applicant->first_name . ' ' . $applicant->last_name,
                    $applicant->current_position ?? 'various roles',
                    is_array($applicant->skills) ? implode(', ', array_slice($applicant->skills, 0, 3)) : 'relevant skills',
                    'deliver results and exceed expectations',
                    $job->industry,
                    $applicant->industry ?? $job->industry,
                    'innovation and excellence'
                ], $coverLetterTemplate);
                
                // Generate fake resume path (in real system, these would be actual uploaded files)
                $resumePath = 'resumes/' . strtolower($applicant->first_name . '_' . $applicant->last_name . '_resume.pdf');
                
                $status = $faker->randomElement(['pending', 'reviewed', 'shortlisted', 'rejected']);
                $appliedAt = $faker->dateTimeBetween($job->created_at, 'now');
                $reviewedAt = null;
                
                if (in_array($status, ['reviewed', 'shortlisted', 'rejected'])) {
                    $reviewedAt = $faker->dateTimeBetween($appliedAt, 'now');
                }
                
                $notes = null;
                if ($status === 'shortlisted') {
                    $notes = 'Strong candidate with relevant experience and qualifications. Recommended for interview.';
                } elseif ($status === 'rejected') {
                    $rejectionReasons = [
                        'Does not meet minimum experience requirements.',
                        'Qualifications do not align with job requirements.',
                        'Position filled by another candidate.',
                        'Application submitted after deadline.',
                        'Incomplete application materials.'
                    ];
                    $notes = $faker->randomElement($rejectionReasons);
                }
                
                JobApplication::create([
                    'job_id' => $job->id,
                    'applicant_id' => $applicant->id,
                    'cover_letter' => $coverLetter,
                    'resume_path' => $resumePath,
                    'status' => $status,
                    'applied_at' => $appliedAt,
                    'reviewed_at' => $reviewedAt,
                    'notes' => $notes,
                    'created_at' => $appliedAt,
                    'updated_at' => $reviewedAt ?? $appliedAt,
                ]);
            }
        }
    }
}
