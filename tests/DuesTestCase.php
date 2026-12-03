<?php

namespace Tests;

use App\Models\DuesPlan;
use App\Models\Member;
use Illuminate\Support\Facades\Schema;

/**
 * Base for dues tests. Runs on the in-memory SQLite database from phpunit.xml (never the dev MySQL database)
 * and builds only the tables dues touch, because the app's full migration history contains MySQL-only statements.
 */
abstract class DuesTestCase extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        config([
            'services.sms.provider' => 'speso',
            'services.speso.api_key' => 'test-key',
            'services.speso_sms.api_key' => 'test-key',
            'services.speso.webhook_secret' => 'whsec_test',
            'services.speso.callback_url' => null,
            'mail.default' => 'array',
        ]);

        Schema::create('members', function ($t) {
            $t->id();
            $t->string('member_id')->nullable();
            $t->date('alumni_registration_date')->nullable();
            $t->date('membership_date')->nullable();
            $t->string('first_name');
            $t->string('last_name');
            $t->string('email')->nullable();
            $t->string('phone')->nullable();
            $t->boolean('is_active')->default(true);
            $t->boolean('is_verified')->default(false);
            $t->boolean('receive_sms')->default(true);
            $t->decimal('total_dues_paid', 10, 2)->default(0);
            $t->date('last_dues_payment')->nullable();
            $t->timestamps();
            $t->softDeletes();
        });
        Schema::create('member_payments', function ($t) {
            $t->id();
            $t->unsignedBigInteger('member_id');
            $t->unsignedBigInteger('recorded_by')->nullable();
            $t->string('payment_reference')->unique();
            $t->string('payment_type');
            $t->decimal('amount', 10, 2);
            $t->date('payment_date');
            $t->string('payment_method')->default('cash');
            $t->string('receipt_number')->nullable();
            $t->string('invoice_number')->nullable();
            $t->text('description')->nullable();
            $t->string('transaction_id')->nullable();
            $t->string('status')->default('confirmed');
            $t->boolean('sms_sent')->default(false);
            $t->timestamp('sms_sent_at')->nullable();
            $t->boolean('email_sent')->default(false);
            $t->timestamp('email_sent_at')->nullable();
            $t->text('notes')->nullable();
            $t->text('metadata')->nullable();
            $t->timestamps();
        });

        // The real dues migration, so the tests cover the real schema.
        (include base_path('database/migrations/2026_11_30_000001_create_dues_tables.php'))->up();
    }

    protected function member(array $attrs = []): Member
    {
        static $n = 0;
        $n++;

        return Member::forceCreate(array_merge([
            'first_name' => "Ama{$n}", 'last_name' => 'Mensah',
            'email' => "ama{$n}@example.test", 'phone' => '024' . str_pad((string) $n, 7, '0', STR_PAD_LEFT),
        ], $attrs));
    }

    protected function plan(array $attrs = []): DuesPlan
    {
        return DuesPlan::create(array_merge([
            'name' => 'Monthly dues', 'amount' => 20, 'cycle' => 'monthly', 'reminder_frequency' => 'monthly',
            'send_email' => true, 'send_sms' => true, 'audience' => 'all', 'is_active' => true, 'next_send_on' => today(),
        ], $attrs));
    }
}
