<?php

namespace App\Console\Commands;

use App\Models\DuesPlan;
use App\Services\DuesService;
use Illuminate\Console\Command;

class SendDues extends Command
{
    protected $signature = 'dues:send {--plan= : Only this plan id (ignores the schedule)}';

    protected $description = 'Send dues pay links (email/SMS) for every plan whose send date has arrived';

    public function handle(DuesService $dues): int
    {
        $plans = $this->option('plan') ? DuesPlan::whereKey($this->option('plan'))->get() : DuesPlan::due()->get();
        foreach ($plans as $plan) {
            $s = $dues->sendPlan($plan);
            $this->info("{$plan->name}: {$s['members']} members, {$s['emailed']} emails, {$s['texted']} SMS, {$s['skipped_paid']} already paid");
        }

        return self::SUCCESS;
    }
}
