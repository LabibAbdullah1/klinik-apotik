<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

// Scheduler Pembatalan Otomatis Akhir Hari (Backup cadangan untuk event MySQL)
Schedule::command('klinik:batal-antrean-harian')
    ->dailyAt('23:59')
    ->appendOutputTo(storage_path('logs/scheduler-batal-antrean.log'));
