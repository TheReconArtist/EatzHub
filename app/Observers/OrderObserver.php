<?php

namespace App\Observers;

use App\Models\Order;
use App\Models\ShipdayEarning;
use App\Events\NewOrder;
use App\Events\OrderStatusChanged;
use App\Events\OrderCancelled;
use App\Events\OrderCompleted;
use App\Services\ShipdayService;
use Illuminate\Support\Facades\Log;

class OrderObserver
{
    protected $shipdayService;
    
    /**
     * Constructor
     */
    public function __construct(ShipdayService $shipdayService)
    {
        $this->shipdayService = $shipdayService;
    }

    /**
     * Handle the Order "created" event.
     */
    public function created(Order $order): void
    {
        // Log para auditoria
        Log::info('Order created', [
            'order_id' => $order->id,
            'customer_id' => $order->customer_id,
            'restaurant_id' => $order->restaurant_id,
            'total_amount' => $order->total_amount
        ]);

        // Notificación para restaurante y admin
        try {
            event(new NewOrder($order));
            Log::info('OrderObserver: Evento NewOrder disparado exitosamente');
        } catch (\Exception $e) {
            Log::error('OrderObserver: Error al disparar evento NewOrder', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
        }

        // Auto-dispatch if enabled and delivery type is delivery
        if ($order->delivery_type === 'delivery' && $this->shipdayService->isEnabled()) {
            $settings = app(\App\Models\Setting::class);
            $autoDispatch = $settings::getValue('shipday_auto_dispatch', '0') === '1';
            
            if ($autoDispatch) {
                Log::info('Auto-dispatching order to Shipday', ['order_id' => $order->id]);
                $this->shipdayService->createDelivery($order);
            }
        }
    }

    /**
     * Handle the Order "updated" event.
     */
    public function updated(Order $order): void
    {
        // Store notification when order status changes
        if ($order->isDirty('status')) {
            $this->storeNotification($order);
        }

        // Detectar si cambió el estado del pedido
        if ($order->isDirty('status')) {
            $oldStatus = $order->getOriginal('status');
            $newStatus = $order->status;
            
            Log::info('Order status changed', [
                'order_id' => $order->id,
                'old_status' => $oldStatus,
                'new_status' => $newStatus,
                'total_amount' => $order->total_amount
            ]);

            // Diferentes eventos según el estado
            try {
                switch ($newStatus) {
                    case 'cancelled':
                        // Pedido cancelado - notificar a restaurante, cliente y admin
                        event(new OrderCancelled($order, $oldStatus));
                        Log::info('OrderObserver: Evento OrderCancelled disparado');
                        break;
                        
                    case 'completed':
                    case 'delivered':
                    case 'paid':
                        // Pedido completado - notificar al cliente y posiblemente solicitar valoración
                        event(new OrderCompleted($order));
                        Log::info('OrderObserver: Evento OrderCompleted disparado');
                        
                        // Crear Shipday earning si es delivery
                        if ($order->delivery_type === 'delivery') {
                            try {
                                $shipdayEarning = ShipdayEarning::createForOrder($order);
                                if ($shipdayEarning) {
                                    Log::info('OrderObserver: ShipdayEarning creado', [
                                        'order_id' => $order->id,
                                        'earning_id' => $shipdayEarning->id,
                                        'amount' => $shipdayEarning->total_amount
                                    ]);
                                }
                            } catch (\Exception $e) {
                                Log::error('OrderObserver: Error creando ShipdayEarning', [
                                    'order_id' => $order->id,
                                    'error' => $e->getMessage(),
                                    'trace' => $e->getTraceAsString()
                                ]);
                            }
                        }
                        break;
                        
                    case 'processing':
                    case 'ready':
                    case 'in_delivery':
                    default:
                        // Cambio de estado general - notificar a las partes relevantes
                        event(new OrderStatusChanged($order, $oldStatus, $newStatus));
                        Log::info('OrderObserver: Evento OrderStatusChanged disparado');
                        break;
                }
            } catch (\Exception $e) {
                Log::error('OrderObserver: Error al disparar evento de cambio de estado', [
                    'error' => $e->getMessage(),
                    'trace' => $e->getTraceAsString()
                ]);
            }
        }
        
        // Detectar cambios en el pago
        if ($order->isDirty('payment_status')) {
            $oldPaymentStatus = $order->getOriginal('payment_status');
            $newPaymentStatus = $order->payment_status;
            
            Log::info('OrderObserver: Estado de pago actualizado', [
                'order_id' => $order->id,
                'old_payment_status' => $oldPaymentStatus,
                'new_payment_status' => $newPaymentStatus
            ]);
        }

        // Verifica si cambió el estado del pedido
        if ($order->wasChanged('status')) {
            $newStatus = $order->status;
            
            // Si el pedido ya está en Shipday, actualiza su estado
            if ($order->isDispatched()) {
                Log::info('Updating order status in Shipday', [
                    'order_id' => $order->id,
                    'status' => $newStatus
                ]);
                
                $this->shipdayService->updateStatus($order, $newStatus);
            }
            // Si el pedido no está en Shipday pero acaba de ser aceptado, créalo
            elseif ($newStatus === 'processing' && $order->delivery_type === 'delivery') {
                Log::info('Dispatching accepted order to Shipday', ['order_id' => $order->id]);
                $this->shipdayService->createDelivery($order);
            }
        }
    }

    /**
     * Handle the Order "deleted" event.
     */
    public function deleted(Order $order): void
    {
        Log::info('Order deleted', [
            'order_id' => $order->id,
            'customer_id' => $order->customer_id,
            'total_amount' => $order->total_amount
        ]);
    }

    /**
     * Handle the Order "restored" event.
     */
    public function restored(Order $order): void
    {
        Log::info('Order restored', [
            'order_id' => $order->id,
            'customer_id' => $order->customer_id
        ]);
    }

    /**
     * Handle the Order "force deleted" event.
     */
    public function forceDeleted(Order $order): void
    {
        Log::info('Order force deleted', [
            'order_id' => $order->id,
            'customer_id' => $order->customer_id
        ]);
    }

    /**
     * Store notification for order status change
     */
    private function storeNotification(Order $order)
    {
        try {
            $notification = new \App\Models\Notification();
            $notification->user_id = $order->customer_id;
            $notification->title = 'Estado del pedido actualizado';
            $notification->message = "Tu pedido #{$order->id} cambió a: " . ucfirst($order->status);
            $notification->type = 'order_status';
            $notification->data = json_encode([
                'order_id' => $order->id,
                'status' => $order->status,
                'restaurant_name' => $order->restaurant->name ?? 'Restaurante'
            ]);
            $notification->save();
        } catch (\Exception $e) {
            Log::error('Error storing notification: ' . $e->getMessage());
        }
    }
}
