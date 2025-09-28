<?php

namespace App\Listeners;

use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;
use App\Models\Notification;
use App\Models\Order;
use App\Models\Restaurant;
use Illuminate\Support\Facades\Log;

class StoreNotification implements ShouldQueue
{
    use InteractsWithQueue;

    /**
     * Create the event listener.
     */
    public function __construct()
    {
    }

    /**
     * Handle the event.
     */
    public function handle($event): void
    {
        // Solo procesamos eventos que implementen ShouldBroadcast y tengan una propiedad message
        if (!method_exists($event, 'broadcastAs') || !isset($event->message)) {
            return;
        }
        
        $type = $event->broadcastAs();
        
        // SOLUCIÓN: Excluir restaurant.registered ya que el controlador maneja el envío directo
        if ($type === 'restaurant.registered') {
            Log::info('Evento restaurant.registered excluido del listener StoreNotification');
            return;
        }

        try {
            $data = $event->message;
            
            // Determinar el tipo de notificación y la URL basada en el tipo
            $url = $this->generateUrl($type, $data);
            
            // Crear la notificación en la base de datos
            Notification::create([
                'user_id' => $data['user_id'] ?? null,
                'restaurant_id' => $data['restaurant_id'] ?? null,
                'title' => $data['title'] ?? 'Notificación',
                'body' => $data['body'] ?? 'Has recibido una notificación',
                'type' => $type,
                'data' => $data,
                'url' => $url,
                'sound' => $data['sound'] ?? null,
                'source_type' => $this->getSourceType($type),
                'source_id' => $this->getSourceId($type, $data),
            ]);
            
            Log::info('Notificación almacenada en base de datos', [
                'type' => $type,
                'user_id' => $data['user_id'] ?? null,
                'restaurant_id' => $data['restaurant_id'] ?? null,
            ]);
        
        } catch (\Exception $e) {
            Log::error('Error al almacenar notificación en base de datos', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
        }
    }

    /**
     * Generar URL según el tipo de notificación
     */
    protected function generateUrl($type, $data)
    {
        switch ($type) {
            case 'order.new':
            case 'order.approved':
            case 'order.status':
            case 'order.cancelled':
            case 'order.completed':
                if (isset($data['order_id'])) {
                    return route('restaurant.orders.show', $data['order_id']);
                }
                return route('restaurant.orders.index');
                
            case 'restaurant.approved':
            case 'restaurant.rejected':
                return route('restaurant.dashboard');
                
            case 'user.registered':
                return route('admin.users.index');
                
            default:
                return route('dashboard');
        }
    }

    /**
     * Obtener el tipo de fuente según el tipo de notificación
     */
    protected function getSourceType($type)
    {
        if (str_starts_with($type, 'order.')) {
            return 'order';
        } elseif (str_starts_with($type, 'restaurant.')) {
            return 'restaurant';
        } elseif (str_starts_with($type, 'user.')) {
            return 'user';
        }
        
        return 'general';
    }

    /**
     * Obtener el ID de la fuente según el tipo
     */
    protected function getSourceId($type, $data)
    {
        if (str_starts_with($type, 'order.') && isset($data['order_id'])) {
            return $data['order_id'];
        } elseif (str_starts_with($type, 'restaurant.') && isset($data['restaurant_id'])) {
            return $data['restaurant_id'];
        } elseif (str_starts_with($type, 'user.') && isset($data['user_id'])) {
            return $data['user_id'];
        }
        
        return null;
    }
} 