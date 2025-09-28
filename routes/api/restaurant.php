<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\RestaurantController;
use App\Http\Controllers\Api\RestaurantManagementController;

/*
|--------------------------------------------------------------------------
| Restaurant API Routes
|--------------------------------------------------------------------------
|
| Rutas de restaurantes para la API de EatzHub
|
*/

// Restaurantes publicos (para navegacion)
Route::prefix('restaurants')->group(function () {
    Route::get('/', [RestaurantController::class, 'index']);
    Route::get('/search/nearby', [RestaurantController::class, 'findNearby']);
    Route::get('/categories/list', [RestaurantController::class, 'getCategories']);
    Route::get('/{restaurant}/menu', [RestaurantController::class, 'menu']);
    Route::get('/{restaurant}', [RestaurantController::class, 'show']);
});

// Gestion de restaurantes (requiere autenticacion)
Route::prefix('restaurant')->middleware('auth:sanctum')->group(function () {
    // Dashboard del restaurante
    Route::get('/dashboard', [RestaurantManagementController::class, 'dashboard']);
    
    // Gestion de productos/menu
    Route::prefix('products')->group(function () {
        Route::get('/', [RestaurantManagementController::class, 'getProducts']);
        Route::post('/', [RestaurantManagementController::class, 'createProduct']);
        Route::put('/{productId}', [RestaurantManagementController::class, 'updateProduct']);
        Route::delete('/{productId}', [RestaurantManagementController::class, 'deleteProduct']);
    });
    
    // Gestion de ordenes
    Route::prefix('orders')->group(function () {
        Route::get('/', [RestaurantManagementController::class, 'getOrders']);
        Route::put('/{orderId}/status', [RestaurantManagementController::class, 'updateOrderStatus']);
    });
    
    // Configuracion de pagos Stripe Connect
    Route::prefix('payments')->group(function () {
        Route::get('/settings', [RestaurantManagementController::class, 'getPaymentSettings']);
        Route::post('/stripe/create-account', [RestaurantManagementController::class, 'createStripeAccount']);
        Route::post('/stripe/onboarding-link', [RestaurantManagementController::class, 'createStripeOnboardingLink']);
        Route::get('/stripe/account-status', [RestaurantManagementController::class, 'getStripeAccountStatus']);
    });
    
    // Ofertas especiales
    Route::prefix('offers')->group(function () {
        Route::get('/', [RestaurantManagementController::class, 'getSpecialOffers']);
        Route::post('/', [RestaurantManagementController::class, 'createSpecialOffer']);
    });
    
    // Reportes y analiticas
    Route::get('/reports', [RestaurantManagementController::class, 'getReports']);
}); 