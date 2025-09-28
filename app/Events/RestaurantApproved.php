<?php

namespace App\Events;

use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PresenceChannel;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;
use App\Models\Restaurant;

class RestaurantApproved implements ShouldBroadcast
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public $restaurant;
    public $message;

    /**
     * Create a new event instance.
     */
    public function __construct(Restaurant $restaurant)
    {
        $this->restaurant = $restaurant;
        
        // Preparamos los datos de la notificación
        $this->message = [
            'title' => '¡Restaurante aprobado!',
            'body' => 'Tu restaurante "' . $restaurant->name . '" ha sido aprobado y ahora está activo en la plataforma.',
            'time' => now()->format('H:i:s'),
            'sound' => 'bell.mp3',
            'type' => 'restaurant_approved',
            'restaurant_id' => $restaurant->id,
            'user_id' => $restaurant->user_id ?? null
        ];
        
        // Registramos que se envió la notificación
        \Illuminate\Support\Facades\Log::info('Notificación de restaurante aprobado enviada', [
            'restaurant_id' => $restaurant->id,
            'restaurant_name' => $restaurant->name
        ]);
    }

    /**
     * Get the channels the event should broadcast on.
     *
     * @return array<int, \Illuminate\Broadcasting\Channel>
     */
    public function broadcastOn(): array
    {
        $channels = [
            // Canal público para pruebas
            new Channel('test-channel'),
            // Canal para administradores
            new PrivateChannel('private-admin-notifications')
        ];
        
        // Añadir canal para el dueño del restaurante si está disponible
        if ($this->restaurant->user_id) {
            $channels[] = new PrivateChannel('private-user-notifications.' . $this->restaurant->user_id);
        }
        
        return $channels;
    }

    /**
     * The event's broadcast name.
     */
    public function broadcastAs(): string
    {
        return 'restaurant.approved';
    }
} 