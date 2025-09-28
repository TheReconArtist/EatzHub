<?php

namespace App\Services;

use Stripe\Stripe;
use Stripe\PaymentIntent;
use Stripe\Exception\ApiErrorException;
use Illuminate\Support\Facades\Log;
use App\Models\Restaurant;
use App\Models\Setting;

class MarketplacePaymentService
{
    protected $commissionRate;

    public function __construct()
    {
        $stripeSecretKey = Setting::getValue('stripe_secret_key');
        
        if ($stripeSecretKey) {
            Stripe::setApiKey($stripeSecretKey);
        }
        
        $this->commissionRate = Setting::getValue('stripe_commission_rate', 10);
    }

    public function processPayment(array $paymentData, Restaurant $restaurant = null)
    {
        try {
            $amount = round($paymentData['amount'] * 100);
            $fundDistribution = $this->calculateFundDistribution($paymentData['amount'], $restaurant ? $restaurant->id : null);
            
            $intentData = [
                'amount' => $amount,
                'currency' => Setting::getValue('payment_currency', 'usd'),
                'automatic_payment_methods' => ['enabled' => true],
                'description' => $paymentData['description'] ?? 'Pedido en EatzHub',
                'metadata' => [
                    'order_id' => $paymentData['order_id'] ?? null,
                    'restaurant_id' => $restaurant ? $restaurant->id : null,
                    'restaurant_name' => $restaurant ? $restaurant->name : null,
                    'marketplace' => 'EatzHub',
                    'marketplace_commission' => $fundDistribution['marketplace_amount'],
                    'restaurant_amount' => $fundDistribution['restaurant_amount'],
                    'commission_rate' => $fundDistribution['commission_rate'],
                ]
            ];

            $paymentIntent = PaymentIntent::create($intentData);

            return [
                'success' => true,
                'payment_intent_id' => $paymentIntent->id,
                'client_secret' => $paymentIntent->client_secret,
                'amount' => $paymentData['amount'],
                'fund_distribution' => $fundDistribution
            ];

        } catch (ApiErrorException $e) {
            Log::error('Error al procesar pago marketplace: ' . $e->getMessage());
            return ['success' => false, 'error' => $e->getMessage()];
        }
    }

    public function calculateFundDistribution($amount, $restaurantId)
    {
        $marketplaceAmount = ($amount * $this->commissionRate) / 100;
        $restaurantAmount = $amount - $marketplaceAmount;

        return [
            'marketplace_amount' => $marketplaceAmount,
            'restaurant_amount' => $restaurantAmount,
            'commission_rate' => $this->commissionRate,
        ];
    }
}
