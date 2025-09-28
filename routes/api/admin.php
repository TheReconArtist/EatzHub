<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AdminController;

/*
|--------------------------------------------------------------------------
| Admin API Routes
|--------------------------------------------------------------------------
|
| Rutas de administracion para la API de EatzHub
|
*/

Route::prefix('admin')->middleware('auth:sanctum')->group(function () {
    // Dashboard principal
    Route::get('/dashboard', [AdminController::class, 'dashboard']);
    
    // Gestion de usuarios
    Route::prefix('users')->group(function () {
        Route::get('/', [AdminController::class, 'getUsers']);
        Route::post('/', [AdminController::class, 'createUser']);
        Route::put('/{id}', [AdminController::class, 'updateUser']);
        Route::delete('/{id}', [AdminController::class, 'deleteUser']);
    });
    
    // Gestion de restaurantes
    Route::prefix('restaurants')->group(function () {
        Route::get('/', [AdminController::class, 'getRestaurants']);
        Route::post('/{id}/toggle-status', [AdminController::class, 'toggleRestaurantStatus']);
    });
    
    // Gestion de sellers
    Route::prefix('sellers')->group(function () {
        Route::get('/', [AdminController::class, 'getSellers']);
    });
    
    // Gestion de ordenes
    Route::prefix('orders')->group(function () {
        Route::get('/', [AdminController::class, 'getOrders']);
        Route::put('/{id}/status', [AdminController::class, 'updateOrderStatus']);
    });
    
    // Gestion de comisiones
    Route::prefix('commissions')->group(function () {
        Route::get('/', [AdminController::class, 'getCommissions']);
    });
    
    // Configuraciones del sistema
    Route::prefix('settings')->group(function () {
        Route::get('/', [AdminController::class, 'getSettings']);
        Route::put('/', [AdminController::class, 'updateSettings']);
    });
    
    // Gestion de categorias
    Route::prefix('categories')->group(function () {
        Route::get('/', [AdminController::class, 'getCategories']);
        Route::post('/', [AdminController::class, 'createCategory']);
    });
    
    // Reportes financieros
    Route::get('/reports/financial', [AdminController::class, 'getFinancialReports']);
}); 