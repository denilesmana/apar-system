<?php

use Illuminate\Support\Facades\Schedule;

Schedule::command('apar:reminder')->dailyAt('07:00');
