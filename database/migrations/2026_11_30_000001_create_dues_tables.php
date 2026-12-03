<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('dues_plans', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->text('description')->nullable();
            $table->decimal('amount', 10, 2);
            $table->enum('cycle', ['monthly', 'yearly'])->default('yearly');                       // what the amount covers
            $table->enum('reminder_frequency', ['monthly', 'quarterly', 'biannual', 'annual'])->default('annual'); // how often members get a pay link
            $table->boolean('send_email')->default(true);
            $table->boolean('send_sms')->default(true);
            $table->enum('audience', ['all', 'verified'])->default('all');
            $table->boolean('is_active')->default(true);
            $table->date('next_send_on')->nullable();
            $table->timestamp('last_sent_at')->nullable();
            $table->unsignedBigInteger('created_by')->nullable();
            $table->timestamps();
        });

        Schema::create('dues_invoices', function (Blueprint $table) {
            $table->id();
            $table->string('reference', 32)->unique();
            $table->foreignId('member_id')->constrained('members')->cascadeOnDelete();
            $table->foreignId('dues_plan_id')->constrained('dues_plans')->cascadeOnDelete();
            $table->decimal('amount', 10, 2);
            $table->string('period_label', 40);
            $table->date('due_date')->nullable();
            $table->enum('status', ['pending', 'awaiting', 'paid', 'cancelled'])->default('pending');
            $table->string('payment_order_id')->nullable()->unique();
            $table->unsignedSmallInteger('payment_attempts')->default(0);
            $table->string('payment_network', 4)->nullable();
            $table->string('payment_mobile', 20)->nullable();
            $table->string('payment_reference')->nullable();
            $table->timestamp('payment_requested_at')->nullable();
            $table->timestamp('paid_at')->nullable();
            $table->unsignedBigInteger('member_payment_id')->nullable();
            $table->timestamp('last_sent_at')->nullable();
            $table->unsignedSmallInteger('send_count')->default(0);
            $table->string('last_error')->nullable();
            $table->timestamps();

            $table->unique(['dues_plan_id', 'member_id', 'period_label']);
            $table->index(['status', 'payment_requested_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('dues_invoices');
        Schema::dropIfExists('dues_plans');
    }
};
