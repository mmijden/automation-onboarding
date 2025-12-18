<?php

namespace App\Console;

use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Foundation\Console\Kernel as ConsoleKernel;

class Kernel extends ConsoleKernel
{
    protected function schedule(Schedule $schedule): void
    {
        $schedule->command('greenlake:refresh-token')->cron('*/25 * * * *');
        $schedule->command('greenlake:refresh-workspace-token')->cron('*/9 * * * *');
        $schedule->exec('/home/qmmanager/zabbix_check.sh')->everyMinute();
    }

    protected function commands(): void
    {
        $this->load(__DIR__ . '/Commands');
    }
}
