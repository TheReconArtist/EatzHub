<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Order;
use App\Models\Payment;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Stripe\Stripe;
use Stripe\PaymentIntent;
use Stripe\Customer;

class PaymentController extends Controller
{
    public function __construct()
    {
        Stripe::setApiKey(config('services.stripe.secret'));
    }

    /**
     * Crear Payment Intent para una orden
     */
    public function createPaymentIntent(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'order_id' => 'required|exists:orders,id',
            'payment_method_id' => 'nullable|string',
            'save_payment_method' => 'nullable|boolean',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation errors',
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            $user = $request->user();
            $order = Order::where('id', $request->order_id)
                ->where('user_id', $user->id)
                ->with('restaurant')
                ->firstOrFail();

            // Verificar que la orden esté en estado válido para pago
            if ($order->payment_status !== 'pending') {
                return response()->json([
                    'success' => false,
                    'message' => 'Esta orden ya ha sido procesada'
                ], 400);
            }

            // Crear o obtener customer de Stripe
            $stripeCustomer = $this->getOrCreateStripeCustomer($user);

            // Preparar datos para Payment Intent
            $paymentIntentData = [
                'amount' => round($order->total_amount * 100), // Stripe usa centavos
                'currency' => 'usd',
                'customer' => $stripeCustomer->id,
                'metadata' => [
                    'order_id' => $order->id,
                    'order_number' => $order->order_number,
                    'user_id' => $user->id,
                    'restaurant_id' => $order->restaurant_id,
                ],
                'description' => "Orden #{$order->order_number} - {$order->restaurant->name}",
            ];

            // Si se proporciona método de pago, agregarlo
            if ($request->payment_method_id) {
                $paymentIntentData['payment_method'] = $request->payment_method_id;
                $paymentIntentData['confirmation_method'] = 'manual';
                $paymentIntentData['confirm'] = true;
                
                if ($request->save_payment_method) {
                    $paymentIntentData['setup_future_usage'] = 'off_session';
                }
            }

            $paymentIntent = PaymentIntent::create($paymentIntentData);

            // Guardar información del pago en la base de datos
            $payment = Payment::create([
                'order_id' => $order->id,
                'user_id' => $user->id,
                'stripe_payment_intent_id' => $paymentIntent->id,
                'amount' => $order->total_amount,
                'currency' => 'usd',
                'status' => 'pending',
                'payment_method' => 'stripe',
            ]);

            // Actualizar orden
            $order->update([
                'stripe_payment_intent_id' => $paymentIntent->id,
            ]);

            $response = [
                'success' => true,
                'payment_intent' => [
                    'id' => $paymentIntent->id,
                    'client_secret' => $paymentIntent->client_secret,
                    'status' => $paymentIntent->status,
                    'amount' => $paymentIntent->amount,
                ],
                'order' => [
                    'id' => $order->id,
                    'order_number' => $order->order_number,
                    'total_amount' => (float) $order->total_amount,
                ]
            ];

            // Si el pago requiere acción adicional
            if ($paymentIntent->status === 'requires_action') {
                $response['requires_action'] = true;
                $response['next_action'] = $paymentIntent->next_action;
            }

            return response()->json($response);

        } catch (\Stripe\Exception\CardException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error en la tarjeta: ' . $e->getError()->message,
                'error_type' => 'card_error'
            ], 400);

        } catch (\Stripe\Exception\InvalidRequestException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Solicitud inválida: ' . $e->getMessage(),
                'error_type' => 'invalid_request'
            ], 400);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al procesar pago: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Confirmar Payment Intent
     */
    public function confirmPayment(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'payment_intent_id' => 'required|string',
            'payment_method_id' => 'nullable|string',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation errors',
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            $user = $request->user();
            
            // Obtener el Payment Intent de Stripe
            $paymentIntent = PaymentIntent::retrieve($request->payment_intent_id);

            // Verificar que pertenece al usuario
            $order = Order::where('stripe_payment_intent_id', $request->payment_intent_id)
                ->where('user_id', $user->id)
                ->firstOrFail();

            if ($paymentIntent->status === 'requires_payment_method') {
                if (!$request->payment_method_id) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Se requiere método de pago'
                    ], 400);
                }

                $paymentIntent = PaymentIntent::update($request->payment_intent_id, [
                    'payment_method' => $request->payment_method_id,
                ]);

                $paymentIntent = PaymentIntent::confirm($request->payment_intent_id);
            }

            $response = [
                'success' => true,
                'payment_intent' => [
                    'id' => $paymentIntent->id,
                    'status' => $paymentIntent->status,
                ],
            ];

            if ($paymentIntent->status === 'requires_action') {
                $response['requires_action'] = true;
                $response['next_action'] = $paymentIntent->next_action;
            } elseif ($paymentIntent->status === 'succeeded') {
                // Actualizar orden y pago
                $this->handleSuccessfulPayment($order, $paymentIntent);
                $response['message'] = 'Pago procesado exitosamente';
            }

            return response()->json($response);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al confirmar pago: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Obtener métodos de pago guardados del usuario
     */
    public function getPaymentMethods(Request $request)
    {
        try {
            $user = $request->user();
            
            if (!$user->stripe_customer_id) {
                return response()->json([
                    'success' => true,
                    'payment_methods' => []
                ]);
            }

            $paymentMethods = \Stripe\PaymentMethod::all([
                'customer' => $user->stripe_customer_id,
                'type' => 'card',
            ]);

            $transformedMethods = collect($paymentMethods->data)->map(function($pm) {
                return [
                    'id' => $pm->id,
                    'type' => $pm->type,
                    'card' => [
                        'brand' => $pm->card->brand,
                        'last4' => $pm->card->last4,
                        'exp_month' => $pm->card->exp_month,
                        'exp_year' => $pm->card->exp_year,
                    ],
                    'created' => $pm->created,
                ];
            });

            return response()->json([
                'success' => true,
                'payment_methods' => $transformedMethods
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al obtener métodos de pago: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Eliminar método de pago
     */
    public function deletePaymentMethod(Request $request, $paymentMethodId)
    {
        try {
            $user = $request->user();
            
            // Verificar que el método de pago pertenece al usuario
            $paymentMethod = \Stripe\PaymentMethod::retrieve($paymentMethodId);
            
            if ($paymentMethod->customer !== $user->stripe_customer_id) {
                return response()->json([
                    'success' => false,
                    'message' => 'Método de pago no encontrado'
                ], 404);
            }

            $paymentMethod->detach();

            return response()->json([
                'success' => true,
                'message' => 'Método de pago eliminado'
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al eliminar método de pago: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Webhook de Stripe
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

        // Manejar el evento
        switch ($event->type) {
            case 'payment_intent.succeeded':
                $this->handlePaymentIntentSucceeded($event->data->object);
                break;
            case 'payment_intent.payment_failed':
                $this->handlePaymentIntentFailed($event->data->object);
                break;
            default:
                // Evento no manejado
                break;
        }

        return response()->json(['status' => 'success']);
    }

    /**
     * Obtener o crear customer de Stripe
     */
    private function getOrCreateStripeCustomer($user)
    {
        if ($user->stripe_customer_id) {
            try {
                return Customer::retrieve($user->stripe_customer_id);
            } catch (\Exception $e) {
                // Si el customer no existe, crear uno nuevo
            }
        }

        $customer = Customer::create([
            'email' => $user->email,
            'name' => $user->name,
            'metadata' => [
                'user_id' => $user->id,
            ],
        ]);

        $user->update(['stripe_customer_id' => $customer->id]);

        return $customer;
    }

    /**
     * Manejar pago exitoso
     */
    private function handleSuccessfulPayment($order, $paymentIntent)
    {
        DB::transaction(function() use ($order, $paymentIntent) {
            // Actualizar orden
            $order->update([
                'payment_status' => 'completed',
                'payment_authorized' => true,
                'status' => 'confirmed',
                'confirmed_at' => now(),
            ]);

            // Actualizar pago
            Payment::where('stripe_payment_intent_id', $paymentIntent->id)
                ->update([
                    'status' => 'completed',
                    'completed_at' => now(),
                    'stripe_charge_id' => $paymentIntent->latest_charge ?? null,
                ]);
        });
    }

    /**
     * Manejar Payment Intent exitoso (webhook)
     */
    private function handlePaymentIntentSucceeded($paymentIntent)
    {
        $order = Order::where('stripe_payment_intent_id', $paymentIntent->id)->first();
        
        if ($order) {
            $this->handleSuccessfulPayment($order, $paymentIntent);
        }
    }

    /**
     * Manejar Payment Intent fallido (webhook)
     */
    private function handlePaymentIntentFailed($paymentIntent)
    {
        DB::transaction(function() use ($paymentIntent) {
            Order::where('stripe_payment_intent_id', $paymentIntent->id)
                ->update([
                    'payment_status' => 'failed',
                    'status' => 'cancelled',
                    'cancelled_at' => now(),
                    'cancellation_reason' => 'Pago fallido',
                ]);

            Payment::where('stripe_payment_intent_id', $paymentIntent->id)
                ->update([
                    'status' => 'failed',
                    'failed_at' => now(),
                ]);
        });
    }
} 