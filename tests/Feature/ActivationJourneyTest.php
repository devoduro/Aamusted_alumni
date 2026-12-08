<?php

namespace Tests\Feature;

use App\Models\DuesInvoice;
use App\Models\Member;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Mail;
use Tests\DuesTestCase;

/** An imported alumnus signs in with the index number, pays the activation dues, then completes the profile steps. */
class ActivationJourneyTest extends DuesTestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        \Illuminate\Support\Facades\Schema::table('members', function ($t) {
            $t->string('student_id')->nullable();
            $t->string('password')->nullable();
            $t->boolean('force_password_change')->default(false);
            $t->timestamp('last_password_change')->nullable();
        });
    }

    public function test_existing_profile_must_pay_before_adding_contact_details_then_proceeds(): void
    {
        Mail::fake();
        \Illuminate\Support\Facades\Schema::create('users', function ($t) { $t->id(); $t->string('email')->nullable(); $t->string('phone')->nullable(); });
        Http::fake([
            '*/collections/*' => Http::response(['success' => true, 'status' => 'completed', 'amount' => 50, 'speso_reference' => 'SP-1', 'network' => 'MTN']),
            '*/collections' => Http::response(['success' => true]),
            '*' => Http::response(['success' => true]),
        ]);
        $m = Member::forceCreate(['first_name' => 'Kofi', 'last_name' => 'Boateng', 'student_id' => 'ED/2015/0001', 'password' => Hash::make('ED/2015/0001'), 'is_verified' => true]);

        // 1. Anything they open sends them to the activation page.
        $this->actingAs($m, 'member')->get('/dashboard')->assertRedirect(route('member.first-login.activate'));
        $this->actingAs($m, 'member')->get(route('member.first-login.email'))->assertRedirect(route('member.first-login.activate'));
        $this->actingAs($m, 'member')->get(route('member.first-login.activate'))->assertOk()->assertSee('50.00');

        // 2. Pay now sends them to their signed payment page.
        $resp = $this->actingAs($m, 'member')->post(route('member.activation.pay'));
        $resp->assertRedirect();
        $payUrl = $resp->headers->get('Location');
        $this->get($payUrl)->assertOk();

        // 3. They approve the Mobile Money prompt; the status poll sees it completed.
        $inv = DuesInvoice::where('member_id', $m->id)->firstOrFail();
        $this->post(\URL::signedRoute('dues.pay.submit', $inv), ['momo_number' => '0241234567', 'network' => 'MTN'])->assertRedirect();
        $this->assertSame('awaiting', $inv->fresh()->status);
        $this->getJson(\URL::signedRoute('dues.pay.status', $inv))->assertOk();
        $this->assertSame('paid', $inv->fresh()->status);
        $this->assertNotNull($m->fresh()->activated_at);

        // 4. Now the gate lets them through to the contact step.
        $this->actingAs($m->fresh(), 'member')->get(route('member.first-login.activate'))->assertRedirect(route('member.first-login.email'));
        $this->actingAs($m->fresh(), 'member')->get('/dashboard')->assertRedirect(route('member.first-login.email'));
        $this->actingAs($m->fresh(), 'member')->post(route('member.first-login.email.update'), ['email' => 'kofi@example.test', 'phone' => '0551234567'])
            ->assertRedirect(route('member.first-login.password'));
        $this->assertSame('kofi@example.test', $m->fresh()->email);
    }

    public function test_activated_member_with_contact_details_who_set_own_password_is_not_gated(): void
    {
        $m = Member::forceCreate(['first_name' => 'Ama', 'last_name' => 'Owusu', 'student_id' => 'ED/2015/0002', 'password' => Hash::make('own-secret'),
            'email' => 'a@example.test', 'phone' => '0241112222', 'activated_at' => now(), 'is_verified' => true]);

        $this->actingAs($m, 'member')->get(route('member.first-login.activate'))->assertRedirect(route('member.first-login.email'));
    }
}
