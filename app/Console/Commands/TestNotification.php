<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Events\TestNotification as TestEvent;
use Illuminate\Support\Facades\Log;

class TestNotification extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'test:notification {message?}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Envía una notificación de prueba para verificar broadcasting';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $message = $this->argument('message');
        
        try {
            // Mensaje personalizado o mensaje por defecto
            if ($message) {
                $eventData = [
                    'title' => 'Notificación de prueba',
                    'body' => $message,
                    'time' => now()->format('H:i:s'),
                    'sound' => 'ping.mp3',
                    'type' => 'test',
                ];
            } else {
                $eventData = null; // Usará el mensaje por defecto en el constructor
            }
            
            // Disparar evento de prueba
            event(new TestEvent($eventData));
            
            // Verificar configuración de broadcasting
            $this->info('Configuración de Pusher:');
            $this->info('PUSHER_APP_ID: ' . config('broadcasting.connections.pusher.app_id'));
            $this->info('PUSHER_APP_KEY: ' . config('broadcasting.connections.pusher.key'));
            $this->info('PUSHER_APP_CLUSTER: ' . config('broadcasting.connections.pusher.options.cluster'));
            
            $this->info('✓ Notificación de prueba enviada correctamente al canal test-channel');
            $this->info('   Evento: notification.test');
            
            Log::info('Notificación de prueba enviada manualmente', [
                'message' => $message,
                'test_command' => true
            ]);
            
            return 0;
        } catch (\Exception $e) {
            $this->error('Error al enviar la notificación: ' . $e->getMessage());
            Log::error('Error en comando de prueba de notificaciones', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            return 1;
        }
    }
}
