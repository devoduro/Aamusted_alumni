<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('members', function (Blueprint $t) {
            $t->decimal('dues_credit', 10, 2)->default(0);
        });
        Schema::table('dues_invoices', function (Blueprint $t) {
            $t->decimal('credit_applied', 10, 2)->default(0);
        });

        // A member paying dues ahead of time. Completed top-ups become credit that later invoices draw from.
        Schema::create('dues_credit_topups', function (Blueprint $t) {
            $t->id();
            $t->foreignId('member_id')->constrained('members')->cascadeOnDelete();
            $t->string('reference', 32)->unique();
            $t->decimal('amount', 10, 2);
            $t->enum('status', ['awaiting', 'completed', 'failed'])->default('awaiting');
            $t->string('payment_order_id')->nullable()->unique();
            $t->string('payment_network', 4)->nullable();
            $t->string('payment_mobile', 20)->nullable();
            $t->string('payment_reference')->nullable();
            $t->timestamp('payment_requested_at')->nullable();
            $t->timestamp('completed_at')->nullable();
            $t->unsignedBigInteger('member_payment_id')->nullable();
            $t->timestamps();
        });

        // Every movement of a member's credit: + top-up, - applied to an invoice.
        Schema::create('dues_credit_entries', function (Blueprint $t) {
            $t->id();
            $t->foreignId('member_id')->constrained('members')->cascadeOnDelete();
            $t->enum('type', ['topup', 'applied']);
            $t->decimal('amount', 10, 2);
            $t->decimal('balance_after', 10, 2);
            $t->foreignId('dues_credit_topup_id')->nullable()->constrained('dues_credit_topups')->nullOnDelete();
            $t->foreignId('dues_invoice_id')->nullable()->constrained('dues_invoices')->nullOnDelete();
            $t->string('note')->nullable();
            $t->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('dues_credit_entries');
        Schema::dropIfExists('dues_credit_topups');
        Schema::table('dues_invoices', fn (Blueprint $t) => $t->dropColumn('credit_applied'));
        Schema::table('members', fn (Blueprint $t) => $t->dropColumn('dues_credit'));
    }
};
