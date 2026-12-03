<?php

namespace Tests\Feature;

use App\Models\SmsCredit;
use App\Models\SmsCreditTransaction;
use App\Models\SmsPricing;
use App\Models\User;
use App\Services\SmsCreditService;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Schema;
use Tests\DuesTestCase;

class SmsCreditPurchaseTest extends DuesTestCase
{
    private array $collection = [];
    private array $existing = [];
    private array $routes = [];   // url fragment => callable(request) for extra Speso endpoints

    protected function setUp(): void
    {
        parent::setUp();
        Schema::create('users', function ($t) { $t->id(); $t->string('name')->nullable(); $t->string('email')->nullable(); $t->string('password')->nullable(); $t->string('role')->default('admin'); $t->timestamps(); });
        Schema::create('sms_credits', function ($t) { $t->id(); $t->unsignedBigInteger('user_id'); $t->integer('credits')->default(0); $t->decimal('balance', 10, 2)->default(0); $t->timestamps(); });
        Schema::create('sms_pricing', function ($t) { $t->id(); $t->string('name'); $t->text('description')->nullable(); $t->integer('credits'); $t->decimal('price', 10, 2); $t->decimal('bonus_credits', 5, 2)->default(0); $t->boolean('is_active')->default(true); $t->integer('sort_order')->default(0); $t->timestamps(); });
        Schema::create('sms_credit_transactions', function ($t) {
            $t->id(); $t->unsignedBigInteger('user_id'); $t->string('type'); $t->integer('credits'); $t->decimal('amount', 10, 2)->nullable();
            $t->string('description')->nullable(); $t->string('paystack_reference')->nullable(); $t->string('paystack_transaction_id')->nullable();
            $t->string('payment_order_id')->nullable()->unique(); $t->string('speso_reference')->nullable(); $t->string('payment_network')->nullable();
            $t->string('payment_mobile')->nullable(); $t->timestamp('payment_requested_at')->nullable(); $t->string('status')->default('pending');
            $t->text('metadata')->nullable(); $t->timestamps();
        });

        Http::fake(function ($request) {
            foreach ($this->routes as $fragment => $handler) {
                if (str_contains($request->url(), $fragment)) {
                    return $handler($request);
                }
            }
            if ($request->method() === 'GET' && str_contains($request->url(), '/collections/')) {
                return Http::response($this->collection);
            }

            return Http::response(['success' => true]);
        });
    }

    private function user(): User
    {
        return User::forceCreate(['name' => 'Admin', 'email' => 'a@x.test', 'password' => 'x', 'role' => 'admin']);
    }

    private function sign(string $body): string
    {
        $t = time();

        return "t={$t},v1=" . hash_hmac('sha256', "{$t}.{$body}", 'whsec_test');
    }

    private function callWebhook(array $payload, bool $signed = true)
    {
        $body = json_encode($payload);
        $server = ['CONTENT_TYPE' => 'application/json'] + ($signed ? ['HTTP_X_SPESO_SIGNATURE' => $this->sign($body)] : []);

        return $this->call('POST', '/webhooks/speso', [], [], [], $server, $body);
    }

    public function test_get_link_creates_an_open_amount_link_once_then_reuses_it(): void
    {
        $this->withoutMiddleware();
        $user = $this->user();
        $this->actingAs($user);
        $created = 0;
        $this->routes = ['/payment-links' => function ($r) use (&$created, $user) {
            if ($r->method() === 'POST') {
                $created++;
                $this->assertSame('SMSTOPUP-' . $user->id, $r['order_id']);
                $this->assertArrayNotHasKey('amount', $r->data());   // open amount: the payer chooses
                $link = ['order_id' => $r['order_id'], 'status' => 'active', 'pay_url' => 'https://pay.speso.co/ABC'];
                $this->existing = [$link];

                return Http::response(['success' => true, 'data' => $link]);
            }

            return Http::response(['success' => true, 'data' => $this->existing ?? []]);
        }];

        $this->postJson(route('message.credits.link'))->assertOk()->assertJson(['status' => true, 'url' => 'https://pay.speso.co/ABC']);
        $this->postJson(route('message.credits.link'))->assertOk()->assertJson(['url' => 'https://pay.speso.co/ABC']);
        $this->assertSame(1, $created);
    }

    public function test_paid_link_credits_the_user_once_at_the_configured_rate(): void
    {
        $user = $this->user();
        $p = ['order_id' => 'SMSTOPUP-' . $user->id, 'speso_reference' => 'PAY-1', 'status' => 'completed', 'amount' => 25.5];

        $this->callWebhook($p, false)->assertStatus(401);
        $this->callWebhook($p)->assertOk();
        $this->callWebhook($p)->assertOk();                          // Speso retries: must not credit twice
        $this->assertSame(255, SmsCredit::where('user_id', $user->id)->value('credits'));   // 25.50 x 10
        $this->assertSame(1, SmsCreditTransaction::where('user_id', $user->id)->count());

        $this->callWebhook(['speso_reference' => 'PAY-2', 'status' => 'completed', 'amount' => 10] + ['order_id' => 'SMSTOPUP-' . $user->id])->assertOk();
        $this->assertSame(355, SmsCredit::where('user_id', $user->id)->value('credits'));
    }

    public function test_failed_or_unknown_user_payments_credit_nothing(): void
    {
        $user = $this->user();
        $this->callWebhook(['order_id' => 'SMSTOPUP-' . $user->id, 'speso_reference' => 'PAY-F', 'status' => 'failed', 'amount' => 20])->assertOk();
        $this->callWebhook(['order_id' => 'SMSTOPUP-9999', 'speso_reference' => 'PAY-G', 'status' => 'completed', 'amount' => 20])->assertOk();
        $this->assertSame(0, SmsCreditTransaction::count());
    }

    public function test_admin_can_register_and_list_sender_ids_with_wallet(): void
    {
        $this->withoutMiddleware();
        $this->actingAs($this->user());
        $this->routes = [
            '/sender-ids' => fn ($r) => $r->method() === 'POST'
                ? Http::response(['success' => true, 'message' => 'Sender ID submitted for approval.', 'sender_id' => 'USTED', 'status' => 'pending'])
                : Http::response(['success' => true, 'data' => [['sender_id' => 'USTED', 'status' => 'approved']]]),
            '/wallet' => fn () => Http::response(['success' => true, 'data' => ['sms_wallet' => ['balance' => 150.5, 'currency' => 'GHS']]]),
        ];

        $this->postJson(route('message.credits.sender-ids.store'), ['sender_id' => 'WAYTOOLONGNAME'])->assertStatus(422);
        $this->postJson(route('message.credits.sender-ids.store'), ['sender_id' => 'USTED'])->assertOk()->assertJson(['status' => true, 'state' => 'pending']);
        $this->getJson(route('message.credits.sender-ids'))->assertOk()
            ->assertJsonPath('sender_ids.0.status', 'approved')->assertJsonPath('wallet.balance', 150.5);
    }
}
