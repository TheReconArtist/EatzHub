<?php

namespace App\Observers;

use App\Models\Restaurant;
use App\Events\RestaurantApproved;
use App\Events\RestaurantRejected;
use App\Events\RestaurantSuspended;
use Illuminate\Support\Facades\Log;

class RestaurantObserver
{
    /**
     * Handle the Restaurant "created" event.
     */
    public function created(Restaurant $restaurant): void
    {
        Log::info('RestaurantObserver: Nuevo restaurante creado', [
            'restaurant_id' => $restaurant->id,
            'name' => $restaurant->name
        ]);
        
        // No se envía notificación automática al crear, ya que requiere aprobación
    }

    /**
     * Handle the Restaurant "updated" event.
     */
    public function updated(Restaurant $restaurant): void
    {
        // Detectar cambios en el estado de aprobación
        if ($restaurant->isDirty('is_approved')) {
            $oldStatus = $restaurant->getOriginal('is_approved');
            $newStatus = $restaurant->is_approved;
            
            Log::info('RestaurantObserver: Estado de aprobación actualizado', [
                'restaurant_id' => $restaurant->id,
                'old_status' => $oldStatus,
                'new_status' => $newStatus
            ]);
            
            try {
                if ($newStatus === true) {
                    // Restaurante aprobado
                    event(new RestaurantApproved($restaurant));
                    Log::info('RestaurantObserver: Evento RestaurantApproved disparado');
                } elseif ($newStatus === false && $oldStatus === true) {
                    // Restaurante suspendido/rechazado después de haber sido aprobado
                    event(new RestaurantSuspended($restaurant));
                    Log::info('RestaurantObserver: Evento RestaurantSuspended disparado');
                } elseif ($newStatus === false) {
                    // Restaurante rechazado en la aprobación inicial
                    event(new RestaurantRejected($restaurant));
                    Log::info('RestaurantObserver: Evento RestaurantRejected disparado');
                }
            } catch (\Exception $e) {
                Log::error('RestaurantObserver: Error al disparar evento de cambio de estado', [
                    'error' => $e->getMessage(),
                    'trace' => $e->getTraceAsString()
                ]);
            }
        }
        
        // Aquí se pueden agregar más eventos para otras actualizaciones importantes
        // como cambios en horarios, menú, etc.
    }

    /**
     * Handle the Restaurant "deleted" event.
     */
    public function deleted(Restaurant $restaurant): void
    {
        Log::info('RestaurantObserver: Restaurante eliminado', [
            'restaurant_id' => $restaurant->id,
            'name' => $restaurant->name
        ]);
        
        // Aquí se podrían enviar notificaciones por eliminación si es necesario
    }
} 