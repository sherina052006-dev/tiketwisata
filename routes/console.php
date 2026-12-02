<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

// Otomatis tandai tiket dan booking yang lewat tanggal kunjungan menjadi expired setiap hari
Schedule::command('tickets:expire')->dailyAt('00:05');

