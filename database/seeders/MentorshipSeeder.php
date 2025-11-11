<?php

namespace Database\Seeders;

use App\Models\Mentorship;
use App\Models\Member;
use Illuminate\Database\Seeder;
use Faker\Factory as Faker;

class MentorshipSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $faker = Faker::create();

        // Get mentors (willing to mentor) and mentees (seeking mentorship)
        $mentors = Member::where('willing_to_mentor', true)
            ->where('is_verified', true)
            ->get();

        $mentees = Member::where('seeking_mentorship', true)
            ->where('is_verified', true)
            ->get();

        if ($mentors->isEmpty() || $mentees->isEmpty()) {
            // If no specific mentors/mentees, use random verified members
            $allMembers = Member::where('is_verified', true)->get();
            $mentors = $allMembers->random(min(20, $allMembers->count()));
            $mentees = $allMembers->random(min(15, $allMembers->count()));
        }

        $mentorshipGoals = [
            ['Career Guidance', 'Professional Development'],
            ['Skill Development', 'Technical Skills'],
            ['Industry Insights', 'Market Knowledge'],
            ['Networking', 'Professional Connections'],
            ['Leadership Development', 'Management Skills'],
            ['Entrepreneurship', 'Business Development'],
            ['Academic Advancement', 'Research Skills'],
            ['Job Search Strategy', 'Interview Preparation'],
            ['Work-Life Balance', 'Personal Growth'],
            ['Financial Planning', 'Investment Advice'],
            ['Communication Skills', 'Public Speaking'],
            ['Project Management', 'Team Leadership'],
            ['Technology Skills', 'Digital Literacy'],
            ['Creative Development', 'Innovation'],
            ['Strategic Planning', 'Goal Setting']
        ];

        $mentorshipNotes = [
            'Looking forward to sharing my experience in the industry and helping with career development.',
            'Excited to mentor and provide guidance on professional growth and skill development.',
            'Ready to share insights about navigating the corporate world and building a successful career.',
            'Passionate about helping fellow alumni achieve their professional goals and aspirations.',
            'Committed to providing guidance on industry best practices and career advancement strategies.',
            'Eager to share knowledge about entrepreneurship and business development opportunities.',
            'Dedicated to helping with academic and research pursuits in our field of expertise.',
            'Enthusiastic about supporting career transitions and professional development journeys.',
            'Looking forward to mentoring and sharing experiences about leadership and management.',
            'Ready to provide guidance on technical skills development and industry knowledge.'
        ];

        $feedbackComments = [
            'Excellent mentor with valuable industry insights and practical advice.',
            'Very supportive and provides constructive feedback for professional growth.',
            'Knowledgeable and patient mentor who takes time to explain complex concepts.',
            'Great communication skills and always available when guidance is needed.',
            'Inspiring mentor who motivates and challenges mentees to reach their potential.',
            'Practical approach to mentoring with real-world examples and case studies.',
            'Excellent networking connections and helps open doors for opportunities.',
            'Structured mentoring approach with clear goals and measurable outcomes.',
            'Empathetic mentor who understands challenges and provides emotional support.',
            'Results-oriented mentoring with focus on skill development and career advancement.'
        ];

        // Create 30 mentorship relationships
        for ($i = 0; $i < 30; $i++) {
            $mentor = $faker->randomElement($mentors);
            $mentee = $faker->randomElement($mentees);

            // Avoid self-mentorship and duplicate relationships
            if ($mentor->id === $mentee->id) {
                continue;
            }

            $existingRelationship = Mentorship::where('mentor_id', $mentor->id)
                ->where('mentee_id', $mentee->id)
                ->first();

            if ($existingRelationship) {
                continue;
            }

            $status = $faker->randomElement(['pending', 'active', 'completed', 'cancelled']);
            $goals = $faker->randomElement($mentorshipGoals);
            $notes = $faker->randomElement($mentorshipNotes);

            $startDate = null;
            $endDate = null;
            $ratingMentor = null;
            $ratingMentee = null;
            $feedbackMentor = null;
            $feedbackMentee = null;

            // Set dates and feedback based on status
            if ($status === 'active') {
                $startDate = $faker->dateTimeBetween('-6 months', '-1 month');
            } elseif ($status === 'completed') {
                $startDate = $faker->dateTimeBetween('-12 months', '-6 months');
                $endDate = $faker->dateTimeBetween($startDate, '-1 month');
                $ratingMentor = $faker->numberBetween(3, 5);
                $ratingMentee = $faker->numberBetween(3, 5);
                $feedbackMentor = $faker->randomElement($feedbackComments);
                $feedbackMentee = $faker->randomElement($feedbackComments);
            } elseif ($status === 'cancelled') {
                $startDate = $faker->dateTimeBetween('-8 months', '-2 months');
                $endDate = $faker->dateTimeBetween($startDate, '-1 month');
                $notes = 'Mentorship cancelled due to scheduling conflicts and other commitments.';
            }

            Mentorship::create([
                'mentor_id' => $mentor->id,
                'mentee_id' => $mentee->id,
                'status' => $status,
                'start_date' => $startDate,
                'end_date' => $endDate,
                'goals' => $goals,
                'notes' => $notes,
                'rating_mentor' => $ratingMentor,
                'rating_mentee' => $ratingMentee,
                'feedback_mentor' => $feedbackMentor,
                'feedback_mentee' => $feedbackMentee,
                'created_at' => $faker->dateTimeBetween('-12 months', 'now'),
                'updated_at' => now(),
            ]);
        }

        // Create some additional pending mentorship requests
        for ($i = 0; $i < 10; $i++) {
            $mentor = $faker->randomElement($mentors);
            $mentee = $faker->randomElement($mentees);

            // Avoid duplicates
            if ($mentor->id === $mentee->id) {
                continue;
            }

            $existingRelationship = Mentorship::where('mentor_id', $mentor->id)
                ->where('mentee_id', $mentee->id)
                ->first();

            if ($existingRelationship) {
                continue;
            }

            $goals = $faker->randomElement($mentorshipGoals);
            $requestMessage = $faker->randomElement([
                'I am interested in learning more about your career path and would appreciate your guidance.',
                'Your experience in the industry aligns with my career goals. I would be honored to have you as a mentor.',
                'I am seeking mentorship to help navigate my professional development and would value your insights.',
                'Your background and achievements inspire me. I would like to request your mentorship.',
                'I am looking for guidance in my career journey and believe your expertise would be invaluable.',
                'Your success story motivates me. I would appreciate the opportunity to learn from your experience.',
                'I am passionate about growing in this field and would benefit greatly from your mentorship.',
                'Your professional journey resonates with my aspirations. I would like to request your guidance.',
                'I am committed to professional development and would value your mentorship and advice.',
                'Your expertise in the industry would be incredibly helpful for my career advancement.'
            ]);

            Mentorship::create([
                'mentor_id' => $mentor->id,
                'mentee_id' => $mentee->id,
                'status' => 'pending',
                'goals' => $goals,
                'notes' => $requestMessage,
                'created_at' => $faker->dateTimeBetween('-1 month', 'now'),
                'updated_at' => now(),
            ]);
        }
    }
}
