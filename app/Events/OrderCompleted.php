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

class OrderCompleted implements ShouldBroadcast, ShouldBroadcastNow
{
    use Dispatchable, InteractsWithSockets, SerializesModels, BroadcastsNow;

    public $order;
    public $message;

    /**
     * Create a new event instance.
     */
    public function __construct(Order $order)
    {
        $this->order = $order;
        
        // Preparamos los datos de la notificación
        $this->message = [
            'title' => '¡Pedido entregado!',
            'body' => 'El pedido #' . $order->order_number . ' ha sido entregado. ¡Buen provecho!',
            'time' => now()->format('H:i:s'),
            'sound' => 'bell.mp3', // Sonido alegre para entregas
            'type' => 'order_completed',
            'order_id' => $order->id,
            'restaurant_id' => $order->restaurant_id,
            'user_id' => $order->user_id,
            'ask_review' => true // Solicitar valoración
        ];
        
        // Registramos que se envió la notificación
        \Illuminate\Support\Facades\Log::info('Notificación de pedido completado enviada', [
            'order_id' => $order->id,
            'restaurant_id' => $order->restaurant_id,
            'user_id' => $order->user_id,
            'broadcasting_immediately' => $this->broadcastingImmediately
        ]);
        
        // Si no estamos en consola, intentar transmitir inmediatamente
        if (!app()->runningInConsole()) {
            $this->broadcastingImmediately = true;
        }
    }

    /**
     * Get the channels the event should broadcast on.
     *
     * @return array<int, \Illuminate\Broadcasting\Channel>
     */
    public function broadcastOn(): array
    {
        return [
            // Canal público para pruebas
            new Channel('test-channel'),
            // Canal para el cliente - principal destinatario
            new PrivateChannel('private-user-notifications.' . $this->order->user_id),
            // Canal para el restaurante - para registro
            new PrivateChannel('private-restaurant-notifications.' . $this->order->restaurant_id),
            // Canal para administradores - para monitoreo
            new PrivateChannel('private-admin-notifications')
        ];
    }

    /**
     * The event's broadcast name.
     */
    public function broadcastAs(): string
    {
        return 'order.completed';
    }
    
    /**
     * Get the data to broadcast.
     *
     * @return array
     */
    public function broadcastWith()
    {
        return $this->message;
    }
} 