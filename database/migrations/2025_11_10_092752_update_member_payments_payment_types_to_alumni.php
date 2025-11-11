<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // For MySQL, we need to alter the enum column
        DB::statement("ALTER TABLE member_payments MODIFY COLUMN payment_type ENUM('alumni_dues', 'donation', 'scholarship_fund', 'development_fund', 'event_sponsorship', 'special_project', 'other') NOT NULL");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Revert back to old church payment types
        DB::statement("ALTER TABLE member_payments MODIFY COLUMN payment_type ENUM('tithe', 'offering', 'welfare', 'building_fund', 'special_offering', 'thanksgiving', 'other') NOT NULL");
    }
};
