<?php

namespace App\Events;

use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PresenceChannel;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;
use App\Models\User;
use App\Models\Restaurant;

class RestaurantRegistered implements ShouldBroadcast
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public $user;
    public $restaurant;
    public $message;

    /**
     * Create a new event instance.
     */
    public function __construct(User $user, Restaurant $restaurant)
    {
        $this->user = $user;
        $this->restaurant = $restaurant;
        
        // Preparamos los datos de la notificación
        $this->message = [
            'title' => 'Nuevo restaurante registrado',
            'body' => 'El restaurante "' . $restaurant->name . '" se ha registrado exitosamente',
            'time' => now()->format('H:i:s'),
            'sound' => 'notification.mp3',
            'type' => 'restaurant_registered',
            'user_id' => $user->id,
            'restaurant_id' => $restaurant->id,
            'user_role' => $user->role,
            'restaurant_name' => $restaurant->name,
            'owner_name' => $user->name,
            'restaurant_email' => $restaurant->email
        ];
        
        // Registramos que se envió la notificación
        \Illuminate\Support\Facades\Log::info('Notificación de restaurante registrado enviada', [
            'user_id' => $user->id,
            'restaurant_id' => $restaurant->id,
            'restaurant_name' => $restaurant->name,
            'owner_name' => $user->name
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
            // Canal para administradores
            new PrivateChannel('private-admin-notifications'),
            // Canal para el usuario registrado
            new PrivateChannel('private-user-notifications.' . $this->user->id)
        ];
    }

    /**
     * The event's broadcast name.
     */
    public function broadcastAs(): string
    {
        return 'restaurant.registered';
    }
    
    /**
     * Get the data to broadcast.
     */
    public function broadcastWith()
    {
        return $this->message;
    }
} 