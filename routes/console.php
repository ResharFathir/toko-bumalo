<?php

use App\Services\RestockNotifier;
use App\Services\Store;
use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

Schedule::call(fn () => Store::expire())->everyMinute();

Schedule::call(fn () => app(RestockNotifier::class)->send())->name('stock-alerts')->everyFiveMinutes()->withoutOverlapping();
