<?php

namespace App\Console\Commands;

use App\Models\DuesInvoice;
use App\Services\DuesService;
use Illuminate\Console\Command;

class ReconcileSpesoPayments extends Command
{
    protected $signature = 'speso:reconcile {--limit=200}';

    protected $description = 'Settle dues whose Speso callback never arrived; free up prompts nobody answered';

    public function handle(DuesService $dues): int
    {
        $stats = ['paid' => 0, 'awaiting' => 0, 'pending' => 0, 'unreachable' => 0, 'reset' => 0];
        $timeout = (int) config('services.speso.prompt_timeout', 30);

        DuesInvoice::where('status', 'awaiting')->where('payment_requested_at', '<=', now()->subMinute())
            ->orderBy('id')->limit((int) $this->option('limit'))->get()
            ->each(function (DuesInvoice $i) use ($dues, &$stats, $timeout) {
                $state = $dues->verify($i);
                isset($stats[$state]) && $stats[$state]++;
                if ($state === 'awaiting' && $i->fresh()->payment_requested_at->lte(now()->subMinutes($timeout))) {
                    $i->update(['status' => 'pending']);
                    \App\Models\PaymentAttempt::expire($i->payment_order_id);
                    $stats['reset']++;
                }
            });

        \App\Models\DuesCreditTopup::where('status', 'awaiting')->where('payment_requested_at', '<=', now()->subMinute())->orderBy('id')->limit((int) $this->option('limit'))->get()
            ->each(function ($t) use ($timeout, &$stats) {
                $state = app(\App\Services\DuesCreditService::class)->verify($t);
                $state === 'completed' && $stats['paid']++;
                if ($state === 'awaiting' && $t->fresh()->payment_requested_at->lte(now()->subMinutes($timeout))) {
                    $t->update(['status' => 'failed']);
                    \App\Models\PaymentAttempt::expire($t->payment_order_id);
                    $stats['reset']++;
                }
            });

        $this->info(collect($stats)->map(fn ($n, $k) => "{$k}: {$n}")->implode(', '));

        return self::SUCCESS;
    }
}
