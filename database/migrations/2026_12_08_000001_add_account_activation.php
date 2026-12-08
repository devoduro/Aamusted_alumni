<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        // A member's account is "activated" once the annual dues (the activation fee) are paid.
        Schema::table('members', fn (Blueprint $t) => $t->timestamp('activated_at')->nullable());
        Schema::table('dues_plans', fn (Blueprint $t) => $t->boolean('is_activation')->default(false));
    }

    public function down(): void
    {
        Schema::table('dues_plans', fn (Blueprint $t) => $t->dropColumn('is_activation'));
        Schema::table('members', fn (Blueprint $t) => $t->dropColumn('activated_at'));
    }
};
