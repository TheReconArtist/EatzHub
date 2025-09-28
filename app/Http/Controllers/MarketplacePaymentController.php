<?php 

namespace App\Http\Controllers; 

use App\Services\MarketplacePaymentService; 
use Illuminate\Http\Request; 
use App\Models\Order; 
use Illuminate\Support\Facades\Log; 

class MarketplacePaymentController extends Controller 
{ 
    protected $marketplacePaymentService; 

    public function __construct(MarketplacePaymentService $marketplacePaymentService) 
    { 
        $this->marketplacePaymentService = $marketplacePaymentService; 
    } 

    public function createPaymentIntent(Request $request) 
    { 
        try {
            $request->validate(['order_id' => 'required|exists:orders,id']);
            $order = Order::with('restaurant')->findOrFail($request->order_id);
            $restaurant = $order->restaurant;
            
            // ✅ VERIFICAR QUE EL RESTAURANTE HAYA APROBADO LA ORDEN
            if ($order->status !== 'processing' || $order->payment_status !== 'pending') {
                return response()->json([
                    'success' => false, 
                    'error' => 'Esta orden no puede procesar pago. Debe ser aprobada por el restaurante primero.'
                ], 400);
            }
            
            $paymentData = [
                'amount' => $order->total_amount, 
                'description' => "Pedido #{$order->order_number} de {$restaurant->name}", 
                'order_id' => $order->id
            ];
            
            $response = $this->marketplacePaymentService->processPayment($paymentData, $restaurant);
            
            if ($response['success']) {
                $order->update([
                    'payment_status' => 'processing', 
                    'payment_transaction_id' => $response['payment_intent_id']
                ]);
                
                return response()->json([
                    'success' => true, 
                    'client_secret' => $response['client_secret'], 
                    'payment_intent_id' => $response['payment_intent_id'], 
                    'fund_distribution' => $response['fund_distribution']
                ]);
            }
            
            return response()->json(['success' => false, 'error' => $response['error']], 400);
            
        } catch (\Exception $e) {
            Log::error('Error creando Payment Intent: ' . $e->getMessage());
            return response()->json(['success' => false, 'error' => 'Error al procesar el pago'], 500);
        }
    }
}
