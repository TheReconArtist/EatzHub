<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Restaurant;
use App\Models\Promotion;
use App\Models\SpecialOffer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Services\GeoLocationService;

class HomeController extends Controller
{
    protected $geoLocationService;
    
    /**
     * Constructor que inicializa el servicio de geolocalización
     */
    public function __construct(GeoLocationService $geoLocationService)
    {
        $this->geoLocationService = $geoLocationService;
    }
    
    /**
     * Muestra la página de inicio con restaurantes y categorías
     *
     * @param Request $request
     * @return \Illuminate\View\View
     */
    public function index(Request $request)
    {
        // Obtener tipos disponibles para filtros
        $restaurantTypes = Restaurant::getRestaurantTypes();
        $cuisineCountries = Restaurant::getCuisineCountries();
        $cuisineTypes = Restaurant::getCuisineTypes();
        $usStates = Restaurant::getUSStates();
        
        // Obtener ciudades desde la base de datos
        $cities = Restaurant::distinct()
            ->whereNotNull('city')
            ->pluck('city')
            ->sort()
            ->values();

        // Buscar restaurantes destacados
        try {
            $query = Restaurant::with(['categories'])
                ->where('is_active', true);
            
            // Filtrar por búsqueda si está presente
            if ($request->filled('search')) {
                $query->where(function($q) use ($request) {
                    $q->where('name', 'like', '%' . $request->search . '%')
                      ->orWhere('description', 'like', '%' . $request->search . '%');
                });
            }
            
            // Filtrar por tipo de restaurante
            if ($request->filled('restaurant_type')) {
                $query->where('restaurant_type', $request->restaurant_type);
            }
            
            // Filtrar por país de comida
            if ($request->filled('cuisine_country')) {
                $query->where('cuisine_country', $request->cuisine_country);
            }
            
            // Filtrar por tipo de comida (búsqueda en texto)
            if ($request->filled('cuisine_type')) {
                $query->where('cuisine_type', 'LIKE', '%' . $request->cuisine_type . '%');
            }
            
            // Filtrar por estado
            if ($request->filled('state')) {
                $query->where('state', $request->state);
            }
            
            // Filtrar por ciudad
            if ($request->filled('city')) {
                $query->where('city', $request->city);
            }
            
            // Filtrar por ubicación si está presente
            $nearbyRestaurants = collect([]);
            $userLocation = null;
            
            if ($request->has('latitude') && $request->has('longitude')) {
                $userLat = $request->latitude;
                $userLng = $request->longitude;
                
                // Guardar la ubicación del usuario en la sesión
                session(['user_location' => [
                    'lat' => $userLat,
                    'lng' => $userLng,
                    'address' => $request->address ?? ''
                ]]);
                
                $userLocation = [
                    'lat' => $userLat,
                    'lng' => $userLng,
                    'address' => $request->address ?? ''
                ];
                
                // Obtener todos los restaurantes activos
                $allRestaurants = Restaurant::where('is_active', true)->get();
                
                // Variables para depuración
                $totalRestaurants = $allRestaurants->count();
                $validCoordinates = 0;
                $withinDistance = 0;
                
                // Filtrar manualmente por distancia (5 millas)
                foreach ($allRestaurants as $restaurant) {
                    // Solo procesar restaurantes con coordenadas válidas
                    if (!empty($restaurant->latitude) && !empty($restaurant->longitude) && 
                        is_numeric($restaurant->latitude) && is_numeric($restaurant->longitude)) {
                        
                        $validCoordinates++;
                        
                        $distance = $this->geoLocationService->calculateDistance(
                            $userLat, 
                            $userLng, 
                            $restaurant->latitude, 
                            $restaurant->longitude
                        );
                        
                        // Añadir información de depuración
                        \Illuminate\Support\Facades\Log::debug("Restaurante: {$restaurant->name}, Lat: {$restaurant->latitude}, Lng: {$restaurant->longitude}, Distancia: {$distance}");
                        
                        // Solo incluir restaurantes dentro del radio de 5 millas
                        if ($distance !== null && $distance <= 5) {
                            $withinDistance++;
                            $restaurant->distance = $distance;
                            $nearbyRestaurants->push($restaurant);
                        }
                    } else {
                        \Illuminate\Support\Facades\Log::warning("Restaurante sin coordenadas válidas: {$restaurant->name}");
                    }
                }
                
                // Registrar estadísticas para depuración
                \Illuminate\Support\Facades\Log::info("Filtro por ubicación: Total restaurantes: {$totalRestaurants}, Con coordenadas válidas: {$validCoordinates}, Dentro de 5 millas: {$withinDistance}");
                
                // Si no hay restaurantes cercanos, usar un radio más amplio (15 millas)
                if ($nearbyRestaurants->isEmpty()) {
                    \Illuminate\Support\Facades\Log::info("No se encontraron restaurantes en 5 millas, ampliando a 15 millas");
                    
                    foreach ($allRestaurants as $restaurant) {
                        if (!empty($restaurant->latitude) && !empty($restaurant->longitude) && 
                            is_numeric($restaurant->latitude) && is_numeric($restaurant->longitude)) {
                            
                            $distance = $this->geoLocationService->calculateDistance(
                                $userLat, 
                                $userLng, 
                                $restaurant->latitude, 
                                $restaurant->longitude
                            );
                            
                            if ($distance !== null && $distance <= 15) {
                                $restaurant->distance = $distance;
                                $nearbyRestaurants->push($restaurant);
                            }
                        }
                    }
                }
                
                // Si aún no hay restaurantes, mostrar algunos restaurantes destacados
                if ($nearbyRestaurants->isEmpty()) {
                    \Illuminate\Support\Facades\Log::info("No se encontraron restaurantes cercanos, mostrando restaurantes destacados");
                    $nearbyRestaurants = Restaurant::where('is_active', true)
                        ->where('is_featured', true)
                        ->take(6)
                        ->get();
                    
                    // Asignar una distancia ficticia para ordenamiento
                    foreach ($nearbyRestaurants as $restaurant) {
                        $restaurant->distance = 999;
                    }
                }
                
                // Ordenar por distancia
                $nearbyRestaurants = $nearbyRestaurants->sortBy('distance')->values();
            }
            
            // Si tenemos restaurantes cercanos, usamos esos, de lo contrario usamos la consulta normal
            if ($nearbyRestaurants->isNotEmpty()) {
                // Obtener los IDs de los restaurantes cercanos que también son destacados
                $featuredNearbyIds = $nearbyRestaurants->where('is_featured', true)
                    ->take(6)
                    ->pluck('id')
                    ->toArray();
                
                // Obtener los restaurantes completos con sus relaciones
                $featuredRestaurants = Restaurant::with(['categories'])
                    ->whereIn('id', $featuredNearbyIds)
                    ->where('is_featured', true)
                    ->take(6)
                    ->get();
            } else {
                // Usar la consulta original para restaurantes destacados
                $featuredRestaurants = $query->where('is_featured', true)
                    ->take(6)
                    ->get();
            }
        } catch (\Exception $e) {
            // Si la tabla no existe todavía, inicializamos con un array vacío
            $featuredRestaurants = collect([]);
            $nearbyRestaurants = collect([]);
        }

        // Obtener promociones activas
        try {
            $promotions = Promotion::where('is_active', true)
                ->where('start_date', '<=', now())
                ->where('end_date', '>=', now())
                ->take(2)
                ->get();
        } catch (\Exception $e) {
            // Si la tabla no existe todavía, inicializamos con un array vacío
            $promotions = collect([]);
        }

        // Obtener ofertas especiales activas
        try {
            $specialOffers = SpecialOffer::with(['restaurant', 'product'])
                ->where('is_active', true)
                ->where(function($query) {
                    $query->whereNull('start_date')
                        ->orWhere('start_date', '<=', now());
                })
                ->where(function($query) {
                    $query->whereNull('end_date')
                        ->orWhere('end_date', '>=', now());
                })
                ->orderBy('is_featured', 'desc')
                ->take(6)
                ->get();
        } catch (\Exception $e) {
            // Si la tabla no existe todavía, inicializamos con un array vacío
            $specialOffers = collect([]);
        }

        return view('home', compact(
            'restaurantTypes',
            'cuisineCountries', 
            'cuisineTypes',
            'usStates',
            'cities',
            'featuredRestaurants', 
            'promotions', 
            'nearbyRestaurants', 
            'userLocation',
            'specialOffers'
        ));
    }
    
    /**
     * Busca restaurantes cercanos basados en una dirección
     *
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function findNearby(Request $request)
    {
        $request->validate([
            'address' => 'required|string|min:3',
        ]);
        
        // Obtener coordenadas a partir de la dirección
        $coordinates = $this->geoLocationService->getCoordinatesFromAddress($request->address);
        
        if (!$coordinates) {
            return response()->json([
                'success' => false,
                'message' => 'No pudimos encontrar las coordenadas para esta dirección.'
            ]);
        }
        
        // Redirigir a la página principal con las coordenadas
        return redirect()->route('home', [
            'latitude' => $coordinates['lat'],
            'longitude' => $coordinates['lng'],
            'address' => $request->address
        ]);
    }
} 