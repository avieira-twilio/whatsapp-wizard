<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

// Poll Twilio every 15 minutes for template approval status updates.
// On HostGator shared hosting, wire this up in cPanel as:
//   */15 * * * * php /home/cpanelusername/public_html/artisan schedule:run >> /dev/null 2>&1
Schedule::command('app:poll-template-statuses')->everyFifteenMinutes();
