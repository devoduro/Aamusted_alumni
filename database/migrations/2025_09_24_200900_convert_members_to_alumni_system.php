<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('members', function (Blueprint $table) {
            // Add Student ID as primary identifier for alumni
            $table->string('student_id')->unique()->after('member_id');
            
            // Alumni-specific academic information
            $table->year('graduation_year')->after('student_id');
            $table->string('program')->nullable()->after('graduation_year'); // Course/Program studied
            $table->string('department')->nullable()->after('program');
            $table->string('faculty')->nullable()->after('department');
            $table->string('hall_residence')->nullable()->after('faculty'); // Hall/Hostel/Residence
            $table->enum('degree_type', ['certificate', 'diploma', 'bachelor', 'master', 'phd'])->nullable()->after('hall_residence');
            $table->decimal('cgpa', 3, 2)->nullable()->after('degree_type');
            
            // Professional and current information
            $table->string('current_position')->nullable()->after('employer');
            $table->string('industry')->nullable()->after('current_position');
            $table->text('work_address')->nullable()->after('industry');
            $table->string('linkedin_profile')->nullable()->after('work_address');
            $table->string('facebook_profile')->nullable()->after('linkedin_profile');
            $table->string('twitter_handle')->nullable()->after('facebook_profile');
            $table->string('instagram_handle')->nullable()->after('twitter_handle');
            
            // Alumni engagement fields
            $table->boolean('is_verified')->default(false)->after('is_active');
            $table->timestamp('verification_date')->nullable()->after('is_verified');
            $table->string('verified_by')->nullable()->after('verification_date');
            $table->boolean('willing_to_mentor')->default(false)->after('verified_by');
            $table->json('mentorship_areas')->nullable()->after('willing_to_mentor');
            $table->boolean('seeking_mentorship')->default(false)->after('mentorship_areas');
            $table->json('career_interests')->nullable()->after('seeking_mentorship');
            
            // Alumni-specific membership information
            $table->date('alumni_registration_date')->nullable()->after('membership_date');
            $table->enum('alumni_status', ['active', 'inactive', 'life_member', 'honorary'])->default('active')->after('alumni_registration_date');
            $table->decimal('total_dues_paid', 10, 2)->default(0)->after('alumni_status');
            $table->date('last_dues_payment')->nullable()->after('total_dues_paid');
            
            // Digital ID and QR code
            $table->string('digital_id_number')->unique()->nullable()->after('last_dues_payment');
            $table->text('qr_code_data')->nullable()->after('digital_id_number');
            
            // Privacy and communication preferences
            $table->boolean('profile_public')->default(true)->after('receive_sms');
            $table->boolean('allow_networking')->default(true)->after('profile_public');
            $table->boolean('receive_job_alerts')->default(true)->after('allow_networking');
            $table->boolean('receive_event_invites')->default(true)->after('receive_job_alerts');
        });
        
        // Update existing enum values to be more alumni-appropriate
        Schema::table('members', function (Blueprint $table) {
            // Drop and recreate membership_type with alumni-appropriate values
            $table->dropColumn('membership_type');
        });
        
        Schema::table('members', function (Blueprint $table) {
            $table->enum('membership_type', ['regular', 'life_member', 'honorary', 'associate', 'student_member'])->default('regular')->after('alumni_status');
        });
        
        // Remove church-specific fields that don't apply to alumni
        Schema::table('members', function (Blueprint $table) {
            $table->dropColumn([
                'church_affiliation',
                'is_baptized',
                'baptism_date',
                'is_confirmed',
                'confirmation_date'
            ]);
        });
        
        // Add indexes for better performance
        Schema::table('members', function (Blueprint $table) {
            $table->index('student_id');
            $table->index('graduation_year');
            $table->index(['department', 'graduation_year']);
            $table->index('alumni_status');
            $table->index('is_verified');
            $table->index(['program', 'graduation_year']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('members', function (Blueprint $table) {
            // Remove alumni-specific columns
            $table->dropColumn([
                'student_id',
                'graduation_year',
                'program',
                'department',
                'faculty',
                'hall_residence',
                'degree_type',
                'cgpa',
                'current_position',
                'industry',
                'work_address',
                'linkedin_profile',
                'facebook_profile',
                'twitter_handle',
                'instagram_handle',
                'is_verified',
                'verification_date',
                'verified_by',
                'willing_to_mentor',
                'mentorship_areas',
                'seeking_mentorship',
                'career_interests',
                'alumni_registration_date',
                'alumni_status',
                'total_dues_paid',
                'last_dues_payment',
                'digital_id_number',
                'qr_code_data',
                'profile_public',
                'allow_networking',
                'receive_job_alerts',
                'receive_event_invites',
                'membership_type'
            ]);
            
            // Restore church-specific fields
            $table->string('church_affiliation')->nullable();
            $table->boolean('is_baptized')->default(false);
            $table->date('baptism_date')->nullable();
            $table->boolean('is_confirmed')->default(false);
            $table->date('confirmation_date')->nullable();
            $table->enum('membership_type', ['member', 'visitor', 'friend', 'associate'])->default('member');
        });
    }
};
