<?php

namespace Tests\Feature;

use App\Models\DuesInvoice;
use App\Services\DuesCreditService;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Mail;
use Tests\DuesTestCase;

/** Members pay dues ahead of time; later invoices draw from that credit and any rest carries forward. */
class DuesCreditTest extends DuesTestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        Mail::fake();
        Http::fake(fn () => Http::response(['success' => true]));
    }

    private function topUp($member, float $amount)
    {
        $svc = app(DuesCreditService::class);
        $t = $svc->request($member, $amount, '0241234567', 'MTN');
        $this->assertSame('completed', $svc->apply($t, 'completed', $amount, 'SP-' . $t->id, 'MTN'));

        return $t;
    }

    public function test_confirmed_top_up_becomes_credit_once_even_if_confirmed_twice(): void
    {
        $m = $this->member();
        $t = $this->topUp($m, 50);
        app(DuesCreditService::class)->apply($t->fresh(), 'completed', 50, 'SP-X', 'MTN');

        $this->assertEquals(50, $m->fresh()->dues_credit);
        $this->assertSame(1, \App\Models\MemberPayment::where('member_id', $m->id)->count());
    }

    public function test_wrong_amount_is_not_credited(): void
    {
        $m = $this->member();
        $svc = app(DuesCreditService::class);
        $t = $svc->request($m, 50, '0241234567', 'MTN');

        $this->assertSame('mismatch', $svc->apply($t, 'completed', 10, 'SP-1', 'MTN'));
        $this->assertEquals(0, $m->fresh()->dues_credit);
    }

    public function test_credit_pays_a_new_invoice_in_full_and_the_rest_carries_forward(): void
    {
        $m = $this->member();
        $this->topUp($m, 50);                       // dues are 20 a month
        $this->plan(['amount' => 20]);

        $this->artisan('dues:send')->assertSuccessful();

        $inv = DuesInvoice::where('member_id', $m->id)->firstOrFail();
        $this->assertSame('paid', $inv->status);
        $this->assertEquals(20, $inv->credit_applied);
        $this->assertEquals(30, $m->fresh()->dues_credit);   // carried forward
        $this->assertEquals(20, $m->fresh()->total_dues_paid);
        $this->assertSame(1, \App\Models\MemberPayment::where('member_id', $m->id)->count()); // only the cash top-up, no double count
    }

    public function test_partial_credit_reduces_what_is_payable(): void
    {
        $m = $this->member();
        $this->topUp($m, 5);
        $this->plan(['amount' => 20]);

        $this->artisan('dues:send')->assertSuccessful();

        $inv = DuesInvoice::where('member_id', $m->id)->firstOrFail();
        $this->assertSame('pending', $inv->status);
        $this->assertEquals(15.0, $inv->payable);
        $this->assertEquals(0, $m->fresh()->dues_credit);
    }

    public function test_top_up_after_billing_settles_the_open_invoice(): void
    {
        $m = $this->member();
        $this->plan(['amount' => 20]);
        $this->artisan('dues:send')->assertSuccessful();

        $this->topUp($m, 25);

        $this->assertSame('paid', DuesInvoice::where('member_id', $m->id)->first()->status);
        $this->assertEquals(5, $m->fresh()->dues_credit);
    }

    public function test_mentors_need_dues_paid(): void
    {
        $m = $this->member();
        $this->assertFalse($m->hasPaidDues());

        $this->topUp($m, 10);
        $this->assertTrue($m->fresh()->hasPaidDues());

        $this->plan(['amount' => 20]);
        $this->artisan('dues:send')->assertSuccessful();   // 10 credit used, 10 still outstanding
        $this->assertFalse($m->fresh()->hasPaidDues());
    }
}
