<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

// Automatically generate payroll on the first day
// of every month at 12:05 AM Indian Standard Time.
Schedule::command('app:generate-monthly-payroll')
    ->monthlyOn(1, '00:05')
    ->timezone('Asia/Kolkata')
    ->withoutOverlapping();
