<?php

namespace Tests\Feature;

use App\Models\Member;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;
use Tests\DuesTestCase;

class MemberProfileUpdateTest extends DuesTestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        Schema::table('members', function ($t) {
            foreach (['password', 'middle_name', 'whatsapp_phone', 'address', 'city', 'state', 'postal_code',
                      'occupation', 'employer', 'emergency_contact_name', 'emergency_contact_phone'] as $c) {
                $t->string($c)->nullable();
            }
            $t->boolean('receive_newsletter')->default(true);
        });
        $this->withoutMiddleware();
    }

    private function me(): Member
    {
        $m = $this->member(['email' => 'me@example.test', 'phone' => '0241112222']);
        $m->forceFill(['password' => Hash::make('secret123')])->save();
        $this->actingAs($m, 'member');
        return $m;
    }

    private function payload(array $o = []): array
    {
        return array_merge(['first_name' => 'Ama', 'last_name' => 'Mensah', 'email' => 'me@example.test', 'phone' => '0241112222'], $o);
    }

    public function test_changing_phone_and_email_needs_current_password(): void
    {
        $m = $this->me();
        $this->put(route('member.profile.update'), $this->payload(['phone' => '0551234567']))
            ->assertSessionHasErrors('current_password');
        $this->assertSame('0241112222', $m->fresh()->phone);
    }

    public function test_phone_is_normalised_and_email_updated(): void
    {
        $m = $this->me();
        $this->put(route('member.profile.update'), $this->payload([
            'email' => 'new@example.test', 'phone' => '+233 55 123 4567', 'current_password' => 'secret123',
        ]))->assertSessionHasNoErrors();
        $m = $m->fresh();
        $this->assertSame('0551234567', $m->phone);
        $this->assertSame('new@example.test', $m->email);
    }

    public function test_rejects_bad_phone_and_duplicate_email_or_phone(): void
    {
        $this->member(['email' => 'taken@example.test', 'phone' => '0200000001']);
        $this->me();
        $this->put(route('member.profile.update'), $this->payload(['phone' => '12345', 'current_password' => 'secret123']))
            ->assertSessionHasErrors('phone');
        $this->put(route('member.profile.update'), $this->payload(['email' => 'taken@example.test', 'current_password' => 'secret123']))
            ->assertSessionHasErrors('email');
        $this->put(route('member.profile.update'), $this->payload(['phone' => '0200000001', 'current_password' => 'secret123']))
            ->assertSessionHasErrors('phone');
    }

    public function test_unticked_sms_preference_is_saved_as_off_without_password(): void
    {
        $m = $this->me();
        $this->put(route('member.profile.update'), $this->payload(['occupation' => 'Teacher']))->assertSessionHasNoErrors();
        $m = $m->fresh();
        $this->assertFalse((bool) $m->receive_sms);
        $this->assertSame('Teacher', $m->occupation);
    }
}
