<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

// Temporary passwords were stored in clear text in the reset log. Remove them.
return new class extends Migration
{
    public function up(): void
    {
        DB::table('password_resets_log')->whereNotNull('new_password_plain')->update(['new_password_plain' => null]);
    }

    public function down(): void {}
};
