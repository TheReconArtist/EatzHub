<?php

namespace App\Traits;

trait BroadcastsNow
{
    /**
     * Indicador de si la transmisión se está realizando inmediatamente
     */
    public $broadcastingImmediately = false;
    
    /**
     * Transmitir el evento inmediatamente sin encolarlo
     */
    public function broadcastNow()
    {
        $this->broadcastingImmediately = true;
        \Illuminate\Support\Facades\Log::info('Transmitiendo evento INMEDIATAMENTE', [
            'event' => get_class($this),
            'message' => $this->message ?? null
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
} 