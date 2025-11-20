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
        Schema::create('password_resets_log', function (Blueprint $table) {
            $table->id();
            $table->foreignId('member_id')->constrained('members')->cascadeOnDelete();
            $table->foreignId('reset_by')->nullable()->constrained('members')->nullOnDelete();
            $table->string('reset_type')->default('individual'); // individual, bulk
            $table->string('new_password_plain')->nullable(); // Temporarily store for notification
            $table->enum('notification_method', ['email', 'sms', 'both', 'none'])->default('email');
            $table->boolean('email_sent')->default(false);
            $table->boolean('sms_sent')->default(false);
            $table->timestamp('email_sent_at')->nullable();
            $table->timestamp('sms_sent_at')->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();
            
            $table->index('member_id');
            $table->index('reset_by');
            $table->index('reset_type');
            $table->index('created_at');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('password_resets_log');
    }
};
