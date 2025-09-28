<?php

namespace App\Events;

use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PresenceChannel;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;
use App\Models\Order;
use App\Contracts\ShouldBroadcastNow;
use App\Traits\BroadcastsNow;

class NewOrder implements ShouldBroadcast, ShouldBroadcastNow
{
    use Dispatchable, InteractsWithSockets, SerializesModels, BroadcastsNow;

    public $order;
    public $message;
    public $broadcastingImmediately = false;

    /**
     * Create a new event instance.
     */
    public function __construct(Order $order)
    {
        $this->order = $order;
        
        // Preparamos los datos de la notificación
        $this->message = [
            'title' => '¡Nuevo pedido!',
            'body' => 'Se ha recibido un nuevo pedido #' . $order->order_number . ' por $' . number_format($order->total_amount, 2),
            'time' => now()->format('H:i:s'),
            'sound' => 'ding.mp3', // Sonido distintivo para pedidos nuevos
            'type' => 'new_order',
            'order_id' => $order->id,
            'restaurant_id' => $order->restaurant_id,
            'user_id' => $order->user_id
        ];
        
        // Registramos que se envió la notificación
        \Illuminate\Support\Facades\Log::info('Notificación de nuevo pedido enviada', [
            'order_id' => $order->id,
            'restaurant_id' => $order->restaurant_id,
            'broadcasting_immediately' => $this->broadcastingImmediately
        ]);
        
        // Si no estamos en consola, intentar transmitir inmediatamente
        if (!app()->runningInConsole()) {
            $this->broadcastingImmediately = true;
        }
    }
    
    /**
     * Transmitir el evento inmediatamente sin encolarlo
     */
    public function broadcastNow()
    {
        $this->broadcastingImmediately = true;
        \Illuminate\Support\Facades\Log::info('Transmitiendo notificación de pedido INMEDIATAMENTE', [
            'order_id' => $this->order->id,
            'order_number' => $this->order->order_number
        ]);
        
        // Transmitir manualmente a todos los canales configurados
        $broadcaster = app(\Illuminate\Contracts\Broadcasting\Factory::class)->connection();
        foreach ($this->broadcastOn() as $channel) {
            $broadcaster->broadcast(
                [$channel], 
                $this->broadcastAs(), 
                $this->broadcastWith()
            );
        }
        
        return true;
    }

    /**
     * Get the channels the event should broadcast on.
     *
     * @return array<int, \Illuminate\Broadcasting\Channel>
     */
    public function broadcastOn(): array
    {
        // Transmitir a múltiples canales según los involucrados
        $channels = [
            // Añadir el canal público de prueba para que sea visible en la herramienta de prueba
            new Channel('test-channel'),
            // Canal para el restaurante (privado para ese restaurante específico)
            new PrivateChannel('private-restaurant-notifications.' . $this->order->restaurant_id),
            // Canal para admins
            new PrivateChannel('private-admin-notifications')
        ];
        
        \Illuminate\Support\Facades\Log::info('Canales de transmisión para nuevo pedido:', [
            'test_channel' => 'test-channel',
            'restaurant_channel' => 'private-restaurant-notifications.' . $this->order->restaurant_id,
            'admin_channel' => 'private-admin-notifications'
        ]);
        
        return $channels;
    }

    /**
     * The event's broadcast name.
     */
    public function broadcastAs(): string
    {
        return 'order.new';
    }

    public function broadcastWith()
    {
        return $this->message;
    }
} 