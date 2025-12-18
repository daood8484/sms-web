<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

// Run failed jobs retry daily at 1 AM
Schedule::command('queue:retry all')
    ->dailyAt('14:45')
    ->timezone('Asia/Karachi');

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');
