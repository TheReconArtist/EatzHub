<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ApiController;

/*
|--------------------------------------------------------------------------
| API Routes - EatzHub Marketplace
|--------------------------------------------------------------------------
|
| Archivo principal de rutas API reorganizado para mejor mantenimiento.
| Las rutas especificas estan organizadas en archivos separados.
|
*/

// ================================
// RUTAS PUBLICAS (Sin autenticacion)
// ================================

// Informacion general de la API
Route::get('/info', function () {
    return response()->json([
        'app' => 'EatzHub Marketplace API',
        'version' => '2.0.0',
        'description' => 'API completa para marketplace de delivery con multiples roles',
        'features' => [
            'Autenticacion multi-rol',
            'Stripe Connect para pagos distribuidos',
            'Sistema territorial de sellers',
            'Gestion completa de comisiones',
            'Dashboard para todos los roles',
            'Analiticas avanzadas',
            'Integracion con Shipday',
            'Sistema de notificaciones en tiempo real',
            'Gestion de emails con templates'
        ],
        'roles' => ['admin', 'seller', 'restaurant', 'customer'],
        'integrations' => [
            'stripe' => [
                'enabled' => !empty(config('services.stripe.secret')),
                'connect_enabled' => true,
                'description' => 'Pagos distribuidos con Stripe Connect'
            ],
            'shipday' => [
                'enabled' => \App\Models\Setting::getValue('shipday_enabled', '0') === '1',
                'auto_dispatch' => \App\Models\Setting::getValue('shipday_auto_dispatch', '0') === '1',
                'webhook_available' => true,
                'tracking_available' => true,
                'description' => 'Integracion de delivery con Shipday'
            ],
            'pusher' => [
                'enabled' => !empty(config('broadcasting.connections.pusher.key')),
                'description' => 'Notificaciones en tiempo real'
            ],
            'email' => [
                'enabled' => true,
                'templates_available' => true,
                'driver' => \App\Models\Setting::getValue('mail_driver', 'log'),
                'description' => 'Sistema de emails con templates'
            ]
        ],
        'api_features' => [
            'authentication' => 'Laravel Sanctum',
            'rate_limiting' => '60 requests/minute',
            'pagination' => 'Cursor and offset pagination',
            'file_uploads' => 'Images up to 5MB',
            'webhooks' => 'Stripe and Shipday webhooks',
            'real_time' => 'Pusher broadcasting'
        ],
        'documentation' => url('/api/documentation'),
        'status' => 'active',
        'timestamp' => now()->toISOString()
    ]);
});

// Utilidades publicas
Route::get('/geocode', [ApiController::class, 'geocode']);
Route::post('/calculate-fees', [ApiController::class, 'calculateFees']);

// ================================
// INCLUIR ARCHIVOS DE RUTAS ESPECIFICAS
// ================================

// Rutas de autenticacion
require __DIR__.'/api/auth.php';

// Rutas de administracion
require __DIR__.'/api/admin.php';

// Rutas de sellers
require __DIR__.'/api/seller.php';

// Rutas de restaurantes
require __DIR__.'/api/restaurant.php';

// Rutas de clientes
require __DIR__.'/api/customer.php';

// Rutas de pagos
require __DIR__.'/api/payments.php';

// ================================
// RUTAS DE PRUEBA Y DESARROLLO
// ================================
Route::prefix('test')->group(function () {
    // Informacion de la API
    Route::get('/ping', function () {
        return response()->json([
            'message' => 'EatzHub Marketplace API is running',
            'timestamp' => now()->toISOString(),
            'version' => '2.0.0'
        ]);
    });
    
    // Test de autenticacion
    Route::middleware('auth:sanctum')->get('/auth', function (Request $request) {
        return response()->json([
            'authenticated' => true,
            'user' => $request->user(),
            'role' => $request->user()->role,
            'timestamp' => now()->toISOString()
        ]);
    });
    
    // Test de roles
    Route::middleware('auth:sanctum')->get('/roles/{role}', function (Request $request, $role) {
        $user = $request->user();
        return response()->json([
            'user_role' => $user->role,
            'requested_role' => $role,
            'has_access' => $user->role === $role || $user->role === 'admin',
            'timestamp' => now()->toISOString()
        ]);
    });
});

// ================================
// INTEGRACIONES EXTERNAS
// ================================
Route::prefix('integrations')->group(function () {
    // Shipday webhook
    Route::post('/shipday/webhook', [\App\Http\Controllers\ShipdayController::class, 'webhook'])->name('api.shipday.webhook');
    
    // Rutas adicionales de Shipday (requieren autenticacion)
    Route::middleware('auth:sanctum')->group(function () {
        Route::get('/shipday/track/{orderId}', [\App\Http\Controllers\ShipdayController::class, 'trackDelivery']);
        Route::post('/shipday/dispatch/{orderId}', [\App\Http\Controllers\ShipdayController::class, 'dispatchOrder']);
    });
});

// ================================
// FALLBACK PARA RUTAS NO ENCONTRADAS
// ================================
Route::fallback(function () {
    return response()->json([
        'success' => false,
        'message' => 'Endpoint no encontrado',
        'available_endpoints' => [
            'GET /api/info' => 'Informacion de la API',
            'POST /api/auth/login' => 'Iniciar sesion',
            'POST /api/auth/register' => 'Registrarse',
            'GET /api/restaurants' => 'Listar restaurantes',
            'GET /api/admin/dashboard' => 'Dashboard admin (requiere auth)',
            'GET /api/seller/dashboard' => 'Dashboard seller (requiere auth)',
            'GET /api/restaurant/dashboard' => 'Dashboard restaurant (requiere auth)',
        ]
    ], 404);
}); 