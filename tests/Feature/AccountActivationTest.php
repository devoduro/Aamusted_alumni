<?php

namespace Tests\Feature;

use App\Models\DuesInvoice;
use App\Models\DuesPlan;
use App\Services\DuesService;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Mail;
use Tests\DuesTestCase;

/** Registering (or an existing member opting in) means paying the annual dues, GHS 50 by default, to activate the account. */
class AccountActivationTest extends DuesTestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        Mail::fake();
        Http::fake(fn () => Http::response(['success' => true]));
    }

    public function test_activation_invoice_is_the_configured_fee_and_is_reused(): void
    {
        $m = $this->member();
        $svc = app(DuesService::class);

        $a = $svc->activationInvoice($m);
        $b = $svc->activationInvoice($m);

        $this->assertEquals(50, $a->amount);
        $this->assertSame($a->id, $b->id);
        $this->assertTrue(DuesPlan::activation()->is_activation);
        $this->assertFalse(DuesPlan::activation()->is_active, 'must never be sent in bulk');
    }

    public function test_paying_the_activation_invoice_activates_the_account(): void
    {
        $m = $this->member();
        $inv = app(DuesService::class)->activationInvoice($m);
        $this->assertFalse($m->fresh()->isActivated());

        app(DuesService::class)->apply($inv, 'completed', 50, 'SP-1', 'MTN');

        $this->assertTrue($m->fresh()->isActivated());
        $this->assertSame('paid', $inv->fresh()->status);
        $this->assertEquals(50, $m->fresh()->total_dues_paid);
    }

    public function test_paying_the_wrong_amount_does_not_activate(): void
    {
        $m = $this->member();
        $inv = app(DuesService::class)->activationInvoice($m);

        $this->assertSame('mismatch', app(DuesService::class)->apply($inv, 'completed', 10, 'SP-1', 'MTN'));
        $this->assertFalse($m->fresh()->isActivated());
    }

    public function test_dues_paid_in_advance_activates_when_the_invoice_is_created(): void
    {
        $m = $this->member(['dues_credit' => 80]);

        $inv = app(DuesService::class)->activationInvoice($m);

        $this->assertSame('paid', $inv->status);
        $this->assertTrue($m->fresh()->isActivated());
        $this->assertEquals(30, $m->fresh()->dues_credit);
    }

    public function test_an_ordinary_dues_payment_does_not_activate(): void
    {
        $m = $this->member();
        $plan = $this->plan();
        $inv = DuesInvoice::create(['member_id' => $m->id, 'dues_plan_id' => $plan->id, 'amount' => 20, 'period_label' => 'Dec 2026', 'status' => 'pending']);

        app(DuesService::class)->apply($inv, 'completed', 20, 'SP-2', 'MTN');

        $this->assertFalse($m->fresh()->isActivated());
    }

    public function test_admin_reminder_sends_the_pay_link_once_a_day_and_skips_activated_members(): void
    {
        $ctl = app(\App\Http\Controllers\Admin\DuesController::class);
        $m = $this->member();
        $call = fn ($member) => (new \ReflectionMethod($ctl, 'sendActivationReminder'))->invoke($ctl, $member);

        $this->assertSame('success', $call($m)[0]);
        Http::assertSent(fn ($r) => str_contains(json_encode($r->data()), 'dues\/pay'));
        $this->assertSame('error', $call($m)[0], 'second reminder within 24h is refused');

        $m2 = $this->member();
        $m2->forceFill(['activated_at' => now()])->save();
        $this->assertSame('error', $call($m2)[0]);
    }
}
