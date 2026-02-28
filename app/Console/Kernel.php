<?php

namespace App\Console;

use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Foundation\Console\Kernel as ConsoleKernel;

class Kernel extends ConsoleKernel
{
    /**
     * Define the application's command schedule.
     * Windows/IIS: "Unable to launch a new process" alırsanız schedule:run yerine
     *   php artisan schedule:run-inline
     * kullanın (aynı görevde her dakika). Alt süreç açmadan çalışır.
     *
     * @param  \Illuminate\Console\Scheduling\Schedule  $schedule
     * @return void
     */
    protected function schedule(Schedule $schedule)
    {
        $schedule->command('posts:publish')->everyMinute();
        $schedule->command('instagram:refresh-tokens')->daily();
        // Her 15 dk çalıştır: kullanıcıların farklı yayın saatleri (09:00, 10:00 vb.) yakalanır
        $schedule->command('special-days:publish')->everyFifteenMinutes();
        $schedule->command('analytics:fetch')->everySixHours();
        // Her 30 dakikada yeni takipçi tespiti ve karşılama DM'i
        $schedule->command('dm:check-new-followers')->everyThirtyMinutes();
        $schedule->command('daily-content:publish')->everyFifteenMinutes();
    }

    /**
     * Register the commands for the application.
     *
     * @return void
     */
    protected function commands()
    {
        $this->load(__DIR__.'/Commands');

        require base_path('routes/console.php');
    }
}
