<?php

namespace App\Console;

use App\Jobs\RunJobScraperJob;
use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Foundation\Console\Kernel as ConsoleKernel;

class Kernel extends ConsoleKernel
{
    protected function schedule(Schedule $schedule): void
    {
        // Run scraper hourly
        $schedule->job(new RunJobScraperJob())->hourly();

        // Or daily at 01:00
        // $schedule->job(new RunJobScraperJob())->dailyAt('01:00');
    }

    protected function commands(): void
    {
        $this->load(__DIR__ . '/Commands');

        require base_path('routes/console.php');
    }
}
