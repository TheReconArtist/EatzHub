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
use Illuminate\Support\Facades\Log;

class OrderStatusChanged implements ShouldBroadcast, ShouldBroadcastNow
{
    use Dispatchable, InteractsWithSockets, SerializesModels, BroadcastsNow;

    public $order;
    public $oldStatus;
    public $newStatus;
    public $message;

    /**
     * Create a new event instance.
     * 
     * @param App\Models\Order $order La orden que cambió de estado
     * @param string $oldStatus El estado anterior (opcional)
     * @param string|null $newStatus El nuevo estado (opcional, se toma de $order->status si no se proporciona)
     */
    public function __construct(Order $order, $oldStatus = null, $newStatus = null)
    {
        $this->order = $order;
        $this->oldStatus = $oldStatus;
        $this->newStatus = $newStatus ?? $order->status;
        
        Log::info('OrderStatusChanged construido con:', [
            'order_id' => $order->id,
            'old_status_param' => $oldStatus,
            'new_status_param' => $newStatus,
            'order_status' => $order->status,
            'used_new_status' => $this->newStatus
        ]);
        
        // Preparar datos para la notificación
        $statusLabels = [
            'pending' => 'Pendiente',
            'processing' => 'En preparación',
            'ready' => 'Listo para entrega',
            'in_delivery' => 'En camino',
            'delivered' => 'Entregado',
            'cancelled' => 'Cancelado',
        ];
        
        $newStatusLabel = $statusLabels[$this->newStatus] ?? $this->newStatus;
        
        $this->message = [
            'title' => 'Actualización de pedido #' . $order->order_number,
            'body' => 'El pedido ahora está: ' . $newStatusLabel,
            'time' => now()->format('H:i:s'),
            'sound' => 'notification.mp3',
            'type' => 'order_status',
            'order_id' => $order->id,
            'restaurant_id' => $order->restaurant_id,
            'user_id' => $order->user_id,
            'status' => $this->newStatus
        ];
        
        \Illuminate\Support\Facades\Log::info('Notificación de cambio de estado de pedido', [
            'order_id' => $order->id,
            'old_status' => $oldStatus,
            'new_status' => $this->newStatus,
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
            // Canal para el cliente
            new PrivateChannel('private-user-notifications.' . $this->order->user_id),
            // Canal para el restaurante
            new PrivateChannel('private-restaurant-notifications.' . $this->order->restaurant_id),
            // Canal para administradores
            new PrivateChannel('private-admin-notifications')
        ];
    }

    /**
     * The event's broadcast name.
     */
    public function broadcastAs(): string
    {
        return 'order.status';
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