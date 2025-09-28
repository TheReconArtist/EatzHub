<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Order;
use App\Events\NewOrder;
use Illuminate\Support\Facades\Log;

class TestOrderNotification extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'test:order-notification {order_id?}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Prueba las notificaciones de pedidos';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $orderId = $this->argument('order_id');
        
        try {
            if ($orderId) {
                $order = Order::findOrFail($orderId);
                $this->info("Enviando notificación para pedido #$order->order_number (ID: $order->id)");
            } else {
                // Si no se proporciona un ID, obtener el último pedido
                $order = Order::latest()->first();
                if (!$order) {
                    $this->error('No hay pedidos en el sistema para probar');
                    return 1;
                }
                $this->info("Enviando notificación para el último pedido #$order->order_number (ID: $order->id)");
            }
            
            // Disparar el evento de nuevo pedido
            event(new NewOrder($order));
            
            // Verificar configuración de broadcasting
            $this->info('Configuración de Pusher:');
            $this->info('PUSHER_APP_ID: ' . config('broadcasting.connections.pusher.app_id'));
            $this->info('PUSHER_APP_KEY: ' . config('broadcasting.connections.pusher.key'));
            $this->info('PUSHER_APP_CLUSTER: ' . config('broadcasting.connections.pusher.options.cluster'));
            
            $this->info('✓ Evento enviado correctamente. Verifica los canales de Pusher.');
            
            Log::info('Prueba de notificación enviada manualmente', [
                'order_id' => $order->id,
                'order_number' => $order->order_number,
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