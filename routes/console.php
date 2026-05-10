<?php

use Illuminate\Support\Facades\Schedule;

// Daily: flag visits that have a follow_up_date of today as a reminder
// (Add notification logic here in the future)
Schedule::command('inspire')->hourly();
