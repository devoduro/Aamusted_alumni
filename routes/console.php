<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

use Illuminate\Support\Facades\Schedule;

// Pay links go out on each plan's schedule (monthly, quarterly, every 6 months or yearly).
Schedule::command('dues:send')->dailyAt('08:00')->withoutOverlapping()->name('dues-send');
// Speso's callback is the fast path, not a guarantee: sweep for anything it missed.
Schedule::command('speso:reconcile')->everyMinute()->withoutOverlapping()->runInBackground()->name('speso-reconcile');

// Visitor log: keep 180 days of page views.
Schedule::call(fn () => \App\Models\SiteVisit::where('created_at', '<', now()->subDays(180))->delete())->dailyAt('03:00')->name('prune-site-visits');
