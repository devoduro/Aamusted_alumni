<?php

use Illuminate\Support\Facades\DB;
use Illuminate\Database\Migrations\Migration;

// Online (Speso) dues payments are not recorded by an admin user.
return new class extends Migration
{
    public function up(): void
    {
        DB::statement('ALTER TABLE member_payments MODIFY recorded_by BIGINT UNSIGNED NULL');
    }

    public function down(): void
    {
        DB::statement('ALTER TABLE member_payments MODIFY recorded_by BIGINT UNSIGNED NOT NULL');
    }
};
