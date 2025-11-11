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
        Schema::create('mentorships', function (Blueprint $table) {
            $table->id();
            $table->foreignId('mentor_id')->constrained('members')->onDelete('cascade');
            $table->foreignId('mentee_id')->constrained('members')->onDelete('cascade');
            $table->enum('status', ['pending', 'active', 'completed', 'cancelled'])->default('pending');
            $table->date('start_date')->nullable();
            $table->date('end_date')->nullable();
            $table->json('goals')->nullable();
            $table->text('notes')->nullable();
            $table->integer('rating_mentor')->nullable()->comment('Rating given by mentee to mentor (1-5)');
            $table->integer('rating_mentee')->nullable()->comment('Rating given by mentor to mentee (1-5)');
            $table->text('feedback_mentor')->nullable();
            $table->text('feedback_mentee')->nullable();
            $table->timestamps();
            $table->softDeletes();
            
            $table->index(['mentor_id', 'status']);
            $table->index(['mentee_id', 'status']);
            $table->index('status');
            $table->unique(['mentor_id', 'mentee_id', 'status'], 'unique_active_mentorship');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('mentorships');
    }
};
