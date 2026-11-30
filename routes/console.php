<?php

use Illuminate\Support\Facades\Schedule;

// Shared hosting (netcup) has no long-running worker: process queued mails
// once per minute via the scheduler cronjob (see deploy.sh).
Schedule::command('queue:work --stop-when-empty --tries=3 --max-time=50')
    ->everyMinute()
    ->withoutOverlapping();
