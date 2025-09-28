<?php

namespace App\Http\Controllers;

use App\Models\Setting;
use App\Services\ShipdayService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class ShipdayController extends Controller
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
     * Webhook endpoint for Shipday callbacks
     */
    public function webhook(Request $request)
    {
        // Registrar la llegada del webhook para depuración
        Log::info('Shipday webhook received', ['payload' => $request->all()]);
        
        // Verificar el token de seguridad
        $expectedToken = Setting::getValue('shipday_webhook_token', '');
        $receivedToken = $request->header('token');
        
        if (empty($expectedToken) || $receivedToken !== $expectedToken) {
            Log::warning('Shipday webhook rejected: invalid token', [
                'expected' => $expectedToken ? 'set' : 'not set',
                'received' => $receivedToken ? 'present' : 'missing'
            ]);
            
            return response()->json(['success' => false, 'message' => 'Invalid webhook token'], 403);
        }
        
        // Procesar el webhook
        $result = $this->shipdayService->processWebhook($request->all());
        
        // Responder con éxito incluso si hay error para evitar reintentos
        return response()->json(['success' => $result]);
    }
    
    /**
     * Track order delivery
     */
    public function trackDelivery($orderId)
    {
        // Buscar la orden
        $order = \App\Models\Order::findOrFail($orderId);
        
        // Obtener información de seguimiento
        $trackingInfo = $this->shipdayService->getTrackingInfo($order);
        
        if (!$trackingInfo) {
            return response()->json(['success' => false, 'message' => 'No tracking information available']);
        }
        
        return response()->json([
            'success' => true,
            'tracking' => $trackingInfo,
            'tracking_url' => $order->shipday_tracking_url
        ]);
    }
    
    /**
     * Manually dispatch an order to Shipday
     */
    public function dispatchOrder($orderId)
    {
        // Buscar la orden
        $order = \App\Models\Order::findOrFail($orderId);
        
        // Verificar si ya está enviada
        if ($order->isDispatched()) {
            return response()->json([
                'success' => false,
                'message' => 'Order already dispatched to Shipday'
            ]);
        }
        
        // Enviar a Shipday
        $result = $this->shipdayService->createDelivery($order);
        
        if (!$result) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to dispatch order to Shipday'
            ]);
        }
        
        return response()->json([
            'success' => true,
            'message' => 'Order dispatched successfully',
            'tracking_url' => $order->shipday_tracking_url
        ]);
    }
} 