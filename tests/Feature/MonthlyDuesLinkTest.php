<?php

namespace Tests\Feature;

use App\Mail\DuesPaymentLinkMail;
use App\Models\DuesInvoice;
use App\Models\DuesPlan;
use App\Models\MemberPayment;
use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Mail;
use Tests\DuesTestCase;

/** "Every month a pay link goes to members by email and SMS, according to the admin's settings." */
class MonthlyDuesLinkTest extends DuesTestCase
{
    private array $sms = [];
    private $smsResponse;
    private array $collection = ['status' => 'processing'];

    protected function setUp(): void
    {
        parent::setUp();
        Mail::fake();
        $this->sms = [];
        $this->smsResponse = Http::response(['success' => true, 'message' => 'ok']);
        // One fake for every Speso call; tests change $smsResponse / $collection instead of re-faking.
        Http::fake(function ($request) {
            if (str_contains($request->url(), '/messages/send')) {
                $this->sms[] = $request->data();

                return $this->smsResponse;
            }
            if ($request->method() === 'GET' && str_contains($request->url(), '/collections/')) {
                return Http::response($this->collection);   // status lookup
            }

            return Http::response(['success' => true]);      // MoMo prompt request
        });
    }

    public function test_due_plan_emails_and_texts_every_active_member_a_signed_pay_link(): void
    {
        $plan = $this->plan();
        $ama = $this->member(['phone' => '0241234567']);

        $this->artisan('dues:send')->assertSuccessful();

        $invoice = DuesInvoice::where('member_id', $ama->id)->firstOrFail();
        $this->assertSame('pending', $invoice->status);
        $this->assertEquals(20, $invoice->amount);
        $this->assertSame(now()->format('F Y'), $invoice->period_label);

        Mail::assertSent(DuesPaymentLinkMail::class, fn ($m) => $m->hasTo($ama->email) && str_contains($m->invoice->payUrl(), $invoice->reference));
        $this->assertCount(1, $this->sms);
        $this->assertSame('0241234567', $this->sms[0]['phone']);
        $this->assertStringContainsString($invoice->reference, $this->sms[0]['message']);
        $this->assertStringContainsString('signature=', $this->sms[0]['message']);
        $this->assertStringContainsString('GHS 20.00', $this->sms[0]['message']);
        $this->assertNotNull($invoice->fresh()->last_sent_at);
        $this->assertSame(1, $invoice->fresh()->send_count);
    }

    public function test_after_sending_the_next_send_date_moves_one_month(): void
    {
        $plan = $this->plan(['next_send_on' => '2026-12-05']);
        $this->member();
        $this->travelTo('2026-12-05 08:00:00');

        $this->artisan('dues:send')->assertSuccessful();

        $this->assertSame('2027-01-05', $plan->fresh()->next_send_on->toDateString());
        $this->assertNotNull($plan->fresh()->last_sent_at);
    }

    public function test_the_link_goes_out_again_next_month_with_a_new_invoice_for_that_month(): void
    {
        $this->plan(['next_send_on' => '2026-12-05']);
        $ama = $this->member();

        $this->travelTo('2026-12-05 08:00:00');
        $this->artisan('dues:send');
        $this->travelTo('2027-01-05 08:00:00');
        $this->artisan('dues:send');

        $labels = DuesInvoice::where('member_id', $ama->id)->orderBy('id')->pluck('period_label')->all();
        $this->assertSame(['December 2026', 'January 2027'], $labels);
        Mail::assertSent(DuesPaymentLinkMail::class, 2);
        $this->assertCount(2, $this->sms);
    }

    public function test_nothing_is_sent_before_the_send_date(): void
    {
        $plan = $this->plan(['next_send_on' => now()->addDays(3)->toDateString()]);
        $this->member();

        $this->artisan('dues:send')->assertSuccessful();

        Mail::assertNothingSent();
        $this->assertCount(0, $this->sms);
        $this->assertSame(0, DuesInvoice::count());
        $this->assertSame(now()->addDays(3)->toDateString(), $plan->fresh()->next_send_on->toDateString());
    }

    public function test_an_inactive_plan_never_sends(): void
    {
        $this->plan(['is_active' => false]);
        $this->member();

        $this->artisan('dues:send');

        Mail::assertNothingSent();
        $this->assertCount(0, $this->sms);
    }

    public function test_email_only_plan_does_not_send_sms(): void
    {
        $this->plan(['send_sms' => false]);
        $this->member();

        $this->artisan('dues:send');

        Mail::assertSent(DuesPaymentLinkMail::class, 1);
        $this->assertCount(0, $this->sms);
    }

    public function test_sms_only_plan_does_not_send_email(): void
    {
        $this->plan(['send_email' => false]);
        $this->member();

        $this->artisan('dues:send');

        Mail::assertNothingSent();
        $this->assertCount(1, $this->sms);
    }

    public function test_inactive_members_and_members_who_opted_out_of_sms_are_skipped(): void
    {
        $this->plan();
        $inactive = $this->member(['is_active' => false]);
        $optedOut = $this->member(['receive_sms' => false]);

        $this->artisan('dues:send');

        $this->assertFalse(DuesInvoice::where('member_id', $inactive->id)->exists());
        Mail::assertNotSent(DuesPaymentLinkMail::class, fn ($m) => $m->hasTo($inactive->email));
        Mail::assertSent(DuesPaymentLinkMail::class, fn ($m) => $m->hasTo($optedOut->email)); // still gets email
        $this->assertCount(0, $this->sms);                                                    // but no SMS
    }

    public function test_a_member_with_no_email_or_phone_does_not_break_the_run(): void
    {
        $this->plan();
        $ghost = $this->member(['email' => null, 'phone' => null]);
        $ama = $this->member();

        $this->artisan('dues:send')->assertSuccessful();

        $this->assertSame(0, DuesInvoice::find(DuesInvoice::where('member_id', $ghost->id)->value('id'))?->send_count);
        Mail::assertSent(DuesPaymentLinkMail::class, fn ($m) => $m->hasTo($ama->email));
    }

    public function test_verified_only_audience_skips_unverified_members(): void
    {
        $this->plan(['audience' => 'verified']);
        $verified = $this->member(['is_verified' => true]);
        $pending = $this->member(['is_verified' => false]);

        $this->artisan('dues:send');

        $this->assertTrue(DuesInvoice::where('member_id', $verified->id)->exists());
        $this->assertFalse(DuesInvoice::where('member_id', $pending->id)->exists());
    }

    public function test_members_who_already_paid_this_period_are_not_sent_another_link(): void
    {
        $plan = $this->plan();
        $paid = $this->member();
        $owing = $this->member();
        DuesInvoice::create(['dues_plan_id' => $plan->id, 'member_id' => $paid->id, 'amount' => 20, 'period_label' => $plan->periodLabel(), 'status' => 'paid', 'paid_at' => now()]);

        $this->artisan('dues:send');

        Mail::assertNotSent(DuesPaymentLinkMail::class, fn ($m) => $m->hasTo($paid->email));
        Mail::assertSent(DuesPaymentLinkMail::class, fn ($m) => $m->hasTo($owing->email));
        $this->assertCount(1, $this->sms);
    }

    public function test_running_twice_in_a_period_reminds_unpaid_members_without_duplicating_invoices(): void
    {
        $plan = $this->plan();
        $ama = $this->member();

        $this->artisan('dues:send');
        DuesPlan::whereKey($plan->id)->update(['next_send_on' => today()]);   // the next scheduled run falls due again
        $this->artisan('dues:send');

        $this->assertSame(1, DuesInvoice::where('member_id', $ama->id)->count());
        $this->assertSame(2, DuesInvoice::where('member_id', $ama->id)->value('send_count'));
    }

    public function test_a_failed_sms_is_recorded_and_the_email_still_goes_out(): void
    {
        $this->smsResponse = Http::response(['success' => false, 'message' => 'Insufficient balance'], 402);
        $this->plan();
        $ama = $this->member();

        $this->artisan('dues:send')->assertSuccessful();

        Mail::assertSent(DuesPaymentLinkMail::class, fn ($m) => $m->hasTo($ama->email));
        $this->assertStringContainsString('sms:', (string) DuesInvoice::where('member_id', $ama->id)->value('last_error'));
    }

    public function test_the_command_is_scheduled_daily_with_the_other_dues_jobs(): void
    {
        $events = collect(app(Schedule::class)->events());

        $send = $events->first(fn ($e) => str_contains($e->command, 'dues:send'));
        $this->assertNotNull($send, 'dues:send is not scheduled');
        $this->assertSame('0 8 * * *', $send->expression);
        $this->assertTrue($events->contains(fn ($e) => str_contains($e->command, 'speso:reconcile')));
    }

    public function test_the_emailed_link_opens_the_pay_page_and_a_tampered_link_is_refused(): void
    {
        $plan = $this->plan();
        $ama = $this->member();
        $this->artisan('dues:send');
        $url = DuesInvoice::where('member_id', $ama->id)->firstOrFail()->payUrl();

        $this->get($url)->assertOk()->assertSee('GH₵ 20.00', false)->assertSee($ama->first_name);
        $this->get($url . 'x')->assertForbidden();
        $this->get(preg_replace('/signature=[^&]+/', 'signature=bad', $url))->assertForbidden();
    }

    public function test_paying_through_the_link_settles_the_invoice_once_and_records_the_payment(): void
    {
        $plan = $this->plan();
        $ama = $this->member();
        $this->artisan('dues:send');
        $invoice = DuesInvoice::where('member_id', $ama->id)->firstOrFail();
        $this->collection = ['status' => 'completed', 'amount' => '20.00', 'speso_reference' => 'SP-1', 'network' => 'MTN'];

        $this->post(\Illuminate\Support\Facades\URL::signedRoute('dues.pay.submit', ['invoice' => $invoice->reference]), ['momo_number' => '0241234567', 'network' => 'MTN'])->assertRedirect();
        $this->assertSame('awaiting', $invoice->fresh()->status);   // prompt sent to the member's phone
        $this->assertSame('0241234567', $invoice->fresh()->payment_mobile);

        $svc = app(\App\Services\DuesService::class);
        $this->assertSame('paid', $svc->verify($invoice->fresh()));   // member approved: Speso says completed
        $svc->verify($invoice->fresh());                               // a second look must not double-record
        $this->assertSame(1, MemberPayment::where('member_id', $ama->id)->where('payment_type', 'alumni_dues')->count());
        $this->assertEquals(20, $ama->fresh()->total_dues_paid);
    }

    public function test_webhook_rejects_bad_signatures_and_settles_with_a_good_one(): void
    {
        $plan = $this->plan();
        $ama = $this->member();
        $this->artisan('dues:send');
        $invoice = DuesInvoice::where('member_id', $ama->id)->firstOrFail();
        $invoice->update(['status' => 'awaiting', 'payment_order_id' => 'DUES-X-1']);
        $body = json_encode(['order_id' => 'DUES-X-1', 'speso_reference' => 'SP-9', 'status' => 'completed', 'amount' => 20]);
        $sign = fn ($secret, $t) => "t={$t},v1=" . hash_hmac('sha256', "{$t}.{$body}", $secret);

        $this->call('POST', '/webhooks/speso', [], [], [], ['CONTENT_TYPE' => 'application/json', 'HTTP_X_SPESO_SIGNATURE' => $sign('wrong', time())], $body)->assertStatus(401);
        $this->call('POST', '/webhooks/speso', [], [], [], ['CONTENT_TYPE' => 'application/json', 'HTTP_X_SPESO_SIGNATURE' => $sign('whsec_test', time() - 3600)], $body)->assertStatus(401);
        $this->assertSame('awaiting', $invoice->fresh()->status);

        $this->call('POST', '/webhooks/speso', [], [], [], ['CONTENT_TYPE' => 'application/json', 'HTTP_X_SPESO_SIGNATURE' => $sign('whsec_test', time())], $body)->assertOk();
        $this->assertSame('paid', $invoice->fresh()->status);
    }
}
