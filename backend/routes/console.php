<?php

use Illuminate\Support\Facades\Schedule;

Schedule::command('reminders:dispatch-due')
    ->everyMinute()
    ->withoutOverlapping();
