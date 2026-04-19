<?php

use Illuminate\Support\Facades\Schedule;
use App\Jobs\ProcessBillingCyclesJob;
use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote')->hourly();

// Add this line to schedule your new Master Job!
Schedule::job(new ProcessBillingCyclesJob)->dailyAt('00:01');
