<?php

namespace App\Http\Controllers\Restaurant;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Restaurant;
use App\Models\Order;
use App\Models\Product;
use App\Models\Review;
use App\Models\Seller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use Illuminate\Support\Facades\Validator;

class DashboardController extends Controller
{
    /**
     * Mostrar el dashboard del restaurante
     */
    public function index()
    {
        try {
            // Obtener restaurante del usuario actual
            $user = Auth::user();
            
            // Buscar restaurante por el ID de usuario
            $restaurant = Restaurant::where('user_id', $user->id)->first();
            
            // Si no hay restaurante asociado directamente al usuario, verificar si tiene restaurante a través del vendedor
            if (!$restaurant && $user->role === 'seller') {
                $seller = Seller::where('user_id', $user->id)->first();
                if ($seller) {
                    $restaurant = Restaurant::where('seller_id', $seller->id)->first();
                }
            }
            
            if (!$restaurant) {
                return redirect()->route('home')->with('error', 'You do not have a restaurant associated with your account.');
            }
            
            // Estadísticas de hoy
            $today = Carbon::today();
            $todayOrders = Order::where('restaurant_id', $restaurant->id)
                ->whereDate('created_at', $today)
                ->get();
                
            $todayRevenue = $todayOrders->where('status', 'completed')->sum('subtotal');
            $todayOrderCount = $todayOrders->count();
            
            // Estadísticas generales
            $totalOrders = Order::where('restaurant_id', $restaurant->id)->count();
            $totalRevenue = Order::where('restaurant_id', $restaurant->id)
                ->where('status', 'completed')
                ->sum('subtotal');
                
            // Pedidos pendientes
            $pendingOrders = Order::where('restaurant_id', $restaurant->id)
                ->whereIn('status', ['pending', 'processing'])
                ->orderBy('created_at', 'desc')
                ->take(5)
                ->get();
                
            // Tiempo promedio de preparación
            $avgPrepTime = Order::where('restaurant_id', $restaurant->id)
                ->where('status', 'completed')
                ->whereNotNull('prepared_at')
                ->selectRaw('AVG(TIMESTAMPDIFF(MINUTE, accepted_at, prepared_at)) as avg_time')
                ->first()->avg_time ?? 0;
                
            // Productos más vendidos - Verificar si la tabla existe
            try {
                $topProducts = DB::table('order_items')
                    ->join('orders', 'order_items.order_id', '=', 'orders.id')
                    ->join('products', 'order_items.product_id', '=', 'products.id')
                    ->where('orders.restaurant_id', $restaurant->id)
                    ->select(
                        'products.id',
                        'products.name',
                        DB::raw('SUM(order_items.quantity) as total_ordered'),
                        DB::raw('SUM(order_items.quantity * order_items.unit_price) as total_revenue')
                    )
                    ->groupBy('products.id', 'products.name')
                    ->orderBy('total_ordered', 'desc')
                    ->take(5)
                    ->get();
            } catch (\Exception $e) {
                $topProducts = collect([]);
            }
                
            // Categorías más populares
            try {
                $topCategories = DB::table('order_items')
                    ->join('orders', 'order_items.order_id', '=', 'orders.id')
                    ->join('products', 'order_items.product_id', '=', 'products.id')
                    ->join('categories', 'products.category_id', '=', 'categories.id')
                    ->where('orders.restaurant_id', $restaurant->id)
                    ->select(
                        'categories.id',
                        'categories.name',
                        DB::raw('COUNT(order_items.id) as item_count')
                    )
                    ->groupBy('categories.id', 'categories.name')
                    ->orderBy('item_count', 'desc')
                    ->take(5)
                    ->get();
            } catch (\Exception $e) {
                $topCategories = collect([]);
            }
                
            // Estadísticas de menú
            try {
                $totalProducts = Product::where('restaurant_id', $restaurant->id)->count();
                $totalCategories = DB::table('products')
                    ->where('restaurant_id', $restaurant->id)
                    ->select('category_id')
                    ->distinct()
                    ->count();
            } catch (\Exception $e) {
                $totalProducts = 0;
                $totalCategories = 0;
            }
                
            // Valoraciones y reseñas
            try {
                $averageRating = Review::where('restaurant_id', $restaurant->id)->avg('rating') ?? 0;
                $totalReviews = Review::where('restaurant_id', $restaurant->id)->count();
                
                // Reseñas recientes
                $recentReviews = Review::where('restaurant_id', $restaurant->id)
                    ->with('user')
                    ->orderBy('created_at', 'desc')
                    ->take(3)
                    ->get();
            } catch (\Exception $e) {
                $averageRating = 0;
                $totalReviews = 0;
                $recentReviews = collect([]);
            }
                
            // Datos para gráficas
            $lastWeekOrders = [];
            $lastWeekRevenue = [];
            
            for ($i = 6; $i >= 0; $i--) {
                $date = Carbon::now()->subDays($i);
                $day = $date->format('D');
                
                $dayOrders = Order::where('restaurant_id', $restaurant->id)
                    ->whereDate('created_at', $date)
                    ->count();
                    
                $dayRevenue = Order::where('restaurant_id', $restaurant->id)
                    ->where('status', 'completed')
                    ->whereDate('created_at', $date)
                    ->sum('subtotal');
                    
                $lastWeekOrders[$day] = $dayOrders;
                $lastWeekRevenue[$day] = $dayRevenue;
            }
            
            // Convertir a arrays para los gráficos
            $weeklyOrdersData = array_values($lastWeekOrders);
            $weeklyRevenueData = array_values($lastWeekRevenue);
            $weeklyOrdersLabels = array_keys($lastWeekOrders);
            $weeklyRevenueLabels = array_keys($lastWeekRevenue);
            
            return view('restaurant.dashboard', compact(
                'restaurant',
                'todayRevenue',
                'todayOrderCount',
                'totalOrders',
                'totalRevenue',
                'pendingOrders',
                'avgPrepTime',
                'topProducts',
                'topCategories',
                'totalProducts',
                'totalCategories',
                'averageRating',
                'totalReviews',
                'recentReviews',
                'lastWeekOrders',
                'lastWeekRevenue',
                'weeklyOrdersData',
                'weeklyRevenueData',
                'weeklyOrdersLabels',
                'weeklyRevenueLabels'
            ));
        } catch (\Exception $e) {
            // Si ocurre un error grave, mostrar mensaje genérico
            return redirect()->route('home')->with('error', 'An error occurred while loading the dashboard: ' . $e->getMessage());
        }
    }
    
    /**
     * Mostrar y gestionar menú del restaurante
     */
    public function menu()
    {
        $restaurant = Restaurant::where('user_id', Auth::id())->first();
        
        if (!$restaurant) {
            return redirect()->route('home')->with('error', 'You do not have a restaurant associated with your account.');
        }
        
        // Cargar productos con sus categorías sin agrupar primero
        $products = Product::where('restaurant_id', $restaurant->id)
            ->with('category')
            ->orderBy('category_id')
            ->orderBy('name')
            ->get();
            
        // Agrupar los productos por categoría después de cargarlos
        $groupedProducts = $products->groupBy(function($product) {
            return $product->category ? $product->category->name : 'Sin categoría';
        });
            
        $categories = DB::table('categories')->get();
        
        return view('restaurant.menu', compact('restaurant', 'groupedProducts', 'categories'));
    }
    
    /**
     * Mostrar órdenes del restaurante
     */
    public function orders(Request $request)
    {
        $restaurant = Restaurant::where('user_id', Auth::id())->first();
        
        if (!$restaurant) {
            return redirect()->route('home')->with('error', 'You do not have a restaurant associated with your account.');
        }
        
        $query = Order::where('restaurant_id', $restaurant->id);
        
        // Filtros
        if ($request->has('status') && $request->status != 'all') {
            $query->where('status', $request->status);
        }
        
        if ($request->has('date')) {
            $date = Carbon::parse($request->date);
            $query->whereDate('created_at', $date);
        }
        
        // Si estamos buscando órdenes activas
        $isLiveOrders = $request->has('live') && $request->live == 'true';
        if ($isLiveOrders) {
            $query->whereIn('status', ['pending', 'processing']);
            
            // Para vista de órdenes en vivo, dividimos por estado
            $pendingOrders = Order::where('restaurant_id', $restaurant->id)
                ->where('status', 'pending')
                ->with(['user', 'items.product'])
                ->orderBy('created_at', 'desc')
                ->get();
                
            $processingOrders = Order::where('restaurant_id', $restaurant->id)
                ->where('status', 'processing')
                ->with(['user', 'items.product'])
                ->orderBy('created_at', 'desc')
                ->get();
                
            $readyOrders = Order::where('restaurant_id', $restaurant->id)
                ->whereIn('status', ['ready_for_pickup', 'out_for_delivery'])
                ->with(['user', 'items.product'])
                ->orderBy('created_at', 'desc')
                ->get();
                
            return view('restaurant.orders.live', compact(
                'restaurant', 
                'pendingOrders', 
                'processingOrders', 
                'readyOrders'
            ));
        }
        
        $orders = $query->with(['user', 'items.product'])
            ->orderBy('created_at', 'desc')
            ->paginate(10);
            
        return view('restaurant.orders', compact('restaurant', 'orders', 'isLiveOrders'));
    }
    
    /**
     * Mostrar los detalles de una orden específica
     */
    public function showOrder($id)
    {
        $restaurant = Restaurant::where('user_id', Auth::id())->first();
        
        if (!$restaurant) {
            return redirect()->route('home')->with('error', 'You do not have a restaurant associated with your account.');
        }
        
        $order = Order::with(['user', 'items.product'])
            ->where('restaurant_id', $restaurant->id)
            ->findOrFail($id);
            
        return view('restaurant.orders.show', compact('restaurant', 'order'));
    }
    
    /**
     * Mostrar estadísticas y análisis
     */
    public function analytics()
    {
        $restaurant = Restaurant::where('user_id', Auth::id())->first();
        
        if (!$restaurant) {
            return redirect()->route('home')->with('error', 'You do not have a restaurant associated with your account.');
        }
        
        // Ventas por mes (últimos 6 meses)
        $monthlySales = [];
        $monthlyOrders = [];
        
        for ($i = 5; $i >= 0; $i--) {
            $month = Carbon::now()->subMonths($i);
            $monthName = $month->format('M Y');
            
            $sales = Order::where('restaurant_id', $restaurant->id)
                ->where('status', 'completed')
                ->whereMonth('created_at', $month->month)
                ->whereYear('created_at', $month->year)
                ->sum('subtotal');
                
            $orders = Order::where('restaurant_id', $restaurant->id)
                ->whereMonth('created_at', $month->month)
                ->whereYear('created_at', $month->year)
                ->count();
                
            $monthlySales[$monthName] = $sales;
            $monthlyOrders[$monthName] = $orders;
        }
        
        // Distribución de categorías
        $categoryDistribution = DB::table('order_items')
            ->join('orders', 'order_items.order_id', '=', 'orders.id')
            ->join('products', 'order_items.product_id', '=', 'products.id')
            ->join('categories', 'products.category_id', '=', 'categories.id')
            ->where('orders.restaurant_id', $restaurant->id)
            ->select(
                'categories.name',
                DB::raw('COUNT(order_items.id) as count')
            )
            ->groupBy('categories.name')
            ->get();
            
        // Horas pico de pedidos
        $peakHours = DB::table('orders')
            ->where('restaurant_id', $restaurant->id)
            ->select(DB::raw('HOUR(created_at) as hour'), DB::raw('COUNT(*) as count'))
            ->groupBy('hour')
            ->orderBy('hour')
            ->get();
            
        // Tamaño promedio de orden
        $avgOrderSize = DB::table('orders')
            ->where('restaurant_id', $restaurant->id)
            ->where('status', 'completed')
            ->avg('subtotal') ?? 0;
            
        // Tasa de conversión (visitantes vs pedidos)
        // Nota: Esto requeriría datos de analytics que no tenemos ahora
        
        return view('restaurant.analytics', compact(
            'restaurant',
            'monthlySales',
            'monthlyOrders',
            'categoryDistribution',
            'peakHours',
            'avgOrderSize'
        ));
    }
    
    /**
     * Mostrar y gestionar reseñas
     */
    public function reviews()
    {
        $restaurant = Restaurant::where('user_id', Auth::id())->first();
        
        if (!$restaurant) {
            return redirect()->route('home')->with('error', 'You do not have a restaurant associated with your account.');
        }
        
        $reviews = Review::where('restaurant_id', $restaurant->id)
            ->with('user')
            ->orderBy('created_at', 'desc')
            ->paginate(15);
            
        // Distribución de calificaciones
        $ratingDistribution = [];
        for ($i = 1; $i <= 5; $i++) {
            $ratingDistribution[$i] = Review::where('restaurant_id', $restaurant->id)
                ->where('rating', $i)
                ->count();
        }
        
        return view('restaurant.reviews', compact('restaurant', 'reviews', 'ratingDistribution'));
    }
    
    /**
     * Actualizar estado de una orden
     */
    public function updateOrderStatus(Request $request, $id)
    {
        $validator = Validator::make($request->all(), [
            'status' => 'required|in:pending,processing,preparing,ready_for_pickup,out_for_delivery,delivered,cancelled',
            'accepted_by' => 'nullable|string|max:255'
        ]);

        if ($validator->fails()) {
            if ($request->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => $validator->errors()->first()
                ], 422);
            }
            return redirect()->back()->withErrors($validator);
        }
        
        $order = Order::findOrFail($id);
        
        // Verificar que el restaurante pertenece al usuario actual
        $restaurant = Restaurant::where('user_id', Auth::id())->first();
        
        if (!$restaurant || $order->restaurant_id != $restaurant->id) {
            if ($request->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'No tienes permiso para actualizar este pedido.'
                ], 403);
            }
            return redirect()->back()->with('error', 'No tienes permiso para actualizar este pedido.');
        }
        
        // ✅ VERIFICAR QUE EL PAGO ESTÉ PROCESADO ANTES DE PERMITIR PREPARACIÓN
        if ($request->status === 'preparing' && $order->payment_status !== 'paid') {
            if ($request->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Cannot prepare order. Payment must be processed first.'
                ], 400);
            }
            return redirect()->back()->with('error', 'Cannot prepare order. Payment must be processed first.');
        }
        
        // Guardar el estado anterior para enviarlo en el evento
        $previousStatus = $order->status;
        
        // Actualizar campos relevantes según el estado
        $order->status = $request->status;
        
        if ($request->status == 'processing' && is_null($order->accepted_at)) {
            $order->accepted_at = now();
            $order->accepted_by = $request->accepted_by;
        } elseif ($request->status == 'preparing' && is_null($order->prepared_at)) {
            $order->prepared_at = now();
        } elseif ($request->status == 'delivered' && is_null($order->delivered_at)) {
            $order->delivered_at = now();
        }
        
        $order->save();
        
        // Disparar evento según el nuevo estado
        if ($request->status == 'cancelled') {
            $cancelReason = $request->reason ?? 'Cancelado por el restaurante';
            event(new \App\Events\OrderCancelled($order, $cancelReason));
        } else {
            event(new \App\Events\OrderStatusChanged($order, $previousStatus));
        }
        
        // Siempre devolver JSON para peticiones AJAX
        if ($request->expectsJson() || $request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'Estado del pedido actualizado correctamente.',
                'order' => $order->load('user', 'items.product')
            ]);
        }
        
        return redirect()->back()->with('success', 'Estado del pedido actualizado correctamente.');
    }
    
    /**
     * Cambiar el estado del restaurante (abierto/cerrado)
     */
    public function toggleStatus()
    {
        try {
            $restaurant = Restaurant::where('user_id', Auth::id())->firstOrFail();
            
            // Cambiar explícitamente el estado is_open
            $restaurant->is_open = !$restaurant->is_open;
            
            // Respetar timezone del restaurante (o la global si no está definida)
            $timezone = $restaurant->timezone ?: config('app.timezone');
            $now = \Carbon\Carbon::now($timezone);

            if ($restaurant->is_open) {
                // Si se está abriendo, guardar horas en formato H:i
                $restaurant->opening_time = $now->format('H:i');
                $restaurant->closing_time = $now->copy()->addHours(12)->format('H:i'); // Por defecto, abierto por 12 horas
                $message = 'Restaurante abierto correctamente.';
            } else {
                // Si se está cerrando, registrar hora de cierre en formato H:i
                $restaurant->closing_time = $now->format('H:i');
                $message = 'Restaurante cerrado correctamente.';
            }
            
            $restaurant->save();
            
            return back()->with('success', $message);
        } catch (\Exception $e) {
            return back()->with('error', 'Error changing restaurant status: ' . $e->getMessage());
        }
    }
} 