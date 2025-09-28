<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\SellerController;

/*
|--------------------------------------------------------------------------
| Seller API Routes
|--------------------------------------------------------------------------
|
| Rutas de sellers para la API de EatzHub
|
*/

Route::prefix('seller')->middleware('auth:sanctum')->group(function () {
    // Dashboard del seller
    Route::get('/dashboard', [SellerController::class, 'dashboard']);
    
    // Gestion de restaurantes
    Route::prefix('restaurants')->group(function () {
        Route::get('/', [SellerController::class, 'getRestaurants']);
        Route::post('/register', [SellerController::class, 'registerRestaurant']);
    });
    
    // Gestion de ordenes
    Route::get('/orders', [SellerController::class, 'getOrders']);
    
    // Gestion de comisiones
    Route::get('/commissions', [SellerController::class, 'getCommissions']);
    
    // Sistema de metas
    Route::prefix('goals')->group(function () {
        Route::get('/', [SellerController::class, 'getGoals']);
        Route::post('/', [SellerController::class, 'createGoal']);
        Route::put('/{goalId}', [SellerController::class, 'updateGoal']);
        Route::delete('/{goalId}', [SellerController::class, 'deleteGoal']);
    });
    
    // Sistema de bonos
    Route::get('/bonuses', [SellerController::class, 'getBonuses']);
    
    // Sistema de retiros
    Route::prefix('withdrawals')->group(function () {
        Route::get('/', [SellerController::class, 'getWithdrawals']);
        Route::post('/request', [SellerController::class, 'requestWithdrawal']);
    });
    
    // Sistema territorial (solo sellers territoriales)
    Route::get('/territories', [SellerController::class, 'getTerritories']);
    
    // Analiticas del seller
    Route::get('/analytics', [SellerController::class, 'getAnalytics']);
}); 