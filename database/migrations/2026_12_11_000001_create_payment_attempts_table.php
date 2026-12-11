<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/** Every mobile money prompt a member starts, whatever came of it, so members can see failed tries too. */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('payment_attempts', function (Blueprint $t) {
            $t->id();
            $t->unsignedBigInteger('member_id')->index();
            $t->string('kind', 20);                                    // dues | advance
            $t->unsignedBigInteger('dues_invoice_id')->nullable()->index();
            $t->unsignedBigInteger('dues_credit_topup_id')->nullable()->index();
            $t->string('order_id', 64)->unique();
            $t->string('description')->nullable();
            $t->decimal('amount', 10, 2);
            $t->string('network', 4)->nullable();
            $t->string('mobile', 20)->nullable();
            $t->string('status', 20)->default('requested');            // requested | awaiting | completed | failed | expired | review
            $t->string('failure_reason')->nullable();
            $t->string('speso_reference')->nullable();
            $t->unsignedBigInteger('member_payment_id')->nullable();
            $t->timestamp('completed_at')->nullable();
            $t->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('payment_attempts');
    }
};
