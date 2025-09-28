<?php

namespace App\Services;

use Stripe\Stripe;
use Stripe\PaymentIntent;
use Stripe\Account;
use Stripe\AccountLink;
use Stripe\Transfer;
use Stripe\Exception\ApiErrorException;
use Illuminate\Support\Facades\Log;
use App\Models\Restaurant;
use App\Models\Setting;

class StripePaymentService
{
    protected $stripe;
    protected $commissionRate;

    /**
     * Constructor del servicio Stripe
     */
    public function __construct()
    {
        // Configurar Stripe con las llaves de la base de datos (centralizadas)
        $stripeSecretKey = \App\Models\Setting::getValue('stripe_secret_key');
        
        if ($stripeSecretKey) {
            Stripe::setApiKey($stripeSecretKey);
        } else {
            // Fallback al config si no hay configuración en BD
            Stripe::setApiKey(config('services.stripe.secret'));
        }
        
        // Configurar comisión del marketplace
        $this->commissionRate = \App\Models\Setting::getValue('stripe_commission_rate', 10);
    }

    /**
     * Crear cuenta de Stripe Connect para el restaurante (Express o Standard)
     *
     * @param Restaurant $restaurant
     * @param string $type 'express' or 'standard'
     * @return array
     */
    public function createExpressAccount(Restaurant $restaurant, $type = 'standard')
    {
        try {
            // Intentar primero con Express, si falla usar Standard
            $accountData = [
                'type' => $type,
                'country' => 'US',
                'capabilities' => [
                    'card_payments' => ['requested' => true],
                    'transfers' => ['requested' => true],
                ],
            ];

            // Solo agregar email para Express, Standard no lo requiere
            if ($type === 'express') {
                $accountData['email'] = $restaurant->email ?? $restaurant->user->email;
                $accountData['business_type'] = 'company';
                $accountData['company'] = [
                    'name' => $restaurant->name,
                    'phone' => $restaurant->phone,
                ];
                $accountData['business_profile'] = [
                    'mcc' => '5812', // Restaurant MCC code
                    'name' => $restaurant->name,
                    'product_description' => $restaurant->description ?? 'Restaurant services',
                    'support_phone' => $restaurant->phone,
                    'url' => $restaurant->website,
                ];
            }

            $account = Account::create($accountData);

            // Guardar ID de cuenta en la configuración de pagos
            $restaurant->paymentSettings()->updateOrCreate(
                ['restaurant_id' => $restaurant->id],
                [
                    'stripe_account_id' => $account->id,
                    'payment_provider' => 'stripe',
                    'is_active' => false, // Se activa después del onboarding
                ]
            );

            return [
                'success' => true,
                'account_id' => $account->id,
                'account' => $account,
            ];

        } catch (ApiErrorException $e) {
            Log::error('Error al crear cuenta Stripe Express: ' . $e->getMessage());
            
            return [
                'success' => false,
                'error' => $e->getMessage(),
            ];
        }
    }

    /**
     * Crear Account Link para onboarding
     *
     * @param string $accountId
     * @param string $returnUrl
     * @param string $refreshUrl
     * @return array
     */
    public function createAccountLink($accountId, $returnUrl = null, $refreshUrl = null)
    {
        try {
            $returnUrl = $returnUrl ?? route('restaurant.settings.payment');
            $refreshUrl = $refreshUrl ?? route('restaurant.settings.payment');

            $accountLink = AccountLink::create([
                'account' => $accountId,
                'refresh_url' => $refreshUrl,
                'return_url' => $returnUrl,
                'type' => 'account_onboarding',
            ]);

            return [
                'success' => true,
                'url' => $accountLink->url,
            ];

        } catch (ApiErrorException $e) {
            Log::error('Error al crear Account Link: ' . $e->getMessage());
            
            return [
                'success' => false,
                'error' => $e->getMessage(),
            ];
        }
    }

    /**
     * Procesar un pago centralizado (Marketplace Model)
     * Todos los pagos van a la cuenta principal, sin Stripe Connect
     *
     * @param array $paymentData
     * @param Restaurant $restaurant
     * @return array
     */
    public function processMarketplacePayment(array $paymentData, Restaurant $restaurant = null)
    {
        try {
            // Usar las llaves configuradas en el admin
            $stripeSecretKey = \App\Models\Setting::getValue('stripe_secret_key');
            if ($stripeSecretKey) {
                Stripe::setApiKey($stripeSecretKey);
            }
            
            $amount = round($paymentData['amount'] * 100); // Convertir a centavos
            
            // Calcular distribución de fondos usando datos completos del pedido
            $fundDistribution = $this->calculateFundDistribution(
                $paymentData['amount'], 
                $restaurant ? $restaurant->id : null,
                $paymentData['subtotal'] ?? null,
                $paymentData['delivery_type'] ?? 'delivery'
            );
            
            // Datos del PaymentIntent - TODOS los pagos van a TU cuenta principal
            $intentData = [
                'amount' => $amount,
                'currency' => \App\Models\Setting::getValue('payment_currency', 'usd'),
                'automatic_payment_methods' => ['enabled' => true],
                'description' => $paymentData['description'] ?? 'Pedido en EatzHub',
                'metadata' => [
                    'order_id' => $paymentData['order_id'] ?? null,
                    'restaurant_id' => $restaurant ? $restaurant->id : null,
                    'restaurant_name' => $restaurant ? $restaurant->name : null,
                    'marketplace' => 'EatzHub',
                    'marketplace_commission' => $fundDistribution['marketplace_amount'],
                    'restaurant_amount' => $fundDistribution['restaurant_amount'],
                    'commission_rate' => $fundDistribution['service_fee_rate'] ?? 0,
                ]
            ];

            // Crear PaymentIntent en TU cuenta principal (no transferencias automáticas)
            $paymentIntent = PaymentIntent::create($intentData);

            return [
                'success' => true,
                'payment_intent_id' => $paymentIntent->id,
                'client_secret' => $paymentIntent->client_secret,
                'amount' => $paymentData['amount'],
                'fund_distribution' => $fundDistribution
            ];

        } catch (ApiErrorException $e) {
            Log::error('Error al procesar pago marketplace: ' . $e->getMessage(), [
                'restaurant_id' => $restaurant ? $restaurant->id : null,
                'error' => $e->getMessage(),
            ]);

            return [
                'success' => false,
                'error' => $e->getMessage(),
            ];
        }
    }

    /**
     * Calcular distribución de fondos entre marketplace y restaurante
     * NUEVO MODELO: Service Fee + Platform Fees van a marketplace, resto al restaurante
     *
     * @param float $amount
     * @param int $restaurantId
     * @param float|null $subtotal
     * @param string $deliveryType
     * @return array
     */
    public function calculateFundDistribution($amount, $restaurantId, $subtotal = null, $deliveryType = 'delivery')
    {
        $restaurant = Restaurant::find($restaurantId);
        
        if (!$restaurant) {
            return [
                'marketplace_amount' => $amount,
                'restaurant_amount' => 0,
                'service_fee_rate' => 0,
            ];
        }

        // ✅ USAR FEES ESPECÍFICAS DEL RESTAURANTE en lugar de CommissionService
        if (!$subtotal) {
            $subtotal = $amount * 0.75; // Aproximación conservadora
        }
        
        // Calcular fees específicas del restaurante
        $feeBreakdown = $restaurant->calculateOrderFees($subtotal, $deliveryType);
        
        // Si el restaurante no tiene fees específicas, usar CommissionService como fallback
        if (!isset($feeBreakdown['restaurant_specific']) || !$feeBreakdown['restaurant_specific']) {
            $commissionService = new \App\Services\CommissionService();
            $breakdown = $commissionService->calculateOrderBreakdown($subtotal, $deliveryType);
            
            $marketplaceAmount = $breakdown['service_fee_amount'] + $breakdown['platform_fee'] + $breakdown['delivery_fee'];
            $restaurantAmount = $breakdown['subtotal'] + $breakdown['tax_amount'];
        } else {
            // ✅ USAR FEES ESPECÍFICAS DEL RESTAURANTE
            $marketplaceAmount = $feeBreakdown['total_fees']; // Todas las fees van a marketplace
            $restaurantAmount = $feeBreakdown['subtotal']; // Restaurante recibe solo el subtotal
            
            // Agregar tax al restaurante si aplica
            $taxAmount = $restaurant->tax_percentage > 0 ? ($subtotal * $restaurant->tax_percentage / 100) : 0;
            $restaurantAmount += $taxAmount;
        }
        
        // Preparar datos de retorno
        $result = [
            'marketplace_amount' => $marketplaceAmount,
            'restaurant_amount' => $restaurantAmount,
        ];
        
        // Agregar datos específicos según el tipo de cálculo usado
        if (!isset($feeBreakdown['restaurant_specific']) || !$feeBreakdown['restaurant_specific']) {
            // Usando CommissionService
            $result['service_fee_rate'] = $breakdown['service_fee_rate'];
            $result['platform_earnings'] = $breakdown['platform_earnings'];
            $result['restaurant_receives'] = $breakdown['restaurant_receives'];
            $result['breakdown'] = $breakdown;
        } else {
            // Usando fees específicas del restaurante
            $result['service_fee_rate'] = 0; // No hay service fee fijo
            $result['platform_earnings'] = $marketplaceAmount;
            $result['restaurant_receives'] = $restaurantAmount;
            $result['breakdown'] = $feeBreakdown;
            $result['restaurant_specific'] = true;
        }
        
        return $result;
    }

    /**
     * Obtener estado de una cuenta de Stripe Connect
     *
     * @param string $accountId
     * @return array
     */
    public function getAccountStatus($accountId)
    {
        try {
            $account = Account::retrieve($accountId);
            
            return [
                'success' => true,
                'account' => $account,
                'charges_enabled' => $account->charges_enabled,
                'details_submitted' => $account->details_submitted,
                'payouts_enabled' => $account->payouts_enabled,
                'requirements' => $account->requirements,
            ];

        } catch (ApiErrorException $e) {
            return [
                'success' => false,
                'error' => $e->getMessage(),
            ];
        }
    }

    /**
     * Confirmar un PaymentIntent (usado en webhooks o callback)
     *
     * @param string $paymentIntentId
     * @return array
     */
    public function confirmPayment($paymentIntentId)
    {
        try {
            $paymentIntent = PaymentIntent::retrieve($paymentIntentId);
            
            if ($paymentIntent->status === 'succeeded') {
                return [
                    'success' => true,
                    'payment_intent' => $paymentIntent,
                    'amount' => $paymentIntent->amount / 100, // Convertir de centavos
                ];
            }

            return [
                'success' => false,
                'status' => $paymentIntent->status,
            ];

        } catch (ApiErrorException $e) {
            return [
                'success' => false,
                'error' => $e->getMessage(),
            ];
        }
    }

    /**
     * Obtener balance del marketplace
     *
     * @return array
     */
    public function getBalance()
    {
        try {
            $balance = \Stripe\Balance::retrieve();
            
            return [
                'success' => true,
                'available' => $balance->available,
                'pending' => $balance->pending,
            ];

        } catch (ApiErrorException $e) {
            return [
                'success' => false,
                'error' => $e->getMessage(),
            ];
        }
    }

    /**
     * Webhook handler para eventos de Stripe
     *
     * @param array $payload
     * @param string $signature
     * @return array
     */
    public function handleWebhook($payload, $signature)
    {
        try {
            $event = \Stripe\Webhook::constructEvent(
                $payload,
                $signature,
                config('services.stripe.webhook_secret')
            );

            switch ($event['type']) {
                case 'payment_intent.succeeded':
                    $this->handlePaymentSucceeded($event['data']['object']);
                    break;
                    
                case 'account.updated':
                    $this->handleAccountUpdated($event['data']['object']);
                    break;
                    
                case 'payment_intent.payment_failed':
                    $this->handlePaymentFailed($event['data']['object']);
                    break;
                    
                default:
                    Log::info('Unhandled Stripe webhook event: ' . $event['type']);
            }

            return ['success' => true];

        } catch (\Exception $e) {
            Log::error('Stripe webhook error: ' . $e->getMessage());
            return ['success' => false, 'error' => $e->getMessage()];
        }
    }

    /**
     * Handle successful payment
     */
    protected function handlePaymentSucceeded($paymentIntent)
    {
        Log::info('Payment succeeded', ['payment_intent_id' => $paymentIntent['id']]);
        
        if (isset($paymentIntent['metadata']['order_id'])) {
            $orderId = $paymentIntent['metadata']['order_id'];
            // Actualizar estado de la orden
            \App\Models\Order::where('id', $orderId)->update([
                'payment_status' => 'paid',
                'payment_transaction_id' => $paymentIntent['id'],
            ]);
        }
    }

    /**
     * Handle account updates
     */
    protected function handleAccountUpdated($account)
    {
        // Actualizar estado de la cuenta del restaurante
        $paymentSettings = \App\Models\RestaurantPaymentSetting::where('stripe_account_id', $account['id'])->first();
        
        if ($paymentSettings) {
            $paymentSettings->update([
                'is_active' => $account['charges_enabled'] && $account['details_submitted']
            ]);
        }
    }

    /**
     * Handle failed payment
     */
    protected function handlePaymentFailed($paymentIntent)
    {
        Log::error('Payment failed', ['payment_intent_id' => $paymentIntent['id']]);
        
        if (isset($paymentIntent['metadata']['order_id'])) {
            $orderId = $paymentIntent['metadata']['order_id'];
            \App\Models\Order::where('id', $orderId)->update([
                'payment_status' => 'failed',
            ]);
        }
    }

    /**
     * Crear payout para un restaurante
     *
     * @param string $accountId
     * @param int $amount
     * @return array
     */
    public function createPayout($accountId, $amount)
    {
        try {
            $payout = \Stripe\Payout::create([
                'amount' => $amount,
                'currency' => 'usd',
            ], ['stripe_account' => $accountId]);
            
            Log::info('Payout created successfully', [
                'account_id' => $accountId,
                'amount' => $amount,
                'payout_id' => $payout->id
            ]);
            
            return [
                'success' => true,
                'payout_id' => $payout->id,
                'amount' => $payout->amount,
                'status' => $payout->status
            ];

        } catch (ApiErrorException $e) {
            Log::error('Error creating payout: ' . $e->getMessage(), [
                'account_id' => $accountId,
                'amount' => $amount
            ]);
            
            return [
                'success' => false,
                'error' => $e->getMessage(),
            ];
        }
    }

    /**
     * Transferir fondos automáticamente a restaurante después del pago
     *
     * @param string $paymentIntentId
     * @param int $restaurantId
     * @return array
     */
    public function transferToRestaurant($paymentIntentId, $restaurantId)
    {
        try {
            $restaurant = Restaurant::find($restaurantId);
            
            if (!$restaurant || !$restaurant->paymentSettings || !$restaurant->paymentSettings->stripe_account_id) {
                return [
                    'success' => false,
                    'error' => 'Restaurant not found or Stripe account not configured'
                ];
            }

            // Obtener el PaymentIntent para calcular la distribución
            $paymentIntent = PaymentIntent::retrieve($paymentIntentId);
            $orderAmount = $paymentIntent->amount / 100; // Convertir de centavos
            
            // ✅ OBTENER EL CHARGE ID del PaymentIntent
            $chargeId = null;
            if ($paymentIntent->charges && $paymentIntent->charges->data) {
                $chargeId = $paymentIntent->charges->data[0]->id;
            }
            
            if (!$chargeId) {
                return [
                    'success' => false,
                    'error' => 'No charge found for this PaymentIntent'
                ];
            }
            
            // Calcular distribución de fondos
            $fundDistribution = $this->calculateFundDistribution(
                $orderAmount,
                $restaurantId
            );
            
            $restaurantAmount = $fundDistribution['restaurant_amount'];
            
            // Crear transferencia automática
            $transfer = Transfer::create([
                'amount' => round($restaurantAmount * 100), // Convertir a centavos
                'currency' => 'usd',
                'destination' => $restaurant->paymentSettings->stripe_account_id,
                'source_transaction' => $chargeId, // ✅ USAR CHARGE ID en lugar de PaymentIntent ID
                'description' => "Payment for order - {$restaurant->name}",
                'metadata' => [
                    'restaurant_id' => $restaurantId,
                    'restaurant_name' => $restaurant->name,
                    'order_amount' => $orderAmount,
                    'restaurant_amount' => $restaurantAmount,
                    'marketplace_amount' => $fundDistribution['marketplace_amount']
                ]
            ]);
            
            // ✅ NUEVO: Registrar transferencia en la base de datos
            $order = \App\Models\Order::where('stripe_payment_intent_id', $paymentIntentId)->first();
            
            if ($order) {
                \App\Models\Transfer::create([
                    'stripe_transfer_id' => $transfer->id,
                    'order_id' => $order->id,
                    'restaurant_id' => $restaurantId,
                    'payment_intent_id' => $paymentIntentId,
                    'amount' => $restaurantAmount,
                    'currency' => 'usd',
                    'status' => 'pending',
                    'description' => "Payment for order #{$order->order_number} - {$restaurant->name}",
                    'metadata' => [
                        'restaurant_id' => $restaurantId,
                        'restaurant_name' => $restaurant->name,
                        'order_amount' => $orderAmount,
                        'restaurant_amount' => $restaurantAmount,
                        'marketplace_amount' => $fundDistribution['marketplace_amount'],
                        'order_number' => $order->order_number
                    ]
                ]);
            }
            
            Log::info('Transfer created successfully', [
                'transfer_id' => $transfer->id,
                'restaurant_id' => $restaurantId,
                'amount' => $restaurantAmount,
                'payment_intent_id' => $paymentIntentId
            ]);
            
            return [
                'success' => true,
                'transfer_id' => $transfer->id,
                'amount' => $restaurantAmount,
                'restaurant_name' => $restaurant->name
            ];

        } catch (ApiErrorException $e) {
            Log::error('Error creating transfer: ' . $e->getMessage(), [
                'payment_intent_id' => $paymentIntentId,
                'restaurant_id' => $restaurantId
            ]);
            
            return [
                'success' => false,
                'error' => $e->getMessage(),
            ];
        }
    }

    /**
     * Obtener balance de una cuenta de restaurante
     *
     * @param string $accountId
     * @return array
     */
    public function getAccountBalance($accountId)
    {
        try {
            $balance = \Stripe\Balance::retrieve(['stripe_account' => $accountId]);
            
            return [
                'success' => true,
                'available' => $balance->available,
                'pending' => $balance->pending,
                'instant_available' => $balance->instant_available ?? [],
            ];

        } catch (ApiErrorException $e) {
            Log::error('Error getting account balance: ' . $e->getMessage(), [
                'account_id' => $accountId
            ]);
            
            return [
                'success' => false,
                'error' => $e->getMessage(),
            ];
        }
    }

    /**
     * Obtener transacciones de una cuenta de restaurante
     *
     * @param string $accountId
     * @param int $limit
     * @return array
     */
    public function getTransactions($accountId, $limit = 50)
    {
        try {
            $transactions = \Stripe\BalanceTransaction::all([
                'limit' => $limit,
                'stripe_account' => $accountId
            ]);
            
            return [
                'success' => true,
                'transactions' => $transactions->data
            ];

        } catch (ApiErrorException $e) {
            Log::error('Error getting transactions: ' . $e->getMessage(), [
                'account_id' => $accountId
            ]);
            
            return [
                'success' => false,
                'error' => $e->getMessage(),
            ];
        }
    }

    /**
     * Obtener reporte de fees para una cuenta
     *
     * @param string $accountId
     * @param string $startDate
     * @param string $endDate
     * @return array
     */
    public function getFeeReport($accountId, $startDate, $endDate)
    {
        try {
            $fees = \Stripe\BalanceTransaction::all([
                'stripe_account' => $accountId,
                'created' => [
                    'gte' => strtotime($startDate),
                    'lte' => strtotime($endDate)
                ],
                'type' => 'charge'
            ]);
            
            return [
                'success' => true,
                'fees' => $fees->data
            ];

        } catch (ApiErrorException $e) {
            Log::error('Error getting fee report: ' . $e->getMessage(), [
                'account_id' => $accountId
            ]);
            
            return [
                'success' => false,
                'error' => $e->getMessage(),
            ];
        }
    }

    /**
     * Limpiar cuentas de Stripe Connect huérfanas (sin restaurante asociado)
     * 
     * @return array
     */
    public function cleanupOrphanedStripeAccounts()
    {
        try {
            Log::info('Starting cleanup of orphaned Stripe accounts');
            
            // Buscar configuraciones de pago sin restaurante asociado
            $orphanedSettings = \App\Models\RestaurantPaymentSetting::whereDoesntHave('restaurant')
                ->whereNotNull('stripe_account_id')
                ->get();

            $cleanedUp = [];
            $errors = [];

            foreach ($orphanedSettings as $setting) {
                try {
                    $stripeAccountId = $setting->stripe_account_id;
                    
                    Log::info("Processing orphaned Stripe account", [
                        'payment_setting_id' => $setting->id,
                        'restaurant_id' => $setting->restaurant_id,
                        'stripe_account_id' => $stripeAccountId
                    ]);

                    // Verificar si la cuenta aún existe en Stripe
                    $account = Account::retrieve($stripeAccountId);
                    
                    if ($account) {
                        // Verificar si hay balance pendiente
                        $balance = $this->getAccountBalance($stripeAccountId);
                        $hasBalance = false;
                        $balanceAmount = 0;

                        if ($balance && isset($balance['available']) && !empty($balance['available'])) {
                            $balanceAmount = $balance['available'][0]['amount'] ?? 0;
                            $hasBalance = $balanceAmount > 0;
                        }

                        $cleanedUp[] = [
                            'payment_setting_id' => $setting->id,
                            'restaurant_id' => $setting->restaurant_id,
                            'stripe_account_id' => $stripeAccountId,
                            'account_email' => $account->email ?? 'unknown',
                            'account_country' => $account->country ?? 'unknown',
                            'has_balance' => $hasBalance,
                            'balance_amount' => $balanceAmount,
                            'currency' => $balance['available'][0]['currency'] ?? 'USD',
                            'status' => 'found_in_stripe'
                        ];

                        Log::info("Found orphaned Stripe account with details", [
                            'stripe_account_id' => $stripeAccountId,
                            'email' => $account->email,
                            'has_balance' => $hasBalance,
                            'balance_amount' => $balanceAmount
                        ]);
                    }

                    // Eliminar la configuración de pago huérfana de la base de datos
                    $setting->delete();

                } catch (\Exception $e) {
                    $errors[] = [
                        'payment_setting_id' => $setting->id,
                        'stripe_account_id' => $setting->stripe_account_id,
                        'error' => $e->getMessage()
                    ];
                    
                    Log::error("Error processing orphaned Stripe account", [
                        'payment_setting_id' => $setting->id,
                        'stripe_account_id' => $setting->stripe_account_id,
                        'error' => $e->getMessage()
                    ]);
                }
            }

            Log::info('Completed cleanup of orphaned Stripe accounts', [
                'total_processed' => count($orphanedSettings),
                'cleaned_up' => count($cleanedUp),
                'errors' => count($errors)
            ]);

            return [
                'success' => true,
                'total_processed' => count($orphanedSettings),
                'cleaned_up' => $cleanedUp,
                'errors' => $errors
            ];

        } catch (\Exception $e) {
            Log::error('Error during Stripe cleanup: ' . $e->getMessage());
            
            return [
                'success' => false,
                'error' => $e->getMessage()
            ];
        }
    }

    /**
     * Obtener información detallada de una cuenta de Stripe Connect
     * 
     * @param string $accountId
     * @return array|null
     */
    public function getStripeAccountDetails($accountId)
    {
        try {
            $account = Account::retrieve($accountId);
            $balance = $this->getAccountBalance($accountId);
            
            return [
                'account_id' => $account->id,
                'email' => $account->email,
                'country' => $account->country,
                'type' => $account->type,
                'business_type' => $account->business_type,
                'company_name' => $account->company->name ?? null,
                'charges_enabled' => $account->charges_enabled,
                'payouts_enabled' => $account->payouts_enabled,
                'details_submitted' => $account->details_submitted,
                'created' => date('Y-m-d H:i:s', $account->created),
                'balance' => $balance
            ];
            
        } catch (ApiErrorException $e) {
            Log::error('Error getting Stripe account details: ' . $e->getMessage(), [
                'account_id' => $accountId
            ]);
            
            return null;
        }
    }
} 