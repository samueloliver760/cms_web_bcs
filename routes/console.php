<?php

use Illuminate\Support\Facades\Schedule;

Schedule::command('competition:deactivate-expired')
    ->dailyAt('00:00');
