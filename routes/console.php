<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

// Scheduled command otomatis pukul 16.00 WIB untuk menyelesaikan status izin DISETUJUI secara bersyarat
Schedule::command('perizinan:auto-selesai')
    ->dailyAt('16:00')
    ->timezone('Asia/Jakarta');
