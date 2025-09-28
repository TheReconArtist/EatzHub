<?php

namespace App\Contracts;

interface ShouldBroadcastNow
{
    /**
     * Transmitir el evento inmediatamente sin encolarlo
     */
    public function broadcastNow();
} 