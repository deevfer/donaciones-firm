<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;
use App\Services\RecurringDonationProcessor;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

Artisan::command('donations:process-recurrences {--limit=50}', function (RecurringDonationProcessor $processor) {
    $summary = $processor->process((int) $this->option('limit'));

    $this->info(sprintf(
        'Recurrencias procesadas: %d | aprobadas: %d | fallidas: %d | completadas: %d | omitidas: %d',
        $summary['processed'],
        $summary['approved'],
        $summary['failed'],
        $summary['completed'],
        $summary['skipped'],
    ));
})->purpose('Procesa cobros recurrentes vencidos de donaciones mensuales.');

Schedule::command('donations:process-recurrences')
    ->everyMinute()
    ->withoutOverlapping()
    ->runInBackground();
