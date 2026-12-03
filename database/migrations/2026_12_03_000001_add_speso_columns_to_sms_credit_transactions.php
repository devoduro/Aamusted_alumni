<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('sms_credit_transactions', function (Blueprint $t) {
            $t->string('payment_order_id')->nullable()->unique()->after('paystack_transaction_id');
            $t->string('speso_reference')->nullable()->after('payment_order_id');
            $t->string('payment_network', 8)->nullable()->after('speso_reference');
            $t->string('payment_mobile', 15)->nullable()->after('payment_network');
            $t->timestamp('payment_requested_at')->nullable()->after('payment_mobile');
        });
    }

    public function down(): void
    {
        Schema::table('sms_credit_transactions', function (Blueprint $t) {
            $t->dropUnique(['payment_order_id']);
            $t->dropColumn(['payment_order_id', 'speso_reference', 'payment_network', 'payment_mobile', 'payment_requested_at']);
        });
    }
};
