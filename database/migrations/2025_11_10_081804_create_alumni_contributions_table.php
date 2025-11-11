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
        Schema::create('alumni_contributions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('member_id')->constrained('members')->onDelete('cascade');
            $table->string('contributor_name');
            $table->string('contributor_email');
            $table->string('contributor_phone')->nullable();
            $table->string('reference_number')->unique();
            $table->enum('contribution_type', ['general_fund', 'scholarship', 'infrastructure', 'event_sponsorship', 'research', 'other'])->default('general_fund');
            $table->decimal('amount', 15, 2);
            $table->string('currency', 3)->default('GHS');
            $table->enum('payment_method', ['mobile_money', 'bank_transfer', 'card', 'paypal', 'cash'])->default('mobile_money');
            $table->string('transaction_id')->nullable();
            $table->enum('status', ['pending', 'processing', 'completed', 'failed', 'refunded'])->default('pending');
            $table->text('purpose')->nullable();
            $table->text('message')->nullable();
            $table->boolean('is_anonymous')->default(false);
            $table->boolean('receipt_sent')->default(false);
            $table->timestamp('receipt_sent_at')->nullable();
            $table->string('receipt_number')->nullable();
            $table->json('payment_details')->nullable();
            $table->timestamp('payment_date')->nullable();
            $table->foreignId('processed_by')->nullable()->constrained('users')->onDelete('set null');
            $table->timestamp('processed_at')->nullable();
            $table->text('admin_notes')->nullable();
            $table->timestamps();
            
            // Indexes
            $table->index('member_id');
            $table->index('status');
            $table->index('contribution_type');
            $table->index('payment_date');
            $table->index('created_at');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('alumni_contributions');
    }
};
