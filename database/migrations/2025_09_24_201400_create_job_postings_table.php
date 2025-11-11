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
        Schema::create('job_postings', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('company');
            $table->string('location');
            $table->enum('job_type', ['full_time', 'part_time', 'contract', 'internship', 'remote']);
            $table->enum('experience_level', ['entry', 'mid', 'senior', 'executive']);
            $table->string('salary_range')->nullable();
            $table->text('description');
            $table->json('requirements')->nullable();
            $table->date('application_deadline');
            $table->string('application_url')->nullable();
            $table->string('contact_email')->nullable();
            $table->foreignId('posted_by')->constrained('members')->onDelete('cascade');
            $table->boolean('is_active')->default(true);
            $table->boolean('is_featured')->default(false);
            $table->json('department_preference')->nullable();
            $table->json('graduation_year_preference')->nullable();
            $table->timestamps();
            $table->softDeletes();
            
            $table->index(['is_active', 'application_deadline']);
            $table->index('job_type');
            $table->index('experience_level');
            $table->index('posted_by');
            $table->index('is_featured');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('job_postings');
    }
};
