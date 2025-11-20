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
            // Add new foreign key columns
            $table->foreignId('faculty_id')->nullable()->after('faculty')->constrained('faculties')->nullOnDelete();
            $table->foreignId('department_id')->nullable()->after('department')->constrained('departments')->nullOnDelete();
            $table->foreignId('academic_program_id')->nullable()->after('program')->constrained('academic_programs')->nullOnDelete();
            
            // Add indexes for better performance
            $table->index('faculty_id');
            $table->index('department_id');
            $table->index('academic_program_id');
        });
        
        // Migrate existing data from string columns to foreign keys
        // This will be done in a separate step after migration
        
        // Drop old string columns (we'll keep them temporarily for data migration)
        // Schema::table('members', function (Blueprint $table) {
        //     $table->dropColumn(['program', 'department', 'faculty']);
        // });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('members', function (Blueprint $table) {
            // Drop foreign key constraints and columns
            $table->dropForeign(['faculty_id']);
            $table->dropForeign(['department_id']);
            $table->dropForeign(['academic_program_id']);
            
            $table->dropColumn(['faculty_id', 'department_id', 'academic_program_id']);
        });
    }
};
