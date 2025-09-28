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

class UserRegistered implements ShouldBroadcast
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public $user;
    public $message;

    /**
     * Create a new event instance.
     */
    public function __construct(User $user)
    {
        $this->user = $user;
        
        // Preparamos los datos de la notificación
        $role = $user->role === 'restaurant' ? 'restaurante' : 'cliente';
        
        $this->message = [
            'title' => 'Nuevo registro',
            'body' => 'Se ha registrado un nuevo ' . $role . ': ' . $user->name,
            'time' => now()->format('H:i:s'),
            'sound' => 'notification.mp3',
            'type' => 'user_registered',
            'user_id' => $user->id,
            'user_role' => $user->role
        ];
        
        // Registramos que se envió la notificación
        \Illuminate\Support\Facades\Log::info('Notificación de nuevo usuario registrado enviada', [
            'user_id' => $user->id,
            'user_name' => $user->name,
            'user_role' => $user->role
        ]);
    }

    /**
     * Get the channels the event should broadcast on.
     *
     * @return array<int, \Illuminate\Broadcasting\Channel>
     */
    public function broadcastOn(): array
    {
        // Solo enviar a administradores
        return [
            // Canal público para pruebas
            new Channel('test-channel'),
            // Canal para administradores
            new PrivateChannel('private-admin-notifications')
        ];
    }

    /**
     * The event's broadcast name.
     */
    public function broadcastAs(): string
    {
        return 'user.registered';
    }
} 