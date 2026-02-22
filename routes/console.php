<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;

use Illuminate\Support\Facades\Schedule;
use App\Console\Commands\DispatchNewslettersCommand;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

Schedule::command(DispatchNewslettersCommand::class, ['--batch' => 25])
    ->everyMinute()
    ->withoutOverlapping(10)
    ->onOneServer();

