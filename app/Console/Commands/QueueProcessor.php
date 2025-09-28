<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;

class QueueProcessor extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'queue:auto-process {--daemon} {--max-jobs=0} {--sleep=3}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Procesa automáticamente la cola de trabajos en segundo plano';

    /**
     * Variable para controlar la ejecución
     */
    protected $shouldContinue = true;

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $daemon = $this->option('daemon');
        $maxJobs = (int)$this->option('max-jobs');
        $sleep = (int)$this->option('sleep');
        
        // Configurar señales para detener el proceso correctamente
        if (extension_loaded('pcntl')) {
            pcntl_signal(SIGTERM, [$this, 'shutdown']);
            pcntl_signal(SIGINT, [$this, 'shutdown']);
        }
        
        // Modo daemon continuo
        if ($daemon) {
            $this->info('Iniciando procesador de cola en modo daemon');
            $this->processDaemon($sleep);
        } else {
            // Modo por lotes (procesar un número específico de trabajos)
            $this->info('Procesando trabajos en cola...');
            $this->processJobs($maxJobs);
        }
        
        return 0;
    }
    
    /**
     * Procesar cola en modo daemon
     */
    protected function processDaemon($sleep)
    {
        // Mostrar información inicial
        $this->info('Usando conexión de cola: ' . config('queue.default'));
        $this->info('Intervalo de escaneo: ' . $sleep . ' segundos');
        $this->info('Presiona Ctrl+C para detener');
        
        // Tiempo de inicio
        $startTime = now();
        $lastJobsCount = 0;
        $processedJobs = 0;
        
        // Iniciar bucle continuo
        while ($this->shouldContinue) {
            // Verificar si hay trabajos pendientes
            $pendingJobs = DB::table('jobs')->count();
            
            if ($pendingJobs > 0) {
                // Si el número de trabajos ha cambiado, mostrar mensaje
                if ($pendingJobs !== $lastJobsCount) {
                    $this->info('Trabajos pendientes: ' . $pendingJobs);
                    $lastJobsCount = $pendingJobs;
                }
                
                try {
                    // Procesar un lote de trabajos (máximo 10 por iteración)
                    $this->line('Procesando lote de trabajos...');
                    Artisan::call('queue:work', [
                        '--stop-when-empty' => true,
                        '--max-jobs' => 10,
                        '--queue' => 'default',
                        '--quiet' => true
                    ]);
                    
                    // Incrementar contador
                    $processed = min(10, $pendingJobs);
                    $processedJobs += $processed;
                    
                    $this->info("Lote procesado - $processed trabajos completados");
                    
                    // Resumen periódico cada 100 trabajos
                    if ($processedJobs % 100 === 0) {
                        $runtime = now()->diffInMinutes($startTime);
                        $this->info("Resumen: $processedJobs trabajos procesados en $runtime minutos");
                    }
                } catch (\Exception $e) {
                    $this->error('Error al procesar trabajos: ' . $e->getMessage());
                    Log::error('Error en QueueProcessor: ' . $e->getMessage(), [
                        'exception' => $e
                    ]);
                    
                    // Esperar antes de reintentar en caso de error
                    sleep($sleep * 2);
                }
            } else {
                // No hay trabajos, mostrar punto para indicar actividad
                $this->output->write('.');
            }
            
            // Procesar señales si está disponible pcntl
            if (extension_loaded('pcntl')) {
                pcntl_signal_dispatch();
            }
            
            // Esperar antes de la próxima verificación
            sleep($sleep);
        }
        
        // Mensaje de finalización
        $runtime = now()->diffInMinutes($startTime);
        $this->info("\nProcesamiento terminado - $processedJobs trabajos procesados en $runtime minutos");
    }
    
    /**
     * Procesar un número específico de trabajos
     */
    protected function processJobs($maxJobs)
    {
        $options = ['--stop-when-empty' => true];
        
        // Si se especifica un número máximo, limitarlo
        if ($maxJobs > 0) {
            $options['--max-jobs'] = $maxJobs;
            $this->info("Procesando hasta $maxJobs trabajos...");
        } else {
            $this->info("Procesando todos los trabajos pendientes...");
        }
        
        // Ejecutar queue:work con las opciones adecuadas
        Artisan::call('queue:work', $options);
        
        // Mostrar salida
        $output = Artisan::output();
        $this->info($output);
        
        // Verificar si quedan trabajos
        $pendingJobs = DB::table('jobs')->count();
        $this->info("Procesamiento completado. Trabajos pendientes: $pendingJobs");
    }
    
    /**
     * Manejar señal de apagado
     */
    public function shutdown()
    {
        $this->shouldContinue = false;
        $this->info("\nRecibida señal de terminación. Finalizando procesamiento...");
    }
}
