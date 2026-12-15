<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

Schedule::command('directory:verify-links')->hourly()->withoutOverlapping();
Schedule::command('directory:check-operational-alerts')->hourly()->withoutOverlapping();
Schedule::command('directory:expire-featured-placements')->hourly()->withoutOverlapping();
Schedule::command('directory:dispatch-scheduled-telegram-posts')->everyMinute()->withoutOverlapping();
Schedule::command('directory:dispatch-telegram-post-campaigns')->everyMinute()->withoutOverlapping()->onOneServer();
