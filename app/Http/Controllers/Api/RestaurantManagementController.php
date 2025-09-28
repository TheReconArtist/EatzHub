<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Restaurant;
use App\Models\Product;
use App\Models\Category;
use App\Models\Order;
use App\Models\ProductCustomization;
use App\Models\ProductCustomizationOption;
use App\Models\SpecialOffer;
use App\Models\RestaurantPaymentSetting;
use App\Services\StripePaymentService;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Storage;
use Carbon\Carbon;

class RestaurantManagementController extends Controller
{
    protected $stripeService;

    public function __construct(StripePaymentService $stripeService)
    {
        $this->middleware('auth:sanctum');
        $this->middleware(function ($request, $next) {
            $user = $request->user();
            if ($user->role !== 'restaurant' && $user->role !== 'admin') {
                return response()->json([
                    'success' => false,
                    'message' => 'Acceso denegado. Solo restaurantes.'
                ], 403);
            }
            return $next($request);
        });
        
        $this->stripeService = $stripeService;
    }

    /**
     * Obtener restaurante actual
     */
    private function getRestaurant($userId)
    {
        return Restaurant::where('user_id', $userId)->firstOrFail();
    }

    /**
     * Dashboard del restaurante
     */
    public function dashboard(Request $request)
    {
        try {
            $restaurant = $this->getRestaurant($request->user()->id);

            // Estadísticas generales
            $stats = [
                'total_orders' => $restaurant->orders()->count(),
                'pending_orders' => $restaurant->orders()->where('status', 'pending')->count(),
                'completed_orders' => $restaurant->orders()->where('status', 'delivered')->count(),
                'cancelled_orders' => $restaurant->orders()->where('status', 'cancelled')->count(),
                'total_revenue' => (float) $restaurant->orders()
                    ->where('payment_status', 'paid')
                    ->sum('total_amount'),
                'today_orders' => $restaurant->orders()->whereDate('created_at', today())->count(),
                'today_revenue' => (float) $restaurant->orders()
                    ->whereDate('created_at', today())
                    ->where('payment_status', 'paid')
                    ->sum('total_amount'),
                'total_products' => $restaurant->products()->count(),
                'active_products' => $restaurant->products()->where('is_active', true)->count(),
            ];

            // Estadísticas mensuales
            $monthlyStats = [];
            for ($i = 11; $i >= 0; $i--) {
                $date = Carbon::now()->subMonths($i);
                $monthlyStats[] = [
                    'month' => $date->format('M Y'),
                    'orders' => $restaurant->orders()
                        ->whereYear('created_at', $date->year)
                        ->whereMonth('created_at', $date->month)
                        ->count(),
                    'revenue' => (float) $restaurant->orders()
                        ->whereYear('created_at', $date->year)
                        ->whereMonth('created_at', $date->month)
                        ->where('payment_status', 'paid')
                        ->sum('total_amount'),
                ];
            }

            // Productos más vendidos
            $topProducts = $restaurant->products()
                ->withCount(['orderItems' => function($q) {
                    $q->whereHas('order', function($q2) {
                        $q2->where('payment_status', 'paid');
                    });
                }])
                ->orderBy('order_items_count', 'desc')
                ->take(10)
                ->get();

            // Órdenes recientes
            $recentOrders = $restaurant->orders()
                ->with(['user', 'items.product'])
                ->orderBy('created_at', 'desc')
                ->take(10)
                ->get();

            return response()->json([
                'success' => true,
                'data' => [
                    'restaurant' => $restaurant,
                    'stats' => $stats,
                    'monthly_stats' => $monthlyStats,
                    'top_products' => $topProducts,
                    'recent_orders' => $recentOrders,
                ]
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al obtener dashboard',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Gestión de productos
     */
    public function getProducts(Request $request)
    {
        try {
            $restaurant = $this->getRestaurant($request->user()->id);
            
            $query = $restaurant->products()->with(['category', 'customizations.options']);

            // Filtros
            if ($request->has('category_id') && $request->category_id !== 'all') {
                $query->where('category_id', $request->category_id);
            }

            if ($request->has('status') && $request->status !== 'all') {
                $query->where('is_active', $request->status === 'active');
            }

            if ($request->has('search')) {
                $search = $request->search;
                $query->where(function($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                      ->orWhere('description', 'like', "%{$search}%");
                });
            }

            $products = $query->orderBy('created_at', 'desc')
                ->paginate($request->get('per_page', 15));

            return response()->json([
                'success' => true,
                'data' => $products
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al obtener productos',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Crear producto
     */
    public function createProduct(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'category_id' => 'required|exists:categories,id',
            'image' => 'nullable|string',
            'is_active' => 'boolean',
            'preparation_time' => 'nullable|integer|min:0',
            'ingredients' => 'nullable|string',
            'allergens' => 'nullable|string',
            'customizations' => 'nullable|array',
            'customizations.*.name' => 'required|string|max:255',
            'customizations.*.type' => 'required|in:single,multiple',
            'customizations.*.required' => 'boolean',
            'customizations.*.options' => 'required|array',
            'customizations.*.options.*.name' => 'required|string|max:255',
            'customizations.*.options.*.price' => 'required|numeric|min:0',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Errores de validación',
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            $restaurant = $this->getRestaurant($request->user()->id);

            DB::beginTransaction();

            $product = $restaurant->products()->create([
                'name' => $request->name,
                'description' => $request->description,
                'price' => $request->price,
                'category_id' => $request->category_id,
                'image' => $request->image,
                'is_active' => $request->get('is_active', true),
                'preparation_time' => $request->preparation_time,
                'ingredients' => $request->ingredients,
                'allergens' => $request->allergens,
            ]);

            // Crear personalizaciones si existen
            if ($request->has('customizations')) {
                foreach ($request->customizations as $customizationData) {
                    $customization = $product->customizations()->create([
                        'name' => $customizationData['name'],
                        'type' => $customizationData['type'],
                        'required' => $customizationData['required'] ?? false,
                    ]);

                    // Crear opciones de personalización
                    foreach ($customizationData['options'] as $optionData) {
                        $customization->options()->create([
                            'name' => $optionData['name'],
                            'price' => $optionData['price'],
                        ]);
                    }
                }
            }

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Producto creado exitosamente',
                'data' => $product->load(['category', 'customizations.options'])
            ]);

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Error al crear producto',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Actualizar producto
     */
    public function updateProduct(Request $request, $productId)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'category_id' => 'required|exists:categories,id',
            'image' => 'nullable|string',
            'is_active' => 'boolean',
            'preparation_time' => 'nullable|integer|min:0',
            'ingredients' => 'nullable|string',
            'allergens' => 'nullable|string',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Errores de validación',
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            $restaurant = $this->getRestaurant($request->user()->id);
            $product = $restaurant->products()->findOrFail($productId);

            $product->update([
                'name' => $request->name,
                'description' => $request->description,
                'price' => $request->price,
                'category_id' => $request->category_id,
                'image' => $request->image,
                'is_active' => $request->get('is_active', $product->is_active),
                'preparation_time' => $request->preparation_time,
                'ingredients' => $request->ingredients,
                'allergens' => $request->allergens,
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Producto actualizado exitosamente',
                'data' => $product->load(['category', 'customizations.options'])
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al actualizar producto',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Eliminar producto
     */
    public function deleteProduct(Request $request, $productId)
    {
        try {
            $restaurant = $this->getRestaurant($request->user()->id);
            $product = $restaurant->products()->findOrFail($productId);
            
            $product->delete();

            return response()->json([
                'success' => true,
                'message' => 'Producto eliminado exitosamente'
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al eliminar producto',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Gestión de órdenes
     */
    public function getOrders(Request $request)
    {
        try {
            $restaurant = $this->getRestaurant($request->user()->id);
            
            $query = $restaurant->orders()->with(['user', 'items.product']);

            // Filtros
            if ($request->has('status') && $request->status !== 'all') {
                $query->where('status', $request->status);
            }

            if ($request->has('payment_status') && $request->payment_status !== 'all') {
                $query->where('payment_status', $request->payment_status);
            }

            if ($request->has('date_from')) {
                $query->whereDate('created_at', '>=', $request->date_from);
            }

            if ($request->has('date_to')) {
                $query->whereDate('created_at', '<=', $request->date_to);
            }

            $orders = $query->orderBy('created_at', 'desc')
                ->paginate($request->get('per_page', 15));

            return response()->json([
                'success' => true,
                'data' => $orders
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al obtener órdenes',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Actualizar estado de orden
     */
    public function updateOrderStatus(Request $request, $orderId)
    {
        $validator = Validator::make($request->all(), [
            'status' => 'required|in:pending,confirmed,preparing,ready,delivered,cancelled',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Estado inválido',
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            $restaurant = $this->getRestaurant($request->user()->id);
            $order = $restaurant->orders()->findOrFail($orderId);

            $order->status = $request->status;
            
            // Actualizar timestamps según el estado
            switch ($request->status) {
                case 'confirmed':
                    $order->confirmed_at = now();
                    break;
                case 'preparing':
                    $order->preparing_at = now();
                    break;
                case 'ready':
                    $order->ready_at = now();
                    break;
                case 'delivered':
                    $order->delivered_at = now();
                    break;
                case 'cancelled':
                    $order->cancelled_at = now();
                    break;
            }

            $order->save();

            return response()->json([
                'success' => true,
                'message' => 'Estado de orden actualizado',
                'data' => $order
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al actualizar orden',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Configuración de pagos Stripe Connect
     */
    public function getPaymentSettings(Request $request)
    {
        try {
            $restaurant = $this->getRestaurant($request->user()->id);
            
            $paymentSettings = $restaurant->paymentSettings;

            return response()->json([
                'success' => true,
                'data' => $paymentSettings
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al obtener configuración de pagos',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Crear cuenta Stripe Connect
     */
    public function createStripeAccount(Request $request)
    {
        try {
            $restaurant = $this->getRestaurant($request->user()->id);

            $result = $this->stripeService->createExpressAccount($restaurant);

            if ($result['success']) {
                return response()->json([
                    'success' => true,
                    'message' => 'Cuenta Stripe creada exitosamente',
                    'data' => [
                        'account_id' => $result['account_id']
                    ]
                ]);
            }

            return response()->json([
                'success' => false,
                'message' => 'Error al crear cuenta Stripe',
                'error' => $result['error']
            ], 500);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al crear cuenta Stripe',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Crear enlace de onboarding Stripe
     */
    public function createStripeOnboardingLink(Request $request)
    {
        try {
            $restaurant = $this->getRestaurant($request->user()->id);
            
            if (!$restaurant->paymentSettings || !$restaurant->paymentSettings->stripe_account_id) {
                return response()->json([
                    'success' => false,
                    'message' => 'Primero debe crear una cuenta Stripe'
                ], 400);
            }

            $result = $this->stripeService->createAccountLink(
                $restaurant->paymentSettings->stripe_account_id,
                $request->get('return_url'),
                $request->get('refresh_url')
            );

            if ($result['success']) {
                return response()->json([
                    'success' => true,
                    'data' => [
                        'onboarding_url' => $result['url']
                    ]
                ]);
            }

            return response()->json([
                'success' => false,
                'message' => 'Error al crear enlace de onboarding',
                'error' => $result['error']
            ], 500);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al crear enlace de onboarding',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Obtener estado de cuenta Stripe
     */
    public function getStripeAccountStatus(Request $request)
    {
        try {
            $restaurant = $this->getRestaurant($request->user()->id);
            
            if (!$restaurant->paymentSettings || !$restaurant->paymentSettings->stripe_account_id) {
                return response()->json([
                    'success' => false,
                    'message' => 'No hay cuenta Stripe configurada'
                ], 400);
            }

            $result = $this->stripeService->getAccountStatus($restaurant->paymentSettings->stripe_account_id);

            if ($result['success']) {
                return response()->json([
                    'success' => true,
                    'data' => $result
                ]);
            }

            return response()->json([
                'success' => false,
                'message' => 'Error al obtener estado de cuenta',
                'error' => $result['error']
            ], 500);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al obtener estado de cuenta',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Gestión de ofertas especiales
     */
    public function getSpecialOffers(Request $request)
    {
        try {
            $restaurant = $this->getRestaurant($request->user()->id);
            
            $offers = $restaurant->specialOffers()
                ->orderBy('created_at', 'desc')
                ->paginate($request->get('per_page', 15));

            return response()->json([
                'success' => true,
                'data' => $offers
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al obtener ofertas',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Crear oferta especial
     */
    public function createSpecialOffer(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'discount_type' => 'required|in:percentage,fixed',
            'discount_value' => 'required|numeric|min:0',
            'min_order_amount' => 'nullable|numeric|min:0',
            'max_discount_amount' => 'nullable|numeric|min:0',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after:start_date',
            'usage_limit' => 'nullable|integer|min:1',
            'is_active' => 'boolean',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Errores de validación',
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            $restaurant = $this->getRestaurant($request->user()->id);

            $offer = $restaurant->specialOffers()->create([
                'title' => $request->title,
                'description' => $request->description,
                'discount_type' => $request->discount_type,
                'discount_value' => $request->discount_value,
                'min_order_amount' => $request->min_order_amount,
                'max_discount_amount' => $request->max_discount_amount,
                'start_date' => $request->start_date,
                'end_date' => $request->end_date,
                'usage_limit' => $request->usage_limit,
                'is_active' => $request->get('is_active', true),
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Oferta creada exitosamente',
                'data' => $offer
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al crear oferta',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Reportes y analíticas
     */
    public function getReports(Request $request)
    {
        try {
            $restaurant = $this->getRestaurant($request->user()->id);
            
            $period = $request->get('period', '30'); // días
            $dateFrom = now()->subDays($period);

            $reports = [
                'sales_summary' => $this->getSalesSummary($restaurant, $dateFrom),
                'product_performance' => $this->getProductPerformance($restaurant, $dateFrom),
                'order_trends' => $this->getOrderTrends($restaurant, $dateFrom),
                'customer_insights' => $this->getCustomerInsights($restaurant, $dateFrom),
            ];

            return response()->json([
                'success' => true,
                'data' => $reports
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al generar reportes',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Métodos auxiliares para reportes
     */
    private function getSalesSummary($restaurant, $dateFrom)
    {
        return [
            'total_revenue' => $restaurant->orders()
                ->where('created_at', '>=', $dateFrom)
                ->where('payment_status', 'paid')
                ->sum('total_amount'),
            'total_orders' => $restaurant->orders()
                ->where('created_at', '>=', $dateFrom)
                ->count(),
            'average_order_value' => $restaurant->orders()
                ->where('created_at', '>=', $dateFrom)
                ->where('payment_status', 'paid')
                ->avg('total_amount'),
            'completion_rate' => $restaurant->orders()
                ->where('created_at', '>=', $dateFrom)
                ->where('status', 'delivered')
                ->count() / max(1, $restaurant->orders()
                ->where('created_at', '>=', $dateFrom)
                ->count()) * 100,
        ];
    }

    private function getProductPerformance($restaurant, $dateFrom)
    {
        return $restaurant->products()
            ->withCount(['orderItems' => function($q) use ($dateFrom) {
                $q->whereHas('order', function($q2) use ($dateFrom) {
                    $q2->where('created_at', '>=', $dateFrom)
                       ->where('payment_status', 'paid');
                });
            }])
            ->orderBy('order_items_count', 'desc')
            ->take(10)
            ->get();
    }

    private function getOrderTrends($restaurant, $dateFrom)
    {
        return $restaurant->orders()
            ->where('created_at', '>=', $dateFrom)
            ->selectRaw('DATE(created_at) as date, COUNT(*) as orders, SUM(total_amount) as revenue')
            ->groupBy('date')
            ->orderBy('date')
            ->get();
    }

    private function getCustomerInsights($restaurant, $dateFrom)
    {
        return [
            'new_customers' => $restaurant->orders()
                ->where('created_at', '>=', $dateFrom)
                ->distinct('user_id')
                ->count(),
            'repeat_customers' => $restaurant->orders()
                ->where('created_at', '>=', $dateFrom)
                ->groupBy('user_id')
                ->havingRaw('COUNT(*) > 1')
                ->count(),
            'top_customers' => $restaurant->orders()
                ->where('created_at', '>=', $dateFrom)
                ->with('user')
                ->selectRaw('user_id, COUNT(*) as order_count, SUM(total_amount) as total_spent')
                ->groupBy('user_id')
                ->orderBy('total_spent', 'desc')
                ->take(10)
                ->get(),
        ];
    }
} 