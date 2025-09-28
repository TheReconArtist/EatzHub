<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\CartController;
use App\Http\Controllers\Api\OrderController;
use App\Http\Controllers\Api\RestaurantController;

/*
|--------------------------------------------------------------------------
| Customer API Routes
|--------------------------------------------------------------------------
|
| Rutas de clientes para la API de EatzHub
|
*/

Route::prefix('customer')->middleware('auth:sanctum')->group(function () {
    // Carrito de compras
    Route::prefix('cart')->group(function () {
        Route::get('/', [CartController::class, 'index']);
        Route::post('/add', [CartController::class, 'addItem']);
        Route::put('/items/{itemId}', [CartController::class, 'updateItem']);
        Route::delete('/items/{itemId}', [CartController::class, 'removeItem']);
        Route::delete('/clear', [CartController::class, 'clear']);
        Route::post('/change-restaurant', [CartController::class, 'changeRestaurant']);
    });
    
    // Gestion de ordenes
    Route::prefix('orders')->group(function () {
        Route::get('/', [OrderController::class, 'index']);
        Route::post('/', [OrderController::class, 'store']);
        Route::get('/{orderId}', [OrderController::class, 'show']);
        Route::get('/{orderId}/tracking', [OrderController::class, 'getTracking']);
        Route::post('/{orderId}/cancel', [OrderController::class, 'cancel']);
    });
    
    // Favoritos
    Route::prefix('favorites')->group(function () {
        Route::get('/', [RestaurantController::class, 'getFavorites']);
        Route::post('/{restaurantId}', [RestaurantController::class, 'addToFavorites']);
        Route::delete('/{restaurantId}', [RestaurantController::class, 'removeFromFavorites']);
    });
}); 