<?php

namespace App\Http\Controllers;

use App\Services\StripePaymentService;
use Illuminate\Http\Request;
use App\Models\Order;
use App\Models\Restaurant;
use Illuminate\Support\Facades\Log;

class PaymentController extends Controller
{
    protected $stripePaymentService;

    public function __construct(StripePaymentService $stripePaymentService)
    {
        $this->stripePaymentService = $stripePaymentService;
    }

    /**
     * Process payment using Stripe only
     */
    public function processPayment(Request $request)
    {
        try {
            $order = Order::findOrFail($request->order_id);
            $restaurant = $order->restaurant;

            // Validate restaurant has Stripe configured
            if (!$restaurant->paymentSettings || !$restaurant->paymentSettings->isReadyForPayments()) {
                return response()->json([
                    'success' => false,
                    'error' => 'Restaurant payment processing not configured'
                ], 400);
            }

            // Prepare payment data
            $paymentData = [
                'amount' => $order->total,
                'description' => "Order #{$order->id} from {$restaurant->name}",
                'order_id' => $order->id,
            ];

            // Process payment using Stripe
            $response = $this->stripePaymentService->processPayment($paymentData, $restaurant);

            if ($response['success']) {
                // Update order with payment intent
                $order->update([
                    'payment_status' => 'processing',
                    'payment_transaction_id' => $response['payment_intent_id'],
                ]);

                return response()->json([
                    'success' => true,
                    'client_secret' => $response['client_secret'],
                    'payment_intent_id' => $response['payment_intent_id'],
                ]);
            }

            return response()->json([
                'success' => false,
                'error' => $response['error']
            ], 400);

        } catch (\Exception $e) {
            Log::error('Payment processing error: ' . $e->getMessage());
            
            return response()->json([
                'success' => false,
                'error' => 'Payment processing failed'
            ], 500);
        }
    }

    /**
     * Confirm payment (callback from frontend)
     */
    public function confirmPayment(Request $request)
    {
        try {
            $request->validate([
                'payment_intent_id' => 'required|string'
            ]);

            $response = $this->stripePaymentService->confirmPayment($request->payment_intent_id);

            if ($response['success']) {
                return response()->json([
                    'success' => true,
                    'message' => 'Payment confirmed successfully'
                ]);
            }

            return response()->json([
                'success' => false,
                'error' => 'Payment confirmation failed'
            ], 400);

        } catch (\Exception $e) {
            Log::error('Payment confirmation error: ' . $e->getMessage());
            
            return response()->json([
                'success' => false,
                'error' => 'Payment confirmation failed'
            ], 500);
        }
    }
} 