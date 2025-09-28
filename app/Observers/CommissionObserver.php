<?php

namespace App\Observers;

use App\Models\Order;
use App\Services\TerritorialCommissionService;
use Illuminate\Support\Facades\Log;

class CommissionObserver
{
    protected $commissionService;

    public function __construct(TerritorialCommissionService $commissionService)
    {
        $this->commissionService = $commissionService;
    }

    /**
     * Handle the Order "created" event.
     */
    public function created(Order $order): void
    {
        //
    }

    /**
     * Handle the Order "updated" event.
     */
    public function updated(Order $order): void
    {
        // Procesar comisión cuando la orden se marca como completada
        if ($order->isDirty('status') && $order->status === 'completed') {
            $this->processCommission($order);
        }
    }

    /**
     * Handle the Order "deleted" event.
     */
    public function deleted(Order $order): void
    {
        //
    }

    /**
     * Handle the Order "restored" event.
     */
    public function restored(Order $order): void
    {
        //
    }

    /**
     * Handle the Order "force deleted" event.
     */
    public function forceDeleted(Order $order): void
    {
        //
    }

    /**
     * Procesar comisión para la orden
     */
    private function processCommission(Order $order): void
    {
        try {
            $result = $this->commissionService->processOrderCommission($order);
            
            if ($result['success']) {
                Log::info("Comisión procesada automáticamente", [
                    'order_id' => $order->id,
                    'seller_id' => $result['seller']->id ?? null,
                    'commission_amount' => $result['seller_earnings'],
                    'commission_rate' => $result['commission_rate']
                ]);
            } else {
                Log::warning("No se pudo procesar comisión automáticamente", [
                    'order_id' => $order->id,
                    'reason' => $result['message']
                ]);
            }
        } catch (\Exception $e) {
            Log::error("Error en CommissionObserver", [
                'order_id' => $order->id,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
        }
    }
}
