<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

// Monthly salary summary generation — runs at midnight on the last day of each salary period.
// The command checks the configured salary cycle (salary_month_start_day) to determine timing.
Schedule::command('salary:generate-monthly-summaries')->monthlyOn(1, '00:05');
