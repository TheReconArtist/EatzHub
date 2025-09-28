<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Restaurant;
use App\Models\Order;
use App\Models\Commission;
use App\Models\Payment;
use App\Services\StripePaymentService;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Log;

class StripeConnectController extends Controller
{
    protected $stripeService;

    public function __construct(StripePaymentService $stripeService)
    {
        $this->middleware('auth:sanctum');
        $this->stripeService = $stripeService;
    }

    /**
     * Crear Payment Intent para marketplace con Stripe Connect
     */
    public function createMarketplacePaymentIntent(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'order_id' => 'required|exists:orders,id',
            'payment_method_id' => 'nullable|string',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Errores de validación',
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            $user = $request->user();
            $order = Order::where('id', $request->order_id)
                ->where('user_id', $user->id)
                ->with('restaurant')
                ->firstOrFail();

            // Verificar que la orden esté en estado válido
            if ($order->payment_status !== 'pending') {
                return response()->json([
                    'success' => false,
                    'message' => 'Esta orden ya ha sido procesada'
                ], 400);
            }

            // Preparar datos para el pago del marketplace
            $paymentData = [
                'amount' => $order->total_amount,
                'description' => "Orden #{$order->order_number} - {$order->restaurant->name}",
                'order_id' => $order->id,
            ];

            // Procesar pago usando el servicio de marketplace
            $result = $this->stripeService->processMarketplacePayment($paymentData, $order->restaurant);

            if ($result['success']) {
                // Crear registro de pago
                Payment::create([
                    'order_id' => $order->id,
                    'user_id' => $user->id,
                    'stripe_payment_intent_id' => $result['payment_intent_id'],
                    'amount' => $order->total_amount,
                    'currency' => 'usd',
                    'status' => 'pending',
                    'payment_method' => 'stripe_connect',
                    'metadata' => [
                        'fund_distribution' => $result['fund_distribution']
                    ]
                ]);

                // Actualizar orden
                $order->update([
                    'stripe_payment_intent_id' => $result['payment_intent_id'],
                ]);

                return response()->json([
                    'success' => true,
                    'data' => [
                        'payment_intent' => [
                            'id' => $result['payment_intent_id'],
                            'client_secret' => $result['client_secret'],
                            'amount' => $result['amount'],
                        ],
                        'fund_distribution' => $result['fund_distribution'],
                        'order' => [
                            'id' => $order->id,
                            'order_number' => $order->order_number,
                            'total_amount' => (float) $order->total_amount,
                        ]
                    ]
                ]);
            }

            return response()->json([
                'success' => false,
                'message' => 'Error al procesar pago',
                'error' => $result['error']
            ], 500);

        } catch (\Exception $e) {
            Log::error('Error en marketplace payment intent: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Error al procesar pago',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Webhook para Stripe Connect
     */
    public function webhook(Request $request)
    {
        $payload = $request->getContent();
        $sigHeader = $request->header('Stripe-Signature');
        $endpointSecret = config('services.stripe.webhook_secret');

        try {
            $event = \Stripe\Webhook::constructEvent($payload, $sigHeader, $endpointSecret);
        } catch (\UnexpectedValueException $e) {
            return response()->json(['error' => 'Invalid payload'], 400);
        } catch (\Stripe\Exception\SignatureVerificationException $e) {
            return response()->json(['error' => 'Invalid signature'], 400);
        }

        // Manejar eventos específicos del marketplace
        switch ($event->type) {
            case 'payment_intent.succeeded':
                $this->handleMarketplacePaymentSucceeded($event->data->object);
                break;
            case 'payment_intent.payment_failed':
                $this->handleMarketplacePaymentFailed($event->data->object);
                break;
            case 'account.updated':
                $this->handleAccountUpdated($event->data->object);
                break;
            case 'transfer.created':
                $this->handleTransferCreated($event->data->object);
                break;
            case 'transfer.paid':
                $this->handleTransferPaid($event->data->object);
                break;
            case 'transfer.failed':
                $this->handleTransferFailed($event->data->object);
                break;
            case 'payout.paid':
                $this->handlePayoutPaid($event->data->object);
                break;
            case 'payout.failed':
                $this->handlePayoutFailed($event->data->object);
                break;
            default:
                Log::info('Webhook event not handled: ' . $event->type);
                break;
        }

        return response()->json(['status' => 'success']);
    }

    /**
     * Obtener balance del marketplace
     */
    public function getMarketplaceBalance(Request $request)
    {
        try {
            // Solo admins pueden ver el balance completo
            if ($request->user()->role !== 'admin') {
                return response()->json([
                    'success' => false,
                    'message' => 'Acceso denegado'
                ], 403);
            }

            $balance = $this->stripeService->getBalance();

            if ($balance['success']) {
                return response()->json([
                    'success' => true,
                    'data' => $balance
                ]);
            }

            return response()->json([
                'success' => false,
                'message' => 'Error al obtener balance',
                'error' => $balance['error']
            ], 500);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al obtener balance',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Calcular distribución de fondos
     */
    public function calculateFundDistribution(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'amount' => 'required|numeric|min:0',
            'restaurant_id' => 'nullable|exists:restaurants,id',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Errores de validación',
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            $distribution = $this->stripeService->calculateFundDistribution(
                $request->amount,
                $request->restaurant_id
            );

            return response()->json([
                'success' => true,
                'data' => $distribution
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al calcular distribución',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Obtener transacciones del marketplace
     */
    public function getMarketplaceTransactions(Request $request)
    {
        try {
            // Solo admins y restaurantes pueden ver transacciones
            $user = $request->user();
            
            $query = Payment::with(['order.restaurant', 'user']);

            // Si es restaurante, solo mostrar sus transacciones
            if ($user->role === 'restaurant') {
                $restaurant = Restaurant::where('user_id', $user->id)->first();
                if ($restaurant) {
                    $query->whereHas('order', function($q) use ($restaurant) {
                        $q->where('restaurant_id', $restaurant->id);
                    });
                }
            }

            // Filtros
            if ($request->has('status') && $request->status !== 'all') {
                $query->where('status', $request->status);
            }

            if ($request->has('date_from')) {
                $query->whereDate('created_at', '>=', $request->date_from);
            }

            if ($request->has('date_to')) {
                $query->whereDate('created_at', '<=', $request->date_to);
            }

            $transactions = $query->orderBy('created_at', 'desc')
                ->paginate($request->get('per_page', 15));

            return response()->json([
                'success' => true,
                'data' => $transactions
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al obtener transacciones',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Obtener comisiones del marketplace
     */
    public function getMarketplaceCommissions(Request $request)
    {
        try {
            $user = $request->user();
            
            $query = Commission::with(['restaurant', 'seller', 'order']);

            // Filtrar según el rol
            if ($user->role === 'restaurant') {
                $restaurant = Restaurant::where('user_id', $user->id)->first();
                if ($restaurant) {
                    $query->where('restaurant_id', $restaurant->id);
                }
            } elseif ($user->role === 'seller') {
                $seller = \App\Models\Seller::where('user_id', $user->id)->first();
                if ($seller) {
                    $query->where('seller_id', $seller->id);
                }
            }

            // Filtros
            if ($request->has('payment_status') && $request->payment_status !== 'all') {
                $query->where('payment_status', $request->payment_status);
            }

            if ($request->has('date_from')) {
                $query->whereDate('created_at', '>=', $request->date_from);
            }

            if ($request->has('date_to')) {
                $query->whereDate('created_at', '<=', $request->date_to);
            }

            $commissions = $query->orderBy('created_at', 'desc')
                ->paginate($request->get('per_page', 15));

            // Estadísticas
            $stats = [
                'total_commissions' => Commission::sum('platform_commission_amount'),
                'seller_commissions' => Commission::sum('seller_commission_amount'),
                'pending_payments' => Commission::where('payment_status', 'pending')
                    ->sum('seller_commission_amount'),
            ];

            return response()->json([
                'success' => true,
                'data' => [
                    'commissions' => $commissions,
                    'stats' => $stats
                ]
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al obtener comisiones',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Procesar pago de comisiones a sellers
     */
    public function paySellerCommissions(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'seller_id' => 'required|exists:sellers,id',
            'commission_ids' => 'required|array',
            'commission_ids.*' => 'exists:commissions,id',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Errores de validación',
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            // Solo admins pueden procesar pagos
            if ($request->user()->role !== 'admin') {
                return response()->json([
                    'success' => false,
                    'message' => 'Acceso denegado'
                ], 403);
            }

            DB::beginTransaction();

            $commissions = Commission::whereIn('id', $request->commission_ids)
                ->where('seller_id', $request->seller_id)
                ->where('payment_status', 'pending')
                ->get();

            $totalAmount = $commissions->sum('seller_commission_amount');

            if ($totalAmount <= 0) {
                return response()->json([
                    'success' => false,
                    'message' => 'No hay comisiones pendientes para pagar'
                ], 400);
            }

            // Marcar comisiones como pagadas
            foreach ($commissions as $commission) {
                $commission->update([
                    'payment_status' => 'paid',
                    'paid_at' => now(),
                ]);
            }

            // Actualizar balance del seller
            $seller = \App\Models\Seller::findOrFail($request->seller_id);
            $seller->available_balance += $totalAmount;
            $seller->save();

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Comisiones pagadas exitosamente',
                'data' => [
                    'total_paid' => $totalAmount,
                    'commissions_count' => $commissions->count(),
                ]
            ]);

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Error al procesar pagos',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Manejar pago exitoso del marketplace
     */
    private function handleMarketplacePaymentSucceeded($paymentIntent)
    {
        try {
            Log::info('Marketplace payment succeeded', ['payment_intent_id' => $paymentIntent['id']]);

            $payment = Payment::where('stripe_payment_intent_id', $paymentIntent['id'])->first();
            
            if ($payment) {
                $payment->update([
                    'status' => 'completed',
                    'processed_at' => now(),
                ]);

                $order = $payment->order;
                if ($order) {
                    $order->update([
                        'payment_status' => 'paid',
                        'payment_transaction_id' => $paymentIntent['id'],
                    ]);

                    // ✅ NUEVO: Transferir automáticamente al restaurante
                    $this->transferToRestaurant($paymentIntent['id'], $order->restaurant_id);

                    // Calcular y crear comisiones
                    $this->createCommissions($order);
                }
            }

        } catch (\Exception $e) {
            Log::error('Error handling marketplace payment succeeded: ' . $e->getMessage());
        }
    }

    /**
     * Manejar pago fallido del marketplace
     */
    private function handleMarketplacePaymentFailed($paymentIntent)
    {
        try {
            Log::info('Marketplace payment failed', ['payment_intent_id' => $paymentIntent['id']]);

            $payment = Payment::where('stripe_payment_intent_id', $paymentIntent['id'])->first();
            
            if ($payment) {
                $payment->update(['status' => 'failed']);

                $order = $payment->order;
                if ($order) {
                    $order->update(['payment_status' => 'failed']);
                }
            }

        } catch (\Exception $e) {
            Log::error('Error handling marketplace payment failed: ' . $e->getMessage());
        }
    }

    /**
     * Manejar actualización de cuenta
     */
    private function handleAccountUpdated($account)
    {
        try {
            $paymentSettings = \App\Models\RestaurantPaymentSetting::where('stripe_account_id', $account['id'])->first();
            
            if ($paymentSettings) {
                $paymentSettings->update([
                    'is_active' => $account['charges_enabled'] && $account['details_submitted'],
                    'onboarding_complete' => $account['details_submitted'],
                ]);
            }

        } catch (\Exception $e) {
            Log::error('Error handling account updated: ' . $e->getMessage());
        }
    }

    /**
     * Manejar transferencia creada
     */
    private function handleTransferCreated($transfer)
    {
        try {
            Log::info('Transfer created', ['transfer_id' => $transfer['id']]);
            // Aquí puedes agregar lógica adicional para manejar transferencias

        } catch (\Exception $e) {
            Log::error('Error handling transfer created: ' . $e->getMessage());
        }
    }

    /**
     * Manejar transferencia pagada
     */
    private function handleTransferPaid($transfer)
    {
        try {
            Log::info('Transfer paid', ['transfer_id' => $transfer['id']]);
            
            // ✅ NUEVO: Actualizar estado en la base de datos
            $dbTransfer = \App\Models\Transfer::where('stripe_transfer_id', $transfer['id'])->first();
            if ($dbTransfer) {
                $dbTransfer->markAsProcessed();
                Log::info('Transfer status updated to paid', ['transfer_id' => $transfer['id']]);
            }

        } catch (\Exception $e) {
            Log::error('Error handling transfer paid: ' . $e->getMessage());
        }
    }

    /**
     * Manejar transferencia fallida
     */
    private function handleTransferFailed($transfer)
    {
        try {
            Log::info('Transfer failed', ['transfer_id' => $transfer['id']]);
            
            // ✅ NUEVO: Actualizar estado en la base de datos
            $dbTransfer = \App\Models\Transfer::where('stripe_transfer_id', $transfer['id'])->first();
            if ($dbTransfer) {
                $dbTransfer->markAsFailed($transfer['failure_reason'] ?? 'Transfer failed');
                Log::info('Transfer status updated to failed', ['transfer_id' => $transfer['id']]);
            }

        } catch (\Exception $e) {
            Log::error('Error handling transfer failed: ' . $e->getMessage());
        }
    }

    /**
     * Manejar payout pagado
     */
    private function handlePayoutPaid($payout)
    {
        try {
            Log::info('Payout paid', ['payout_id' => $payout['id']]);
            // Aquí puedes agregar lógica adicional para manejar payouts pagados

        } catch (\Exception $e) {
            Log::error('Error handling payout paid: ' . $e->getMessage());
        }
    }

    /**
     * Manejar payout fallido
     */
    private function handlePayoutFailed($payout)
    {
        try {
            Log::info('Payout failed', ['payout_id' => $payout['id']]);
            // Aquí puedes agregar lógica adicional para manejar payouts fallidos

        } catch (\Exception $e) {
            Log::error('Error handling payout failed: ' . $e->getMessage());
        }
    }

    /**
     * Transferir fondos al restaurante después del pago exitoso
     */
    private function transferToRestaurant($paymentIntentId, $restaurantId)
    {
        try {
            $stripeService = app(\App\Services\StripePaymentService::class);
            $result = $stripeService->transferToRestaurant($paymentIntentId, $restaurantId);
            
            if ($result['success']) {
                Log::info('Transfer to restaurant successful', [
                    'transfer_id' => $result['transfer_id'],
                    'restaurant_id' => $restaurantId,
                    'amount' => $result['amount']
                ]);
            } else {
                Log::error('Transfer to restaurant failed', [
                    'restaurant_id' => $restaurantId,
                    'error' => $result['error']
                ]);
            }
            
            return $result;

        } catch (\Exception $e) {
            Log::error('Error in transferToRestaurant: ' . $e->getMessage());
            return ['success' => false, 'error' => $e->getMessage()];
        }
    }

    /**
     * Crear comisiones para una orden
     */
    private function createCommissions($order)
    {
        try {
            $restaurant = $order->restaurant;
            $seller = $restaurant->seller;

            if (!$seller) {
                return;
            }

            // Obtener configuración de comisiones
            $platformCommissionRate = \App\Models\Setting::getValue('platform_commission_rate', 10);
            $sellerCommissionRate = $seller->getApplicableCommission();

            $totalAmount = $order->total_amount;
            $platformCommission = ($totalAmount * $platformCommissionRate) / 100;
            $sellerCommission = ($platformCommission * $sellerCommissionRate) / 100;

            Commission::create([
                'order_id' => $order->id,
                'restaurant_id' => $restaurant->id,
                'seller_id' => $seller->id,
                'total_amount' => $totalAmount,
                'platform_commission_rate' => $platformCommissionRate,
                'seller_commission_rate' => $sellerCommissionRate,
                'platform_commission_amount' => $platformCommission,
                'seller_commission_amount' => $sellerCommission,
                'restaurant_amount' => $totalAmount - $platformCommission,
                'payment_status' => 'pending',
                'seller_type' => $seller->seller_type,
            ]);

            // Actualizar earnings del seller
            $seller->total_earnings += $sellerCommission;
            $seller->save();

        } catch (\Exception $e) {
            Log::error('Error creating commissions: ' . $e->getMessage());
        }
    }
} 