<?php

namespace App\Console;

use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Foundation\Console\Kernel as ConsoleKernel;

class Kernel extends ConsoleKernel
{
    protected $commands = [
        \App\Console\Commands\CheckExpiredPayments::class,  // GANTI NAMA COMMANDNYA
    ];

// app/Console/Kernel.php
protected function schedule(Schedule $schedule)
{
    $schedule->command('payments:check-expired')->everyFiveMinutes();
}

    protected function commands()
    {
        $this->load(__DIR__.'/Commands');

        require base_path('routes/console.php');
    }
    
}