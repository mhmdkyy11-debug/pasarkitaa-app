<?php

use Illuminate\Support\Facades\Schedule;

Schedule::command('pesanan:kedaluwarsa')->everyFiveMinutes();
