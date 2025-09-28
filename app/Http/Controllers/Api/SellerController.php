<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Seller;
use App\Models\Restaurant;
use App\Models\Commission;
use App\Models\Order;
use App\Models\SellerGoal;
use App\Models\SellerBonus;
use App\Models\SellerInvitationLink;
use App\Models\SellerTerritory;
use App\Models\Withdrawal;
use App\Models\User;
use App\Models\City;
use App\Models\State;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Carbon\Carbon;
use Illuminate\Support\Str;

class SellerController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth:sanctum');
        $this->middleware(function ($request, $next) {
            $user = $request->user();
            if ($user->role !== 'seller' && $user->role !== 'admin') {
                return response()->json([
                    'success' => false,
                    'message' => 'Acceso denegado. Solo sellers.'
                ], 403);
            }
            return $next($request);
        });
    }

    /**
     * Obtener seller actual
     */
    private function getSeller($userId)
    {
        return Seller::where('user_id', $userId)->firstOrFail();
    }

    /**
     * Dashboard del seller
     */
    public function dashboard(Request $request)
    {
        try {
            $seller = $this->getSeller($request->user()->id);

            // Estadísticas generales
            $stats = [
                'total_restaurants' => $seller->restaurants()->count(),
                'active_restaurants' => $seller->restaurants()->where('is_active', true)->count(),
                'total_orders' => Order::whereHas('restaurant', function($q) use ($seller) {
                    $q->where('seller_id', $seller->id);
                })->count(),
                'total_earnings' => (float) $seller->total_earnings,
                'available_balance' => (float) $seller->available_balance,
                'pending_commissions' => Commission::where('seller_id', $seller->id)
                    ->where('payment_status', 'pending')
                    ->sum('seller_commission_amount'),
                'this_month_earnings' => Commission::where('seller_id', $seller->id)
                    ->whereMonth('created_at', now()->month)
                    ->whereYear('created_at', now()->year)
                    ->sum('seller_commission_amount'),
            ];

            // Estadísticas mensuales de los últimos 12 meses
            $monthlyStats = [];
            for ($i = 11; $i >= 0; $i--) {
                $date = Carbon::now()->subMonths($i);
                $monthlyStats[] = [
                    'month' => $date->format('M Y'),
                    'earnings' => (float) Commission::where('seller_id', $seller->id)
                        ->whereYear('created_at', $date->year)
                        ->whereMonth('created_at', $date->month)
                        ->sum('seller_commission_amount'),
                    'orders' => Order::whereHas('restaurant', function($q) use ($seller) {
                        $q->where('seller_id', $seller->id);
                    })->whereYear('created_at', $date->year)
                      ->whereMonth('created_at', $date->month)
                      ->count(),
                ];
            }

            // Restaurantes top
            $topRestaurants = $seller->restaurants()
                ->withCount('orders')
                ->orderBy('orders_count', 'desc')
                ->take(5)
                ->get();

            // Órdenes recientes
            $recentOrders = Order::whereHas('restaurant', function($q) use ($seller) {
                $q->where('seller_id', $seller->id);
            })->with(['restaurant', 'user'])
              ->orderBy('created_at', 'desc')
              ->take(10)
              ->get();

            // Metas activas
            $activeGoals = $seller->activeGoals()->take(5)->get();

            return response()->json([
                'success' => true,
                'data' => [
                    'seller' => $seller,
                    'stats' => $stats,
                    'monthly_stats' => $monthlyStats,
                    'top_restaurants' => $topRestaurants,
                    'recent_orders' => $recentOrders,
                    'active_goals' => $activeGoals,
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
     * Obtener restaurantes del seller
     */
    public function getRestaurants(Request $request)
    {
        try {
            $seller = $this->getSeller($request->user()->id);
            
            $query = $seller->restaurants()->with(['categories', 'user']);

            // Filtros
            if ($request->has('status') && $request->status !== 'all') {
                $query->where('is_active', $request->status === 'active');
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
     * Registrar nuevo restaurante
     */
    public function registerRestaurant(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'owner_name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'phone' => 'required|string|max:20',
            'address' => 'required|string|max:500',
            'city_id' => 'required|exists:cities,id',
            'state_id' => 'required|exists:states,id',
            'restaurant_type_id' => 'required|exists:restaurant_types,id',
            'cuisine_origin_id' => 'required|exists:cuisine_origins,id',
            'cuisine_type_id' => 'required|exists:cuisine_types,id',
            'categories' => 'required|array|min:1',
            'categories.*' => 'exists:categories,id',
            'latitude' => 'nullable|numeric|between:-90,90',
            'longitude' => 'nullable|numeric|between:-180,180',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Errores de validación',
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            $seller = $this->getSeller($request->user()->id);

            // Territorial validation for territorial sellers
            if ($seller->seller_type === 'territorial') {
                $city = City::find($request->city_id);
                $state = State::find($request->state_id);
                
                if (!$city || !$state || !$seller->hasTerritory($state->name, $city->name)) {
                    return response()->json([
                        'success' => false,
                        'message' => 'You can only register restaurants within your assigned territories.',
                        'error' => 'Territory validation failed'
                    ], 403);
                }
            }

            DB::beginTransaction();

            // Crear usuario del restaurante
            $user = User::create([
                'name' => $request->owner_name,
                'email' => $request->email,
                'password' => bcrypt('temp123456'), // Contraseña temporal
                'role' => 'restaurant',
                'phone' => $request->phone,
            ]);

            // Crear restaurante
            $restaurant = Restaurant::create([
                'user_id' => $user->id,
                'seller_id' => $seller->id,
                'affiliated_by_seller_id' => $seller->id, // Para sellers territoriales
                'affiliated_at' => now(),
                'name' => $request->name,
                'email' => $request->email,
                'phone' => $request->phone,
                'address' => $request->address,
                'city_id' => $request->city_id,
                'state_id' => $request->state_id,
                'restaurant_type_id' => $request->restaurant_type_id,
                'cuisine_origin_id' => $request->cuisine_origin_id,
                'cuisine_type_id' => $request->cuisine_type_id,
                'latitude' => $request->latitude,
                'longitude' => $request->longitude,
                'is_active' => false, // Requiere aprobación
            ]);

            // Asignar categorías
            $restaurant->categories()->attach($request->categories);

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Restaurante registrado exitosamente',
                'data' => $restaurant->load(['categories', 'user'])
            ]);

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Error al registrar restaurante',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Obtener órdenes de restaurantes del seller
     */
    public function getOrders(Request $request)
    {
        try {
            $seller = $this->getSeller($request->user()->id);
            
            $query = Order::whereHas('restaurant', function($q) use ($seller) {
                $q->where('seller_id', $seller->id);
            })->with(['restaurant', 'user', 'items']);

            // Filtros
            if ($request->has('status') && $request->status !== 'all') {
                $query->where('status', $request->status);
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
     * Obtener comisiones del seller
     */
    public function getCommissions(Request $request)
    {
        try {
            $seller = $this->getSeller($request->user()->id);
            
            $query = Commission::where('seller_id', $seller->id)
                ->with(['restaurant', 'order']);

            // Filtros
            if ($request->has('status') && $request->status !== 'all') {
                $query->where('payment_status', $request->status);
            }

            if ($request->has('date_from')) {
                $query->whereDate('created_at', '>=', $request->date_from);
            }

            if ($request->has('date_to')) {
                $query->whereDate('created_at', '<=', $request->date_to);
            }

            $commissions = $query->orderBy('created_at', 'desc')
                ->paginate($request->get('per_page', 15));

            // Estadísticas de comisiones
            $stats = [
                'total_earned' => Commission::where('seller_id', $seller->id)
                    ->where('payment_status', 'paid')
                    ->sum('seller_commission_amount'),
                'pending_payment' => Commission::where('seller_id', $seller->id)
                    ->where('payment_status', 'pending')
                    ->sum('seller_commission_amount'),
                'this_month' => Commission::where('seller_id', $seller->id)
                    ->whereMonth('created_at', now()->month)
                    ->whereYear('created_at', now()->year)
                    ->sum('seller_commission_amount'),
            ];

            return response()->json([
                'success' => true,
                'data' => [
                    'commissions' => $commissions,
                    'stats' => $stats
                ]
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
     * Gestión de metas
     */
    public function getGoals(Request $request)
    {
        try {
            $seller = $this->getSeller($request->user()->id);
            
            $query = $seller->goals();

            if ($request->has('status') && $request->status !== 'all') {
                $query->where('status', $request->status);
            }

            $goals = $query->orderBy('created_at', 'desc')->get();

            return response()->json([
                'success' => true,
                'data' => $goals
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al obtener metas',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Crear meta
     */
    public function createGoal(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'type' => 'required|in:restaurants,revenue,orders,conversion_rate',
            'target_value' => 'required|numeric|min:0',
            'current_value' => 'numeric|min:0',
            'deadline' => 'required|date|after:today',
            'reward_amount' => 'nullable|numeric|min:0',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Errores de validación',
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            $seller = $this->getSeller($request->user()->id);

            $goal = $seller->goals()->create([
                'title' => $request->title,
                'description' => $request->description,
                'type' => $request->type,
                'target_value' => $request->target_value,
                'current_value' => $request->current_value ?? 0,
                'deadline' => $request->deadline,
                'reward_amount' => $request->reward_amount,
                'status' => 'active',
                'is_active' => true,
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Meta creada exitosamente',
                'data' => $goal
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al crear meta',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Actualizar meta
     */
    public function updateGoal(Request $request, $goalId)
    {
        $validator = Validator::make($request->all(), [
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'target_value' => 'required|numeric|min:0',
            'deadline' => 'required|date',
            'reward_amount' => 'nullable|numeric|min:0',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Errores de validación',
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            $seller = $this->getSeller($request->user()->id);
            $goal = $seller->goals()->findOrFail($goalId);

            $goal->update([
                'title' => $request->title,
                'description' => $request->description,
                'target_value' => $request->target_value,
                'deadline' => $request->deadline,
                'reward_amount' => $request->reward_amount,
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Meta actualizada exitosamente',
                'data' => $goal
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al actualizar meta',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Eliminar meta
     */
    public function deleteGoal(Request $request, $goalId)
    {
        try {
            $seller = $this->getSeller($request->user()->id);
            $goal = $seller->goals()->findOrFail($goalId);
            $goal->delete();

            return response()->json([
                'success' => true,
                'message' => 'Meta eliminada exitosamente'
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al eliminar meta',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Obtener bonos del seller
     */
    public function getBonuses(Request $request)
    {
        try {
            $seller = $this->getSeller($request->user()->id);
            
            $query = $seller->bonuses();

            if ($request->has('status') && $request->status !== 'all') {
                $query->where('status', $request->status);
            }

            $bonuses = $query->orderBy('created_at', 'desc')->get();

            return response()->json([
                'success' => true,
                'data' => $bonuses
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al obtener bonos',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Solicitar retiro
     */
    public function requestWithdrawal(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'amount' => 'required|numeric|min:10',
            'payment_method' => 'required|in:bank_transfer,paypal,stripe',
            'payment_details' => 'required|array',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Errores de validación',
                'errors' => $validator->errors()
            ], 422);
        }

        try {
            $seller = $this->getSeller($request->user()->id);

            // Verificar balance disponible
            if ($request->amount > $seller->available_balance) {
                return response()->json([
                    'success' => false,
                    'message' => 'Saldo insuficiente'
                ], 400);
            }

            $withdrawal = Withdrawal::create([
                'seller_id' => $seller->id,
                'amount' => $request->amount,
                'payment_method' => $request->payment_method,
                'payment_details' => $request->payment_details,
                'status' => 'pending',
                'requested_at' => now(),
            ]);

            // Actualizar balance del seller
            $seller->available_balance -= $request->amount;
            $seller->save();

            return response()->json([
                'success' => true,
                'message' => 'Solicitud de retiro enviada',
                'data' => $withdrawal
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al procesar retiro',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Obtener historial de retiros
     */
    public function getWithdrawals(Request $request)
    {
        try {
            $seller = $this->getSeller($request->user()->id);
            
            $withdrawals = $seller->withdrawals()
                ->orderBy('created_at', 'desc')
                ->paginate($request->get('per_page', 15));

            return response()->json([
                'success' => true,
                'data' => $withdrawals
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al obtener retiros',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Gestión territorial (solo para sellers territoriales)
     */
    public function getTerritories(Request $request)
    {
        try {
            $seller = $this->getSeller($request->user()->id);

            if (!$seller->isTerritorial()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Solo disponible para sellers territoriales'
                ], 403);
            }

            $territories = $seller->territories()
                ->orderBy('created_at', 'desc')
                ->get();

            $stats = [
                'total_territories' => $territories->count(),
                'active_territories' => $territories->where('is_active', true)->count(),
                'exclusive_territories' => $territories->where('is_exclusive', true)->count(),
                'affiliated_restaurants' => $seller->affiliatedRestaurants()->count(),
            ];

            return response()->json([
                'success' => true,
                'data' => [
                    'territories' => $territories,
                    'stats' => $stats
                ]
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al obtener territorios',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Analíticas avanzadas
     */
    public function getAnalytics(Request $request)
    {
        try {
            $seller = $this->getSeller($request->user()->id);
            
            $period = $request->get('period', '30'); // días
            $dateFrom = now()->subDays($period);

            $analytics = [
                'revenue_trend' => $this->getRevenueTrend($seller, $dateFrom),
                'restaurant_performance' => $this->getRestaurantPerformance($seller, $dateFrom),
                'order_statistics' => $this->getOrderStatistics($seller, $dateFrom),
                'commission_breakdown' => $this->getCommissionBreakdown($seller, $dateFrom),
                'goal_progress' => $this->getGoalProgress($seller),
            ];

            return response()->json([
                'success' => true,
                'data' => $analytics
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al obtener analíticas',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Métodos auxiliares para analíticas
     */
    private function getRevenueTrend($seller, $dateFrom)
    {
        return Commission::where('seller_id', $seller->id)
            ->where('created_at', '>=', $dateFrom)
            ->selectRaw('DATE(created_at) as date, SUM(seller_commission_amount) as revenue')
            ->groupBy('date')
            ->orderBy('date')
            ->get();
    }

    private function getRestaurantPerformance($seller, $dateFrom)
    {
        return $seller->restaurants()
            ->withCount(['orders' => function($q) use ($dateFrom) {
                $q->where('created_at', '>=', $dateFrom);
            }])
            ->with(['orders' => function($q) use ($dateFrom) {
                $q->where('created_at', '>=', $dateFrom)
                  ->selectRaw('restaurant_id, SUM(total_amount) as total_revenue')
                  ->groupBy('restaurant_id');
            }])
            ->get();
    }

    private function getOrderStatistics($seller, $dateFrom)
    {
        $orders = Order::whereHas('restaurant', function($q) use ($seller) {
            $q->where('seller_id', $seller->id);
        })->where('created_at', '>=', $dateFrom);

        return [
            'total_orders' => $orders->count(),
            'completed_orders' => $orders->where('status', 'delivered')->count(),
            'cancelled_orders' => $orders->where('status', 'cancelled')->count(),
            'average_order_value' => $orders->avg('total_amount'),
        ];
    }

    private function getCommissionBreakdown($seller, $dateFrom)
    {
        return Commission::where('seller_id', $seller->id)
            ->where('created_at', '>=', $dateFrom)
            ->selectRaw('payment_status, COUNT(*) as count, SUM(seller_commission_amount) as total')
            ->groupBy('payment_status')
            ->get();
    }

    private function getGoalProgress($seller)
    {
        return $seller->activeGoals()
            ->selectRaw('*, (current_value / target_value * 100) as progress_percentage')
            ->get();
    }
} 