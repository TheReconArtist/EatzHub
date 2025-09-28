<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Order;
use App\Models\Restaurant;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    /**
     * Mostrar el dashboard del cliente
     */
    public function index()
    {
        $user = Auth::user();
        
        // Obtener estadísticas
        $totalOrders = Order::where('user_id', $user->id)->count();
        $totalSpent = Order::where('user_id', $user->id)
            ->where('status', 'completed')
            ->sum('total_amount');
        
        // Obtener pedidos recientes
        $recentOrders = Order::with(['restaurant'])
            ->where('user_id', $user->id)
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get();
        
        // Restaurantes recomendados (esto podría ser implementado con lógica más compleja)
        $recommendedRestaurants = Restaurant::where('is_active', true)
            ->inRandomOrder()
            ->limit(3)
            ->get();
        
        return view('customer.dashboard', compact(
            'user',
            'totalOrders',
            'totalSpent',
            'recentOrders',
            'recommendedRestaurants'
        ));
    }
    
    /**
     * Mostrar los pedidos del cliente
     */
    public function orders(Request $request)
    {
        $user = Auth::user();
        $query = Order::where('user_id', $user->id);
        
        // Filtrar por estado
        if ($request->has('status') && !empty($request->status)) {
            $query->where('status', $request->status);
        }
        
        // Filtrar por fecha
        if ($request->has('date') && !empty($request->date)) {
            switch ($request->date) {
                case 'today':
                    $query->whereDate('created_at', now()->format('Y-m-d'));
                    break;
                case 'this_week':
                    $query->whereBetween('created_at', [now()->startOfWeek(), now()->endOfWeek()]);
                    break;
                case 'this_month':
                    $query->whereMonth('created_at', now()->month)
                        ->whereYear('created_at', now()->year);
                    break;
                case 'last_month':
                    $query->whereMonth('created_at', now()->subMonth()->month)
                        ->whereYear('created_at', now()->subMonth()->year);
                    break;
            }
        }
        
        $orders = $query->with(['restaurant'])
            ->orderBy('created_at', 'desc')
            ->paginate(10)
            ->withQueryString();
        
        return view('customer.orders', compact('orders'));
    }
    
    /**
     * Mostrar los restaurantes favoritos del cliente
     */
    public function favorites(Request $request)
    {
        $user = Auth::user();
        
        // Aquí asumo que existe una relación favoritedRestaurants en el modelo User
        // Si no existe, deberás implementarla o ajustar esta lógica
        $query = $user->favoritedRestaurants();
        
        // Filtrar por búsqueda
        if ($request->has('search') && !empty($request->search)) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('address', 'like', "%{$search}%");
            });
        }
        
        $favorites = $query->where('restaurants.is_active', true)
            ->orderBy('name')
            ->paginate(9)
            ->withQueryString();
        
        return view('customer.favorites', compact('favorites'));
    }
} 