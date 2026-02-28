<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Support\Facades\Artisan;

/**
 * Windows/IIS'te "Unable to launch a new process" hatası alındığında
 * schedule:run yerine bu komutu kullanın. Zamanlanmış görevleri alt süreç
 * açmadan (Process) aynı PHP sürecinde çalıştırır.
 *
 * Plesk/Windows görevi: her dakika
 *   php artisan schedule:run-inline
 */
class RunScheduledTasksInline extends Command
{
    protected $signature = 'schedule:run-inline';
    protected $description = 'Run due scheduled commands in-process (no subprocess; for Windows/IIS)';

    public function handle(Schedule $schedule): int
    {
        $dueEvents = $schedule->dueEvents($this->laravel);
        $ran = 0;

        foreach ($dueEvents as $event) {
            if (! $event->filtersPass($this->laravel)) {
                continue;
            }

            $commandName = $this->parseArtisanCommand($event->command);
            if ($commandName === null) {
                $this->warn("Skipping non-artisan event: " . substr($event->command, 0, 60) . '…');
                continue;
            }

            $this->info("Running: {$commandName}");
            try {
                Artisan::call($commandName);
                $ran++;
            } catch (\Throwable $e) {
                $this->error("Failed {$commandName}: " . $e->getMessage());
                report($e);
            }
        }

        if ($ran === 0) {
            $this->comment('No scheduled commands were due.');
        } else {
            $this->info("Ran {$ran} command(s).");
        }

        return Command::SUCCESS;
    }

    /**
     * Extract "artisan <command>" part from full shell command.
     * e.g. "C:\php\php.exe artisan posts:publish" -> "posts:publish"
     */
    private function parseArtisanCommand(string $fullCommand): ?string
    {
        if (preg_match('/\bartisan\s+([^\s>|&]+)/', $fullCommand, $m)) {
            return trim($m[1]);
        }
        return null;
    }
}
