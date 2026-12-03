<?php

namespace Tests\Feature;

use Illuminate\Support\Facades\Route;
use Tests\DuesTestCase;

/** Jobs are only for members whose dues are paid. */
class DuesGateTest extends DuesTestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        Route::middleware(['web', 'dues.paid:jobs'])->get('/_gated', fn () => 'secret jobs');
        Route::get('/login', fn () => 'login')->name('login');
        Route::get('/member/dashboard', fn () => 'md')->name('member.dashboard');
    }

    public function test_guest_is_sent_to_login(): void
    {
        $this->get('/_gated')->assertRedirect(route('login'));
    }

    public function test_member_who_has_not_paid_is_blocked(): void
    {
        $m = $this->member();

        $this->actingAs($m, 'member')->get('/_gated')->assertStatus(403)->assertSee('up to date with dues')->assertDontSee('secret jobs');
    }

    public function test_member_who_has_paid_sees_the_page(): void
    {
        $m = $this->member(['total_dues_paid' => 20]);

        $this->actingAs($m, 'member')->get('/_gated')->assertOk()->assertSee('secret jobs');
    }

    public function test_paid_member_with_an_unpaid_invoice_is_blocked_again(): void
    {
        $m = $this->member(['total_dues_paid' => 20]);
        $plan = $this->plan();
        \App\Models\DuesInvoice::create(['member_id' => $m->id, 'dues_plan_id' => $plan->id, 'amount' => 20, 'period_label' => 'Dec 2026', 'status' => 'pending']);

        $this->actingAs($m, 'member')->get('/_gated')->assertStatus(403);
    }
}
