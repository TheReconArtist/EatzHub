<?php

namespace App\Console;

use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Foundation\Console\Kernel as ConsoleKernel;

class Kernel extends ConsoleKernel
{
    /**
     * The Artisan commands provided by your application.
     *
     * @var array
     */
    protected $commands = [
        Commands\SeedRestaurants::class,
        Commands\TestNotification::class,
        Commands\TestOrderNotification::class,
        Commands\QueueProcessor::class,
    ];

    /**
     * Define the application's command schedule.
     */
    protected function schedule(Schedule $schedule): void
    {
        // Ejecutar el procesador de cola cada minuto para asegurar que las notificaciones se entreguen
        $schedule->command('queue:auto-process')
            ->everyMinute()
            ->withoutOverlapping()
            ->runInBackground()
            ->appendOutputTo(storage_path('logs/queue-processor.log'));
            
        // Limpiar trabajos fallidos cada día
        $schedule->command('queue:prune-failed --hours=24')
            ->daily();
    }

    /**
     * Register the commands for the application.
     */
    protected function commands(): void
    {
        $this->load(__DIR__.'/Commands');

        require base_path('routes/console.php');
    }
} 