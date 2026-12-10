<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

// Auto-expire hero slides based on end_date
Schedule::call(function () {
    \App\Models\HeroSlide::whereNotNull('end_date')
        ->where('end_date', '<', now()->toDateString())
        ->where('is_active', true)
        ->update(['is_active' => false]);
})->daily();
