<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\PaymentController;
use App\Http\Controllers\Api\StripeConnectController;

/*
|--------------------------------------------------------------------------
| Payment API Routes
|--------------------------------------------------------------------------
|
| Rutas de pagos para la API de EatzHub
|
*/

Route::prefix('payments')->group(function () {
    // Rutas publicas
    Route::post('/webhook/stripe', [StripeConnectController::class, 'webhook']);
    
    // Rutas autenticadas
    Route::middleware('auth:sanctum')->group(function () {
        // Payment Intents para marketplace
        Route::post('/create-marketplace-intent', [StripeConnectController::class, 'createMarketplacePaymentIntent']);
        
        // Gestion de pagos regulares
        Route::post('/create-intent', [PaymentController::class, 'createPaymentIntent']);
        Route::get('/methods', [PaymentController::class, 'getPaymentMethods']);
        Route::delete('/methods/{paymentMethodId}', [PaymentController::class, 'deletePaymentMethod']);
        
        // Informacion del marketplace (solo admin)
        Route::get('/marketplace/balance', [StripeConnectController::class, 'getMarketplaceBalance']);
        Route::get('/marketplace/transactions', [StripeConnectController::class, 'getMarketplaceTransactions']);
        Route::get('/marketplace/commissions', [StripeConnectController::class, 'getMarketplaceCommissions']);
        
        // Calculos y utilidades
        Route::post('/calculate-distribution', [StripeConnectController::class, 'calculateFundDistribution']);
        
        // Pagos de comisiones (solo admin)
        Route::post('/pay-seller-commissions', [StripeConnectController::class, 'paySellerCommissions']);
    });
});

// Webhooks externos
Route::prefix('webhooks')->group(function () {
    Route::post('/stripe', [StripeConnectController::class, 'webhook']);
    Route::post('/payment-success', [PaymentController::class, 'webhook']);
}); 