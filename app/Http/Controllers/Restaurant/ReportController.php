<?php

namespace App\Http\Controllers\Restaurant;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Order;
use App\Models\Product;
use App\Models\Restaurant;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class ReportController extends Controller
{
    /**
     * Muestra la página principal de reportes
     */
    public function index()
    {
        $restaurant = Restaurant::where('user_id', Auth::id())->first();
        
        if (!$restaurant) {
            return redirect()->route('restaurant.dashboard')
                ->with('error', __('No tienes un restaurante asociado a tu cuenta.'));
        }
        
        // Obtener estadísticas generales para mostrar en el dashboard de reportes
        $totalOrders = Order::where('restaurant_id', $restaurant->id)->count();
        $totalSales = Order::where('restaurant_id', $restaurant->id)
            ->where('status', 'completed')
            ->sum('total_amount');
            
        $completedOrders = Order::where('restaurant_id', $restaurant->id)
            ->where('status', 'completed')
            ->count();
            
        $pendingOrders = Order::where('restaurant_id', $restaurant->id)
            ->where('status', 'pending')
            ->count();
            
        $cancelledOrders = Order::where('restaurant_id', $restaurant->id)
            ->where('status', 'cancelled')
            ->count();
            
        // Últimos 7 días de ventas
        $salesLast7Days = $this->getSalesLastDays($restaurant->id, 7);
        
        // Top 5 productos más vendidos
        $topProducts = $this->getTopProducts($restaurant->id, 5);
        
        return view('restaurant.reports.index', compact(
            'restaurant',
            'totalOrders',
            'totalSales',
            'completedOrders',
            'pendingOrders',
            'cancelledOrders',
            'salesLast7Days',
            'topProducts'
        ));
    }
    
    /**
     * Muestra el reporte detallado de ventas
     */
    public function sales(Request $request)
    {
        $restaurant = Restaurant::where('user_id', Auth::id())->first();
        
        if (!$restaurant) {
            return redirect()->route('restaurant.dashboard')
                ->with('error', __('No tienes un restaurante asociado a tu cuenta.'));
        }
        
        // Filtros
        $startDate = $request->input('start_date', Carbon::now()->subDays(30)->format('Y-m-d'));
        $endDate = $request->input('end_date', Carbon::now()->format('Y-m-d'));
        $status = $request->input('status');
        
        // Construir la consulta
        $query = Order::where('restaurant_id', $restaurant->id)
            ->whereBetween('created_at', [$startDate . ' 00:00:00', $endDate . ' 23:59:59']);
            
        if ($status) {
            $query->where('status', $status);
        }
        
        // Obtener órdenes
        $orders = $query->orderBy('created_at', 'desc')->paginate(15);
        
        // Calcular totales para el período seleccionado
        $totalSales = $query->sum('total_amount');
        $orderCount = $query->count();
        $averageOrderValue = $orderCount > 0 ? $totalSales / $orderCount : 0;
        
        // Datos para gráfico
        $salesByDay = Order::where('restaurant_id', $restaurant->id)
            ->whereBetween('created_at', [$startDate . ' 00:00:00', $endDate . ' 23:59:59'])
            ->where('status', 'completed')
            ->selectRaw('DATE(created_at) as date, SUM(total_amount) as total')
            ->groupBy('date')
            ->orderBy('date')
            ->get();
            
        $chartData = [
            'labels' => $salesByDay->pluck('date')->toArray(),
            'data' => $salesByDay->pluck('total')->toArray(),
        ];
        
        return view('restaurant.reports.sales', compact(
            'restaurant',
            'orders',
            'totalSales',
            'orderCount',
            'averageOrderValue',
            'chartData',
            'startDate',
            'endDate',
            'status'
        ));
    }
    
    /**
     * Muestra el reporte detallado de productos
     */
    public function products(Request $request)
    {
        $restaurant = Restaurant::where('user_id', Auth::id())->first();
        
        if (!$restaurant) {
            return redirect()->route('restaurant.dashboard')
                ->with('error', __('No tienes un restaurante asociado a tu cuenta.'));
        }
        
        // Filtros
        $startDate = $request->input('start_date', Carbon::now()->subDays(30)->format('Y-m-d'));
        $endDate = $request->input('end_date', Carbon::now()->format('Y-m-d'));
        $category = $request->input('category_id');
        
        // Obtener todos los productos del restaurante
        $productsQuery = Product::where('restaurant_id', $restaurant->id);
        
        if ($category) {
            $productsQuery->where('category_id', $category);
        }
        
        $products = $productsQuery->get();
        
        // Obtener estadísticas de ventas para cada producto
        $productStats = [];
        
        foreach ($products as $product) {
            // Contar órdenes completadas que contienen este producto
            $orderCount = DB::table('order_items')
                ->join('orders', 'orders.id', '=', 'order_items.order_id')
                ->where('order_items.product_id', $product->id)
                ->where('orders.status', 'completed')
                ->whereBetween('orders.created_at', [$startDate . ' 00:00:00', $endDate . ' 23:59:59'])
                ->count();
                
            // Calcular ingresos totales de este producto
            $revenue = DB::table('order_items')
                ->join('orders', 'orders.id', '=', 'order_items.order_id')
                ->where('order_items.product_id', $product->id)
                ->where('orders.status', 'completed')
                ->whereBetween('orders.created_at', [$startDate . ' 00:00:00', $endDate . ' 23:59:59'])
                ->sum(DB::raw('order_items.quantity * order_items.unit_price'));
                
            // Cantidad total vendida
            $quantity = DB::table('order_items')
                ->join('orders', 'orders.id', '=', 'order_items.order_id')
                ->where('order_items.product_id', $product->id)
                ->where('orders.status', 'completed')
                ->whereBetween('orders.created_at', [$startDate . ' 00:00:00', $endDate . ' 23:59:59'])
                ->sum('order_items.quantity');
                
            $productStats[$product->id] = [
                'order_count' => $orderCount,
                'revenue' => $revenue,
                'quantity' => $quantity
            ];
        }
        
        // Categorías para el filtro
        $categories = DB::table('categories')
            ->join('products', 'categories.id', '=', 'products.category_id')
            ->where('products.restaurant_id', $restaurant->id)
            ->select('categories.id', 'categories.name')
            ->distinct()
            ->get();
            
        return view('restaurant.reports.products', compact(
            'restaurant',
            'products',
            'productStats',
            'categories',
            'startDate',
            'endDate',
            'category'
        ));
    }
    
    /**
     * Obtiene las ventas de los últimos X días
     */
    private function getSalesLastDays($restaurantId, $days)
    {
        $startDate = Carbon::now()->subDays($days - 1)->startOfDay();
        $endDate = Carbon::now()->endOfDay();
        
        $sales = Order::where('restaurant_id', $restaurantId)
            ->where('status', 'completed')
            ->whereBetween('created_at', [$startDate, $endDate])
            ->selectRaw('DATE(created_at) as date, SUM(total_amount) as total')
            ->groupBy('date')
            ->orderBy('date')
            ->get()
            ->keyBy('date');
            
        $result = [];
        
        // Llenar todos los días incluso si no hay ventas
        for ($i = 0; $i < $days; $i++) {
            $date = Carbon::now()->subDays($days - 1 - $i)->format('Y-m-d');
            $result[$date] = isset($sales[$date]) ? round($sales[$date]->total, 2) : 0;
        }
        
        return $result;
    }
    
    /**
     * Obtiene los productos más vendidos
     */
    private function getTopProducts($restaurantId, $limit)
    {
        return DB::table('order_items')
            ->join('orders', 'orders.id', '=', 'order_items.order_id')
            ->join('products', 'products.id', '=', 'order_items.product_id')
            ->where('orders.restaurant_id', $restaurantId)
            ->where('orders.status', 'completed')
            ->select(
                'products.id',
                'products.name',
                DB::raw('SUM(order_items.quantity) as total_quantity'),
                DB::raw('SUM(order_items.quantity * order_items.unit_price) as total_revenue')
            )
            ->groupBy('products.id', 'products.name')
            ->orderBy('total_quantity', 'desc')
            ->limit($limit)
            ->get();
    }
    
    /**
     * Muestra el reporte de órdenes
     */
    public function orders(Request $request)
    {
        $restaurant = Restaurant::where('user_id', Auth::id())->first();
        
        if (!$restaurant) {
            return redirect()->route('restaurant.dashboard')
                ->with('error', __('No tienes un restaurante asociado a tu cuenta.'));
        }
        
        // Filtros de fecha
        $startDate = $request->get('start_date', Carbon::now()->subDays(30)->format('Y-m-d'));
        $endDate = $request->get('end_date', Carbon::now()->format('Y-m-d'));
        $status = $request->get('status', 'all');
        
        // Query base
        $query = Order::where('restaurant_id', $restaurant->id)
            ->whereBetween('created_at', [$startDate, $endDate . ' 23:59:59']);
            
        // Filtrar por estado si se especifica
        if ($status !== 'all') {
            $query->where('status', $status);
        }
        
        // Obtener órdenes con paginación
        $orders = $query->with(['customer', 'items.product'])
            ->orderBy('created_at', 'desc')
            ->paginate(20);
            
        // Estadísticas del período
        $totalOrders = $query->count();
        $totalRevenue = $query->where('status', 'completed')->sum('total_amount');
        $averageOrderValue = $totalOrders > 0 ? $totalRevenue / $totalOrders : 0;
        
        // Distribución por estado
        $statusDistribution = Order::where('restaurant_id', $restaurant->id)
            ->whereBetween('created_at', [$startDate, $endDate . ' 23:59:59'])
            ->select('status', DB::raw('COUNT(*) as count'))
            ->groupBy('status')
            ->pluck('count', 'status')
            ->toArray();
        
        return view('restaurant.reports.orders', compact(
            'orders',
            'startDate',
            'endDate',
            'status',
            'totalOrders',
            'totalRevenue',
            'averageOrderValue',
            'statusDistribution'
        ));
    }
} 