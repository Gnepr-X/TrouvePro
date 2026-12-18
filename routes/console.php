<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

// Marque les abonnements échus comme expirés, toutes les heures
Schedule::command('abonnements:expirer')->hourly()->withoutOverlapping();