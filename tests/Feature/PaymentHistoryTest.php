<?php

namespace Tests\Feature;

use App\Models\DuesInvoice;
use App\Models\PaymentAttempt;
use App\Services\DuesCreditService;
use App\Services\DuesService;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Mail;
use Tests\DuesTestCase;

/** Members see every payment they tried, including ones Speso refused or that failed on the phone. */
class PaymentHistoryTest extends DuesTestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        Mail::fake();
    }

    private function invoice($member): DuesInvoice
    {
        return DuesInvoice::create(['dues_plan_id' => $this->plan()->id, 'member_id' => $member->id, 'period_label' => '2026', 'amount' => 50, 'status' => 'pending', 'due_date' => today()]);
    }

    public function test_a_prompt_speso_refuses_is_kept_as_failed(): void
    {
        Http::fake(['*/collections' => Http::response(['error' => 'IP address not whitelisted'], 403), '*' => Http::response(['success' => true])]);
        $m = $this->member();

        try {
            app(DuesService::class)->request($this->invoice($m), '0241234567', 'MTN');
            $this->fail('expected an exception');
        } catch (\RuntimeException) {
        }

        $a = PaymentAttempt::where('member_id', $m->id)->sole();
        $this->assertSame('failed', $a->status);
        $this->assertStringContainsString('Nothing was charged', $a->failure_reason);
    }

    public function test_declined_then_successful_dues_payment_both_show(): void
    {
        Http::fake(fn () => Http::response(['success' => true]));
        $m = $this->member();
        $inv = $this->invoice($m);
        $dues = app(DuesService::class);

        $dues->request($inv, '0241234567', 'MTN');
        $dues->apply($inv->fresh(), 'failed', 50, 'SP-1', 'MTN');
        $dues->request($inv->fresh(), '0241234567', 'MTN');
        $dues->apply($inv->fresh(), 'completed', 50, 'SP-2', 'MTN');

        $this->assertSame(['completed', 'failed'], PaymentAttempt::where('member_id', $m->id)->latest('id')->pluck('status')->all());
        $this->assertNotNull(PaymentAttempt::where('status', 'completed')->sole()->member_payment_id);
    }

    public function test_failed_advance_payment_send_is_kept(): void
    {
        Http::fake(['*/collections' => Http::response(['success' => false, 'error' => 'Could not connect to payment provider. Please try again.'], 503), '*' => Http::response(['success' => true])]);
        $m = $this->member();

        try {
            app(DuesCreditService::class)->request($m, 30, '0241234567', 'MTN');
        } catch (\RuntimeException) {
        }

        $a = PaymentAttempt::where('member_id', $m->id)->sole();
        $this->assertSame(['failed', 'advance'], [$a->status, $a->kind]);
        $this->assertStringContainsString('not responding', $a->failure_reason);
    }

    public function test_member_page_lists_failed_and_successful_attempts(): void
    {
        $m = $this->member(['activated_at' => now()]);
        PaymentAttempt::create(['member_id' => $m->id, 'kind' => 'dues', 'order_id' => 'A1', 'description' => 'Annual dues 2026', 'amount' => 50, 'network' => 'MTN', 'mobile' => '0241234567', 'status' => 'failed', 'failure_reason' => 'Declined by phone']);
        PaymentAttempt::create(['member_id' => $m->id, 'kind' => 'dues', 'order_id' => 'A2', 'description' => 'Paid dues row', 'amount' => 50, 'network' => 'MTN', 'status' => 'completed']);
        PaymentAttempt::create(['member_id' => $this->member()->id, 'kind' => 'dues', 'order_id' => 'B1', 'description' => 'Someone else', 'amount' => 9, 'status' => 'failed']);

        $res = $this->withoutMiddleware(\App\Http\Middleware\MemberFirstLogin::class)->actingAs($m, 'member')->get(route('member.payments.history'));
        $res->assertOk()->assertSee('Declined by phone')->assertSee('Paid dues row')->assertSee('024****567')->assertDontSee('Someone else');

        $this->actingAs($m, 'member')->withoutMiddleware(\App\Http\Middleware\MemberFirstLogin::class)
            ->get(route('member.payments.history', ['status' => 'failed']))->assertOk()->assertSee('Declined by phone')->assertDontSee('Paid dues row');
    }
}
