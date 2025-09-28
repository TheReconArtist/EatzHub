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

class OrderApproved implements ShouldBroadcast
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public $order;
    public $message;

    /**
     * Create a new event instance.
     */
    public function __construct(Order $order)
    {
        $this->order = $order;
        
        // Preparar mensaje de notificación
        $this->message = [
            'title' => '✅ Orden Aprobada',
            'body' => "La orden #{$order->order_number} ha sido aprobada y el pago está siendo procesado.",
            'time' => now()->format('H:i:s'),
            'sound' => 'ding.mp3',
            'type' => 'order_approved',
            'order_id' => $order->id,
            'order_number' => $order->order_number,
            'restaurant_name' => $order->restaurant->name ?? 'N/A',
            'customer_name' => $order->user->name ?? 'N/A',
            'total_amount' => $order->total_amount,
        ];
        
        \Illuminate\Support\Facades\Log::info('Evento OrderApproved disparado', [
            'order_id' => $order->id,
            'order_number' => $order->order_number,
            'approved_by' => $order->approved_by,
        ]);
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
            // Canal privado para el cliente
            new PrivateChannel('private-customer-notifications.' . $this->order->user_id),
            // Canal privado para administradores
            new PrivateChannel('private-admin-notifications'),
        ];
    }

    /**
     * The event's broadcast name.
     */
    public function broadcastAs(): string
    {
        return 'order.approved';
    }

    /**
     * Get the data to broadcast.
     */
    public function broadcastWith(): array
    {
        return [
            'message' => $this->message,
            'order' => [
                'id' => $this->order->id,
                'order_number' => $this->order->order_number,
                'status' => $this->order->status,
                'total_amount' => $this->order->total_amount,
                'approved_at' => $this->order->approved_at,
            ]
        ];
    }
}
