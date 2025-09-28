<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Restaurant;
use App\Models\Seller;
use App\Models\Order;
use App\Models\Commission;
use App\Models\Setting;
use App\Models\Category;
use App\Models\City;
use App\Models\State;
use App\Models\RestaurantType;
use App\Models\CuisineType;
use App\Models\CuisineOrigin;
use App\Models\SpecialOffer;
use App\Models\Payment;
use App\Models\Withdrawal;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Carbon\Carbon;

class AdminController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth:sanctum');
        $this->middleware(function ($request, $next) {
            if ($request->user()->role !== 'admin') {
                return response()->json([
                    'success' => false,
                    'message' => 'Acceso denegado. Solo administradores.'
                ], 403);
            }
            return $next($request);
        });
    }

    /**
     * Dashboard del administrador
     */
    public function dashboard()
    {
        try {
            // Estadísticas principales (formato camelCase para el frontend)
            $stats = [
                'totalUsers' => User::count(),
                'totalRestaurants' => Restaurant::count(),
                'totalOrders' => Order::count(),
                'totalRevenue' => (float) Order::where('payment_status', 'paid')->sum('total_amount'),
                'todayOrders' => Order::whereDate('created_at', today())->count(),
                'activeUsers' => User::whereNotNull('last_login_at')
                    ->where('last_login_at', '>=', now()->subDays(30))
                    ->count(),
            ];

            // Órdenes recientes (formato para el frontend)
            $recentOrders = Order::with(['restaurant', 'user'])
                ->orderBy('created_at', 'desc')
                ->take(10)
                ->get()
                ->map(function ($order) {
                    return [
                        'id' => $order->id,
                        'restaurant_name' => $order->restaurant->name ?? 'Sin nombre',
                        'customer_name' => $order->user->name ?? 'Sin nombre',
                        'amount' => (float) $order->total_amount,
                        'status' => $order->status,
                        'created_at' => $order->created_at->format('Y-m-d H:i:s'),
                    ];
                });

            // Top restaurantes (formato para el frontend)
            $topRestaurants = Restaurant::withCount('orders')
                ->with('seller')
                ->orderBy('orders_count', 'desc')
                ->take(10)
                ->get()
                ->map(function ($restaurant) {
                    // Calcular revenue del restaurante
                    $revenue = Order::where('restaurant_id', $restaurant->id)
                        ->where('payment_status', 'paid')
                        ->sum('total_amount');
                    
                    return [
                        'id' => $restaurant->id,
                        'name' => $restaurant->name,
                        'orders_count' => $restaurant->orders_count,
                        'revenue' => (float) $revenue,
                    ];
                });

            // Estadísticas mensuales (para gráficos)
            $monthlyStats = [];
            for ($i = 11; $i >= 0; $i--) {
                $date = Carbon::now()->subMonths($i);
                $monthlyStats[] = [
                    'month' => $date->format('M Y'),
                    'orders' => Order::whereYear('created_at', $date->year)
                        ->whereMonth('created_at', $date->month)
                        ->count(),
                    'revenue' => (float) Order::whereYear('created_at', $date->year)
                        ->whereMonth('created_at', $date->month)
                        ->where('payment_status', 'paid')
                        ->sum('total_amount'),
                    'new_restaurants' => Restaurant::whereYear('created_at', $date->year)
                        ->whereMonth('created_at', $date->month)
                        ->count(),
                ];
            }

            return response()->json([
                'success' => true,
                'data' => [
                    'stats' => $stats,
                    'recentOrders' => $recentOrders,
                    'topRestaurants' => $topRestaurants,
                    'monthlyStats' => $monthlyStats,
                ]
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al obtener datos del dashboard',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Gestión de usuarios
     */
    public function getUsers(Request $request)
    {
        try {
            $query = User::query();

            // Filtros
            if ($request->has('role') && $request->role !== 'all') {
                $query->where('role', $request->role);
            }

            if ($request->has('search')) {
                $search = $request->search;
                $query->where(function($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                      ->orWhere('email', 'like', "%{$search}%")
                      ->orWhere('id', 'like', "%{$search}%");
                });
            }

            // Ordenamiento
            $sortBy = $request->get('sort_by', 'created_at');
            $sortOrder = $request->get('sort_order', 'desc');
            $query->orderBy($sortBy, $sortOrder);

            $users = $query->paginate($request->get('per_page', 15));

            return response()->json([
                'success' => true,
                'data' => $users
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al obtener usuarios',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Crear usuario
     */
    public function createUser(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8',
            'role' => 'required|in:admin,seller,restaurant,customer',
            'phone' => 'nullable|string|max:20',
            'address' => 'nullable|string|max:500',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Errores de validación',
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            DB::beginTransaction();

            $user = User::create([
                'name' => $request->name,
                'email' => $request->email,
                'password' => Hash::make($request->password),
                'role' => $request->role,
                'phone' => $request->phone,
                'address' => $request->address,
            ]);

            // Si es seller, crear registro en tabla sellers
            if ($request->role === 'seller') {
                $defaultLocalCommission = \App\Models\Setting::getValue('seller_local_default_commission_percentage', null);
                Seller::create([
                    'user_id' => $user->id,
                    'name' => $request->name,
                    'email' => $request->email,
                    'phone' => $request->phone,
                    'commission_percentage' => $defaultLocalCommission !== null ? (float)$defaultLocalCommission : null,
                    'is_active' => true,
                ]);
            }

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Usuario creado exitosamente',
                'data' => $user
            ]);

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Error al crear usuario',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Actualizar usuario
     */
    public function updateUser(Request $request, $id)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email,' . $id,
            'role' => 'required|in:admin,seller,restaurant,customer',
            'phone' => 'nullable|string|max:20',
            'address' => 'nullable|string|max:500',
            'password' => 'nullable|string|min:8',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Errores de validación',
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            $user = User::findOrFail($id);

            $updateData = [
                'name' => $request->name,
                'email' => $request->email,
                'role' => $request->role,
                'phone' => $request->phone,
                'address' => $request->address,
            ];

            if ($request->password) {
                $updateData['password'] = Hash::make($request->password);
            }

            $user->update($updateData);

            return response()->json([
                'success' => true,
                'message' => 'Usuario actualizado exitosamente',
                'data' => $user
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al actualizar usuario',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Eliminar usuario
     */
    public function deleteUser($id)
    {
        try {
            $user = User::findOrFail($id);

            // Verificar si es el único admin
            if ($user->role === 'admin' && User::where('role', 'admin')->count() <= 1) {
                return response()->json([
                    'success' => false,
                    'message' => 'No se puede eliminar el único administrador'
                ], 400);
            }

            $user->delete();

            return response()->json([
                'success' => true,
                'message' => 'Usuario eliminado exitosamente'
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al eliminar usuario',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Gestión de restaurantes
     */
    public function getRestaurants(Request $request)
    {
        try {
            $query = Restaurant::with(['seller', 'user', 'categories']);

            // Filtros
            if ($request->has('status') && $request->status !== 'all') {
                $query->where('is_active', $request->status === 'active');
            }

            if ($request->has('seller_id')) {
                $query->where('seller_id', $request->seller_id);
            }

            if ($request->has('search')) {
                $search = $request->search;
                $query->where(function($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                      ->orWhere('email', 'like', "%{$search}%");
                });
            }

            $restaurants = $query->paginate($request->get('per_page', 15));

            return response()->json([
                'success' => true,
                'data' => $restaurants
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al obtener restaurantes',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Activar/Desactivar restaurante
     */
    public function toggleRestaurantStatus($id)
    {
        try {
            $restaurant = Restaurant::findOrFail($id);
            $restaurant->is_active = !$restaurant->is_active;
            $restaurant->save();

            return response()->json([
                'success' => true,
                'message' => 'Estado del restaurante actualizado',
                'data' => $restaurant
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al actualizar estado',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Gestión de sellers
     */
    public function getSellers(Request $request)
    {
        try {
            $query = Seller::with(['user', 'restaurants']);

            // Filtros
            if ($request->has('type') && $request->type !== 'all') {
                $query->where('seller_type', $request->type);
            }

            if ($request->has('status') && $request->status !== 'all') {
                $query->where('is_active', $request->status === 'active');
            }

            $sellers = $query->paginate($request->get('per_page', 15));

            return response()->json([
                'success' => true,
                'data' => $sellers
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al obtener sellers',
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
            $query = Order::with(['restaurant', 'user', 'items']);

            // Filtros
            if ($request->has('status') && $request->status !== 'all') {
                $query->where('status', $request->status);
            }

            if ($request->has('payment_status') && $request->payment_status !== 'all') {
                $query->where('payment_status', $request->payment_status);
            }

            if ($request->has('restaurant_id')) {
                $query->where('restaurant_id', $request->restaurant_id);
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
    public function updateOrderStatus(Request $request, $id)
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
            $order = Order::findOrFail($id);
            $order->status = $request->status;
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
     * Gestión de comisiones
     */
    public function getCommissions(Request $request)
    {
        try {
            $query = Commission::with(['restaurant', 'seller', 'order']);

            if ($request->has('seller_id')) {
                $query->where('seller_id', $request->seller_id);
            }

            if ($request->has('restaurant_id')) {
                $query->where('restaurant_id', $request->restaurant_id);
            }

            if ($request->has('date_from')) {
                $query->whereDate('created_at', '>=', $request->date_from);
            }

            if ($request->has('date_to')) {
                $query->whereDate('created_at', '<=', $request->date_to);
            }

            $commissions = $query->orderBy('created_at', 'desc')
                ->paginate($request->get('per_page', 15));

            return response()->json([
                'success' => true,
                'data' => $commissions
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al obtener comisiones',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Configuraciones del sistema
     */
    public function getSettings()
    {
        try {
            $settings = Setting::all()->pluck('value', 'key');

            return response()->json([
                'success' => true,
                'data' => $settings
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al obtener configuraciones',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Actualizar configuraciones
     */
    public function updateSettings(Request $request)
    {
        try {
            foreach ($request->all() as $key => $value) {
                Setting::updateOrCreate(['key' => $key], ['value' => $value]);
            }

            return response()->json([
                'success' => true,
                'message' => 'Configuraciones actualizadas exitosamente'
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al actualizar configuraciones',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Gestión de categorías
     */
    public function getCategories()
    {
        try {
            $categories = Category::all();

            return response()->json([
                'success' => true,
                'data' => $categories
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al obtener categorías',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Crear categoría
     */
    public function createCategory(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255|unique:categories',
            'description' => 'nullable|string',
            'image' => 'nullable|string',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Errores de validación',
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            $category = Category::create($request->all());

            return response()->json([
                'success' => true,
                'message' => 'Categoría creada exitosamente',
                'data' => $category
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al crear categoría',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Reportes financieros
     */
    public function getFinancialReports(Request $request)
    {
        try {
            $dateFrom = $request->get('date_from', now()->subDays(30)->toDateString());
            $dateTo = $request->get('date_to', now()->toDateString());

            $report = [
                'total_revenue' => Order::whereBetween('created_at', [$dateFrom, $dateTo])
                    ->where('payment_status', 'paid')
                    ->sum('total_amount'),
                'total_commissions' => Commission::whereBetween('created_at', [$dateFrom, $dateTo])
                    ->sum('platform_commission_amount'),
                'seller_commissions' => Commission::whereBetween('created_at', [$dateFrom, $dateTo])
                    ->sum('seller_commission_amount'),
                'total_orders' => Order::whereBetween('created_at', [$dateFrom, $dateTo])->count(),
                'average_order_value' => Order::whereBetween('created_at', [$dateFrom, $dateTo])
                    ->where('payment_status', 'paid')
                    ->avg('total_amount'),
            ];

            return response()->json([
                'success' => true,
                'data' => $report
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al generar reporte',
                'error' => $e->getMessage()
            ], 500);
        }
    }
} 