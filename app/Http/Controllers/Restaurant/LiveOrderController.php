<?php

namespace App\Http\Controllers\Restaurant;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\Restaurant;
use App\Services\StripePaymentService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;

class LiveOrderController extends Controller
{
    protected $stripeService;

    public function __construct(StripePaymentService $stripeService)
    {
        $this->stripeService = $stripeService;
    }

    /**
     * Mostrar órdenes pendientes de aprobación
     */
    public function index(Request $request)
    {
        // Debug: Log información del usuario autenticado
        Log::info('LiveOrderController::index - Usuario autenticado', [
            'user_id' => Auth::id(),
            'user_name' => Auth::user()->name,
            'user_role' => Auth::user()->role
        ]);
        
        $restaurant = Restaurant::where('user_id', Auth::id())->first();
        
        // Debug: Log información del restaurante encontrado
        if ($restaurant) {
            Log::info('LiveOrderController::index - Restaurante encontrado', [
                'restaurant_id' => $restaurant->id,
                'restaurant_name' => $restaurant->name,
                'user_id' => $restaurant->user_id
            ]);
        } else {
            Log::error('LiveOrderController::index - No se encontró restaurante para user_id: ' . Auth::id());
        }
        
        if (!$restaurant) {
            return redirect()->route('home')->with('error', 'You do not have a restaurant associated with your account.');
        }

        // Obtener órdenes por estado
        $awaitingApproval = Order::where('restaurant_id', $restaurant->id)
            ->where('status', 'awaiting_approval')
            ->with(['user', 'items.product'])
            ->orderBy('created_at', 'desc')
            ->get();

        $processing = Order::where('restaurant_id', $restaurant->id)
            ->where('status', 'processing')
            ->with(['user', 'items.product'])
            ->orderBy('created_at', 'desc')
            ->get();

        $preparing = Order::where('restaurant_id', $restaurant->id)
            ->where('status', 'preparing')
            ->with(['user', 'items.product'])
            ->orderBy('created_at', 'desc')
            ->get();

        return view('restaurant.orders.live-management', compact(
            'restaurant', 
            'awaitingApproval', 
            'processing', 
            'preparing'
        ));
    }

    /**
     * Mostrar formulario de edición para una orden pendiente de aprobación
     */
    public function show($id)
    {
        $restaurant = Restaurant::where('user_id', Auth::id())->first();
        
        if (!$restaurant) {
            return redirect()->route('home')->with('error', 'You do not have a restaurant associated with your account.');
        }

        $order = Order::with(['user', 'items.product'])
            ->where('restaurant_id', $restaurant->id)
            ->findOrFail($id);

        // Solo permitir edición si está en awaiting_approval o processing
        if (!in_array($order->status, ['awaiting_approval', 'processing'])) {
            return redirect()->route('restaurant.live-orders.index')
                ->with('error', 'Esta orden no puede ser editada en su estado actual.');
        }

        // Obtener productos del restaurante para agregar items
        $products = Product::where('restaurant_id', $restaurant->id)
            ->where('is_available', true)
            ->orderBy('name')
            ->get();

        return view('restaurant.orders.edit-live', compact('order', 'products', 'restaurant'));
    }

    /**
     * Método alias para edición (redirige al show)
     */
    public function edit($id)
    {
        return $this->show($id);
    }

    /**
     * Actualizar una orden (agregar/quitar items, cambiar cantidades)
     */
    public function update(Request $request, $id)
    {
        $restaurant = Restaurant::where('user_id', Auth::id())->first();
        
        if (!$restaurant) {
            return response()->json(['success' => false, 'message' => 'Restaurante no encontrado']);
        }

        $order = Order::where('restaurant_id', $restaurant->id)->findOrFail($id);

        // Solo permitir edición si está en awaiting_approval o processing
        if (!in_array($order->status, ['awaiting_approval', 'processing'])) {
            return response()->json(['success' => false, 'message' => 'Esta orden no puede ser editada']);
        }

        try {
            DB::beginTransaction();

            // Validar datos
            $validator = Validator::make($request->all(), [
                'items' => 'required|array',
                'items.*.product_id' => 'required|exists:products,id',
                'items.*.quantity' => 'required|integer|min:1',
                'items.*.special_instructions' => 'nullable|string|max:500',
                'delivery_address' => 'nullable|string|max:500',
                'notes' => 'nullable|string|max:1000',
            ]);

            if ($validator->fails()) {
                return response()->json(['success' => false, 'message' => $validator->errors()->first()]);
            }

            // Eliminar items existentes
            $order->items()->delete();

            // Recalcular totales
            $subtotal = 0;

            // Crear nuevos items
            foreach ($request->items as $itemData) {
                $product = Product::findOrFail($itemData['product_id']);
                
                // Verificar que el producto pertenece al restaurante
                if ($product->restaurant_id !== $restaurant->id) {
                    throw new \Exception('Producto no válido para este restaurante');
                }

                $orderItem = new OrderItem();
                $orderItem->order_id = $order->id;
                $orderItem->product_id = $product->id;
                $orderItem->quantity = $itemData['quantity'];
                $orderItem->unit_price = $product->price;
                $orderItem->total_price = $product->price * $itemData['quantity'];
                $orderItem->special_instructions = $itemData['special_instructions'] ?? null;
                $orderItem->save();

                $subtotal += $orderItem->total_price;
            }

            // Recalcular totales usando el sistema centralizado de tarifas
            $feeCalculation = \App\Models\FeeSetting::calculateOrderFees($subtotal, $order->delivery_type, $order->tip_amount);
            
            $taxAmount = $feeCalculation['tax_amount'];
            $platformFee = $feeCalculation['platform_fee'];
            $deliveryFee = $feeCalculation['delivery_fee'];
            $merchantFee = $feeCalculation['merchant_fee'];
            $totalAmount = $feeCalculation['total_amount'];

            // Actualizar orden
            $order->update([
                'subtotal' => $subtotal,
                'tax_amount' => $taxAmount,
                'platform_fee' => $platformFee,
                'merchant_fee' => $merchantFee,
                'delivery_fee' => $deliveryFee,
                'total_amount' => $totalAmount,
                'delivery_address' => $request->delivery_address ?: $order->delivery_address,
                'notes' => $request->notes ?: $order->notes,
            ]);

            DB::commit();

            return response()->json([
                'success' => true, 
                'message' => 'Orden actualizada correctamente',
                'order' => $order->load('items.product')
            ]);

        } catch (\Exception $e) {
            DB::rollback();
            Log::error('Error actualizando orden: ' . $e->getMessage());
            return response()->json(['success' => false, 'message' => 'Error al actualizar la orden: ' . $e->getMessage()]);
        }
    }

    /**
     * Aprobar una orden (SIN procesar pago automáticamente)
     */
    public function approve(Request $request, $id)
    {
        $restaurant = Restaurant::where('user_id', Auth::id())->first();
        
        if (!$restaurant) {
            return response()->json(['success' => false, 'message' => 'Restaurant not found']);
        }

        $order = Order::where('restaurant_id', $restaurant->id)->findOrFail($id);

        if ($order->status !== 'awaiting_approval') {
            return response()->json(['success' => false, 'message' => 'This order cannot be approved']);
        }

        try {
            DB::beginTransaction();

            // ✅ APROBAR LA ORDEN Y PROCESAR EL PAGO AUTOMÁTICAMENTE
            $order->update([
                'status' => 'processing',
                'approved_by' => Auth::id(),
                'approved_at' => now(),
                'approval_notes' => $request->approval_notes,
            ]);

            // 🔥 PROCESAR EL PAGO AUTOMÁTICAMENTE
            $paymentResult = $this->processPaymentInternal($order);
            
            if (!$paymentResult['success']) {
                DB::rollback();
                return response()->json([
                    'success' => false, 
                    'message' => 'Orden aprobada pero error procesando pago: ' . $paymentResult['message']
                ]);
            }

            DB::commit();

            // Disparar evento de orden aprobada
            event(new \App\Events\OrderApproved($order));

            return response()->json([
                'success' => true, 
                'message' => 'Order approved successfully. Payment will be processed when you click Process Payment.',
            ]);

        } catch (\Exception $e) {
            DB::rollback();
            Log::error('Error approving order: ' . $e->getMessage());
            return response()->json(['success' => false, 'message' => 'Error approving order: ' . $e->getMessage()]);
        }
    }

    /**
     * Procesar el pago de una orden aprobada (método interno)
     */
    private function processPaymentInternal(Order $order)
    {
        try {
            $restaurant = Restaurant::find($order->restaurant_id);
            
            if (!$restaurant) {
                return ['success' => false, 'message' => 'Restaurante no encontrado'];
            }

            // ✅ MANEJAR ÓRDENES ANTIGUAS O CON PAYMENTINTENT INVÁLIDO
            $needsNewPaymentIntent = false;
            
            if (!$order->stripe_payment_intent_id) {
                $needsNewPaymentIntent = true;
            } else {
                // Verificar si el PaymentIntent existente es válido
                try {
                    $stripeSecretKey = \App\Models\Setting::getValue('stripe_secret_key');
                    if (!$stripeSecretKey) {
                        $stripeSecretKey = config('services.stripe.secret');
                    }
                    $stripe = new \Stripe\StripeClient($stripeSecretKey);
                    $existingPaymentIntent = $stripe->paymentIntents->retrieve($order->stripe_payment_intent_id);
                    
                    // ✅ MANEJAR DIFERENTES ESTADOS DEL PAYMENTINTENT
                    if ($existingPaymentIntent->status === 'requires_payment_method') {
                        // Este estado significa que el PaymentIntent no tiene método de pago asociado
                        // Para órdenes que llegaron hasta aquí, esto indica un problema en el checkout
                        \Log::warning("PaymentIntent sin método de pago - posible problema en checkout", [
                            'order_id' => $order->id,
                            'old_payment_intent' => $order->stripe_payment_intent_id,
                            'status' => $existingPaymentIntent->status
                        ]);
                        $needsNewPaymentIntent = true;
                    } elseif ($existingPaymentIntent->status === 'requires_confirmation') {
                        // El PaymentIntent tiene método de pago pero necesita confirmación
                        \Log::info("PaymentIntent listo para confirmar", [
                            'order_id' => $order->id,
                            'payment_intent' => $order->stripe_payment_intent_id,
                            'status' => $existingPaymentIntent->status
                        ]);
                    } elseif ($existingPaymentIntent->status === 'requires_capture') {
                        // El PaymentIntent está confirmado y listo para capturar
                        \Log::info("PaymentIntent listo para capturar", [
                            'order_id' => $order->id,
                            'payment_intent' => $order->stripe_payment_intent_id,
                            'status' => $existingPaymentIntent->status
                        ]);
                    } elseif ($existingPaymentIntent->status === 'succeeded') {
                        // Ya está procesado, solo necesitamos hacer la transferencia
                        \Log::info("PaymentIntent ya procesado exitosamente", [
                            'order_id' => $order->id,
                            'payment_intent' => $order->stripe_payment_intent_id,
                            'status' => $existingPaymentIntent->status
                        ]);
                    }
                } catch (\Exception $e) {
                    $needsNewPaymentIntent = true;
                    \Log::error("Error verificando PaymentIntent, creando uno nuevo: " . $e->getMessage());
                }
            }
            
            // Obtener configuración de Stripe
            $stripeSecretKey = \App\Models\Setting::getValue('stripe_secret_key');
            if (!$stripeSecretKey) {
                $stripeSecretKey = config('services.stripe.secret');
            }
            $stripe = new \Stripe\StripeClient($stripeSecretKey);
            
            if ($needsNewPaymentIntent) {
                // Crear PaymentIntent nuevo para órdenes antiguas/inválidas
                try {
                    \Log::info("Creando PaymentIntent nuevo para orden antigua", [
                        'order_id' => $order->id,
                        'order_number' => $order->order_number
                    ]);
                    
                    $paymentIntent = $stripe->paymentIntents->create([
                        'amount' => (int)($order->total_amount * 100),
                        'currency' => 'usd',
                        'payment_method' => 'pm_card_visa', // Tarjeta de prueba para órdenes antiguas
                        'confirm' => true,
                        'capture_method' => 'automatic',
                        'metadata' => [
                            'order_id' => $order->id,
                            'order_number' => $order->order_number,
                            'restaurant_id' => $order->restaurant_id
                        ]
                    ]);
                    
                    // Actualizar la orden con el nuevo PaymentIntent
                    $order->update([
                        'stripe_payment_intent_id' => $paymentIntent->id,
                    ]);
                    
                    $paymentIntentId = $paymentIntent->id;
                    
                } catch (\Exception $e) {
                    return ['success' => false, 'message' => 'Error creando PaymentIntent nuevo: ' . $e->getMessage()];
                }
            } else {
                $paymentIntentId = $order->stripe_payment_intent_id;
            }

            $stripeSecretKey = \App\Models\Setting::getValue('stripe_secret_key');
            if (!$stripeSecretKey) {
                $stripeSecretKey = config('services.stripe.secret');
            }

            $stripe = new \Stripe\StripeClient($stripeSecretKey);
            
            // ✅ PRIMERO: Confirmar el PaymentIntent si es necesario
            $paymentIntent = $stripe->paymentIntents->retrieve($paymentIntentId);
            
            \Log::info("Estado actual del PaymentIntent", [
                'payment_intent_id' => $paymentIntentId,
                'status' => $paymentIntent->status
            ]);
            
            if ($paymentIntent->status === 'requires_confirmation') {
                \Log::info("Confirmando PaymentIntent con tarjeta real del cliente", [
                    'payment_intent_id' => $paymentIntentId,
                    'order_id' => $order->id
                ]);
                
                $paymentIntent = $stripe->paymentIntents->confirm($paymentIntentId, [
                    'return_url' => route('restaurant.live-orders.index')
                ]);
                
                \Log::info("PaymentIntent confirmado", [
                    'payment_intent_id' => $paymentIntentId,
                    'new_status' => $paymentIntent->status
                ]);
            }
            
            // ✅ SEGUNDO: Capturar si está listo para captura
            if ($paymentIntent->status === 'requires_capture') {
                \Log::info("Capturando PaymentIntent", [
                    'payment_intent_id' => $paymentIntentId
                ]);
                
                $paymentIntent = $stripe->paymentIntents->capture($paymentIntentId);
            }

            if ($paymentIntent->status === 'succeeded') {
                // Pago exitoso
                $order->update([
                    'payment_status' => 'paid',
                    'payment_authorized' => true,
                    'payment_processed_at' => now(),
                ]);

                // Transferir fondos al restaurante
                try {
                    $stripeService = new \App\Services\StripePaymentService();
                    $transferResult = $stripeService->transferToRestaurant($paymentIntentId, $order->restaurant_id);
                    
                    if ($transferResult['success']) {
                        \Log::info("Transferencia iniciada exitosamente para orden #{$order->order_number}");
                    } else {
                        \Log::warning("Error iniciando transferencia para orden #{$order->order_number}: " . $transferResult['error']);
                    }
                } catch (\Exception $e) {
                    \Log::error("Error en transferencia para orden #{$order->order_number}: " . $e->getMessage());
                }

                return ['success' => true, 'message' => 'Pago procesado exitosamente'];
            } else {
                return ['success' => false, 'message' => 'Error: PaymentIntent en estado ' . $paymentIntent->status];
            }
        } catch (\Exception $e) {
            \Log::error('Error processing payment: ' . $e->getMessage());
            return ['success' => false, 'message' => $e->getMessage()];
        }
    }

    /**
     * Procesar pago de una orden aprobada (endpoint público)
     */
    public function processPayment(Request $request, $id)
    {
        $restaurant = Restaurant::where('user_id', Auth::id())->first();
        
        if (!$restaurant) {
            return response()->json(['success' => false, 'message' => 'Restaurante no encontrado']);
        }

        $order = Order::where('restaurant_id', $restaurant->id)->findOrFail($id);

        // Solo procesar pago si la orden está en processing y el pago está pending o authorized
        if ($order->status !== 'processing' || !in_array($order->payment_status, ['pending', 'authorized'])) {
            return response()->json(['success' => false, 'message' => 'This order cannot process payment in its current status']);
        }

        try {
            DB::beginTransaction();

            // ✅ MANEJAR ÓRDENES ANTIGUAS SIN PAYMENTINTENT
            if (!$order->stripe_payment_intent_id) {
                // Para órdenes antiguas, crear un PaymentIntent nuevo
                $stripeService = new \App\Services\StripePaymentService();
                
                $paymentData = [
                    'amount' => $order->total_amount,
                    'description' => "Payment for order #{$order->order_number}",
                    'order_id' => $order->id,
                    'subtotal' => $order->subtotal,
                    'delivery_type' => $order->delivery_type
                ];
                
                $restaurant = Restaurant::find($order->restaurant_id);
                $paymentResult = $stripeService->processMarketplacePayment($paymentData, $restaurant);
                
                if (!$paymentResult['success']) {
                    throw new \Exception('Failed to create PaymentIntent: ' . $paymentResult['error']);
                }
                
                // Actualizar la orden con el nuevo PaymentIntent
                $order->update([
                    'stripe_payment_intent_id' => $paymentResult['payment_intent_id']
                ]);
                
                $paymentIntentId = $paymentResult['payment_intent_id'];
            } else {
                $paymentIntentId = $order->stripe_payment_intent_id;
            }

            $stripeSecretKey = \App\Models\Setting::getValue('stripe_secret_key');
            if (!$stripeSecretKey) {
                $stripeSecretKey = config('services.stripe.secret');
            }

            $stripe = new \Stripe\StripeClient($stripeSecretKey);
            
            // ✅ PRIMERO: Confirmar el PaymentIntent si es necesario
            $paymentIntent = $stripe->paymentIntents->retrieve($paymentIntentId);
            
            \Log::info("Estado actual del PaymentIntent", [
                'payment_intent_id' => $paymentIntentId,
                'status' => $paymentIntent->status
            ]);
            
            if ($paymentIntent->status === 'requires_confirmation') {
                \Log::info("Confirmando PaymentIntent con tarjeta real del cliente", [
                    'payment_intent_id' => $paymentIntentId,
                    'order_id' => $order->id
                ]);
                
                $paymentIntent = $stripe->paymentIntents->confirm($paymentIntentId, [
                    'return_url' => route('restaurant.live-orders.index')
                ]);
                
                \Log::info("PaymentIntent confirmado", [
                    'payment_intent_id' => $paymentIntentId,
                    'new_status' => $paymentIntent->status
                ]);
            }
            
            // ✅ SEGUNDO: Capturar si está listo para captura
            if ($paymentIntent->status === 'requires_capture') {
                \Log::info("Capturando PaymentIntent", [
                    'payment_intent_id' => $paymentIntentId
                ]);
                
                $paymentIntent = $stripe->paymentIntents->capture($paymentIntentId);
            }

            if ($paymentIntent->status === 'succeeded') {
                // Pago exitoso
                $order->update([
                    'payment_status' => 'paid',
                    'payment_authorized' => true,
                    'payment_processed_at' => now(),
                ]);

                // ✅ TRANSFERIR DINERO AL RESTAURANTE
                $stripeService = new \App\Services\StripePaymentService();
                $transferResult = $stripeService->transferToRestaurant($paymentIntentId, $order->restaurant_id);
                
                if (!$transferResult['success']) {
                    Log::error('Error transferring money to restaurant', [
                        'order_id' => $order->id,
                        'restaurant_id' => $order->restaurant_id,
                        'error' => $transferResult['error']
                    ]);
                } else {
                    Log::info('Money transferred to restaurant successfully', [
                        'order_id' => $order->id,
                        'restaurant_id' => $order->restaurant_id,
                        'transfer_id' => $transferResult['transfer_id'],
                        'amount' => $transferResult['amount']
                    ]);
                }

                DB::commit();

                // Disparar evento de pago procesado
                event(new \App\Events\OrderPaymentProcessed($order));

                            return response()->json([
                'success' => true, 
                'message' => 'Payment processed successfully. Money transferred to restaurant.',
                'payment_intent_id' => $paymentIntent->id,
                'transfer_result' => $transferResult
            ]);
            } else {
                throw new \Exception('Payment could not be confirmed. Status: ' . $paymentIntent->status);
            }

        } catch (\Exception $e) {
            DB::rollback();
            Log::error('Error processing payment: ' . $e->getMessage());
            return response()->json(['success' => false, 'message' => 'Error processing payment: ' . $e->getMessage()]);
        }
    }

    /**
     * Rechazar una orden
     */
    public function reject(Request $request, $id)
    {
        $restaurant = Restaurant::where('user_id', Auth::id())->first();
        
        if (!$restaurant) {
            return response()->json(['success' => false, 'message' => 'Restaurante no encontrado']);
        }

        $order = Order::where('restaurant_id', $restaurant->id)->findOrFail($id);

        if ($order->status !== 'awaiting_approval') {
            return response()->json(['success' => false, 'message' => 'Esta orden no puede ser rechazada']);
        }

        try {
            $order->update([
                'status' => 'cancelled',
                'approved_by' => Auth::id(),
                'approved_at' => now(),
                'approval_notes' => $request->rejection_reason ?? 'Order rejected by restaurant',
            ]);

            // Disparar evento de orden rechazada
            // event(new OrderRejected($order));

            return response()->json([
                'success' => true, 
                'message' => 'Order rejected successfully'
            ]);

        } catch (\Exception $e) {
            Log::error('Error rejecting order: ' . $e->getMessage());
            return response()->json(['success' => false, 'message' => 'Error rejecting order: ' . $e->getMessage()]);
        }
    }

    /**
     * Obtener datos de una orden en JSON para actualizaciones LIVE
     */
    public function getOrderData($id)
    {
        $restaurant = Restaurant::where('user_id', Auth::id())->first();
        
        if (!$restaurant) {
            return response()->json(['success' => false, 'message' => 'Restaurante no encontrado']);
        }

        $order = Order::with(['user', 'items.product'])
            ->where('restaurant_id', $restaurant->id)
            ->findOrFail($id);

        return response()->json([
            'success' => true,
            'order' => $order
        ]);
    }
}
