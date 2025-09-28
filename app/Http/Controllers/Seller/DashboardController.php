<?php

namespace App\Http\Controllers\Seller;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Seller;
use App\Models\Restaurant;
use App\Models\Commission;
use App\Models\Order;
use App\Models\SellerGoal;
use App\Models\SellerInvitationLink;
use App\Models\SellerBonus;
use App\Models\InvitationLinkClick;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class DashboardController extends Controller
{
    /**
     * Constructor
     */
    public function __construct()
    {
        // La autenticación se maneja en las rutas
        $this->shareSellerData();
    }

    /**
     * Compartir datos del seller con todas las vistas
     */
    protected function shareSellerData()
    {
        if (auth()->check() && (auth()->user()->role === 'seller' || auth()->user()->role === 'admin')) {
            $seller = $this->getSeller();
            view()->share('seller', $seller);
        }
    }

    /**
     * Verificar si el usuario tiene permiso para acceder
     * 
     * @return bool|\Illuminate\Http\RedirectResponse
     */
    protected function checkPermission()
    {
        if (auth()->user()->role !== 'seller' && auth()->user()->role !== 'admin') {
            return redirect('/')->with('error', 'You do not have permission to access this section.');
        }
        
        return true;
    }

    /**
     * Mostrar panel principal del vendedor
     */
    public function index()
    {
        $result = $this->checkPermission();
        if ($result !== true) {
            return $result;
        }
        
        $seller = $this->getSeller();
        
        // Estadísticas generales (filtradas por territorio si es seller territorial)
        if ($seller->isTerritorial()) {
            $totalRestaurants = Restaurant::where(function($query) use ($seller) {
                $query->where('seller_id', $seller->id)
                      ->orWhere('affiliated_by_seller_id', $seller->id);
            })->count();
            $activeRestaurants = Restaurant::where(function($query) use ($seller) {
                $query->where('seller_id', $seller->id)
                      ->orWhere('affiliated_by_seller_id', $seller->id);
            })->where('is_active', true)->count();
        } else {
            $totalRestaurants = Restaurant::where('seller_id', $seller->id)->count();
            $activeRestaurants = Restaurant::where('seller_id', $seller->id)->where('is_active', true)->count();
        }
        
        // Comisiones
        $totalEarnings = $seller->total_earnings;
        $availableBalance = $seller->available_balance;
        $pendingBalance = Commission::where('seller_id', $seller->id)
            ->where('status', 'pending')
            ->sum('seller_commission_amount');
        
        // Comisiones recientes
        $recentCommissions = Commission::where('seller_id', $seller->id)
            ->with(['restaurant', 'order'])
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get();
            
        // Estadísticas por período
        $currentMonthEarnings = Commission::where('seller_id', $seller->id)
            ->whereMonth('created_at', Carbon::now()->month)
            ->whereYear('created_at', Carbon::now()->year)
            ->sum('seller_commission_amount');
            
        $previousMonthEarnings = Commission::where('seller_id', $seller->id)
            ->whereMonth('created_at', Carbon::now()->subMonth()->month)
            ->whereYear('created_at', Carbon::now()->subMonth()->year)
            ->sum('seller_commission_amount');
            
        $growthRate = 0;
        if ($previousMonthEarnings > 0) {
            $growthRate = (($currentMonthEarnings - $previousMonthEarnings) / $previousMonthEarnings) * 100;
        }
        
        // Restaurantes más rentables (filtrados por territorio si es seller territorial)
        if ($seller->isTerritorial()) {
            $topRestaurants = Restaurant::where(function($query) use ($seller) {
                $query->where('seller_id', $seller->id)
                      ->orWhere('affiliated_by_seller_id', $seller->id);
            })
            ->withCount('orders')
            ->withSum('commissions', 'seller_commission_amount')
            ->orderBy('commissions_sum_seller_commission_amount', 'desc')
            ->limit(5)
            ->get();
        } else {
            $topRestaurants = Restaurant::where('seller_id', $seller->id)
                ->withCount('orders')
                ->withSum('commissions', 'seller_commission_amount')
                ->orderBy('commissions_sum_seller_commission_amount', 'desc')
                ->limit(5)
                ->get();
        }
            
        // Tiempo promedio para captar un nuevo restaurante (filtrado por territorio si es seller territorial)
        if ($seller->isTerritorial()) {
            $restaurantDates = Restaurant::where(function($query) use ($seller) {
                $query->where('seller_id', $seller->id)
                      ->orWhere('affiliated_by_seller_id', $seller->id);
            })
            ->orderBy('created_at')
            ->pluck('created_at');
        } else {
            $restaurantDates = Restaurant::where('seller_id', $seller->id)
                ->orderBy('created_at')
                ->pluck('created_at');
        }
            
        $avgAcquisitionTime = 0;
        if ($restaurantDates->count() > 1) {
            $totalDays = 0;
            $prevDate = null;
            
            foreach ($restaurantDates as $date) {
                if ($prevDate) {
                    $totalDays += $prevDate->diffInDays($date);
                }
                $prevDate = $date;
            }
            
            $avgAcquisitionTime = $totalDays / ($restaurantDates->count() - 1);
        }
        
        // Tendencia de ingresos (últimos 6 meses)
        $monthlyEarnings = [];
        
        for ($i = 5; $i >= 0; $i--) {
            $date = now()->subMonths($i);
            $month = $date->format('M Y');
            
            $earnings = Commission::where('seller_id', $seller->id)
                ->whereMonth('created_at', $date->month)
                ->whereYear('created_at', $date->year)
                ->sum('seller_commission_amount');
                
            $monthlyEarnings[$month] = $earnings;
        }
        
        // Restaurantes activos vs inactivos
        $activeVsInactive = [
            'active' => $activeRestaurants,
            'inactive' => $totalRestaurants - $activeRestaurants
        ];
        
        // Retención de restaurantes
        $retentionRate = 0;
        if ($totalRestaurants > 0) {
            // Definimos retenido como restaurante con al menos una orden en el último mes
            $retainedRestaurants = DB::table('restaurants')
                ->join('orders', 'restaurants.id', '=', 'orders.restaurant_id')
                ->where('restaurants.seller_id', $seller->id)
                ->where('orders.created_at', '>=', now()->subMonth())
                ->select('restaurants.id')
                ->distinct()
                ->count();
                
            $retentionRate = ($retainedRestaurants / $totalRestaurants) * 100;
        }
        
        // Órdenes recientes de todos los restaurantes del vendedor
        $recentOrders = Order::whereIn('restaurant_id', function($query) use ($seller) {
                $query->select('id')
                      ->from('restaurants')
                      ->where('seller_id', $seller->id);
            })
            ->with(['user', 'commission', 'restaurant'])
            ->orderBy('created_at', 'desc')
            ->limit(10)
            ->get();
            
        return view('seller.dashboard', compact(
            'seller', 
            'totalRestaurants', 
            'activeRestaurants', 
            'totalEarnings', 
            'availableBalance', 
            'pendingBalance',
            'recentCommissions', 
            'currentMonthEarnings', 
            'previousMonthEarnings', 
            'growthRate', 
            'topRestaurants',
            'avgAcquisitionTime',
            'monthlyEarnings',
            'activeVsInactive',
            'retentionRate',
            'recentOrders'
        ));
    }
    
    /**
     * Mostrar restaurantes afiliados
     */
    public function restaurants()
    {
        $result = $this->checkPermission();
        if ($result !== true) {
            return $result;
        }
        
        $seller = $this->getSeller();
        
        // Filtrar restaurantes por territorio si es seller territorial
        if ($seller->isTerritorial()) {
            $restaurants = Restaurant::where(function($query) use ($seller) {
                $query->where('seller_id', $seller->id)
                      ->orWhere('affiliated_by_seller_id', $seller->id);
            })
            ->withCount('orders')
            ->withSum('commissions', 'seller_commission_amount')
            ->orderBy('created_at', 'desc')
            ->paginate(10);
        } else {
            $restaurants = Restaurant::where('seller_id', $seller->id)
                ->withCount('orders')
                ->withSum('commissions', 'seller_commission_amount')
                ->orderBy('created_at', 'desc')
                ->paginate(10);
        }
            
        // Calcular ingresos y estadísticas (filtradas por territorio si es seller territorial)
        if ($seller->isTerritorial()) {
            $totalRevenue = DB::table('orders')
                ->join('restaurants', 'orders.restaurant_id', '=', 'restaurants.id')
                ->where(function($query) use ($seller) {
                    $query->where('restaurants.seller_id', $seller->id)
                          ->orWhere('restaurants.affiliated_by_seller_id', $seller->id);
                })
                ->where('orders.status', 'delivered')
                ->sum('orders.total_amount');
                
            $totalOrders = DB::table('orders')
                ->join('restaurants', 'orders.restaurant_id', '=', 'restaurants.id')
                ->where(function($query) use ($seller) {
                    $query->where('restaurants.seller_id', $seller->id)
                          ->orWhere('restaurants.affiliated_by_seller_id', $seller->id);
                })
                ->count();
                
            $stats = [
                'total' => Restaurant::where(function($query) use ($seller) {
                    $query->where('seller_id', $seller->id)
                          ->orWhere('affiliated_by_seller_id', $seller->id);
                })->count(),
                'active' => Restaurant::where(function($query) use ($seller) {
                    $query->where('seller_id', $seller->id)
                          ->orWhere('affiliated_by_seller_id', $seller->id);
                })->where('is_active', true)->count(),
                'inactive' => Restaurant::where(function($query) use ($seller) {
                    $query->where('seller_id', $seller->id)
                          ->orWhere('affiliated_by_seller_id', $seller->id);
                })->where('is_active', false)->count(),
                'revenue' => $totalRevenue ?? 0,
                'orders' => $totalOrders ?? 0,
            ];
        } else {
            $totalRevenue = DB::table('orders')
                ->join('restaurants', 'orders.restaurant_id', '=', 'restaurants.id')
                ->where('restaurants.seller_id', $seller->id)
                ->where('orders.status', 'delivered')
                ->sum('orders.total_amount');
            
            $totalOrders = DB::table('orders')
                ->join('restaurants', 'orders.restaurant_id', '=', 'restaurants.id')
                ->where('restaurants.seller_id', $seller->id)
                ->count();
            
            $stats = [
                'total' => Restaurant::where('seller_id', $seller->id)->count(),
                'active' => Restaurant::where('seller_id', $seller->id)->where('is_active', true)->count(),
                'inactive' => Restaurant::where('seller_id', $seller->id)->where('is_active', false)->count(),
                'revenue' => $totalRevenue ?? 0,
                'orders' => $totalOrders ?? 0,
            ];
        }
            
        return view('seller.restaurants', compact('seller', 'restaurants', 'stats'));
    }
    
    /**
     * Mostrar historial de comisiones
     */
    public function commissions(Request $request)
    {
        $result = $this->checkPermission();
        if ($result !== true) {
            return $result;
        }
        
        $seller = $this->getSeller();
        
        $query = Commission::where('seller_id', $seller->id)
            ->with(['restaurant', 'order']);
            
        // Filtros
        $filters = [
            'status' => $request->get('status', 'all'),
            'restaurant_id' => $request->get('restaurant_id', 'all'),
            'date_from' => $request->get('date_from'),
            'date_to' => $request->get('date_to')
        ];
        
        if ($filters['status'] && $filters['status'] != 'all') {
            $query->where('status', $filters['status']);
        }
        
        if ($filters['restaurant_id'] && $filters['restaurant_id'] != 'all') {
            $query->where('restaurant_id', $filters['restaurant_id']);
        }
        
        if ($filters['date_from']) {
            $query->whereDate('created_at', '>=', $filters['date_from']);
        }
        
        if ($filters['date_to']) {
            $query->whereDate('created_at', '<=', $filters['date_to']);
        }
        
        $commissions = $query->orderBy('created_at', 'desc')
            ->paginate(15);
            
        // Resumen de comisiones
        $summary = [
            'total' => Commission::where('seller_id', $seller->id)->sum('seller_commission_amount'),
            'pending' => Commission::where('seller_id', $seller->id)->where('status', 'pending')->sum('seller_commission_amount'),
            'paid' => Commission::where('seller_id', $seller->id)->where('status', 'paid')->sum('seller_commission_amount')
        ];
        
        // Lista de restaurantes para filtrado
        $restaurants = Restaurant::where('seller_id', $seller->id)
            ->orderBy('name')
            ->get();
            
        // Historial de retiros del seller
        $withdrawals = \App\Models\Withdrawal::where('seller_id', $seller->id)
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get();
        
        return view('seller.commissions', compact('seller', 'commissions', 'summary', 'restaurants', 'withdrawals', 'filters'));
    }
    
    /**
     * Mostrar detalles de un restaurante específico
     */
    public function restaurantDetails($id)
    {
        $result = $this->checkPermission();
        if ($result !== true) {
            return $result;
        }
        
        $seller = $this->getSeller();
        $restaurant = Restaurant::where(function($query) use ($seller) {
            $query->where('seller_id', $seller->id)
                  ->orWhere('affiliated_by_seller_id', $seller->id);
        })->findOrFail($id);
        
        // Estadísticas del restaurante
        $totalOrders = Order::where('restaurant_id', $restaurant->id)->count();
        $totalRevenue = Order::where('restaurant_id', $restaurant->id)->sum('total_amount');
        $totalCommissions = Commission::where('restaurant_id', $restaurant->id)
            ->where('seller_id', $seller->id)
            ->sum('seller_commission_amount');
            
        // Órdenes recientes
        $recentOrders = Order::where('restaurant_id', $restaurant->id)
            ->with(['user', 'commission'])
            ->orderBy('created_at', 'desc')
            ->limit(10)
            ->get();
            
        // Stats array for the view
        $stats = [
            'total_orders' => $totalOrders,
            'total_revenue' => $totalRevenue,
            'total_commission' => $totalCommissions,
            'commission_rate' => $seller->seller_type === 'territorial' ? 'Territorial' : ($seller->commission_percentage ?? 0)
        ];
            
        return view('seller.restaurant-details', compact(
            'seller', 
            'restaurant', 
            'totalOrders', 
            'totalRevenue', 
            'totalCommissions', 
            'recentOrders',
            'stats'
        ));
    }
    
    /**
     * Mostrar formulario de registro de restaurante
     */
    public function showRegisterForm()
    {
        $result = $this->checkPermission();
        if ($result !== true) {
            return $result;
        }
        
        $seller = $this->getSeller();
        
        // Obtener todas las categorías disponibles (igual que el formulario manual)
        $categories = \App\Models\Category::where('is_active', true)
            ->orderBy('position')
            ->get();

        // Obtener filtros para los nuevos campos (igual que el formulario manual)
        $restaurantTypes = \App\Models\RestaurantType::active()->ordered()->pluck('name', 'id');
        $cuisineOrigins = \App\Models\CuisineOrigin::active()->ordered()->pluck('name', 'id');
        $cuisineTypes = \App\Models\CuisineType::active()->ordered()->pluck('name', 'id');
        $states = \App\Models\State::active()->ordered()->pluck('name', 'id');
        $cities = \App\Models\City::active()->ordered()->pluck('name', 'id');
        
        return view('seller.register-restaurant', compact(
            'seller',
            'categories',
            'restaurantTypes',
            'cuisineOrigins',
            'cuisineTypes',
            'states',
            'cities'
        ));
    }
    
    /**
     * Registrar un nuevo restaurante
     */
    public function registerRestaurant(Request $request)
    {
        $result = $this->checkPermission();
        if ($result !== true) {
            return $result;
        }
        
        $seller = $this->getSeller();
        
        try {
            // Validar los datos del formulario (igual que el formulario manual)
            $validated = $request->validate([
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
                'ein_number' => 'required|string|max:50',
                'categories' => 'required|array|min:1',
                'categories.*' => 'exists:categories,id',
                'latitude' => 'nullable|numeric|between:-90,90',
                'longitude' => 'nullable|numeric|between:-180,180',
                'terms' => 'required|accepted',
            ]);

            // Territorial validation for territorial sellers
            if ($seller->seller_type === 'territorial') {
                $city = \App\Models\City::find($validated['city_id']);
                $state = \App\Models\State::find($validated['state_id']);
                
                if (!$seller->hasTerritory($state->name, $city->name)) {
                    return back()
                        ->withErrors(['territory' => 'You can only register restaurants within your assigned territories.'])
                        ->withInput();
                }
            }

            DB::transaction(function () use ($validated, $request, $seller) {
                // Crear el usuario
                $user = \App\Models\User::create([
                    'name' => $validated['owner_name'],
                    'email' => $validated['email'],
                    'password' => \Illuminate\Support\Facades\Hash::make(\Illuminate\Support\Str::random(12)), // Contraseña aleatoria
                    'role' => 'restaurant',
                    'email_verified_at' => now(),
                ]);

                // Obtener datos relacionales
                $city = \App\Models\City::find($validated['city_id']);
                $state = \App\Models\State::find($validated['state_id']);
                $restaurantType = \App\Models\RestaurantType::find($validated['restaurant_type_id']);
                $cuisineOrigin = \App\Models\CuisineOrigin::find($validated['cuisine_origin_id']);
                $cuisineType = \App\Models\CuisineType::find($validated['cuisine_type_id']);

                // Crear el restaurante (usando la misma estructura que el registro manual)
                $restaurant = \App\Models\Restaurant::create([
                    'user_id' => $user->id,
                    'seller_id' => $seller->id, // Agregar el seller_id
                    'affiliated_by_seller_id' => $seller->id, // Para sellers territoriales
                    'affiliated_at' => now(),
                    'name' => $validated['name'],
                    'email' => $validated['email'],
                    'phone' => $validated['phone'],
                    'address' => $validated['address'],
                    'city' => $city->name,
                    'state' => $state->name,
                    'restaurant_type' => $restaurantType->slug,
                    'cuisine_country' => $cuisineOrigin->slug,
                    'cuisine_type' => $cuisineType->name,
                    'latitude' => $validated['latitude'],
                    'longitude' => $validated['longitude'],
                    'ein_number' => $validated['ein_number'],
                    'is_active' => false, // Empieza inactivo hasta aprobación por admin
                ]);

                // Asociar categorías
                $restaurant->categories()->sync($validated['categories']);

                // Tracking de conversión para enlaces de invitación
                if (session()->has('invitation_link_id')) {
                    $this->trackInvitationConversion($request, $restaurant, $seller);
                }

                // Enviar notificación de bienvenida
                $this->sendWelcomeNotification($user, $restaurant, $seller);
            });

            return redirect()->route('seller.restaurants')
                ->with('success', '¡Registro exitoso! El restaurante ha sido registrado y las credenciales han sido enviadas al correo de contacto.');

        } catch (\Illuminate\Validation\ValidationException $e) {
            return back()
                ->withErrors($e->errors())
                ->withInput();
        } catch (\Exception $e) {
            \Illuminate\Support\Facades\Log::error('Error en registro de restaurante por seller: ' . $e->getMessage());
            \Illuminate\Support\Facades\Log::error('Stack trace: ' . $e->getTraceAsString());
            \Illuminate\Support\Facades\Log::error('Request data: ' . json_encode($request->all()));
            return back()
                ->with('error', 'There was an error processing the registration. Error: ' . $e->getMessage())
                ->withInput();
        }
    }

    /**
     * Track invitation conversion for seller
     */
    private function trackInvitationConversion(Request $request, $restaurant, $seller)
    {
        $linkId = session('invitation_link_id');
        $clickId = session('invitation_click_id');
        
        if ($linkId && $clickId) {
            // Marcar el click como convertido
            $click = \App\Models\InvitationLinkClick::find($clickId);
            if ($click && $click->seller_id == $seller->id) {
                $click->update([
                    'converted' => true,
                    'converted_at' => now(),
                    'conversion_data' => [
                        'restaurant_id' => $restaurant->id,
                        'restaurant_name' => $restaurant->name,
                        'conversion_type' => 'restaurant_registration'
                    ]
                ]);
                
                // Actualizar estadísticas del enlace
                $invitationLink = \App\Models\SellerInvitationLink::find($linkId);
                if ($invitationLink) {
                    $invitationLink->increment('conversions');
                    $invitationLink->update([
                        'conversion_rate' => $invitationLink->total_clicks > 0 
                            ? ($invitationLink->conversions / $invitationLink->total_clicks) * 100 
                            : 0
                    ]);
                }
            }
            
            // Limpiar la sesión
            session()->forget(['invitation_link_id', 'invitation_click_id']);
        }
    }

    /**
     * Send welcome notification for seller-registered restaurant
     */
    private function sendWelcomeNotification($user, $restaurant, $seller)
    {
        try {
            // Aquí puedes implementar el envío de emails
            // Por ejemplo, usando Mail::to($user->email)->send(new RestaurantWelcomeFromSeller($user, $restaurant, $seller));
            
            \Illuminate\Support\Facades\Log::info("Restaurante registrado por seller", [
                'restaurant_id' => $restaurant->id,
                'restaurant_name' => $restaurant->name,
                'seller_id' => $seller->id,
                'seller_name' => $seller->name,
                'user_email' => $user->email
            ]);
            
        } catch (\Exception $e) {
            \Illuminate\Support\Facades\Log::error('Error enviando notificación de bienvenida: ' . $e->getMessage());
        }
    }
    
    /**
     * Contactar a un restaurante
     */
    public function contactRestaurant(Request $request)
    {
        $result = $this->checkPermission();
        if ($result !== true) {
            return $result;
        }
        
        $seller = $this->getSeller();
        
        $validated = $request->validate([
            'restaurant_id' => 'required|exists:restaurants,id',
            'subject' => 'required|string|max:255',
            'message' => 'required|string',
        ]);
        
        $restaurant = Restaurant::findOrFail($validated['restaurant_id']);
        
        // Verificar que el restaurante pertenece al vendedor
        if ($restaurant->seller_id != $seller->id) {
            return redirect()->back()->with('error', __('You do not have permission to contact this restaurant.'));
        }
        
        // Crear el mensaje
        $message = new \App\Models\Message();
        $message->sender_id = $seller->user_id;
        $message->recipient_id = $restaurant->user_id;
        $message->subject = $validated['subject'];
        $message->message = $validated['message'];
        $message->save();
        
        // Enviar notificación por email (implementar según necesidad)
        // Mail::to($restaurant->contact_email)->send(new NewMessageNotification($message));
        
        return redirect()->back()->with('success', __('Message sent successfully!'));
    }
    
    /**
     * Mostrar analíticas avanzadas
     */
    public function analytics()
    {
        $result = $this->checkPermission();
        if ($result !== true) {
            return $result;
        }
        
        $seller = $this->getSeller();
        
        // Obtener datos para el análisis de los últimos 12 meses
        $startDate = now()->subMonths(11)->startOfMonth();
        $endDate = now()->endOfMonth();
        
        // Datos para gráfico de ingresos mensuales
        $monthlyData = [];
        $currentDate = clone $startDate;
        
        while ($currentDate->lte($endDate)) {
            $monthYear = $currentDate->format('M Y');
            
            $earnings = Commission::where('seller_id', $seller->id)
                ->whereYear('created_at', $currentDate->year)
                ->whereMonth('created_at', $currentDate->month)
                ->sum('seller_commission_amount');
                
            $ordersCount = DB::table('orders')
                ->join('restaurants', 'orders.restaurant_id', '=', 'restaurants.id')
                ->where('restaurants.seller_id', $seller->id)
                ->whereYear('orders.created_at', $currentDate->year)
                ->whereMonth('orders.created_at', $currentDate->month)
                ->count();
                
            $monthlyData[$monthYear] = [
                'earnings' => $earnings,
                'orders' => $ordersCount
            ];
            
            $currentDate->addMonth();
        }
        
        // Datos por restaurante
        $restaurantData = Restaurant::where('seller_id', $seller->id)
            ->withCount(['orders' => function($query) use ($startDate, $endDate) {
                $query->whereBetween('created_at', [$startDate, $endDate]);
            }])
            ->withSum(['commissions' => function($query) use ($startDate, $endDate) {
                $query->whereBetween('created_at', [$startDate, $endDate]);
            }], 'seller_commission_amount')
            ->orderByDesc('commissions_sum_seller_commission_amount')
            ->limit(10)
            ->get();
            
        // Resumen de estadísticas
        $summary = [
            'total_restaurants' => Restaurant::where('seller_id', $seller->id)->count(),
            'active_restaurants' => Restaurant::where('seller_id', $seller->id)->where('is_active', true)->count(),
            'total_orders' => DB::table('orders')
                ->join('restaurants', 'orders.restaurant_id', '=', 'restaurants.id')
                ->where('restaurants.seller_id', $seller->id)
                ->count(),
            'total_earnings' => Commission::where('seller_id', $seller->id)->sum('seller_commission_amount'),
            'period_earnings' => Commission::where('seller_id', $seller->id)
                ->whereBetween('created_at', [$startDate, $endDate])
                ->sum('seller_commission_amount'),
        ];
        
        return view('seller.analytics', compact('seller', 'monthlyData', 'restaurantData', 'summary', 'startDate', 'endDate'));
    }
    
    /**
     * Obtener proyecciones de ingresos
     */
    public function forecasts()
    {
        $result = $this->checkPermission();
        if ($result !== true) {
            return $result;
        }
        
        $seller = $this->getSeller();
        
        // Obtener datos para el análisis de los últimos 6 meses
        $startDate = now()->subMonths(5)->startOfMonth();
        $endDate = now()->endOfMonth();
        
        // Datos históricos para predicciones
        $historicalData = [];
        $currentDate = clone $startDate;
        
        while ($currentDate->lte($endDate)) {
            $monthYear = $currentDate->format('M Y');
            
            $earnings = Commission::where('seller_id', $seller->id)
                ->whereYear('created_at', $currentDate->year)
                ->whereMonth('created_at', $currentDate->month)
                ->sum('seller_commission_amount');
                
            $ordersCount = DB::table('orders')
                ->join('restaurants', 'orders.restaurant_id', '=', 'restaurants.id')
                ->where('restaurants.seller_id', $seller->id)
                ->whereYear('orders.created_at', $currentDate->year)
                ->whereMonth('orders.created_at', $currentDate->month)
                ->count();
                
            $historicalData[] = [
                'month' => $monthYear,
                'earnings' => $earnings,
                'orders' => $ordersCount
            ];
            
            $currentDate->addMonth();
        }
        
        // Realizar predicciones para los próximos 3 meses (simples para ejemplo)
        $forecasts = [];
        
        // Obtener promedios
        $avgEarnings = collect($historicalData)->avg('earnings');
        $avgOrders = collect($historicalData)->avg('orders');
        
        // Calcular tendencia (muy simple)
        $trend = 0;
        if (count($historicalData) >= 2) {
            $latestMonth = $historicalData[count($historicalData) - 1];
            $previousMonth = $historicalData[count($historicalData) - 2];
            
            $trend = ($latestMonth['earnings'] - $previousMonth['earnings']) / max($previousMonth['earnings'], 1) * 100;
        }
        
        // Generar proyecciones
        $forecastDate = now()->addMonth()->startOfMonth();
        for ($i = 1; $i <= 3; $i++) {
            $monthYear = $forecastDate->format('M Y');
            
            // Aplicar tendencia al promedio (simulado)
            $forecastEarnings = $avgEarnings * (1 + ($trend / 100) * $i);
            $forecastOrders = $avgOrders * (1 + ($trend / 100) * $i);
            
            $forecasts[] = [
                'month' => $monthYear,
                'earnings' => $forecastEarnings,
                'orders' => ceil($forecastOrders)
            ];
            
            $forecastDate->addMonth();
        }
        
        // Oportunidades de crecimiento
        $growthOpportunities = [
            [
                'title' => __('Register More Restaurants'),
                'description' => __('Increase your earnings by adding more restaurants to your network.'),
                'potential' => __('Potential increase: +$') . number_format($avgEarnings * 0.2 * 12, 2) . __(' per year per restaurant')
            ],
            [
                'title' => __('Optimize Top Performers'),
                'description' => __('Focus on your best-performing restaurants to increase their order volume.'),
                'potential' => __('Potential increase: +$') . number_format($avgEarnings * 0.1 * 12, 2) . __(' per year')
            ],
            [
                'title' => __('Special Events & Promotions'),
                'description' => __('Organize special events and promotions with your restaurants to boost orders.'),
                'potential' => __('Potential increase: +$') . number_format($avgEarnings * 0.15 * 12, 2) . __(' per year')
            ]
        ];
        
        return view('seller.forecasts', compact('seller', 'historicalData', 'forecasts', 'growthOpportunities', 'trend'));
    }
    
    /**
     * Solicitar retiro de fondos
     */
    public function requestWithdrawal(Request $request)
    {
        $result = $this->checkPermission();
        if ($result !== true) {
            return $result;
        }
        
        $seller = $this->getSeller();
        
        // Validar que hay fondos disponibles
        if ($seller->available_balance <= 0) {
            return redirect()->back()->with('error', __('You do not have funds available for withdrawal.'));
        }
        
        $validated = $request->validate([
            'amount_type' => 'required|in:all,custom',
            'amount' => 'required_if:amount_type,custom|numeric|min:50|max:' . $seller->available_balance,
        ]);
        
        $amount = $validated['amount_type'] == 'all' ? $seller->available_balance : $validated['amount'];
        
        // Crear solicitud de retiro
        $withdrawal = new \App\Models\Withdrawal();
        $withdrawal->seller_id = $seller->id;
        $withdrawal->amount = $amount;
        $withdrawal->status = 'pending';
        $withdrawal->save();
        
        // Actualizar balance del vendedor
        $seller->available_balance -= $amount;
        $seller->save();
        
        // Enviar notificación a administrador (implementar según necesidad)
        // Notification::route('mail', config('mail.admin_email'))->notify(new WithdrawalRequestNotification($withdrawal));
        
        return redirect()->back()->with('success', __('Withdrawal request submitted successfully! Amount: $') . number_format($amount, 2));
    }
    
    /**
     * Mostrar órdenes de los restaurantes del vendedor
     */
    public function orders(Request $request)
    {
        $result = $this->checkPermission();
        if ($result !== true) {
            return $result;
        }
        
        $seller = $this->getSeller();
        
        // Obtener los IDs de los restaurantes del vendedor
        $restaurantIds = Restaurant::where('seller_id', $seller->id)->pluck('id')->toArray();
        
        // Preparar la consulta
        $query = Order::whereIn('restaurant_id', $restaurantIds)
            ->with(['restaurant', 'user']);
            
        // Filtros
        if ($request->has('status') && $request->status != 'all') {
            $query->where('status', $request->status);
        }
        
        if ($request->has('restaurant_id') && $request->restaurant_id != 'all') {
            $query->where('restaurant_id', $request->restaurant_id);
        }
        
        if ($request->has('date_from') && $request->date_from) {
            $query->whereDate('created_at', '>=', $request->date_from);
        }
        
        if ($request->has('date_to') && $request->date_to) {
            $query->whereDate('created_at', '<=', $request->date_to);
        }
        
        // Obtener órdenes paginadas
        $orders = $query->orderBy('created_at', 'desc')->paginate(15);
        
        // Obtener restaurantes para filtrado
        $restaurants = Restaurant::where('seller_id', $seller->id)->orderBy('name')->get();
        
        // Estadísticas de órdenes
        $totalOrders = Order::whereIn('restaurant_id', $restaurantIds)->count();
        $pendingOrders = Order::whereIn('restaurant_id', $restaurantIds)->where('status', 'pending')->count();
        $completedOrders = Order::whereIn('restaurant_id', $restaurantIds)->where('status', 'completed')->count();
        $cancelledOrders = Order::whereIn('restaurant_id', $restaurantIds)->where('status', 'cancelled')->count();
        
        return view('seller.orders', compact(
            'seller', 
            'orders', 
            'restaurants', 
            'totalOrders', 
            'pendingOrders', 
            'completedOrders', 
            'cancelledOrders'
        ));
    }

    /**
     * Mostrar detalles de una orden específica
     */
    public function showOrder($id)
    {
        $result = $this->checkPermission();
        if ($result !== true) {
            return $result;
        }
        
        $seller = $this->getSeller();
        
        // Obtener los IDs de los restaurantes del vendedor
        $restaurantIds = Restaurant::where('seller_id', $seller->id)->pluck('id')->toArray();
        
        // Buscar la orden y verificar que pertenece a un restaurante del vendedor
        $order = Order::whereIn('restaurant_id', $restaurantIds)
            ->with(['restaurant', 'user', 'items.product', 'commission'])
            ->findOrFail($id);
        
        return view('seller.order-details', compact('seller', 'order'));
    }
    
    /**
     * Obtener vendedor actual
     */
    protected function getSeller()
    {
        $user = auth()->user();
        $seller = Seller::where('user_id', $user->id)->first();
        
        if (!$seller) {
            abort(403, 'You do not have a seller profile.');
        }
        
        return $seller;
    }

    /**
     * ========================================
     * SISTEMA DE METAS Y SEGUIMIENTO AVANZADO
     * ========================================
     */

    /**
     * Mostrar panel de metas
     */
    public function goals()
    {
        $result = $this->checkPermission();
        if ($result !== true) {
            return $result;
        }

        $seller = $this->getSeller();
        
        // Obtener metas activas
        $activeGoals = $seller->goals()
            ->where('status', 'active')
            ->where('is_active', true)
            ->orderBy('priority', 'desc')
            ->get();

        // Obtener metas completadas recientes
        $completedGoals = $seller->goals()
            ->where('status', 'completed')
            ->orderBy('completed_at', 'desc')
            ->limit(5)
            ->get();

        // Estadísticas generales
        $stats = [
            'total_goals' => $seller->goals()->count(),
            'active_goals' => $activeGoals->count(),
            'completed_goals' => $seller->goals()->where('status', 'completed')->count(),
            'completion_rate' => $seller->goals()->count() > 0 
                ? ($seller->goals()->where('status', 'completed')->count() / $seller->goals()->count()) * 100 
                : 0
        ];

        // Actualizar progreso de metas activas
        foreach ($activeGoals as $goal) {
            $goal->updateProgress();
        }

        return view('seller.goals', compact('seller', 'activeGoals', 'completedGoals', 'stats'));
    }

    /**
     * Crear nueva meta
     */
    public function storeGoal(Request $request)
    {
        $result = $this->checkPermission();
        if ($result !== true) {
            return $result;
        }

        $seller = $this->getSeller();

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'type' => 'required|in:restaurants,revenue,orders,custom',
            'target_value' => 'required|numeric|min:1',
            'period_type' => 'required|in:monthly,quarterly,annual,custom',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after:start_date',
            'bonus_amount' => 'nullable|numeric|min:0',
            'priority' => 'required|integer|min:1|max:5',
        ]);

        $goal = $seller->goals()->create(array_merge($validated, [
            'unit' => $this->getUnitForGoalType($validated['type']),
            'auto_track' => true,
            'is_active' => true,
        ]));

        // Crear bonificación automática si se especificó
        if (!empty($validated['bonus_amount'])) {
            $seller->bonuses()->create([
                'goal_id' => $goal->id,
                'title' => 'Bono por meta: ' . $goal->title,
                'description' => 'Bonificación automática por completar la meta',
                'type' => 'goal_completion',
                'amount' => $validated['bonus_amount'],
                'amount_type' => 'fixed',
                'achievement_criteria' => ['goal_id' => $goal->id],
                'valid_from' => $goal->start_date,
                'valid_until' => $goal->end_date,
                'auto_calculate' => true,
            ]);
        }

        return redirect()->back()->with('success', 'Goal created successfully');
    }

    /**
     * Actualizar meta existente
     */
    public function updateGoal(Request $request, SellerGoal $goal)
    {
        $result = $this->checkPermission();
        if ($result !== true) {
            return $result;
        }

        $seller = $this->getSeller();

        // Verificar que la meta pertenece al vendedor
        if ($goal->seller_id !== $seller->id) {
            abort(403, 'No tienes permiso para editar esta meta');
        }

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'target_value' => 'required|numeric|min:1',
            'end_date' => 'required|date|after:start_date',
            'priority' => 'required|integer|min:1|max:5',
            'is_active' => 'boolean',
        ]);

        $goal->update($validated);

        return redirect()->back()->with('success', 'Goal updated successfully');
    }

    /**
     * Eliminar meta
     */
    public function deleteGoal(SellerGoal $goal)
    {
        $result = $this->checkPermission();
        if ($result !== true) {
            return $result;
        }

        $seller = $this->getSeller();

        if ($goal->seller_id !== $seller->id) {
            abort(403, 'No tienes permiso para eliminar esta meta');
        }

        $goal->delete();

        return redirect()->back()->with('success', 'Goal deleted successfully');
    }

    /**
     * ===============================================
     * ENLACES ÚNICOS DE INVITACIÓN CON TRACKING
     * ===============================================
     */

    /**
     * Mostrar panel de enlaces de invitación
     */
    public function invitationLinks()
    {
        $result = $this->checkPermission();
        if ($result !== true) {
            return $result;
        }

        $seller = $this->getSeller();

        // Obtener enlaces del vendedor para paginación
        $invitationLinks = $seller->invitationLinks()
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        // Obtener todos los enlaces para estadísticas
        $allLinks = $seller->invitationLinks()->get();

        // Estadísticas generales
        $stats = [
            'total_links' => $allLinks->count(),
            'active_links' => $allLinks->where('is_active', true)->count(),
            'total_clicks' => $allLinks->sum('total_clicks'),
            'total_conversions' => $allLinks->sum('conversions'),
            'conversion_rate' => $allLinks->where('unique_clicks', '>', 0)->avg('conversion_rate') ?? 0,
        ];

        // Clicks de los últimos 30 días
        $clicksLast30Days = InvitationLinkClick::where('seller_id', $seller->id)
            ->where('created_at', '>=', now()->subDays(30))
            ->count();

        return view('seller.invitation-links', compact('seller', 'invitationLinks', 'stats', 'clicksLast30Days'));
    }

    /**
     * Crear nuevo enlace de invitación
     */
    public function storeInvitationLink(Request $request)
    {
        $result = $this->checkPermission();
        if ($result !== true) {
            return $result;
        }

        $seller = $this->getSeller();

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'link_type' => 'required|in:registration,landing,promotion',
            'expires_at' => 'nullable|date|after:today',
            'max_uses' => 'nullable|integer|min:1',
            'utm_source' => 'nullable|string',
            'utm_medium' => 'nullable|string',
            'utm_campaign' => 'nullable|string',
        ]);

        // Preparar parámetros UTM
        $utmParams = [];
        if (!empty($validated['utm_source'])) {
            $utmParams['utm_source'] = $validated['utm_source'];
        }
        if (!empty($validated['utm_medium'])) {
            $utmParams['utm_medium'] = $validated['utm_medium'];
        }
        if (!empty($validated['utm_campaign'])) {
            $utmParams['utm_campaign'] = $validated['utm_campaign'];
        }

        $link = $seller->invitationLinks()->create([
            'name' => $validated['name'],
            'description' => $validated['description'],
            'link_type' => $validated['link_type'],
            'expires_at' => $validated['expires_at'],
            'max_uses' => $validated['max_uses'],
            'utm_parameters' => $utmParams,
            'is_active' => true,
        ]);

        // Generar URL completa
        $link->update(['full_url' => $link->generateFullUrl()]);

        return redirect()->back()->with('success', 'Invitation link created successfully');
    }

    /**
     * Actualizar enlace de invitación
     */
    public function updateInvitationLink(Request $request, SellerInvitationLink $link)
    {
        $result = $this->checkPermission();
        if ($result !== true) {
            return $result;
        }

        $seller = $this->getSeller();

        if ($link->seller_id !== $seller->id) {
            abort(403, 'No tienes permiso para editar este enlace');
        }

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'expires_at' => 'nullable|date|after:today',
            'max_uses' => 'nullable|integer|min:1',
            'is_active' => 'boolean',
        ]);

        $link->update($validated);

        return redirect()->back()->with('success', 'Link updated successfully');
    }

    /**
     * Eliminar enlace de invitación
     */
    public function deleteInvitationLink(SellerInvitationLink $link)
    {
        $result = $this->checkPermission();
        if ($result !== true) {
            return $result;
        }

        $seller = $this->getSeller();

        if ($link->seller_id !== $seller->id) {
            abort(403, 'No tienes permiso para eliminar este enlace');
        }

        $link->delete();

        return redirect()->back()->with('success', 'Link deleted successfully');
    }

    /**
     * Ver estadísticas detalladas de un enlace
     */
    public function invitationLinkStats(SellerInvitationLink $link)
    {
        $result = $this->checkPermission();
        if ($result !== true) {
            return $result;
        }

        $seller = $this->getSeller();

        if ($link->seller_id !== $seller->id) {
            abort(403, 'You do not have permission to view statistics for this link');
        }

        // Estadísticas generales
        $totalClicks = $link->clicks()->count();
        $uniqueClicks = $link->clicks()->distinct('ip_address')->count();
        $totalConversions = $link->clicks()->where('converted', true)->count();
        $conversionRate = $totalClicks > 0 ? ($totalConversions / $totalClicks) * 100 : 0;

        // Estadísticas por día (últimos 30 días)
        $dailyStats = [];
        for ($i = 29; $i >= 0; $i--) {
            $date = now()->subDays($i)->toDateString();
            $clicks = $link->clicks()->whereDate('created_at', $date)->count();
            $conversions = $link->clicks()->whereDate('created_at', $date)->where('converted', true)->count();
            
            $dailyStats[] = [
                'date' => $date,
                'clicks' => $clicks,
                'conversions' => $conversions,
                'conversion_rate' => $clicks > 0 ? ($conversions / $clicks) * 100 : 0
            ];
        }

        // Clicks recientes
        $recentClicks = $link->clicks()
            ->orderBy('created_at', 'desc')
            ->limit(20)
            ->get();

        // Estadísticas por dispositivo
        $deviceStats = $link->clicks()
            ->selectRaw('device_type, COUNT(*) as count')
            ->groupBy('device_type')
            ->get();

        // Estadísticas por país
        $countryStats = $link->clicks()
            ->selectRaw('country, COUNT(*) as count')
            ->groupBy('country')
            ->orderBy('count', 'desc')
            ->limit(10)
            ->get();

        // Estadísticas por fuente de tráfico
        $sourceStats = $link->clicks()
            ->selectRaw('referer_url as source, COUNT(*) as clicks_count')
            ->groupBy('referer_url')
            ->orderBy('clicks_count', 'desc')
            ->limit(10)
            ->get();

        // Preparar datos para el gráfico
        $chartData = [
            'labels' => array_column($dailyStats, 'date'),
            'clicks' => array_column($dailyStats, 'clicks'),
            'conversions' => array_column($dailyStats, 'conversions')
        ];

        return view('seller.invitation-link-stats', compact(
            'seller', 'link', 'dailyStats', 'recentClicks', 'deviceStats', 'countryStats',
            'totalClicks', 'uniqueClicks', 'totalConversions', 'conversionRate', 'sourceStats', 'chartData'
        ));
    }

    /**
     * =======================================
     * SISTEMA DE BONIFICACIONES AVANZADO
     * =======================================
     */

    /**
     * Mostrar panel de bonificaciones
     */
    public function bonuses()
    {
        $result = $this->checkPermission();
        if ($result !== true) {
            return $result;
        }

        $seller = $this->getSeller();
        
        // Obtener bonificaciones del vendedor
        $bonuses = $seller->bonuses()
            ->orderBy('created_at', 'desc')
            ->paginate(10);
            
        // Estadísticas de bonificaciones
        $stats = [
            'total_bonuses' => $seller->bonuses()->count(),
            'pending_bonuses' => $seller->bonuses()->where('status', 'pending')->count(),
            'approved_bonuses' => $seller->bonuses()->where('status', 'approved')->count(),
            'total_bonus_amount' => $seller->bonuses()->where('status', 'approved')->sum('amount'),
            'pending_bonus_amount' => $seller->bonuses()->where('status', 'pending')->sum('amount'),
            // Claves que la vista está esperando
            'total_earned' => $seller->bonuses()->where('status', 'approved')->sum('amount') ?? 0,
            'total_achieved' => $seller->bonuses()->whereIn('status', ['achieved', 'approved', 'paid'])->count() ?? 0,
            'pending' => $seller->bonuses()->where('status', 'pending')->count() ?? 0,
            'this_month' => $seller->bonuses()
                ->where('status', 'approved')
                ->whereMonth('created_at', now()->month)
                ->whereYear('created_at', now()->year)
                ->sum('amount') ?? 0,
        ];
        
        return view('seller.bonuses', compact('seller', 'bonuses', 'stats'));
    }

    /**
     * Mostrar territorios del seller (solo para sellers territoriales)
     */
    public function territories()
    {
        $result = $this->checkPermission();
        if ($result !== true) {
            return $result;
        }

        $seller = $this->getSeller();
        
        // Verificar que sea seller territorial
        if (!$seller->isTerritorial()) {
            return redirect()->route('seller.dashboard')->with('error', 'This section is only available for territorial sellers.');
        }
        
        // Obtener territorios del seller
        $territories = $seller->territories()
            ->orderBy('created_at', 'desc')
            ->get();
            
        // Estadísticas territoriales
        $stats = [
            'total_territories' => $territories->count(),
            'active_territories' => $territories->where('is_active', true)->count(),
            'exclusive_territories' => $territories->where('is_exclusive', true)->count(),
            'total_restaurants' => $seller->affiliatedRestaurants()->count(),
        ];
        
        // Obtener comisiones territoriales del último mes
        $monthlyCommissions = Commission::where('seller_id', $seller->id)
            ->where('seller_type', 'territorial')
            ->whereMonth('created_at', now()->month)
            ->whereYear('created_at', now()->year)
            ->sum('seller_commission_amount');
        
        return view('seller.territories', compact('seller', 'territories', 'stats', 'monthlyCommissions'));
    }

    /**
     * =======================================
     * TERRITORIAL SELLER METHODS
     * =======================================
     */

    /**
     * Show restaurants in territorial seller's territory for commission management
     */
    public function territorialRestaurants()
    {
        $result = $this->checkPermission();
        if ($result !== true) {
            return $result;
        }

        $seller = $this->getSeller();
        
        // Verify seller is territorial
        if (!$seller->isTerritorial()) {
            return redirect()->route('seller.dashboard')->with('error', 'This section is only available for territorial sellers.');
        }
        
        // Get restaurants affiliated by this seller (check both seller_id and affiliated_by_seller_id)
        $restaurants = Restaurant::where(function($query) use ($seller) {
                $query->where('seller_id', $seller->id)
                      ->orWhere('affiliated_by_seller_id', $seller->id);
            })
            ->with(['user', 'commissions' => function($query) {
                $query->where('seller_type', 'territorial')->latest();
            }])
            ->paginate(15);
        
        // Get territorial statistics
        $stats = [
            'total_restaurants' => $restaurants->total(),
            'active_restaurants' => Restaurant::where(function($query) use ($seller) {
                $query->where('seller_id', $seller->id)
                      ->orWhere('affiliated_by_seller_id', $seller->id);
            })->where('is_active', true)->count(),
            'monthly_commission' => Commission::where('seller_id', $seller->id)
                ->where('seller_type', 'territorial')
                ->whereMonth('created_at', now()->month)
                ->whereYear('created_at', now()->year)
                ->sum('seller_commission_amount'),
            'total_earnings' => Commission::where('seller_id', $seller->id)
                ->where('seller_type', 'territorial')
                ->sum('seller_commission_amount'),
        ];
        
        return view('seller.territorial.restaurants', compact('restaurants', 'stats', 'seller'));
    }



    /**
     * =======================================
     * MÉTODOS AUXILIARES
     * =======================================
     */

    /**
     * Obtener unidad para tipo de meta
     */
    private function getUnitForGoalType(string $type): string
    {
        return match($type) {
            'restaurants' => 'restaurants',
            'revenue' => '$',
            'orders' => 'orders',
            'conversion_rate' => '%',
            default => 'units'
        };
    }

    /**
     * Mostrar la red de restaurantes del seller con visualización mejorada
     */
    public function network()
    {
        $result = $this->checkPermission();
        if ($result !== true) {
            return $result;
        }
        
        $seller = $this->getSeller();
        
        // Obtener restaurantes de la red (sin la relación city que no existe)
        $restaurants = Restaurant::where('seller_id', $seller->id)
            ->with(['commissions'])
            ->withCount('orders')
            ->withSum('commissions', 'seller_commission_amount')
            ->orderBy('created_at', 'desc')
            ->get();

        // Estadísticas de la red
        $stats = [
            'total_restaurants' => $restaurants->count(),
            'active_restaurants' => $restaurants->where('is_active', true)->count(),
            'total_commissions' => $restaurants->sum('commissions_sum_seller_commission_amount'),
            'total_orders' => $restaurants->sum('orders_count'),
        ];

        // Growth data for the last 6 months
        $growthData = [
            'labels' => [],
            'data' => []
        ];

        for ($i = 5; $i >= 0; $i--) {
            $date = now()->subMonths($i);
            $growthData['labels'][] = $date->format('M Y');
            $count = Restaurant::where('seller_id', $seller->id)
                ->whereYear('created_at', $date->year)
                ->whereMonth('created_at', $date->month)
                ->count();
            $growthData['data'][] = $count;
        }

        // Geographic distribution (usar la columna city directamente)
        $geographicDistribution = $restaurants->groupBy('city')->map(function ($group, $city) {
            return [
                'location' => $city ?: 'Unknown',
                'count' => $group->count()
            ];
        })->values()->toArray();

        // Top performers (restaurants with highest commissions)
        $topPerformers = $restaurants->sortByDesc('commissions_sum_seller_commission_amount')
            ->take(5)
            ->map(function ($restaurant) {
                return (object) [
                    'id' => $restaurant->id,
                    'name' => $restaurant->name,
                    'orders_count' => $restaurant->orders_count,
                    'total_commission' => $restaurant->commissions_sum_seller_commission_amount
                ];
            });

        // Restaurants that need attention
        $needsAttention = $restaurants->filter(function ($restaurant) {
            return !$restaurant->is_active || $restaurant->orders_count < 5;
        })->take(5)->map(function ($restaurant) {
            $reason = !$restaurant->is_active ? 'Inactive' : 'Low orders';
            return (object) [
                'id' => $restaurant->id,
                'name' => $restaurant->name,
                'reason' => $reason
            ];
        });

        return view('seller.network', compact(
            'seller',
            'restaurants',
            'stats',
            'growthData',
            'geographicDistribution',
            'topPerformers',
            'needsAttention'
        ));
    }
}
