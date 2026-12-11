<?php

namespace Tests\Feature;

use App\Models\ActivityLog;
use App\Models\Member;
use App\Models\PaymentAttempt;
use App\Models\SiteVisit;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;
use Tests\DuesTestCase;

/** Admins see member activity (correctly named), the visitor log and every payment attempt. */
class AdminLogsTest extends DuesTestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        Schema::create('users', function ($t) { $t->id(); $t->string('name')->nullable(); $t->string('email')->nullable(); $t->string('password')->nullable(); $t->string('role')->default('admin'); $t->timestamps(); });
        Schema::create('activity_logs', function ($t) { $t->id(); $t->unsignedBigInteger('user_id'); $t->string('user_type'); $t->string('action'); $t->text('description')->nullable(); $t->string('ip_address')->nullable(); $t->text('user_agent')->nullable(); $t->timestamps(); });
        (include base_path('database/migrations/2026_12_11_000002_create_site_visits_table.php'))->up();
        Schema::table('members', function ($t) { $t->string('password')->nullable(); $t->string('student_id')->nullable(); });
    }

    private function admin(): User
    {
        return User::forceCreate(['name' => 'Admin Kofi', 'email' => 'a@x.test', 'password' => 'x', 'role' => 'admin']);
    }

    public function test_member_sign_ins_and_failures_are_logged(): void
    {
        $m = $this->member(['password' => Hash::make('secret123')]);

        $this->post(route('member.login'), ['login' => $m->email, 'password' => 'wrong'])->assertSessionHasErrors('login');
        $this->post(route('member.login'), ['login' => $m->email, 'password' => 'secret123']);

        $this->assertSame(['login_failed', 'login'], ActivityLog::where('user_type', Member::class)->where('user_id', $m->id)->orderBy('id')->pluck('action')->all());
    }

    public function test_activity_page_names_members_not_staff_with_the_same_id(): void
    {
        $admin = $this->admin();                               // users.id = 1
        $m = $this->member(['first_name' => 'Abena', 'last_name' => 'Owusu']);   // members.id = 1 too
        ActivityLog::create(['user_id' => $m->id, 'user_type' => Member::class, 'action' => 'login', 'description' => 'Member signed in']);

        $this->actingAs($admin)->get(route('activity-logs.index', ['who' => 'members']))
            ->assertOk()->assertSee('Abena Owusu')->assertSee('Member signed in');
    }

    public function test_page_views_are_recorded_and_listed(): void
    {
        $m = $this->member(['first_name' => 'Yaw', 'last_name' => 'Boateng']);
        SiteVisit::create(['member_id' => $m->id, 'visitor' => 'abc', 'path' => '/jobs', 'user_agent' => 'Mozilla/5.0 (iPhone) Safari/604.1']);
        SiteVisit::forceCreate(['visitor' => 'def', 'path' => '/guest-page', 'created_at' => now()->subDays(30)]);

        $this->actingAs($this->admin())->get(route('activity-logs.visitors', ['who' => 'members']))
            ->assertOk()->assertSee('Yaw Boateng')->assertSee('/jobs')->assertSee('Phone · Safari')->assertDontSee('/guest-page');
    }

    public function test_tracker_records_a_guest_page_view_but_not_json(): void
    {
        \Illuminate\Support\Facades\Route::middleware('web')->get('/_page', fn () => response('<html>hi</html>', 200, ['Content-Type' => 'text/html']));
        \Illuminate\Support\Facades\Route::middleware('web')->get('/_json', fn () => response()->json(['ok' => true]));

        $this->get('/_page', ['User-Agent' => 'Mozilla/5.0 Chrome/120'])->assertOk();
        $this->get('/_json', ['User-Agent' => 'Mozilla/5.0 Chrome/120'])->assertOk();
        $this->get('/_page', ['User-Agent' => 'Googlebot/2.1'])->assertOk();

        $this->assertSame(['/_page'], SiteVisit::pluck('path')->all());
    }

    public function test_admin_sees_failed_and_successful_attempts_with_filter_and_csv(): void
    {
        $m = $this->member(['first_name' => 'Esi', 'last_name' => 'Asante']);
        PaymentAttempt::create(['member_id' => $m->id, 'kind' => 'dues', 'order_id' => 'O1', 'description' => 'Annual 2026', 'amount' => 50, 'network' => 'MTN', 'status' => 'failed', 'failure_reason' => 'Declined by phone']);
        PaymentAttempt::create(['member_id' => $m->id, 'kind' => 'dues', 'order_id' => 'O2', 'description' => 'Annual 2026', 'amount' => 50, 'network' => 'MTN', 'status' => 'completed', 'speso_reference' => 'ACL-OK']);
        $admin = $this->admin();

        $this->actingAs($admin)->get(route('admin.dues.attempts'))->assertOk()->assertSee('Esi Asante')->assertSee('Declined by phone')->assertSee('ACL-OK');
        $this->actingAs($admin)->get(route('admin.dues.attempts', ['status' => 'failed']))->assertOk()->assertSee('Declined by phone')->assertDontSee('ACL-OK');

        $csv = $this->actingAs($admin)->get(route('admin.dues.attempts', ['export' => 1]))->assertOk()->streamedContent();
        $this->assertStringContainsString('Declined by phone', $csv);
        $this->assertStringContainsString('ACL-OK', $csv);
    }
}
