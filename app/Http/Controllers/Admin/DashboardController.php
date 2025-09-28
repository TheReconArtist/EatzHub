<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Order;
use App\Models\Restaurant;
use App\Models\Commission;
use App\Models\Seller;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Hash;
use App\Models\Review;
use App\Services\StripePaymentService;

class DashboardController extends Controller
{
    /**
     * Mostrar el dashboard del administrador con datos reales
     */
    public function index()
    {
        // Estadísticas de usuarios
        $totalUsers = User::count();
        $activeUsers = User::whereNotNull('last_login_at')
            ->where('last_login_at', '>=', now()->subDays(30))
            ->count();
        $dailyActiveUsers = User::whereNotNull('last_login_at')
            ->where('last_login_at', '>=', now()->subDay())
            ->count();
            
        // Estadísticas de ingresos
        $totalRevenue = Order::where('status', 'completed')->sum('total_amount');
        $monthlyRevenue = Order::where('status', 'completed')
            ->whereMonth('created_at', date('m'))
            ->whereYear('created_at', date('Y'))
            ->sum('total_amount');
        $averageOrderValue = Order::where('status', 'completed')->avg('total_amount') ?? 0;
            
        // Estadísticas de pedidos
        $totalOrders = Order::count();
        $completedOrders = Order::where('status', 'completed')->count();
        $pendingOrders = Order::whereIn('status', ['pending', 'processing'])->count();
        $cancelledOrders = Order::where('status', 'cancelled')->count();
        $cancellationRate = $totalOrders > 0 ? round(($cancelledOrders / $totalOrders) * 100, 1) : 0;
        
        // Tiempo promedio de entrega
        $averageDeliveryTime = Order::where('status', 'completed')
            ->whereNotNull('delivered_at')
            ->selectRaw('AVG(TIMESTAMPDIFF(MINUTE, created_at, delivered_at)) as avg_time')
            ->first()->avg_time ?? 30;
            
        // Métricas de clientes
        $repeatCustomers = DB::table('orders')
            ->select('user_id', DB::raw('COUNT(*) as order_count'))
            ->whereMonth('created_at', date('m'))
            ->whereYear('created_at', date('Y'))
            ->groupBy('user_id')
            ->having('order_count', '>', 1)
            ->count();
        
        $uniqueCustomers = DB::table('orders')
            ->select('user_id')
            ->whereMonth('created_at', date('m'))
            ->whereYear('created_at', date('Y'))
            ->groupBy('user_id')
            ->get()
            ->count();
        
        $repeatRate = $uniqueCustomers > 0 ? round(($repeatCustomers / $uniqueCustomers) * 100, 1) : 0;
        
        // Valoraciones
        $averageRating = Review::avg('rating') ?? 0;
        
        // Estadísticas de restaurantes
        $totalRestaurants = Restaurant::count();
        $activeRestaurants = Restaurant::where('is_active', true)->count();
        
        // Estadísticas de comisiones
        $totalCommissions = Commission::sum('platform_commission_amount') ?? 0;
        
        // Órdenes activas (pending, processing, confirmed)
        $activeOrders = Order::whereIn('status', ['pending', 'processing', 'confirmed'])->count();
        
        // Pedidos recientes
        $recentOrders = Order::with(['user', 'restaurant'])
            ->orderBy('created_at', 'desc')
            ->take(10)
            ->get();
            
        // Restaurantes principales
        $topRestaurants = Restaurant::withCount('orders')
            ->withSum('commissions', 'platform_commission_amount')
            ->orderByDesc('commissions_sum_platform_commission_amount')
            ->take(5)
            ->get();
            
        // Datos para los gráficos
        $monthlyOrdersData = $this->getMonthlyOrdersData();
        $monthlyRevenueData = $this->getMonthlyRevenueData();
        
        return view('admin.dashboard', compact(
            'totalUsers',
            'activeUsers',
            'dailyActiveUsers',
            'totalRevenue',
            'monthlyRevenue',
            'averageOrderValue',
            'totalOrders',
            'completedOrders',
            'pendingOrders',
            'cancellationRate',
            'averageDeliveryTime',
            'repeatRate',
            'averageRating',
            'totalRestaurants',
            'activeRestaurants',
            'totalCommissions',
            'activeOrders',
            'recentOrders',
            'topRestaurants',
            'monthlyOrdersData',
            'monthlyRevenueData'
        ));
    }
    
    /**
     * Mostrar la lista de restaurantes
     */
    public function restaurants(Request $request)
    {
        // Iniciar la consulta
        $query = Restaurant::query();
        
        // Filtrar por búsqueda
        if ($request->has('search') && !empty($request->search)) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('id', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('address', 'like', "%{$search}%");
            });
        }
        
        // Filtrar por estado
        if ($request->has('status') && !empty($request->status)) {
            if ($request->status === 'active') {
                $query->where('is_active', true);
            } elseif ($request->status === 'inactive') {
                $query->where('is_active', false);
            }
        }
        
        // Obtener restaurantes con información adicional
        $restaurants = $query->with(['seller'])
            ->withCount('orders')
            ->withSum('orders as total_revenue', 'total_amount')
            ->withSum('commissions as total_commission', 'platform_commission_amount')
            ->orderBy('name')
            ->paginate(10)
            ->withQueryString();
            
        return view('admin.restaurants.index', compact('restaurants'));
    }
    
    /**
     * Mostrar el formulario para crear un nuevo restaurante
     */
    public function createRestaurant()
    {
        $sellers = Seller::with('user')->where('is_active', true)->get();
        
        // Obtener opciones para los filtros
        $restaurantTypes = Restaurant::getRestaurantTypes();
        $cuisineCountries = Restaurant::getCuisineCountries();
        $usStates = Restaurant::getUSStates();
        
        return view('admin.restaurants.create', compact(
            'sellers', 
            'restaurantTypes', 
            'cuisineCountries', 
            'usStates'
        ));
    }
    
    /**
     * Crear un nuevo restaurante
     */
    public function storeRestaurant(Request $request)
    {
        // Validar entrada
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string|max:1000',
            'address' => 'required|string|max:255',
            'city' => 'nullable|string|max:100',
            'state' => 'nullable|string|max:100',
            'zip_code' => 'nullable|string|max:20',
            'phone' => 'required|string|max:20',
            'email' => 'required|email|max:255',
            'seller_id' => 'required|exists:sellers,id',
            'is_active' => 'boolean',
            'is_featured' => 'boolean',
            'base_commission_rate' => 'required|numeric|min:0|max:100',
            'delivery_radius' => 'required|numeric|min:0',
            'opening_time' => 'required',
            'closing_time' => 'required',
            'cuisine_type' => 'nullable|string|max:255',
            'cuisine_country' => 'nullable|string|max:191',
            'restaurant_type' => 'nullable|string|max:191',
            'logo' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'cover_image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);
        
        // Subir imágenes si existen
        if ($request->hasFile('logo')) {
            $logoPath = $request->file('logo')->store('restaurants/logos', 'public');
            $validated['logo'] = $logoPath;
        }
        
        if ($request->hasFile('cover_image')) {
            $coverPath = $request->file('cover_image')->store('restaurants/covers', 'public');
            $validated['cover_image'] = $coverPath;
        }
        
        // Formatear horas
        $validated['opening_time'] = Carbon::parse($validated['opening_time'])->format('H:i');
        $validated['closing_time'] = Carbon::parse($validated['closing_time'])->format('H:i');
        
        // Geocodificar la dirección para obtener coordenadas
        try {
            $geoLocationService = app(\App\Services\GeoLocationService::class);
            $coordinates = $geoLocationService->getCoordinatesFromAddress($validated['address']);
            
            if ($coordinates) {
                $validated['latitude'] = $coordinates['lat'];
                $validated['longitude'] = $coordinates['lng'];
            }
        } catch (\Exception $e) {
            // Log error but continue with creation
            \Illuminate\Support\Facades\Log::error('Error geocodificando dirección: ' . $e->getMessage());
        }
        
        // Establecer valor predeterminado para is_active
        $validated['is_active'] = $request->has('is_active') ? true : false;
        
        // Establecer valor predeterminado para is_featured
        $validated['is_featured'] = $request->has('is_featured') ? true : false;
        
        // Crear restaurante
        Restaurant::create($validated);
        
        return redirect()->route('admin.restaurants.index')
            ->with('success', 'Restaurant created successfully');
    }
    
    /**
     * Mostrar un restaurante
     */
    public function showRestaurant($id)
    {
        $restaurant = Restaurant::with(['seller', 'orders', 'commissions'])
            ->withCount('orders')
            ->withSum('orders as total_revenue', 'total_amount')
            ->withSum('commissions as total_commission', 'platform_commission_amount')
            ->findOrFail($id);
            
        return view('admin.restaurants.show', compact('restaurant'));
    }
    
    /**
     * Mostrar el formulario para editar un restaurante
     */
    public function editRestaurant($id)
    {
        $restaurant = Restaurant::findOrFail($id);
        $sellers = Seller::with('user')->where('is_active', true)->get();
        
        // Obtener opciones para los filtros
        $restaurantTypes = Restaurant::getRestaurantTypes();
        $cuisineCountries = Restaurant::getCuisineCountries();
        $usStates = Restaurant::getUSStates();
        
        return view('admin.restaurants.edit', compact(
            'restaurant', 
            'sellers', 
            'restaurantTypes', 
            'cuisineCountries', 
            'usStates'
        ));
    }
    
    /**
     * Actualizar un restaurante
     */
    public function updateRestaurant(Request $request, $id)
    {
        $restaurant = Restaurant::findOrFail($id);
        
        // Debug: Log incoming request data
        \Log::info('Update Restaurant Request Data', [
            'id' => $id,
            'base_commission_rate' => $request->input('base_commission_rate'),
            'delivery_radius' => $request->input('delivery_radius'),
            'all_data' => $request->all()
        ]);
        
        $request->validate([
            'name' => 'required|string|max:255',
            'address' => 'required|string|max:255',
            'city' => 'nullable|string|max:100',
            'state' => 'nullable|string|max:100',
            'zip_code' => 'nullable|string|max:20',
            'phone' => 'required|string|max:20',
            'email' => 'required|email|max:255',
            'opening_time' => 'required',
            'closing_time' => 'required',
            'cuisine_type' => 'nullable|string|max:255',
            'cuisine_country' => 'nullable|string|max:191',
            'restaurant_type' => 'nullable|string|max:191',
            'logo' => 'nullable|image|max:2048',
            'cover_image' => 'nullable|image|max:2048',
            'delivery_radius' => 'required|numeric|min:0',
            'base_commission_rate' => 'required|numeric|min:0|max:100',
            'seller_id' => 'required|exists:sellers,id',
        ]);
        
        // Procesar y almacenar imágenes si se han proporcionado
        if ($request->hasFile('logo')) {
            // Eliminar logo anterior si existe
            if ($restaurant->logo) {
                Storage::disk('public')->delete($restaurant->logo);
            }
            
            $logoPath = $request->file('logo')->store('restaurants/logos', 'public');
            $request->merge(['logo' => $logoPath]);
        }
        
        if ($request->hasFile('cover_image')) {
            // Eliminar imagen de portada anterior si existe
            if ($restaurant->cover_image) {
                Storage::disk('public')->delete($restaurant->cover_image);
            }
            
            $coverPath = $request->file('cover_image')->store('restaurants/covers', 'public');
            $request->merge(['cover_image' => $coverPath]);
        }
        
        // Geocodificar la dirección para obtener coordenadas
        if ($request->address != $restaurant->address || 
            ($restaurant->latitude === null || $restaurant->longitude === null)) {
            try {
                $geoLocationService = app(\App\Services\GeoLocationService::class);
                $coordinates = $geoLocationService->getCoordinatesFromAddress($request->address);
                
                if ($coordinates) {
                    $request->merge([
                        'latitude' => $coordinates['lat'],
                        'longitude' => $coordinates['lng']
                    ]);
                }
            } catch (\Exception $e) {
                // Log error but continue with update
                \Illuminate\Support\Facades\Log::error('Error geocodificando dirección: ' . $e->getMessage());
            }
        }
        
        // Filtrar los campos validados
        $validated = $request->only([
            'name', 'description', 'address', 'city', 'state', 'zip_code',
            'phone', 'email', 'website', 'opening_time', 'closing_time', 
            'logo', 'cover_image', 'delivery_radius', 'base_commission_rate', 
            'seller_id', 'latitude', 'longitude', 'cuisine_type', 
            'cuisine_country', 'restaurant_type'
        ]);
        
        // Establecer valor predeterminado para is_active
        $validated['is_active'] = $request->has('is_active') ? true : false;
        
        // Establecer valor predeterminado para is_featured
        $validated['is_featured'] = $request->has('is_featured') ? true : false;
        
        // Debug: Log data being saved
        \Log::info('Update Restaurant Validated Data', [
            'validated_data' => $validated,
            'base_commission_rate' => $validated['base_commission_rate'] ?? 'NOT SET',
            'delivery_radius' => $validated['delivery_radius'] ?? 'NOT SET'
        ]);
        
        // Actualizar restaurante
        $restaurant->update($validated);
        
        return redirect()->route('admin.restaurants.index')
            ->with('success', 'Restaurant updated successfully');
    }
    
    /**
     * Eliminar un restaurante
     */
    public function destroyRestaurant($id)
    {
        try {
            $restaurant = Restaurant::findOrFail($id);
            $restaurantName = $restaurant->name;
            
            // Verificar si el restaurante tiene pedidos
            $ordersCount = $restaurant->orders()->count();
            if ($ordersCount > 0) {
                return redirect()->back()
                    ->with('error', "Cannot delete restaurant '{$restaurantName}' because it has {$ordersCount} associated order(s).");
            }
            
            // Verificar si tiene productos
            $productsCount = $restaurant->products()->count();
            if ($productsCount > 0) {
                return redirect()->back()
                    ->with('warning', "Restaurant '{$restaurantName}' has {$productsCount} product(s). Are you sure you want to delete it?");
            }

            // **NUEVA FUNCIONALIDAD**: Desconectar Stripe Connect antes de eliminar
            $this->disconnectStripeAccount($restaurant);
            
            // Eliminar imágenes relacionadas de forma segura
            try {
                if ($restaurant->logo && Storage::disk('public')->exists($restaurant->logo)) {
                    Storage::disk('public')->delete($restaurant->logo);
                }
                
                if ($restaurant->cover_image && Storage::disk('public')->exists($restaurant->cover_image)) {
                    Storage::disk('public')->delete($restaurant->cover_image);
                }
            } catch (\Exception $e) {
                \Log::warning('Error deleting restaurant images: ' . $e->getMessage());
            }
            
            // Eliminar el restaurante
            $restaurant->delete();
            
            return redirect()->route('admin.restaurants.index')
                ->with('success', "Restaurant '{$restaurantName}' deleted successfully");
                
        } catch (\Exception $e) {
            \Log::error('Error deleting restaurant: ' . $e->getMessage());
            
            return redirect()->back()
                ->with('error', 'Error deleting restaurant. Please try again.');
        }
    }
    
    /**
     * Cambiar estado del restaurante (activar/desactivar)
     */
    public function toggleRestaurantStatus($id)
    {
        $restaurant = Restaurant::findOrFail($id);
        $restaurant->is_active = !$restaurant->is_active;
        $restaurant->save();
        
        $status = $restaurant->is_active ? 'activated' : 'deactivated';
        
        return redirect()->back()
            ->with('success', "Restaurant {$status} successfully");
    }
    
    /**
     * Cambiar estado destacado del restaurante
     */
    public function toggleRestaurantFeatured($id)
    {
        $restaurant = Restaurant::findOrFail($id);
        $restaurant->is_featured = !$restaurant->is_featured;
        $restaurant->save();
        
        $status = $restaurant->is_featured ? 'destacado' : 'quitado de destacados';
        
        return redirect()->back()
            ->with('success', "Restaurante {$status} exitosamente");
    }
    
    /**
     * Mostrar la lista de pedidos
     */
    public function orders(Request $request)
    {
        // Iniciar la consulta
        $query = Order::query();
        
        // Filtrar por búsqueda
        if ($request->has('search') && !empty($request->search)) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('order_number', 'like', "%{$search}%")
                  ->orWhere('id', 'like', "%{$search}%");
            });
        }
        
        // Filtrar por estado
        if ($request->has('status') && !empty($request->status)) {
            $query->where('status', $request->status);
        }
        
        // Filtrar por restaurante
        if ($request->has('restaurant_id') && !empty($request->restaurant_id)) {
            $query->where('restaurant_id', $request->restaurant_id);
        }
        
        // Filtrar por fecha
        if ($request->has('date_from') && !empty($request->date_from)) {
            $query->whereDate('created_at', '>=', $request->date_from);
        }
        
        if ($request->has('date_to') && !empty($request->date_to)) {
            $query->whereDate('created_at', '<=', $request->date_to);
        }
        
        // Obtener pedidos con información adicional
        $orders = $query->with(['user', 'restaurant'])
            ->orderBy('created_at', 'desc')
            ->paginate(10)
            ->withQueryString();
            
        // Obtener todos los restaurantes para el filtro
        $restaurants = Restaurant::where('is_active', true)->orderBy('name')->get();
        
        return view('admin.orders.index', compact('orders', 'restaurants'));
    }
    
    /**
     * Mostrar detalles de un pedido
     */
    public function showOrder($id)
    {
        $order = Order::with(['user', 'restaurant', 'items.product'])
            ->findOrFail($id);
            
        return view('admin.orders.show', compact('order'));
    }
    
    /**
     * Actualizar el estado de un pedido
     */
    public function updateOrderStatus(Request $request, $id)
    {
        $validated = $request->validate([
            'status' => 'required|in:pending,processing,completed,cancelled'
        ]);
        
        $order = Order::findOrFail($id);
        $oldStatus = $order->status;
        $order->status = $validated['status'];
        $order->save();
        
        // Siempre devolver JSON para peticiones AJAX
        if ($request->expectsJson() || $request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => "Estado del pedido actualizado de '{$oldStatus}' a '{$order->status}'",
                'order' => $order->load('user', 'items.product')
            ]);
        }
        
        return redirect()->route('admin.orders.show', $order->id)
            ->with('success', "Estado del pedido actualizado de '{$oldStatus}' a '{$order->status}'");
    }
    
    /**
     * Eliminar un pedido
     */
    public function destroyOrder($id)
    {
        $order = Order::findOrFail($id);
        
        // Opcional: guardar historial antes de eliminar
        // OrderHistory::create(['order_id' => $id, 'data' => json_encode($order)]);
        
        $order->delete();
        
        return redirect()->route('admin.orders')
            ->with('success', 'Pedido eliminado exitosamente');
    }
    
    /**
     * Mostrar la lista de usuarios
     */
    public function users(Request $request)
    {
        // Iniciar la consulta
        $query = User::query();
        
        // Filtrar por búsqueda
        if ($request->has('search') && !empty($request->search)) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('id', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%");
            });
        }
        
        // Filtrar por rol
        if ($request->has('role') && !empty($request->role)) {
            $query->where('role', $request->role);
        }
        
        // Obtener usuarios
        $users = $query->orderBy('name')
            ->paginate(10)
            ->withQueryString();
            
        return view('admin.users.index', compact('users'));
    }
    
    /**
     * Mostrar un usuario
     */
    public function showUser($id)
    {
        $user = User::findOrFail($id);
        
        // Información adicional según el rol
        $extraInfo = null;
        
        if ($user->role === 'seller') {
            $extraInfo = Seller::where('user_id', $user->id)->first();
        } elseif ($user->role === 'restaurant') {
            $extraInfo = Restaurant::whereHas('seller', function($query) use ($user) {
                $query->where('user_id', $user->id);
            })->first();
        }
        
        return view('admin.users.show', compact('user', 'extraInfo'));
    }
    
    /**
     * Mostrar el formulario para crear un nuevo usuario
     */
    public function createUser()
    {
        return view('admin.users.create');
    }
    
    /**
     * Almacenar un nuevo usuario
     */
    public function storeUser(Request $request)
    {
        // Validar entrada
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8|confirmed',
            'role' => 'required|in:admin,seller,restaurant,customer',
            'phone' => 'required_if:role,seller|nullable|string|max:20',
        ]);
        
        // Encriptar contraseña
        $validated['password'] = Hash::make($validated['password']);
        
        // Crear usuario
        $user = User::create($validated);
        
        // Si es un vendedor, crear registro en la tabla sellers
        if ($validated['role'] === 'seller') {
            // Comisión por defecto desde settings (si existe), fallback al default de BD
            $defaultLocalCommission = \App\Models\Setting::getValue('seller_local_default_commission_percentage', null);
            Seller::create([
                'user_id' => $user->id,
                'name' => $validated['name'],
                'phone' => $validated['phone'],
                'email' => $validated['email'],
                'commission_percentage' => $defaultLocalCommission !== null ? (float)$defaultLocalCommission : null,
                'is_active' => true,
            ]);
        }
        
        return redirect()->route('admin.users.index')
            ->with('success', 'User created successfully');
    }
    
    /**
     * Mostrar el formulario para editar un usuario
     */
    public function editUser($id)
    {
        $user = User::findOrFail($id);
        return view('admin.users.edit', compact('user'));
    }
    
    /**
     * Actualizar un usuario
     */
    public function updateUser(Request $request, $id)
    {
        $user = User::findOrFail($id);
        
        // Validar entrada
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email,'.$id,
            'role' => 'required|in:admin,seller,restaurant,customer',
        ]);
        
        // Si se proporciona una nueva contraseña
        if ($request->filled('password')) {
            $request->validate([
                'password' => 'string|min:8|confirmed',
            ]);
            
            $validated['password'] = Hash::make($request->password);
        }
        
        // Actualizar usuario
        $user->update($validated);
        
        // Si es un vendedor, actualizar registro en la tabla sellers
        if ($validated['role'] === 'seller') {
            $seller = Seller::where('user_id', $user->id)->first();
            
            if ($seller) {
                $seller->update([
                    'name' => $validated['name'],
                    'email' => $validated['email'],
                ]);
            } else {
                Seller::create([
                    'user_id' => $user->id,
                    'name' => $validated['name'],
                    'email' => $validated['email'],
                    'is_active' => true,
                ]);
            }
        }
        
        return redirect()->route('admin.users.show', $user->id)
            ->with('success', 'User updated successfully');
    }
    
    /**
     * Eliminar un usuario
     */
    public function destroyUser($id)
    {
        $user = User::findOrFail($id);
        
        // Verificar si es el único administrador
        if ($user->role === 'admin') {
            $adminCount = User::where('role', 'admin')->count();
            
            if ($adminCount <= 1) {
                return redirect()->back()
                    ->with('error', 'Cannot delete the only system administrator');
            }
        }
        
        // Eliminar registros relacionados según el rol
        if ($user->role === 'seller') {
            Seller::where('user_id', $user->id)->delete();
        }
        
        $user->delete();
        
        return redirect()->route('admin.users.index')
            ->with('success', 'User deleted successfully');
    }
    
    /**
     * Cambiar estado del usuario (activar/desactivar)
     */
    public function toggleUserStatus($id)
    {
        $user = User::findOrFail($id);
        
        // Verificar si es el único administrador
        if ($user->role === 'admin') {
            $adminCount = User::where('role', 'admin')->count();
            
            if ($adminCount <= 1) {
                return redirect()->back()
                    ->with('error', 'Cannot deactivate the only system administrator');
            }
        }
        
        // Cambiar estado en tabla relacionada si es necesario
        if ($user->role === 'seller') {
            $seller = Seller::where('user_id', $user->id)->first();
            
            if ($seller) {
                $seller->is_active = !$seller->is_active;
                $seller->save();
            }
        }
        
        return redirect()->back()
            ->with('success', 'User status updated successfully');
    }

    /**
     * Obtener datos de órdenes mensuales para el gráfico
     */
    private function getMonthlyOrdersData()
    {
        $data = [];
        $currentMonth = now();
        
        // Obtener datos de los últimos 6 meses
        for ($i = 5; $i >= 0; $i--) {
            $month = $currentMonth->copy()->subMonths($i);
            $monthName = $month->translatedFormat('M Y');
            $orderCount = Order::whereMonth('created_at', $month->month)
                ->whereYear('created_at', $month->year)
                ->count();
                
            $data[] = [
                'month' => $monthName,
                'count' => $orderCount
            ];
        }
        
        return $data;
    }

    /**
     * Obtener datos de ingresos mensuales para el gráfico
     */
    private function getMonthlyRevenueData()
    {
        $data = [];
        $currentMonth = now();
        
        // Obtener datos de los últimos 6 meses
        for ($i = 5; $i >= 0; $i--) {
            $month = $currentMonth->copy()->subMonths($i);
            $monthName = $month->translatedFormat('M Y');
            $amount = Order::where('status', 'completed')
                ->whereMonth('created_at', $month->month)
                ->whereYear('created_at', $month->year)
                ->sum('total_amount');
                
            $data[] = [
                'month' => $monthName,
                'amount' => $amount
            ];
        }
        
        return $data;
    }

    /**
     * Bulk delete restaurants
     */
    public function bulkDeleteRestaurants(Request $request)
    {
        try {
            $restaurantIds = json_decode($request->restaurant_ids);
            
            if (!$restaurantIds || !is_array($restaurantIds) || empty($restaurantIds)) {
                return redirect()->back()->with('error', 'No restaurants selected for deletion.');
            }

            \DB::beginTransaction();

            // Get restaurant names for confirmation message
            $restaurants = Restaurant::whereIn('id', $restaurantIds)->with('paymentSettings')->get(['id', 'name']);
            $restaurantNames = $restaurants->pluck('name')->toArray();

            // **NUEVA FUNCIONALIDAD**: Desconectar cuentas de Stripe antes de eliminar
            foreach ($restaurants as $restaurant) {
                $this->disconnectStripeAccount($restaurant);
            }

            // Delete related data first
            \Log::info('Bulk delete: Starting deletion of related data', ['restaurant_ids' => $restaurantIds]);

            // Delete orders (this will cascade to order_items due to foreign key constraints)
            $deletedOrders = \DB::table('orders')->whereIn('restaurant_id', $restaurantIds)->delete();
            \Log::info('Bulk delete: Deleted orders', ['count' => $deletedOrders]);

            // Delete products
            $deletedProducts = \DB::table('products')->whereIn('restaurant_id', $restaurantIds)->delete();
            \Log::info('Bulk delete: Deleted products', ['count' => $deletedProducts]);

            // Delete other related data
            $relatedTables = [
                'reviews', 'favorites', 'commissions', 'special_offers', 
                'restaurant_banking_info', 'category_restaurant', 
                'restaurant_fee_settings', 'carts', 'notifications'
            ];

            $totalRelatedDeleted = 0;
            foreach ($relatedTables as $table) {
                try {
                    $deleted = \DB::table($table)->whereIn('restaurant_id', $restaurantIds)->delete();
                    $totalRelatedDeleted += $deleted;
                    \Log::info("Bulk delete: Deleted from {$table}", ['count' => $deleted]);
                } catch (\Exception $e) {
                    \Log::warning("Bulk delete: Could not delete from {$table}", ['error' => $e->getMessage()]);
                }
            }

            // Finally delete the restaurants
            $deletedRestaurants = Restaurant::whereIn('id', $restaurantIds)->delete();
            \Log::info('Bulk delete: Deleted restaurants', ['count' => $deletedRestaurants]);

            \DB::commit();

            $message = "Successfully deleted {$deletedRestaurants} restaurant(s): " . implode(', ', $restaurantNames);
            $message .= ". Also deleted {$deletedOrders} orders, {$deletedProducts} products, and {$totalRelatedDeleted} related records.";

            return redirect()->route('admin.restaurants.index')
                ->with('success', $message);

        } catch (\Exception $e) {
            \DB::rollBack();
            \Log::error('Bulk delete error', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
                'restaurant_ids' => $request->restaurant_ids
            ]);

            return redirect()->back()
                ->with('error', 'Error during bulk deletion: ' . $e->getMessage());
        }
    }

    /**
     * Bulk delete users
     */
    public function bulkDeleteUsers(Request $request)
    {
        try {
            $userIds = json_decode($request->user_ids);
            
            if (!$userIds || !is_array($userIds) || empty($userIds)) {
                return redirect()->back()->with('error', 'No users selected for deletion.');
            }

            // Prevent deleting current admin user
            $currentUserId = auth()->id();
            $userIds = array_filter($userIds, function($id) use ($currentUserId) {
                return $id != $currentUserId;
            });

            if (empty($userIds)) {
                return redirect()->back()->with('error', 'No valid users selected for deletion.');
            }

            \DB::beginTransaction();

            // Get user names for confirmation message
            $users = User::whereIn('id', $userIds)->get(['id', 'name', 'email', 'role']);
            $userNames = $users->pluck('name')->toArray();

            // Delete related data first
            \Log::info('Bulk delete users: Starting deletion of related data', ['user_ids' => $userIds]);

            $totalRelatedDeleted = 0;

            // Handle different user roles and their related data
            foreach ($users as $user) {
                switch ($user->role) {
                    case 'seller':
                        // Delete seller record and associated restaurants
                        $seller = Seller::where('user_id', $user->id)->first();
                        if ($seller) {
                            // Delete restaurants owned by this seller (will cascade orders, products, etc.)
                            $restaurantIds = Restaurant::where('seller_id', $seller->id)->pluck('id')->toArray();
                            if (!empty($restaurantIds)) {
                                // Delete restaurant-related data (similar to restaurant bulk delete)
                                $deletedOrders = \DB::table('orders')->whereIn('restaurant_id', $restaurantIds)->delete();
                                $deletedProducts = \DB::table('products')->whereIn('restaurant_id', $restaurantIds)->delete();
                                
                                $relatedTables = [
                                    'reviews', 'favorites', 'commissions', 'special_offers', 
                                    'restaurant_banking_info', 'category_restaurant', 
                                    'restaurant_fee_settings', 'carts', 'notifications'
                                ];

                                foreach ($relatedTables as $table) {
                                    try {
                                        $deleted = \DB::table($table)->whereIn('restaurant_id', $restaurantIds)->delete();
                                        $totalRelatedDeleted += $deleted;
                                    } catch (\Exception $e) {
                                        \Log::warning("Bulk delete users: Could not delete from {$table}", ['error' => $e->getMessage()]);
                                    }
                                }

                                // Delete restaurants
                                Restaurant::whereIn('id', $restaurantIds)->delete();
                                $totalRelatedDeleted += count($restaurantIds);
                            }
                            
                            // Delete seller
                            $seller->delete();
                            $totalRelatedDeleted++;
                        }
                        break;

                    case 'customer':
                        // Delete customer-specific data
                        \DB::table('orders')->where('user_id', $user->id)->delete();
                        \DB::table('carts')->where('user_id', $user->id)->delete();
                        \DB::table('favorites')->where('user_id', $user->id)->delete();
                        \DB::table('reviews')->where('user_id', $user->id)->delete();
                        $totalRelatedDeleted += 4; // Approximate count
                        break;

                    case 'restaurant':
                        // For restaurant users, delete associated restaurant data
                        $restaurant = Restaurant::whereHas('seller', function($query) use ($user) {
                            $query->where('user_id', $user->id);
                        })->first();
                        
                        if ($restaurant) {
                            // Delete restaurant-related data
                            $deletedOrders = \DB::table('orders')->where('restaurant_id', $restaurant->id)->delete();
                            $deletedProducts = \DB::table('products')->where('restaurant_id', $restaurant->id)->delete();
                            $totalRelatedDeleted += $deletedOrders + $deletedProducts;
                        }
                        break;
                }

                // Delete general user-related data
                \DB::table('notifications')->where('user_id', $user->id)->delete();
                $totalRelatedDeleted++;
            }

            // Finally delete the users
            $deletedUsers = User::whereIn('id', $userIds)->delete();
            \Log::info('Bulk delete users: Deleted users', ['count' => $deletedUsers]);

            \DB::commit();

            $message = "Successfully deleted {$deletedUsers} user(s): " . implode(', ', $userNames);
            $message .= ". Also deleted {$totalRelatedDeleted} related records.";

            return redirect()->route('admin.users.index')
                ->with('success', $message);

        } catch (\Exception $e) {
            \DB::rollBack();
            \Log::error('Bulk delete users error', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
                'user_ids' => $request->user_ids
            ]);

            return redirect()->back()
                ->with('error', 'Error during bulk deletion: ' . $e->getMessage());
        }
    }

    /**
     * Desconectar cuenta de Stripe Connect antes de eliminar restaurante
     * 
     * @param Restaurant $restaurant
     * @return void
     */
    private function disconnectStripeAccount(Restaurant $restaurant)
    {
        try {
            // Verificar si el restaurante tiene configuración de pagos Stripe
            if (!$restaurant->paymentSettings || !$restaurant->paymentSettings->stripe_account_id) {
                \Log::info("Restaurant '{$restaurant->name}' has no Stripe account to disconnect");
                return;
            }

            $stripeAccountId = $restaurant->paymentSettings->stripe_account_id;
            \Log::info("Disconnecting Stripe account for restaurant '{$restaurant->name}'", [
                'restaurant_id' => $restaurant->id,
                'stripe_account_id' => $stripeAccountId
            ]);

            // Inicializar el servicio de Stripe
            $stripeService = app(StripePaymentService::class);

            // Verificar si hay fondos pendientes en la cuenta
            $balance = $stripeService->getAccountBalance($stripeAccountId);
            if ($balance && isset($balance['available']) && !empty($balance['available'])) {
                $availableAmount = $balance['available'][0]['amount'] ?? 0;
                if ($availableAmount > 0) {
                    \Log::warning("Restaurant '{$restaurant->name}' has pending balance in Stripe", [
                        'restaurant_id' => $restaurant->id,
                        'stripe_account_id' => $stripeAccountId,
                        'available_amount' => $availableAmount,
                        'currency' => $balance['available'][0]['currency'] ?? 'USD'
                    ]);
                    
                    // Opcional: Crear un payout automático antes de desconectar
                    // $stripeService->createPayout($stripeAccountId, $availableAmount);
                }
            }

            // Limpiar la configuración de Stripe en la base de datos
            $restaurant->paymentSettings->update([
                'stripe_account_id' => null,
                'stripe_publishable_key' => null,
                'stripe_secret_key' => null,
                'is_active' => false,
                'onboarding_complete' => false
            ]);

            \Log::info("Successfully disconnected Stripe account for restaurant '{$restaurant->name}'");

        } catch (\Exception $e) {
            // Log el error pero no fallar la eliminación del restaurante
            \Log::error("Error disconnecting Stripe account for restaurant '{$restaurant->name}': " . $e->getMessage(), [
                'restaurant_id' => $restaurant->id,
                'stripe_account_id' => $restaurant->paymentSettings->stripe_account_id ?? 'unknown',
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
        }
    }
} 