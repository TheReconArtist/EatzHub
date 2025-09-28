<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Seller\DashboardController as SellerDashboardController;
use App\Http\Controllers\Admin\CommissionController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use App\Http\Controllers\RestaurantController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CheckoutController;
use Illuminate\Support\Facades\Broadcast;
use App\Http\Controllers\RefundController;
use App\Http\Controllers\Restaurant\SettingsController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\UnifiedRestaurantRegistrationController;


// Language routes removed - app now English only

Route::get('/', [\App\Http\Controllers\HomeController::class, 'index'])->name('home');
Route::post('/find-nearby', [\App\Http\Controllers\HomeController::class, 'findNearby'])->name('find.nearby');

// Public restaurant routes
Route::get('/restaurants', [RestaurantController::class, 'index'])->name('restaurants.index');
Route::get('/restaurants/{restaurant}', [RestaurantController::class, 'show'])->name('restaurants.show');
Route::get('/restaurants/{restaurant}/products/{product}', [RestaurantController::class, 'productDetail'])->name('restaurants.products.detail');

// Basic public routes
Route::get('/about', function () {
    return view('pages.about');
})->name('about');

Route::get('/growth-partners', function () {
    return view('pages.growth-partners');
})->name('growth.partners');

// Special promotions page
Route::get('/promotions/special', function () {
    return view('pages.special-promotions');
})->name('promotions.special');

// Invitation tracking routes (public)
Route::get('/invite/{invitationCode}', [\App\Http\Controllers\InvitationTrackingController::class, 'redirect'])->name('invitation.redirect');
Route::post('/track/conversion', [\App\Http\Controllers\InvitationTrackingController::class, 'trackConversion'])->name('track.conversion');
Route::get('/api/invitation/{invitationCode}/stats', [\App\Http\Controllers\InvitationTrackingController::class, 'getLinkStats'])->name('invitation.stats');
Route::post('/webhook/invitation-conversion', [\App\Http\Controllers\InvitationTrackingController::class, 'webhookConversion'])->name('webhook.invitation');

// Restaurant registration routes
Route::get('/restaurant/register', [UnifiedRestaurantRegistrationController::class, 'showRegistrationForm'])->name('restaurant.register');
Route::post('/restaurant/register', [UnifiedRestaurantRegistrationController::class, 'register'])->name('restaurant.register.submit');

// Google Places API routes for registration
Route::get('/api/places/suggestions', [UnifiedRestaurantRegistrationController::class, 'getPlacesSuggestions'])->name('api.places.suggestions');
Route::get('/api/places/details', [UnifiedRestaurantRegistrationController::class, 'getPlaceDetails'])->name('api.places.details');

Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
Route::post('/cart/add', [CartController::class, 'addToCart'])->name('cart.add');
Route::post('/cart/update', [CartController::class, 'updateCart'])->name('cart.update');
Route::post('/cart/remove', [CartController::class, 'removeFromCart'])->name('cart.remove');
Route::post('/cart/clear', [CartController::class, 'clearCart'])->name('cart.clear');
Route::get('/cart/mini', [CartController::class, 'getMiniCart'])->name('cart.mini');

// Rutas para checkout y órdenes - sin autenticación para permitir checkout automático
Route::get('/checkout', [CheckoutController::class, 'index'])->name('checkout');
Route::post('/checkout', [CheckoutController::class, 'processOrder'])->name('checkout.process');
Route::post('/checkout/calculate-fees', [CheckoutController::class, 'calculateFees'])->name('checkout.calculate-fees');
Route::post('/checkout/create-pending-order', [CheckoutController::class, 'createPendingOrder'])->name('checkout.create-pending-order');
Route::post('/checkout/check-email', [CheckoutController::class, 'checkEmail'])->name('checkout.check-email');
Route::post('/checkout/login', [CheckoutController::class, 'loginDuringCheckout'])->name('checkout.login');
Route::get('/orders/confirmation/{order}', [CheckoutController::class, 'confirmation'])->name('orders.confirmation');

// Rutas de registro - Redirigir al nuevo sistema unificado
Route::get('/restaurant/register', function() {
    return redirect()->route('unified-restaurant.register');
})->name('restaurant.register');

// Mantener compatibilidad con rutas existentes
Route::post('/restaurant/register', [\App\Http\Controllers\RestaurantRegistrationController::class, 'register'])->name('restaurant.register.submit');
Route::get('/restaurant/register/cities-by-state', [\App\Http\Controllers\RestaurantRegistrationController::class, 'getCitiesByState'])->name('restaurant.register.cities-by-state');

Route::get('/seller/register', function () {
    return view('auth.seller-register');
})->name('seller.register');

// Unified Restaurant Registration Routes
Route::prefix('restaurant')->name('unified-restaurant.')->group(function () {
    Route::get('/register-new', [UnifiedRestaurantRegistrationController::class, 'showRegistrationForm'])->name('register');
    Route::post('/register-new', [UnifiedRestaurantRegistrationController::class, 'register'])->name('register.submit');
    Route::get('/places/search', [UnifiedRestaurantRegistrationController::class, 'searchPlaces'])->name('places.search');
    Route::get('/places/details', [UnifiedRestaurantRegistrationController::class, 'getPlaceDetails'])->name('places.details');
});

// Enhanced restaurant search routes
Route::get('/restaurants/search-location', [RestaurantController::class, 'searchByLocation'])->name('restaurants.search.location');

// Redirigir /dashboard a la ruta específica según el rol
Route::get('/dashboard', function () {
    $role = Auth::user()->role;
    switch ($role) {
        case 'admin':
            return redirect()->route('admin.dashboard');
        case 'seller':
            return redirect()->route('seller.dashboard');
        case 'restaurant':
            return redirect()->route('restaurant.dashboard');
        case 'customer':
            return redirect()->route('customer.dashboard');
        default:
            return view('dashboard');
    }
})->middleware('auth')->name('dashboard');

// Grupo de rutas autenticadas
Route::middleware('auth')->group(function () {
    // General profile routes for all authenticated users
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    
    // Rutas para notificaciones
    Route::get('/notifications', [\App\Http\Controllers\NotificationController::class, 'index'])->name('notifications.index');
    Route::get('/notifications/unread', [\App\Http\Controllers\NotificationController::class, 'getUnread'])->name('notifications.unread');
    Route::post('/notifications/{id}/read', [\App\Http\Controllers\NotificationController::class, 'markAsRead'])->name('notifications.read');
    Route::post('/notifications/read-all', [\App\Http\Controllers\NotificationController::class, 'markAllAsRead'])->name('notifications.read-all');
    Route::delete('/notifications/{id}', [\App\Http\Controllers\NotificationController::class, 'destroy'])->name('notifications.destroy');
    
    // Rutas para el Seller (Vendedor)
    Route::prefix('seller')->name('seller.')->middleware('auth')->group(function () {
        // Dashboard principal
        Route::get('/dashboard', [SellerDashboardController::class, 'index'])->name('dashboard');
        
        // Gestión de restaurantes
        Route::get('/restaurants', [SellerDashboardController::class, 'restaurants'])->name('restaurants');
        Route::get('/restaurants/register', [SellerDashboardController::class, 'showRegisterForm'])->name('register-restaurant');
        Route::get('/restaurants/{id}', [SellerDashboardController::class, 'restaurantDetails'])->name('restaurant-details');
        Route::post('/restaurants/register', [SellerDashboardController::class, 'registerRestaurant'])->name('register-restaurant.store');
        Route::post('/restaurants/contact', [SellerDashboardController::class, 'contactRestaurant'])->name('contact-restaurant');
        
        // Red de restaurantes
        Route::get('/network', [SellerDashboardController::class, 'network'])->name('network');
        
        // Comisiones
        Route::get('/commissions', [SellerDashboardController::class, 'commissions'])->name('commissions');
        
        // Órdenes
        Route::get('/orders', [SellerDashboardController::class, 'orders'])->name('orders');
        Route::get('/orders/{id}', [SellerDashboardController::class, 'showOrder'])->name('orders.show');
        
        // Analíticas y estadísticas
        Route::get('/analytics', [SellerDashboardController::class, 'analytics'])->name('analytics');
        Route::get('/forecasts', [SellerDashboardController::class, 'forecasts'])->name('forecasts');
        
        // Retiros
        Route::post('/withdraw', [SellerDashboardController::class, 'requestWithdrawal'])->name('withdraw');
        
        // Sistema de metas
        Route::get('/goals', [SellerDashboardController::class, 'goals'])->name('goals');
        Route::post('/goals', [SellerDashboardController::class, 'storeGoal'])->name('goals.store');
        Route::put('/goals/{goal}', [SellerDashboardController::class, 'updateGoal'])->name('goals.update');
        Route::delete('/goals/{goal}', [SellerDashboardController::class, 'deleteGoal'])->name('goals.delete');
        
        // Enlaces de invitación
        Route::get('/invitation-links', [SellerDashboardController::class, 'invitationLinks'])->name('invitation-links');
        Route::post('/invitation-links', [SellerDashboardController::class, 'storeInvitationLink'])->name('invitation-links.store');
        Route::put('/invitation-links/{link}', [SellerDashboardController::class, 'updateInvitationLink'])->name('invitation-links.update');
        Route::delete('/invitation-links/{link}', [SellerDashboardController::class, 'deleteInvitationLink'])->name('invitation-links.delete');
        Route::get('/invitation-links/{link}/stats', [SellerDashboardController::class, 'invitationLinkStats'])->name('invitation-links.stats');
        
        // Bonificaciones
        Route::get('/bonuses', [SellerDashboardController::class, 'bonuses'])->name('bonuses');
        
        // Territorios (solo para sellers territoriales)
        Route::get('/territories', [SellerDashboardController::class, 'territories'])->name('territories');
        
        // Territorial Management (for territorial sellers only)
        Route::middleware(\App\Http\Middleware\TerritorialSellerMiddleware::class)->prefix('territorial')->name('territorial.')->group(function () {
            Route::get('/restaurants', [SellerDashboardController::class, 'territorialRestaurants'])->name('restaurants');
        });
    });
    
    // Rutas para el Restaurant
    Route::prefix('restaurant')->name('restaurant.')->middleware('auth')->group(function () {
        Route::get('/dashboard', function () {
            if (auth()->user()->role !== 'restaurant' && auth()->user()->role !== 'admin') {
                return redirect('/');
            }
            return app()->make(\App\Http\Controllers\Restaurant\DashboardController::class)->index();
        })->name('dashboard');

        // Onboarding Routes
        Route::prefix('onboarding')->name('onboarding.')->group(function () {
            Route::get('/', [\App\Http\Controllers\Restaurant\OnboardingController::class, 'index'])->name('index');
            Route::get('/start', [\App\Http\Controllers\Restaurant\OnboardingController::class, 'start'])->name('start');
            Route::get('/step/{step}', [\App\Http\Controllers\Restaurant\OnboardingController::class, 'showStep'])->name('step');
            Route::post('/step/{step}/complete', [\App\Http\Controllers\Restaurant\OnboardingController::class, 'completeStep'])->name('complete');
            Route::get('/skip', [\App\Http\Controllers\Restaurant\OnboardingController::class, 'skip'])->name('skip');
            Route::get('/progress', [\App\Http\Controllers\Restaurant\OnboardingController::class, 'getProgress'])->name('progress');
            Route::get('/checklist', [\App\Http\Controllers\Restaurant\OnboardingController::class, 'checklist'])->name('checklist');
            Route::post('/detect-progress', [\App\Http\Controllers\Restaurant\OnboardingController::class, 'detectProgress'])->name('detect-progress');
        });
        
        Route::get('/menu', function () {
            if (auth()->user()->role !== 'restaurant' && auth()->user()->role !== 'admin') {
                return redirect('/');
            }
            return app()->make(\App\Http\Controllers\Restaurant\DashboardController::class)->menu();
        })->name('menu');
        
        Route::get('/orders', function (Request $request) {
            if (auth()->user()->role !== 'restaurant' && auth()->user()->role !== 'admin') {
                return redirect('/');
            }
            return app()->make(\App\Http\Controllers\Restaurant\DashboardController::class)->orders($request);
        })->name('orders');
        
        Route::get('/orders/{id}', function ($id) {
            if (auth()->user()->role !== 'restaurant' && auth()->user()->role !== 'admin') {
                return redirect('/');
            }
            return app()->make(\App\Http\Controllers\Restaurant\DashboardController::class)->showOrder($id);
        })->name('orders.show');
        
        // Live Orders Management
        Route::prefix('live-orders')->name('live-orders.')->group(function () {
            Route::get('/', [\App\Http\Controllers\Restaurant\LiveOrderController::class, 'index'])->name('index');
            Route::get('/{id}/edit', [\App\Http\Controllers\Restaurant\LiveOrderController::class, 'show'])->name('edit');
            Route::put('/{id}', [\App\Http\Controllers\Restaurant\LiveOrderController::class, 'update'])->name('update');
            Route::post('/{id}/approve', [\App\Http\Controllers\Restaurant\LiveOrderController::class, 'approve'])->name('approve');
            Route::post('/{id}/process-payment', [\App\Http\Controllers\Restaurant\LiveOrderController::class, 'processPayment'])->name('process-payment');
            Route::post('/{id}/reject', [\App\Http\Controllers\Restaurant\LiveOrderController::class, 'reject'])->name('reject');
            Route::get('/{id}/data', [\App\Http\Controllers\Restaurant\LiveOrderController::class, 'getOrderData'])->name('data');
        });
        
        Route::get('/analytics', function () {
            if (auth()->user()->role !== 'restaurant' && auth()->user()->role !== 'admin') {
                return redirect('/');
            }
            return app()->make(\App\Http\Controllers\Restaurant\DashboardController::class)->analytics();
        })->name('analytics');
        
        Route::get('/reviews', function () {
            if (auth()->user()->role !== 'restaurant' && auth()->user()->role !== 'admin') {
                return redirect('/');
            }
            return app()->make(\App\Http\Controllers\Restaurant\DashboardController::class)->reviews();
        })->name('reviews');
        
        Route::post('/orders/{id}/status', function (Request $request, $id) {
            $user = auth()->user();
            
            // Verificar rol básico
            if ($user->role !== 'restaurant' && $user->role !== 'admin') {
                if ($request->expectsJson() || $request->ajax()) {
                    return response()->json(['error' => 'Unauthorized - Invalid role'], 403);
                }
                return redirect('/');
            }
            
            // Si es restaurante, verificar que la orden pertenezca a su restaurante
            if ($user->role === 'restaurant') {
                $restaurant = \App\Models\Restaurant::where('user_id', $user->id)->first();
                
                if (!$restaurant) {
                    if ($request->expectsJson() || $request->ajax()) {
                        return response()->json(['error' => 'Unauthorized - No restaurant found'], 403);
                    }
                    return redirect('/');
                }
                
                $order = \App\Models\Order::find($id);
                if (!$order || $order->restaurant_id !== $restaurant->id) {
                    if ($request->expectsJson() || $request->ajax()) {
                        return response()->json(['error' => 'Unauthorized - Order not found or not owned'], 403);
                    }
                    return redirect('/');
                }
            }
            
            return app()->make(\App\Http\Controllers\Restaurant\DashboardController::class)->updateOrderStatus($request, $id);
        })->name('orders.update-status');
        
        // Ruta para cambiar el estado del restaurante (abierto/cerrado)
        Route::post('/toggle-status', function () {
            if (auth()->user()->role !== 'restaurant') {
                return redirect('/');
            }
            return app()->make(\App\Http\Controllers\Restaurant\DashboardController::class)->toggleStatus();
        })->name('toggle-status');
        
        // Rutas para gestión de productos
        Route::resource('products', \App\Http\Controllers\Restaurant\ProductController::class);
        
        // Ruta para importar productos desde CSV
        Route::post('/products/import', [\App\Http\Controllers\Restaurant\ProductController::class, 'import'])->name('products.import');
        
        // Ruta para toggle availability
        Route::post('/products/{product}/toggle-availability', [\App\Http\Controllers\Restaurant\ProductController::class, 'toggleAvailability'])->name('products.toggle-availability');
        
        // Ruta para bulk update
        Route::post('/products/bulk-update', [\App\Http\Controllers\Restaurant\ProductController::class, 'bulkUpdate'])->name('products.bulk-update');
        
        // Rutas para personalización de productos
        Route::prefix('products')->name('products.')->group(function() {
            Route::get('/{product}/customize', [\App\Http\Controllers\Restaurant\ProductCustomizationController::class, 'edit'])
                ->name('customize.edit');
            Route::post('/{product}/customize', [\App\Http\Controllers\Restaurant\ProductCustomizationController::class, 'updateCustomization'])
                ->name('customize.update');
            
            // Rutas para horarios específicos del producto
            Route::get('/{product}/hours', [\App\Http\Controllers\Restaurant\ProductController::class, 'editHours'])
                ->name('hours.edit');
            Route::put('/{product}/hours', [\App\Http\Controllers\Restaurant\ProductController::class, 'updateHours'])
                ->name('hours.update');
            Route::get('/{product}/availability', [\App\Http\Controllers\Restaurant\ProductController::class, 'checkAvailability'])
                ->name('availability');
            
            // Ruta para actualizar opciones
            Route::post('/{product}/update-options', [\App\Http\Controllers\Restaurant\ProductCustomizationController::class, 'updateOptions'])
                ->name('updateOptions');
                
            // Ruta para actualizar grupos de personalización
            Route::post('/{product}/update-customization-groups', [\App\Http\Controllers\Restaurant\ProductCustomizationController::class, 'updateCustomizationGroups'])
                ->name('updateCustomizationGroups');
                
            // Rutas para opciones (tamaño, tipo de masa, etc.)
            Route::post('/{product}/options', [\App\Http\Controllers\Restaurant\ProductCustomizationController::class, 'addOption'])
                ->name('options.add');
            Route::get('/options/{option}/edit', [\App\Http\Controllers\Restaurant\ProductCustomizationController::class, 'getProductOption'])
                ->name('options.edit');
            Route::post('/options/{option}/values', [\App\Http\Controllers\Restaurant\ProductCustomizationController::class, 'addOptionValue'])
                ->name('options.values.add');
            Route::delete('/options/{option}', [\App\Http\Controllers\Restaurant\ProductCustomizationController::class, 'deleteOption'])
                ->name('options.delete');
            Route::delete('/option-values/{value}', [\App\Http\Controllers\Restaurant\ProductCustomizationController::class, 'deleteOptionValue'])
                ->name('options.values.delete');
            Route::post('/options/order', [\App\Http\Controllers\Restaurant\ProductCustomizationController::class, 'updateOptionOrder'])
                ->name('options.order');
            Route::post('/option-values/order', [\App\Http\Controllers\Restaurant\ProductCustomizationController::class, 'updateOptionValueOrder'])
                ->name('options.values.order');
                
            // Rutas para grupos de personalización (ingredientes, salsas, etc.)
            Route::post('/{product}/groups', [\App\Http\Controllers\Restaurant\ProductCustomizationController::class, 'addCustomizationGroup'])
                ->name('groups.add');
            Route::get('/groups/{group}/edit', [\App\Http\Controllers\Restaurant\ProductCustomizationController::class, 'getCustomizationGroup'])
                ->name('groups.edit');
            Route::post('/groups/{group}/ingredients', [\App\Http\Controllers\Restaurant\ProductCustomizationController::class, 'addIngredient'])
                ->name('groups.ingredients.add');
            Route::delete('/groups/{group}', [\App\Http\Controllers\Restaurant\ProductCustomizationController::class, 'deleteCustomizationGroup'])
                ->name('groups.delete');
            Route::delete('/ingredients/{ingredient}', [\App\Http\Controllers\Restaurant\ProductCustomizationController::class, 'deleteIngredient'])
                ->name('groups.ingredients.delete');
            Route::post('/groups/order', [\App\Http\Controllers\Restaurant\ProductCustomizationController::class, 'updateGroupOrder'])
                ->name('groups.order');
            Route::post('/ingredients/order', [\App\Http\Controllers\Restaurant\ProductCustomizationController::class, 'updateIngredientOrder'])
                ->name('groups.ingredients.order');
        });
        
        // Rutas para ofertas especiales de restaurantes
        Route::resource('special-offers', \App\Http\Controllers\Restaurant\SpecialOfferController::class);
        Route::post('special-offers/{specialOffer}/toggle', [\App\Http\Controllers\Restaurant\SpecialOfferController::class, 'toggleStatus'])->name('special-offers.toggle');
        Route::post('special-offers/{specialOffer}/toggle-featured', [\App\Http\Controllers\Restaurant\SpecialOfferController::class, 'toggleFeatured'])->name('special-offers.toggle-featured');
        
        // Rutas para reportes de restaurantes
        Route::prefix('reports')->name('reports.')->group(function () {
            Route::get('/', function () {
                if (auth()->user()->role !== 'restaurant' && auth()->user()->role !== 'admin') {
                    return redirect('/');
                }
                return app()->make(\App\Http\Controllers\Restaurant\ReportController::class)->index();
            })->name('index');
            
            Route::get('/sales', function () {
                if (auth()->user()->role !== 'restaurant' && auth()->user()->role !== 'admin') {
                    return redirect('/');
                }
                return app()->make(\App\Http\Controllers\Restaurant\ReportController::class)->sales();
            })->name('sales');
            
            Route::get('/products', function () {
                if (auth()->user()->role !== 'restaurant' && auth()->user()->role !== 'admin') {
                    return redirect('/');
                }
                return app()->make(\App\Http\Controllers\Restaurant\ReportController::class)->products();
            })->name('products');
            
            Route::get('/orders', function () {
                if (auth()->user()->role !== 'restaurant' && auth()->user()->role !== 'admin') {
                    return redirect('/');
                }
                return app()->make(\App\Http\Controllers\Restaurant\ReportController::class)->orders();
            })->name('orders');
        });
        
        // Configuración de pagos
        Route::get('/settings/payment', [SettingsController::class, 'paymentSettings'])->name('settings.payment');
        Route::post('/settings/payment', [SettingsController::class, 'updatePaymentSettings'])->name('settings.payment.update');
        Route::post('/settings/payment/toggle', [SettingsController::class, 'togglePaymentStatus'])->name('settings.payment.toggle');
        
        // Configuración general
        Route::get('/settings/general', [\App\Http\Controllers\Restaurant\SettingsController::class, 'showGeneralSettings'])->name('settings.general');
        Route::post('/settings/general', [\App\Http\Controllers\Restaurant\SettingsController::class, 'updateGeneralSettings'])->name('settings.general.update');
        
        // Configuración de horarios
        Route::get('/settings/hours', [\App\Http\Controllers\Restaurant\SettingsController::class, 'showHoursSettings'])->name('settings.hours');
        Route::post('/settings/hours', [\App\Http\Controllers\Restaurant\SettingsController::class, 'updateHoursSettings'])->name('settings.hours.update');
        
        // Configuración de entrega
        Route::get('/settings/delivery', [\App\Http\Controllers\Restaurant\SettingsController::class, 'showDeliverySettings'])->name('settings.delivery');
        Route::post('/settings/delivery', [\App\Http\Controllers\Restaurant\SettingsController::class, 'updateDeliverySettings'])->name('settings.delivery.update');
        
        // Configuración de notificaciones
        Route::get('/settings/notification', [\App\Http\Controllers\Restaurant\SettingsController::class, 'showNotificationSettings'])->name('settings.notification');
        Route::post('/settings/notification', [\App\Http\Controllers\Restaurant\SettingsController::class, 'updateNotificationSettings'])->name('settings.notification.update');
        
        // Perfil de restaurante
        Route::get('/profile', [\App\Http\Controllers\Restaurant\SettingsController::class, 'showProfile'])->name('profile');
        Route::post('/profile', [\App\Http\Controllers\Restaurant\SettingsController::class, 'updateProfile'])->name('profile.update');
        
        // Reportes
        Route::get('/reports', [\App\Http\Controllers\Restaurant\ReportController::class, 'index'])->name('reports');
        Route::get('/reports/sales', [\App\Http\Controllers\Restaurant\ReportController::class, 'sales'])->name('reports.sales');
        Route::get('/reports/products', [\App\Http\Controllers\Restaurant\ReportController::class, 'products'])->name('reports.products');
        Route::get('/reports/orders', [\App\Http\Controllers\Restaurant\ReportController::class, 'orders'])->name('reports.orders');
        
        // Gestión de devoluciones
        Route::prefix('refunds')->name('refunds.')->group(function() {
            Route::get('/', [\App\Http\Controllers\Restaurant\RefundController::class, 'index'])->name('index');
            Route::get('/{id}', [\App\Http\Controllers\Restaurant\RefundController::class, 'show'])->name('show');
            Route::post('/{id}/approve', [\App\Http\Controllers\Restaurant\RefundController::class, 'approve'])->name('approve');
            Route::post('/{id}/reject', [\App\Http\Controllers\Restaurant\RefundController::class, 'reject'])->name('reject');
            Route::post('/{id}/partial', [\App\Http\Controllers\Restaurant\RefundController::class, 'partialApprove'])->name('partial');
        });
        
        // Rutas para gestión de sucursales
        Route::prefix('branches')->name('branches.')->group(function() {
            Route::get('/', [\App\Http\Controllers\Restaurant\BranchController::class, 'index'])->name('index');
            Route::get('/create', [\App\Http\Controllers\Restaurant\BranchController::class, 'create'])->name('create');
            Route::post('/', [\App\Http\Controllers\Restaurant\BranchController::class, 'store'])->name('store');
            Route::get('/{id}', [\App\Http\Controllers\Restaurant\BranchController::class, 'show'])->name('show');
            Route::get('/{id}/edit', [\App\Http\Controllers\Restaurant\BranchController::class, 'edit'])->name('edit');
            Route::put('/{id}', [\App\Http\Controllers\Restaurant\BranchController::class, 'update'])->name('update');
            Route::delete('/{id}', [\App\Http\Controllers\Restaurant\BranchController::class, 'destroy'])->name('destroy');
            Route::post('/{id}/sync-products', [\App\Http\Controllers\Restaurant\BranchController::class, 'syncProducts'])->name('sync-products');
        });
        
        // Rutas para plantillas de menú
        Route::prefix('menu-templates')->name('menu-templates.')->group(function() {
            Route::get('/', [\App\Http\Controllers\Restaurant\MenuTemplateController::class, 'index'])->name('index');
            Route::get('/recommended', [\App\Http\Controllers\Restaurant\MenuTemplateController::class, 'recommended'])->name('recommended');
            
            // Editor visual de plantillas
            Route::get('/create', [\App\Http\Controllers\Restaurant\MenuTemplateEditorController::class, 'create'])->name('create');
            Route::post('/store', [\App\Http\Controllers\Restaurant\MenuTemplateEditorController::class, 'store'])->name('store');
            Route::get('/{menuTemplate}/edit', [\App\Http\Controllers\Restaurant\MenuTemplateEditorController::class, 'edit'])->name('edit');
            Route::put('/{menuTemplate}/update', [\App\Http\Controllers\Restaurant\MenuTemplateEditorController::class, 'update'])->name('update');
            Route::post('/{menuTemplate}/duplicate', [\App\Http\Controllers\Restaurant\MenuTemplateEditorController::class, 'duplicate'])->name('duplicate');
            
            // Gestión de items dentro del editor
            Route::post('/{menuTemplate}/items', [\App\Http\Controllers\Restaurant\MenuTemplateEditorController::class, 'addItem'])->name('add-item');
            Route::get('/{menuTemplate}/items/{item}/edit', [\App\Http\Controllers\Restaurant\MenuTemplateEditorController::class, 'getItem'])->name('get-item');
            Route::put('/{menuTemplate}/items/{item}', [\App\Http\Controllers\Restaurant\MenuTemplateEditorController::class, 'updateItem'])->name('update-item');
            Route::delete('/{menuTemplate}/items/{item}', [\App\Http\Controllers\Restaurant\MenuTemplateEditorController::class, 'deleteItem'])->name('delete-item');
            Route::post('/{menuTemplate}/items/reorder', [\App\Http\Controllers\Restaurant\MenuTemplateEditorController::class, 'reorderItems'])->name('reorder-items');
            
            // Vista y aplicación de plantillas (rutas existentes)
            Route::get('/{menuTemplate}', [\App\Http\Controllers\Restaurant\MenuTemplateController::class, 'show'])->name('show');
            Route::get('/{menuTemplate}/preview', [\App\Http\Controllers\Restaurant\MenuTemplateController::class, 'preview'])->name('preview');
            Route::post('/{menuTemplate}/apply', [\App\Http\Controllers\Restaurant\MenuTemplateController::class, 'apply'])->name('apply');
            Route::get('/{menuTemplate}/items', [\App\Http\Controllers\Restaurant\MenuTemplateController::class, 'getItems'])->name('items');
        });

        // Stripe Routes - ACTIVADAS para sistema de pagos coherente
        Route::post('/stripe/create-account', [\App\Http\Controllers\Restaurant\StripeController::class, 'createAccount'])->name('stripe.create-account');
        Route::post('/stripe/onboarding-link', [\App\Http\Controllers\Restaurant\StripeController::class, 'createOnboardingLink'])->name('stripe.onboarding-link');
        Route::get('/stripe/status', [\App\Http\Controllers\Restaurant\StripeController::class, 'getAccountStatus'])->name('stripe.status');
        Route::post('/stripe/disconnect', [\App\Http\Controllers\Restaurant\StripeController::class, 'disconnect'])->name('stripe.disconnect');
        Route::get('/stripe/return', [\App\Http\Controllers\Restaurant\StripeController::class, 'handleOnboardingReturn'])->name('stripe.return');

        // Banking Routes
        Route::get('/settings/banking', [\App\Http\Controllers\Restaurant\BankingController::class, 'index'])->name('settings.banking');
        Route::post('/settings/banking', [\App\Http\Controllers\Restaurant\BankingController::class, 'update'])->name('settings.banking.update');
        Route::get('/banking/status', [\App\Http\Controllers\Restaurant\BankingController::class, 'status'])->name('banking.status');
        Route::delete('/banking', [\App\Http\Controllers\Restaurant\BankingController::class, 'destroy'])->name('banking.destroy');
    });
});

Route::get('test-notification', function () {
    event(new \App\Events\TestNotification());
    return "Notificación de prueba enviada. Revisa la consola del navegador.";
});

// Ruta para prueba de notificación de cambio de estado de pedido
Route::get('test-order-notification/{id}', function ($id) {
    $order = \App\Models\Order::findOrFail($id);
    event(new \App\Events\OrderStatusChanged($order, 'test_prev', 'test_new'));
    return "Notificación de cambio de estado enviada para orden #" . $order->order_number;
})->name('test.order.notification');

// Secure logout page (no middleware to avoid redirect loops on mobile)
Route::get('/logout-page', function() {
    return view('auth.logout');
})->name('logout.page');

// Ruta de prueba para verificar el sistema
Route::get('/test-route', [\App\Http\Controllers\TestController::class, 'test'])->name('test.route');

// Ruta para Pusher Broadcasting - Autorización
Route::post('/broadcasting/auth', function () {
    return Auth::check() ? Broadcast::auth(request()) : response('', 403);
})->middleware('web');

// Ruta para probar la API de Google Maps
Route::post('/admin/settings/test-google-maps', [\App\Http\Controllers\Admin\SettingController::class, 'testGoogleMaps'])
    ->middleware(['auth'])
    ->name('admin.settings.test-google-maps');

// Rutas para devoluciones (accesibles por todos los roles)
Route::middleware(['auth'])->group(function () {
    // Mostrar historial de devoluciones
    Route::get('/refunds', [\App\Http\Controllers\RefundController::class, 'listRefunds'])
        ->name('refunds.index');
    
    // Mostrar formulario de devolución para una orden específica
    Route::get('/orders/{order}/refund', [\App\Http\Controllers\RefundController::class, 'showRefundForm'])
        ->name('refunds.form');
    
    // Procesar solicitud de devolución
    Route::post('/orders/{order}/refund', [\App\Http\Controllers\RefundController::class, 'processRefund'])
        ->name('refunds.process');
});

// Customer Routes
Route::middleware(['auth', 'role:customer'])->prefix('customer')->name('customer.')->group(function () {
    Route::get('/dashboard', [\App\Http\Controllers\Customer\DashboardController::class, 'index'])->name('dashboard');
    
    // Orders
    Route::get('/orders', [\App\Http\Controllers\Customer\OrderController::class, 'index'])->name('orders');
    Route::get('/orders/{order}', [\App\Http\Controllers\Customer\OrderController::class, 'show'])->name('orders.show');
    
    // Refund requests
    Route::get('/orders/{order}/refund-request', [\App\Http\Controllers\Customer\RefundRequestController::class, 'showRefundRequestForm'])->name('refunds.request.form');
    Route::post('/orders/{order}/refund-request', [\App\Http\Controllers\Customer\RefundRequestController::class, 'submitRefundRequest'])->name('refunds.request.submit');
    
    // Favorites
    Route::get('/favorites', [\App\Http\Controllers\Customer\DashboardController::class, 'favorites'])->name('favorites');
    
    // Addresses
    Route::get('/addresses', [\App\Http\Controllers\Customer\AddressController::class, 'index'])->name('addresses');
    Route::post('/addresses', [\App\Http\Controllers\Customer\AddressController::class, 'store'])->name('addresses.store');
    Route::put('/addresses/{address}', [\App\Http\Controllers\Customer\AddressController::class, 'update'])->name('addresses.update');
    Route::delete('/addresses/{address}', [\App\Http\Controllers\Customer\AddressController::class, 'destroy'])->name('addresses.destroy');
    
    // Security
    Route::get('/security', [\App\Http\Controllers\Customer\SecurityController::class, 'index'])->name('security');
    Route::post('/security/password', [\App\Http\Controllers\Customer\SecurityController::class, 'updatePassword'])->name('security.password');
    Route::post('/security/2fa', [\App\Http\Controllers\Customer\SecurityController::class, 'enable2FA'])->name('security.2fa');
    
    // Notifications
    Route::get('/notifications', [\App\Http\Controllers\Customer\NotificationController::class, 'index'])->name('notifications');
    Route::post('/notifications/update', [\App\Http\Controllers\Customer\NotificationController::class, 'update'])->name('notifications.update');
});

// RUTA DE PRUEBA SIN MIDDLEWARE - ELIMINAR DESPUÉS
Route::get('/test-controller-works', function() {
    try {
        $controller = new \App\Http\Controllers\Admin\SellerTerritorialController();
        return response()->json([
            'message' => 'Controlador territorial funciona perfectamente',
            'controller_exists' => true,
            'timestamp' => now()
        ]);
    } catch(Exception $e) {
        return response()->json([
            'message' => 'Error en el controlador',
            'error' => $e->getMessage(),
            'timestamp' => now()
        ], 500);
    }
});

// Test customer route
Route::get('/test-customer', function() {
    return response()->json([
        'user' => auth()->user() ? auth()->user()->toArray() : 'Not authenticated',
        'role' => auth()->user() ? auth()->user()->role : 'No role',
        'timestamp' => now()
    ]);
})->middleware('auth');

// Panel de Administración
Route::prefix('admin')->name('admin.')->middleware(['auth', 'role:admin'])->group(function() {
    
    // RUTA DE PRUEBA TEMPORAL - ELIMINAR DESPUÉS
    Route::get('/test-territorial', function() {
        return response()->json([
            'message' => 'Ruta territorial funciona correctamente',
            'user' => auth()->user() ? auth()->user()->name : 'No autenticado',
            'role' => auth()->user() ? auth()->user()->role : 'Sin rol',
            'timestamp' => now()
        ]);
    })->name('test.territorial');
    
    // Dashboard del administrador
    Route::get('/dashboard', function () {
        if (auth()->user()->role !== 'admin') {
            return redirect('/');
        }
        return app()->make(\App\Http\Controllers\Admin\DashboardController::class)->index();
    })->name('dashboard');

    // Rutas de configuración - corregir nombres
    Route::get('/settings', [\App\Http\Controllers\Admin\SettingController::class, 'index'])->name('settings.index');
    Route::get('/settings/general', function() {
        return app()->make(\App\Http\Controllers\Admin\SettingController::class)->showGroup('general');
    })->name('settings.general');
    Route::get('/settings/group/{group}', [\App\Http\Controllers\Admin\SettingController::class, 'showGroup'])->name('settings.group');
    Route::put('/settings/{group}', [\App\Http\Controllers\Admin\SettingController::class, 'update'])->name('settings.update');
    Route::post('/settings/email/test', [\App\Http\Controllers\Admin\SettingController::class, 'testEmail'])->name('settings.test-email');
    Route::post('/settings/pusher/test', [\App\Http\Controllers\Admin\SettingController::class, 'testPusher'])->name('settings.test-pusher');
    Route::post('/settings/maps/test', [\App\Http\Controllers\Admin\SettingController::class, 'testGoogleMaps'])->name('settings.test-maps');
    Route::put('/settings/location/update', [\App\Http\Controllers\Admin\SettingController::class, 'updateLocationSettings'])->name('settings.update-location');
    Route::post('/settings/payment/test', [\App\Http\Controllers\Admin\SettingController::class, 'testConnection'])->name('settings.test-connection');
    Route::put('/settings/payment/update', [\App\Http\Controllers\Admin\SettingController::class, 'updatePaymentSettings'])->name('settings.update-payment');
    
    // Rutas para restaurantes admin
    Route::get('/restaurants', function (Illuminate\Http\Request $request) {
        if (auth()->user()->role !== 'admin') {
            return redirect('/');
        }
        return app()->make(\App\Http\Controllers\Admin\DashboardController::class)->restaurants($request);
    })->name('restaurants.index');
    
    Route::get('/restaurants/create', function () {
        if (auth()->user()->role !== 'admin') {
            return redirect('/');
        }
        return app()->make(\App\Http\Controllers\Admin\DashboardController::class)->createRestaurant();
    })->name('restaurants.create');
    
    Route::post('/restaurants', function (Illuminate\Http\Request $request) {
        if (auth()->user()->role !== 'admin') {
            return redirect('/');
        }
        return app()->make(\App\Http\Controllers\Admin\DashboardController::class)->storeRestaurant($request);
    })->name('restaurants.store');
    
    Route::get('/restaurants/{id}', function ($id) {
        if (auth()->user()->role !== 'admin') {
            return redirect('/');
        }
        return app()->make(\App\Http\Controllers\Admin\DashboardController::class)->showRestaurant($id);
    })->name('restaurants.show');
    
    Route::get('/restaurants/{id}/edit', function ($id) {
        if (auth()->user()->role !== 'admin') {
            return redirect('/');
        }
        return app()->make(\App\Http\Controllers\Admin\DashboardController::class)->editRestaurant($id);
    })->name('restaurants.edit');
    
    Route::put('/restaurants/{id}', function (Illuminate\Http\Request $request, $id) {
        if (auth()->user()->role !== 'admin') {
            return redirect('/');
        }
        return app()->make(\App\Http\Controllers\Admin\DashboardController::class)->updateRestaurant($request, $id);
    })->name('restaurants.update');
    
    Route::delete('/restaurants/{id}', function ($id) {
        if (auth()->user()->role !== 'admin') {
            return redirect('/');
        }
        return app()->make(\App\Http\Controllers\Admin\DashboardController::class)->destroyRestaurant($id);
    })->name('restaurants.destroy');
    
    Route::delete('/restaurants-bulk-delete', function (Illuminate\Http\Request $request) {
        if (auth()->user()->role !== 'admin') {
            return redirect('/');
        }
        return app()->make(\App\Http\Controllers\Admin\DashboardController::class)->bulkDeleteRestaurants($request);
    })->name('restaurants.bulk-delete');
    
    Route::post('/restaurants/{id}/toggle', function ($id) {
        if (auth()->user()->role !== 'admin') {
            return redirect('/');
        }
        return app()->make(\App\Http\Controllers\Admin\DashboardController::class)->toggleRestaurantStatus($id);
    })->name('restaurants.toggle');
    
    Route::post('/restaurants/{id}/toggle-featured', function ($id) {
        if (auth()->user()->role !== 'admin') {
            return redirect('/');
        }
        return app()->make(\App\Http\Controllers\Admin\DashboardController::class)->toggleRestaurantFeatured($id);
    })->name('restaurants.toggle-featured');
    
    // Restaurant Tax Settings Routes
    Route::get('/restaurants/{id}/tax-settings', function ($id) {
        if (auth()->user()->role !== 'admin') {
            return redirect('/');
        }
        return app()->make(\App\Http\Controllers\Admin\RestaurantTaxController::class)->index($id);
    })->name('restaurants.tax-settings');
    
    Route::put('/restaurants/{id}/tax-settings', function (Illuminate\Http\Request $request, $id) {
        if (auth()->user()->role !== 'admin') {
            return redirect('/');
        }
        return app()->make(\App\Http\Controllers\Admin\RestaurantTaxController::class)->update($request, $id);
    })->name('restaurants.tax-settings.update');
    
    // Restaurant Associations Management Routes
    Route::get('/restaurants/associations', function () {
        if (auth()->user()->role !== 'admin') {
            return redirect('/');
        }
        return app()->make(\App\Http\Controllers\Admin\RestaurantAssociationController::class)->index();
    })->name('restaurants.associations');
    
    Route::get('/restaurants/associations/{id}/details', function ($id) {
        if (auth()->user()->role !== 'admin') {
            return redirect('/');
        }
        return app()->make(\App\Http\Controllers\Admin\RestaurantAssociationController::class)->getRestaurantDetails($id);
    })->name('restaurants.associations.details');
    
    Route::post('/restaurants/associations/{id}/update', function (Illuminate\Http\Request $request, $id) {
        if (auth()->user()->role !== 'admin') {
            return redirect('/');
        }
        return app()->make(\App\Http\Controllers\Admin\RestaurantAssociationController::class)->updateAssociation($request, $id);
    })->name('restaurants.associations.update');
    
    Route::get('/restaurants/associations/check-issues', function () {
        if (auth()->user()->role !== 'admin') {
            return redirect('/');
        }
        return app()->make(\App\Http\Controllers\Admin\RestaurantAssociationController::class)->checkIssues();
    })->name('restaurants.associations.check-issues');
    
    // Restaurant Menu Management Routes
    Route::prefix('restaurants/{restaurant}/menu')->name('restaurants.menu.')->group(function () {
        Route::get('/', [\App\Http\Controllers\Admin\RestaurantMenuController::class, 'index'])->name('index');
        Route::get('/analytics', [\App\Http\Controllers\Admin\RestaurantMenuController::class, 'analytics'])->name('analytics');
        Route::get('/create-product', [\App\Http\Controllers\Admin\RestaurantMenuController::class, 'createProduct'])->name('create-product');
        Route::post('/create-product', [\App\Http\Controllers\Admin\RestaurantMenuController::class, 'storeProduct'])->name('store-product');
        Route::get('/products/{product}/edit', [\App\Http\Controllers\Admin\RestaurantMenuController::class, 'editProduct'])->name('edit-product');
        Route::put('/products/{product}', [\App\Http\Controllers\Admin\RestaurantMenuController::class, 'updateProduct'])->name('update-product');
        Route::delete('/products/{product}', [\App\Http\Controllers\Admin\RestaurantMenuController::class, 'destroyProduct'])->name('delete-product');
        Route::get('/products/{product}/customize', [\App\Http\Controllers\Admin\RestaurantMenuController::class, 'showCustomization'])->name('customize-product');
        Route::post('/products/{product}/toggle-availability', [\App\Http\Controllers\Admin\RestaurantMenuController::class, 'toggleAvailability'])->name('toggle-availability');
        Route::post('/products/{product}/toggle-featured', [\App\Http\Controllers\Admin\RestaurantMenuController::class, 'toggleFeatured'])->name('toggle-featured');
        Route::post('/bulk-update-availability', [\App\Http\Controllers\Admin\RestaurantMenuController::class, 'bulkUpdateAvailability'])->name('bulk-update-availability');
    });
    
    // Rutas para pedidos admin
    Route::get('/orders', function (Illuminate\Http\Request $request) {
        if (auth()->user()->role !== 'admin') {
            return redirect('/');
        }
        return app()->make(\App\Http\Controllers\Admin\DashboardController::class)->orders($request);
    })->name('orders.index');
    
    Route::get('/orders/{id}', function ($id) {
        if (auth()->user()->role !== 'admin') {
            return redirect('/');
        }
        return app()->make(\App\Http\Controllers\Admin\DashboardController::class)->showOrder($id);
    })->name('orders.show');
    
    Route::post('/orders/{id}/status', function (Illuminate\Http\Request $request, $id) {
        if (auth()->user()->role !== 'admin') {
            return redirect('/');
        }
        return app()->make(\App\Http\Controllers\Admin\DashboardController::class)->updateOrderStatus($request, $id);
    })->name('orders.update.status');
    
    Route::delete('/orders/{id}', function ($id) {
        if (auth()->user()->role !== 'admin') {
            return redirect('/');
        }
        return app()->make(\App\Http\Controllers\Admin\DashboardController::class)->destroyOrder($id);
    })->name('orders.destroy');
    
    // Rutas para usuarios admin
    Route::get('/users', function (Illuminate\Http\Request $request) {
        if (auth()->user()->role !== 'admin') {
            return redirect('/');
        }
        return app()->make(\App\Http\Controllers\Admin\DashboardController::class)->users($request);
    })->name('users.index');
    
    Route::get('/users/create', function () {
        if (auth()->user()->role !== 'admin') {
            return redirect('/');
        }
        return app()->make(\App\Http\Controllers\Admin\DashboardController::class)->createUser();
    })->name('users.create');
    
    Route::post('/users', function (Illuminate\Http\Request $request) {
        if (auth()->user()->role !== 'admin') {
            return redirect('/');
        }
        return app()->make(\App\Http\Controllers\Admin\DashboardController::class)->storeUser($request);
    })->name('users.store');
    
    Route::get('/users/{id}', function ($id) {
        if (auth()->user()->role !== 'admin') {
            return redirect('/');
        }
        return app()->make(\App\Http\Controllers\Admin\DashboardController::class)->showUser($id);
    })->name('users.show');
    
    Route::get('/users/{id}/edit', function ($id) {
        if (auth()->user()->role !== 'admin') {
            return redirect('/');
        }
        return app()->make(\App\Http\Controllers\Admin\DashboardController::class)->editUser($id);
    })->name('users.edit');
    
    Route::put('/users/{id}', function (Illuminate\Http\Request $request, $id) {
        if (auth()->user()->role !== 'admin') {
            return redirect('/');
        }
        return app()->make(\App\Http\Controllers\Admin\DashboardController::class)->updateUser($request, $id);
    })->name('users.update');
    
    Route::delete('/users/{id}', function ($id) {
        if (auth()->user()->role !== 'admin') {
            return redirect('/');
        }
        return app()->make(\App\Http\Controllers\Admin\DashboardController::class)->destroyUser($id);
    })->name('users.destroy');
    
    Route::delete('/users-bulk-delete', function (Illuminate\Http\Request $request) {
        if (auth()->user()->role !== 'admin') {
            return redirect('/');
        }
        return app()->make(\App\Http\Controllers\Admin\DashboardController::class)->bulkDeleteUsers($request);
    })->name('users.bulk-delete');
    
    Route::post('/users/{id}/toggle', function ($id) {
        if (auth()->user()->role !== 'admin') {
            return redirect('/');
        }
        return app()->make(\App\Http\Controllers\Admin\DashboardController::class)->toggleUserStatus($id);
    })->name('users.toggle');
    
    // Rutas para comisiones admin
    Route::get('commissions', [CommissionController::class, 'index'])->name('commissions.index');
    Route::get('commissions/create', [CommissionController::class, 'create'])->name('commissions.create');
    // RUTAS ESPECÍFICAS PRIMERO (antes que las parametrizadas)
    Route::get('commissions/override', [CommissionController::class, 'overridePanel'])->name('commissions.override');
    Route::post('commissions/override', [CommissionController::class, 'setGlobalOverride'])->name('commissions.override.set');
    Route::get('commissions/history', [CommissionController::class, 'history'])->name('commissions.history');
    Route::get('commissions/simulator', [CommissionController::class, 'simulator'])->name('commissions.simulator');
    Route::post('commissions/simulator', [CommissionController::class, 'simulateCalculation'])->name('commissions.simulate');
    // RUTAS PARAMETRIZADAS AL FINAL
    Route::post('commissions', [CommissionController::class, 'store'])->name('commissions.store');
    Route::get('commissions/{commission}', [CommissionController::class, 'show'])->name('commissions.show');
    Route::get('commissions/{commission}/edit', [CommissionController::class, 'edit'])->name('commissions.edit');
    Route::put('commissions/{commission}', [CommissionController::class, 'update'])->name('commissions.update');
    Route::delete('commissions/{commission}', [CommissionController::class, 'destroy'])->name('commissions.destroy');
    Route::post('commissions/{commission}/toggle', [CommissionController::class, 'toggleStatus'])->name('commissions.toggle');
    // RUTAS GLOBALES
    Route::post('commissions-reset', [CommissionController::class, 'resetSettings'])->name('commissions.reset');
    Route::post('commissions-toggle-all', [CommissionController::class, 'toggleAll'])->name('commissions.toggle-all');
    
    // Rutas para enlaces de invitación
    Route::prefix('invitation-links')->name('invitation-links.')->group(function() {
        Route::get('/', [\App\Http\Controllers\Admin\InvitationLinkController::class, 'index'])->name('index');
        Route::get('/analytics', [\App\Http\Controllers\Admin\InvitationLinkController::class, 'analytics'])->name('analytics');
        Route::get('/activity', [\App\Http\Controllers\Admin\InvitationLinkController::class, 'activity'])->name('activity');
        Route::get('/export', [\App\Http\Controllers\Admin\InvitationLinkController::class, 'export'])->name('export');
        Route::get('/{invitationLink}', [\App\Http\Controllers\Admin\InvitationLinkController::class, 'show'])->name('show');
        Route::post('/{invitationLink}/toggle-status', [\App\Http\Controllers\Admin\InvitationLinkController::class, 'toggleStatus'])->name('toggle-status');
        Route::delete('/{invitationLink}', [\App\Http\Controllers\Admin\InvitationLinkController::class, 'destroy'])->name('destroy');
    });
    
    // ======== NUEVAS RUTAS PARA GESTIÓN DE FILTROS ========
    // Restaurant Types Management
    Route::resource('restaurant-types', \App\Http\Controllers\Admin\RestaurantTypeController::class)->names([
        'index' => 'restaurant-types.index',
        'create' => 'restaurant-types.create',
        'store' => 'restaurant-types.store',
        'show' => 'restaurant-types.show',
        'edit' => 'restaurant-types.edit',
        'update' => 'restaurant-types.update',
        'destroy' => 'restaurant-types.destroy'
    ]);
    Route::post('restaurant-types/{restaurantType}/toggle', [\App\Http\Controllers\Admin\RestaurantTypeController::class, 'toggle'])->name('restaurant-types.toggle');
    
    // Cuisine Origins Management  
    Route::resource('cuisine-origins', \App\Http\Controllers\Admin\CuisineOriginController::class)->names([
        'index' => 'cuisine-origins.index',
        'create' => 'cuisine-origins.create',
        'store' => 'cuisine-origins.store',
        'show' => 'cuisine-origins.show',
        'edit' => 'cuisine-origins.edit',
        'update' => 'cuisine-origins.update',
        'destroy' => 'cuisine-origins.destroy'
    ]);
    Route::patch('cuisine-origins/{cuisineOrigin}/toggle', [\App\Http\Controllers\Admin\CuisineOriginController::class, 'toggle'])->name('cuisine-origins.toggle');
    
    // Cuisine Types Management
    Route::resource('cuisine-types', \App\Http\Controllers\Admin\CuisineTypeController::class)->names([
        'index' => 'cuisine-types.index',
        'create' => 'cuisine-types.create',
        'store' => 'cuisine-types.store',
        'show' => 'cuisine-types.show',
        'edit' => 'cuisine-types.edit',
        'update' => 'cuisine-types.update',
        'destroy' => 'cuisine-types.destroy'
    ]);
    Route::post('cuisine-types/{cuisineType}/toggle', [\App\Http\Controllers\Admin\CuisineTypeController::class, 'toggle'])->name('cuisine-types.toggle');
    
    // States Management
    Route::resource('states', \App\Http\Controllers\Admin\StateController::class)->names([
        'index' => 'states.index',
        'create' => 'states.create',
        'store' => 'states.store',
        'show' => 'states.show',
        'edit' => 'states.edit',
        'update' => 'states.update',
        'destroy' => 'states.destroy'
    ]);
    Route::post('states/{state}/toggle', [\App\Http\Controllers\Admin\StateController::class, 'toggle'])->name('states.toggle');
    
    // Cities Management
    Route::resource('cities', \App\Http\Controllers\Admin\CityController::class)->names([
        'index' => 'cities.index',
        'create' => 'cities.create',
        'store' => 'cities.store',
        'show' => 'cities.show',
        'edit' => 'cities.edit',
        'update' => 'cities.update',
        'destroy' => 'cities.destroy'
    ]);
    Route::post('cities/{city}/toggle', [\App\Http\Controllers\Admin\CityController::class, 'toggle'])->name('cities.toggle');
    Route::get('cities/by-state/{state}', [\App\Http\Controllers\Admin\CityController::class, 'byState'])->name('cities.by-state');
    // ======== FIN NUEVAS RUTAS PARA FILTROS ========
    
    // Rutas para categorías admin
    Route::group(['middleware' => ['auth']], function() {
        Route::get('categories', [\App\Http\Controllers\Admin\CategoryController::class, 'index'])->name('categories.index');
        Route::get('categories/create', [\App\Http\Controllers\Admin\CategoryController::class, 'create'])->name('categories.create');
        Route::post('categories', [\App\Http\Controllers\Admin\CategoryController::class, 'store'])->name('categories.store');
        Route::get('categories/{category}', [\App\Http\Controllers\Admin\CategoryController::class, 'show'])->name('categories.show');
        Route::get('categories/{category}/edit', [\App\Http\Controllers\Admin\CategoryController::class, 'edit'])->name('categories.edit');
        Route::put('categories/{category}', [\App\Http\Controllers\Admin\CategoryController::class, 'update'])->name('categories.update');
        Route::delete('categories/{category}', [\App\Http\Controllers\Admin\CategoryController::class, 'destroy'])->name('categories.destroy');
        Route::post('categories/{category}/toggle', [\App\Http\Controllers\Admin\CategoryController::class, 'toggleStatus'])->name('categories.toggle');
        Route::post('categories/reorder', [\App\Http\Controllers\Admin\CategoryController::class, 'reorder'])->name('categories.reorder');
    });
    
    // Rutas para ofertas especiales admin
    Route::group(['middleware' => ['auth']], function() {
        Route::get('special-offers', [\App\Http\Controllers\Admin\SpecialOfferController::class, 'index'])->name('special-offers.index');
        Route::get('special-offers/create', [\App\Http\Controllers\Admin\SpecialOfferController::class, 'create'])->name('special-offers.create');
        Route::post('special-offers', [\App\Http\Controllers\Admin\SpecialOfferController::class, 'store'])->name('special-offers.store');
        Route::get('special-offers/{specialOffer}', [\App\Http\Controllers\Admin\SpecialOfferController::class, 'show'])->name('special-offers.show');
        Route::get('special-offers/{specialOffer}/edit', [\App\Http\Controllers\Admin\SpecialOfferController::class, 'edit'])->name('special-offers.edit');
        Route::put('special-offers/{specialOffer}', [\App\Http\Controllers\Admin\SpecialOfferController::class, 'update'])->name('special-offers.update');
        Route::delete('special-offers/{specialOffer}', [\App\Http\Controllers\Admin\SpecialOfferController::class, 'destroy'])->name('special-offers.destroy');
        Route::post('special-offers/{specialOffer}/toggle', [\App\Http\Controllers\Admin\SpecialOfferController::class, 'toggleStatus'])->name('special-offers.toggle');
        Route::post('special-offers/{specialOffer}/toggle-featured', [\App\Http\Controllers\Admin\SpecialOfferController::class, 'toggleFeatured'])->name('special-offers.toggle-featured');
        
        // Ruta para obtener productos de un restaurante para el selector dinámico
        Route::get('restaurants/{restaurant}/products', function($restaurantId) {
            $products = \App\Models\Product::where('restaurant_id', $restaurantId)->get(['id', 'name']);
            return response()->json(['products' => $products]);
        });
    });

    // Shipday Settings Routes
    Route::get('/settings/shipday', [\App\Http\Controllers\Admin\ShipdaySettingsController::class, 'index'])->name('admin.settings.shipday.index');
    Route::put('/settings/shipday', [\App\Http\Controllers\Admin\ShipdaySettingsController::class, 'update'])->name('admin.settings.shipday.update');
    Route::post('/settings/shipday/test-connection', [\App\Http\Controllers\Admin\ShipdaySettingsController::class, 'testConnection'])->name('admin.settings.shipday.test');
    Route::post('/settings/shipday/dispatch-test', [\App\Http\Controllers\Admin\ShipdaySettingsController::class, 'dispatchTest'])->name('admin.settings.shipday.dispatch-test');
    Route::get('/settings/shipday/regenerate-token', [\App\Http\Controllers\Admin\ShipdaySettingsController::class, 'regenerateToken'])->name('admin.settings.shipday.regenerate-token');

    // Documentación del Sistema
    Route::get('documentation', function () {
        return view('admin.documentation');
    })->name('documentation');
    
    // System Manual (English)
    Route::get('system-manual', function () {
        return view('admin.system-manual');
    })->name('system-manual');
    
    // Seguimiento del Proyecto
    Route::get('project-tracker', [\App\Http\Controllers\Admin\ProjectTrackerController::class, 'index'])->name('project-tracker');
    Route::post('project-tracker', [\App\Http\Controllers\Admin\ProjectTrackerController::class, 'store'])->name('project-tracker.store');
    Route::get('project-tracker/instructions', [\App\Http\Controllers\Admin\ProjectTrackerController::class, 'instructions'])->name('project-tracker.instructions');
    Route::get('project-tracker-php', [\App\Http\Controllers\Admin\ProjectTrackerController::class, 'servePhp'])->name('project-tracker.php');
    
    // Sistema de permisos
    Route::prefix('permissions')->name('permissions.')->group(function() {
        Route::get('/', [\App\Http\Controllers\Admin\PermissionController::class, 'index'])->name('index');
        Route::get('/create', [\App\Http\Controllers\Admin\PermissionController::class, 'create'])->name('create');
        Route::post('/', [\App\Http\Controllers\Admin\PermissionController::class, 'store'])->name('store');
        Route::get('/{permission}', [\App\Http\Controllers\Admin\PermissionController::class, 'show'])->name('show')->where('permission', '[0-9]+');
        Route::get('/{permission}/edit', [\App\Http\Controllers\Admin\PermissionController::class, 'edit'])->name('edit');
        Route::put('/{permission}', [\App\Http\Controllers\Admin\PermissionController::class, 'update'])->name('update');
        Route::delete('/{permission}', [\App\Http\Controllers\Admin\PermissionController::class, 'destroy'])->name('destroy');
        
        // Asignación de permisos a roles
        Route::get('/roles/assign', [\App\Http\Controllers\Admin\PermissionController::class, 'assignRoleForm'])->name('assign');
        Route::post('/roles/assign', [\App\Http\Controllers\Admin\PermissionController::class, 'assignRole'])->name('assign.store');
        
        // Permisos temporales
        Route::get('/temporary', [\App\Http\Controllers\Admin\PermissionController::class, 'temporaryPermissionForm'])->name('temporary');
        Route::post('/temporary', [\App\Http\Controllers\Admin\PermissionController::class, 'assignTemporaryPermission'])->name('temporary.store');
        Route::get('/temporary/list', [\App\Http\Controllers\Admin\PermissionController::class, 'temporaryPermissions'])->name('temporary.list');
        Route::post('/temporary/{id}/revoke', [\App\Http\Controllers\Admin\PermissionController::class, 'revokeTemporaryPermission'])->name('temporary.revoke');
    });
    
    // Ruta de debug temporal para verificar sesión
    Route::get('/debug-session', function() {
        $user = Auth::user();
        
        if (!$user) {
            return response()->json(['error' => 'Usuario no autenticado']);
        }
        
        $restaurant = $user->restaurant;
        
        return response()->json([
            'user_id' => $user->id,
            'user_name' => $user->name,
            'user_role' => $user->role,
            'restaurant_id' => $restaurant ? $restaurant->id : null,
            'restaurant_name' => $restaurant ? $restaurant->name : null,
            'auth_check' => Auth::check(),
            'session_id' => session()->getId(),
        ]);
    })->middleware('auth')->name('debug.session');

    // API interna para gestión de permisos
    Route::prefix('api')->middleware(['role:admin'])->group(function() {
        Route::get('/roles/{roleId}/permissions', [\App\Http\Controllers\Admin\PermissionController::class, 'getRolePermissions']);
    });

    // Plantillas de menú (Admin)
    Route::resource('menu-templates', \App\Http\Controllers\Admin\MenuTemplateController::class);
    Route::post('menu-templates/{menuTemplate}/toggle-status', [\App\Http\Controllers\Admin\MenuTemplateController::class, 'toggleStatus'])->name('menu-templates.toggle-status');
    Route::post('menu-templates/{menuTemplate}/toggle-featured', [\App\Http\Controllers\Admin\MenuTemplateController::class, 'toggleFeatured'])->name('menu-templates.toggle-featured');
    Route::post('menu-templates/{menuTemplate}/clone', [\App\Http\Controllers\Admin\MenuTemplateController::class, 'clone'])->name('menu-templates.clone');
    Route::post('menu-templates/{menuTemplate}/add-item', [\App\Http\Controllers\Admin\MenuTemplateController::class, 'addItem'])->name('menu-templates.add-item');

    // Rutas de Stripe para Admin - SISTEMA DE PAGOS COHERENTE
    Route::prefix('stripe')->name('stripe.')->group(function() {
        Route::get('dashboard', [\App\Http\Controllers\Admin\StripeController::class, 'dashboard'])->name('dashboard');
        Route::get('accounts', [\App\Http\Controllers\Admin\StripeController::class, 'accounts'])->name('accounts');
        Route::post('accounts/create/{restaurant}', [\App\Http\Controllers\Admin\StripeController::class, 'createAccountForRestaurant'])->name('create-account');
        Route::post('accounts/onboarding/{restaurant}', [\App\Http\Controllers\Admin\StripeController::class, 'createOnboardingLink'])->name('onboarding');
        Route::get('accounts/return/{restaurant}', [\App\Http\Controllers\Admin\StripeController::class, 'handleOnboardingReturn'])->name('return');
        Route::get('accounts/status/{restaurant}', [\App\Http\Controllers\Admin\StripeController::class, 'getAccountStatus'])->name('account-status');
        Route::post('accounts/disconnect/{restaurant}', [\App\Http\Controllers\Admin\StripeController::class, 'disconnect'])->name('disconnect');
        Route::post('payouts/create', [\App\Http\Controllers\Admin\StripeController::class, 'createPayout'])->name('create-payout');
        Route::get('transactions', [\App\Http\Controllers\Admin\StripeController::class, 'getTransactions'])->name('transactions');
        Route::get('fees/report', [\App\Http\Controllers\Admin\StripeController::class, 'getFeeReport'])->name('fee-report');
    });
    
    // Gestión de Retiros y Sellers - SISTEMA COMPLETO
    Route::prefix('withdrawals')->name('withdrawals.')->group(function() {
        Route::get('/', [\App\Http\Controllers\Admin\WithdrawalController::class, 'index'])->name('index');
        Route::get('/{withdrawal}', [\App\Http\Controllers\Admin\WithdrawalController::class, 'show'])->name('show');
        Route::patch('/{withdrawal}/process', [\App\Http\Controllers\Admin\WithdrawalController::class, 'process'])->name('process');
        Route::patch('/{withdrawal}/reject', [\App\Http\Controllers\Admin\WithdrawalController::class, 'reject'])->name('reject');
        Route::patch('/{withdrawal}/mark-processing', [\App\Http\Controllers\Admin\WithdrawalController::class, 'markAsProcessing'])->name('mark-processing');
        Route::get('/reports/general', [\App\Http\Controllers\Admin\WithdrawalController::class, 'reports'])->name('reports');
    });
    
    // Rutas para sistema territorial de sellers (ANTES de sellers genéricos)
    Route::prefix('sellers/territorial')->name('sellers.territorial.')->group(function() {
        Route::get('/', [\App\Http\Controllers\Admin\SellerTerritorialController::class, 'index'])->name('index');
        Route::get('/{seller}/edit', [\App\Http\Controllers\Admin\SellerTerritorialController::class, 'edit'])->name('edit');
        Route::put('/{seller}', [\App\Http\Controllers\Admin\SellerTerritorialController::class, 'update'])->name('update');
        Route::get('/{seller}/assign-restaurants', [\App\Http\Controllers\Admin\SellerTerritorialController::class, 'assignRestaurants'])->name('assign-restaurants');
        Route::post('/{seller}/assign-restaurants', [\App\Http\Controllers\Admin\SellerTerritorialController::class, 'storeRestaurantAssignment'])->name('store-restaurant-assignment');
        Route::delete('/{seller}/remove-restaurant', [\App\Http\Controllers\Admin\SellerTerritorialController::class, 'removeRestaurantAssignment'])->name('remove-restaurant-assignment');
        Route::get('/reports', [\App\Http\Controllers\Admin\SellerTerritorialController::class, 'reports'])->name('reports');
        Route::get('/api/cities-by-state', [\App\Http\Controllers\Admin\SellerTerritorialController::class, 'getCitiesByState'])->name('cities-by-state');
    });

    // Gestión de Sellers
    Route::prefix('sellers')->name('sellers.')->group(function() {
        Route::get('/dashboard', [\App\Http\Controllers\Admin\WithdrawalController::class, 'sellersDashboard'])->name('dashboard');
        Route::get('/{seller}', [\App\Http\Controllers\Admin\WithdrawalController::class, 'sellerDetails'])->name('show');
    });

    // Configuración de Tarifas
    Route::prefix('fee-settings')->name('fee-settings.')->group(function () {
        Route::get('/', [\App\Http\Controllers\Admin\FeeSettingController::class, 'index'])->name('index');
        Route::get('/create', [\App\Http\Controllers\Admin\FeeSettingController::class, 'create'])->name('create');
        Route::post('/', [\App\Http\Controllers\Admin\FeeSettingController::class, 'store'])->name('store');
        Route::get('/{feeSetting}/edit', [\App\Http\Controllers\Admin\FeeSettingController::class, 'edit'])->name('edit');
        Route::put('/{feeSetting}', [\App\Http\Controllers\Admin\FeeSettingController::class, 'update'])->name('update');
        Route::delete('/{feeSetting}', [\App\Http\Controllers\Admin\FeeSettingController::class, 'destroy'])->name('destroy');
        Route::post('/{feeSetting}/toggle', [\App\Http\Controllers\Admin\FeeSettingController::class, 'toggleStatus'])->name('toggle');
        Route::post('/{feeSetting}/update-value', [\App\Http\Controllers\Admin\FeeSettingController::class, 'updateValue'])->name('update-value');
        Route::post('/preview', [\App\Http\Controllers\Admin\FeeSettingController::class, 'preview'])->name('preview');
        Route::post('/bulk-update', [\App\Http\Controllers\Admin\FeeSettingController::class, 'bulkUpdate'])->name('bulk-update');
        Route::get('/reset-defaults', [\App\Http\Controllers\Admin\FeeSettingController::class, 'resetDefaults'])->name('reset-defaults');
    });

    // Plantillas de Email
    Route::prefix('email-templates')->name('email-templates.')->group(function () {
        Route::get('/', [\App\Http\Controllers\Admin\EmailTemplateController::class, 'index'])->name('index');
        Route::get('/create', [\App\Http\Controllers\Admin\EmailTemplateController::class, 'create'])->name('create');
        Route::post('/', [\App\Http\Controllers\Admin\EmailTemplateController::class, 'store'])->name('store');
        Route::get('/{emailTemplate}', [\App\Http\Controllers\Admin\EmailTemplateController::class, 'show'])->name('show');
        Route::get('/{emailTemplate}/edit', [\App\Http\Controllers\Admin\EmailTemplateController::class, 'edit'])->name('edit');
        Route::put('/{emailTemplate}', [\App\Http\Controllers\Admin\EmailTemplateController::class, 'update'])->name('update');
        Route::delete('/{emailTemplate}', [\App\Http\Controllers\Admin\EmailTemplateController::class, 'destroy'])->name('destroy');
        Route::post('/{emailTemplate}/toggle', [\App\Http\Controllers\Admin\EmailTemplateController::class, 'toggleStatus'])->name('toggle');
        Route::get('/{emailTemplate}/preview', [\App\Http\Controllers\Admin\EmailTemplateController::class, 'preview'])->name('preview');
        Route::post('/{emailTemplate}/send-test', [\App\Http\Controllers\Admin\EmailTemplateController::class, 'sendTest'])->name('send-test');
        Route::post('/{emailTemplate}/send-test-direct', [\App\Http\Controllers\Admin\EmailTemplateController::class, 'sendTestDirect'])->name('send-test-direct');
        Route::post('/{emailTemplate}/test-connection', [\App\Http\Controllers\Admin\EmailTemplateController::class, 'testConnection'])->name('test-connection');
        Route::get('/{emailTemplate}/test-route', function($emailTemplate) {
            return response()->json(['message' => 'Route works', 'template_id' => $emailTemplate]);
        })->name('test-route');
        Route::post('/install-defaults', [\App\Http\Controllers\Admin\EmailTemplateController::class, 'installDefaults'])->name('install-defaults');
    });

    // Restaurant-Specific Fee Management
    Route::prefix('restaurant-fees')->name('restaurant-fees.')->group(function () {
        Route::get('/', [\App\Http\Controllers\Admin\RestaurantFeeController::class, 'index'])->name('index');
        Route::get('/{restaurant}', [\App\Http\Controllers\Admin\RestaurantFeeController::class, 'show'])->name('show');
        Route::get('/{restaurant}/assignments/{assignment}', [\App\Http\Controllers\Admin\RestaurantFeeController::class, 'getAssignment'])->name('get-assignment');
        Route::post('/{restaurant}/assign', [\App\Http\Controllers\Admin\RestaurantFeeController::class, 'assign'])->name('assign');
        Route::put('/{restaurant}/assignments/{assignment}', [\App\Http\Controllers\Admin\RestaurantFeeController::class, 'update'])->name('update');
        Route::delete('/{restaurant}/assignments/{assignment}', [\App\Http\Controllers\Admin\RestaurantFeeController::class, 'unassign'])->name('unassign');
        Route::post('/bulk-assign', [\App\Http\Controllers\Admin\RestaurantFeeController::class, 'bulkAssign'])->name('bulk-assign');
        Route::post('/{restaurant}/preview', [\App\Http\Controllers\Admin\RestaurantFeeController::class, 'preview'])->name('preview');
        Route::post('/{restaurant}/reset', [\App\Http\Controllers\Admin\RestaurantFeeController::class, 'resetToGlobal'])->name('reset');
        Route::post('/{restaurant}/copy-fees', [\App\Http\Controllers\Admin\RestaurantFeeController::class, 'copyFees'])->name('copy-fees');
    });

    // Gestión de Pagos a Shipday - CONTROL COMPLETO
    Route::prefix('shipday-payments')->name('shipday-payments.')->group(function() {
        Route::get('/', [\App\Http\Controllers\Admin\ShipdayPaymentController::class, 'index'])->name('index');
        Route::get('/pending', [\App\Http\Controllers\Admin\ShipdayPaymentController::class, 'pending'])->name('pending');
        Route::get('/history', [\App\Http\Controllers\Admin\ShipdayPaymentController::class, 'history'])->name('history');
        Route::get('/confirm-payout', [\App\Http\Controllers\Admin\ShipdayPaymentController::class, 'confirmPayout'])->name('confirm-payout');
        Route::post('/process-weekly-payout', [\App\Http\Controllers\Admin\ShipdayPaymentController::class, 'processWeeklyPayout'])->name('process-weekly-payout');
        Route::get('/{earning}', [\App\Http\Controllers\Admin\ShipdayPaymentController::class, 'show'])->name('show');
        Route::post('/{earning}/cancel', [\App\Http\Controllers\Admin\ShipdayPaymentController::class, 'cancelEarning'])->name('cancel');
        Route::get('/export/pending', [\App\Http\Controllers\Admin\ShipdayPaymentController::class, 'exportPending'])->name('export.pending');
        Route::get('/api/stats', [\App\Http\Controllers\Admin\ShipdayPaymentController::class, 'apiStats'])->name('api.stats');
    });

});

// Marketplace Payment Routes
Route::post('/checkout/create-pending-order', [\App\Http\Controllers\CheckoutController::class, 'createPendingOrder'])->name('checkout.create-pending-order');
Route::post('/api/create-payment-intent', [\App\Http\Controllers\MarketplacePaymentController::class, 'createPaymentIntent'])->name('payment.create-intent');

require __DIR__.'/auth.php';

// RUTA TEMPORAL SIN AUTH - SOLO PARA TESTING - ELIMINAR DESPUÉS


