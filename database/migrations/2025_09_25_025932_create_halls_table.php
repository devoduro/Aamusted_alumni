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
        Schema::create('halls', function (Blueprint $table) {
            $table->id();
            $table->string('name')->unique();
            $table->enum('type', ['hall', 'hostel'])->default('hall');
            $table->enum('gender', ['male', 'female', 'mixed'])->default('mixed');
            $table->integer('capacity')->default(0);
            $table->integer('current_occupancy')->default(0);
            $table->string('location')->nullable();
            $table->text('description')->nullable();
            $table->json('facilities')->nullable();
            $table->year('year_established')->nullable();
            $table->string('hall_master_name')->nullable();
            $table->string('hall_master_contact')->nullable();
            $table->boolean('is_active')->default(true);
            $table->string('photo_path')->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();
            $table->softDeletes();
            
            $table->index(['type', 'is_active']);
            $table->index(['gender', 'is_active']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('halls');
    }
};
