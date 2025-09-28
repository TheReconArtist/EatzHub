<?php

namespace App\Http\Controllers;

use App\Models\Restaurant;
use App\Models\Category;
use App\Models\City;
use App\Models\State;
use App\Models\Product;
use App\Services\GeoLocationService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class RestaurantController extends Controller
{
    protected $geoLocationService;

    public function __construct(GeoLocationService $geoLocationService)
    {
        $this->geoLocationService = $geoLocationService;
    }

    /**
     * Display a listing of restaurants with enhanced filtering
     */
    public function index(Request $request)
    {
        $query = Restaurant::with(['categories', 'reviews'])
            ->where('is_active', true)
            ->where('is_open', true);

        // Location-based filtering with improved accuracy
        if ($request->filled('latitude') && $request->filled('longitude')) {
            $userLat = $request->latitude;
            $userLng = $request->longitude;
            $radius = $request->get('radius', 10); // Default 10 miles
            
            // Use Haversine formula for accurate distance calculation
            $query->selectRaw("
                restaurants.*,
                (6371 * acos(cos(radians(?)) * cos(radians(latitude)) * 
                cos(radians(longitude) - radians(?)) + sin(radians(?)) * 
                sin(radians(latitude)))) AS distance
            ", [$userLat, $userLng, $userLat])
            ->havingRaw('distance <= ?', [$radius])
            ->orderBy('distance');
        }

        // City filtering - support both old and new format
        if ($request->filled('city')) {
            $cityName = $request->city;
            $query->where(function($q) use ($cityName) {
                $q->where('city', 'LIKE', "%{$cityName}%")
                  ->orWhereHas('googleData', function($subQuery) use ($cityName) {
                      $subQuery->whereJsonContains('address_components->locality', $cityName);
                  });
            });
        }

        // State filtering - support both old and new format
        if ($request->filled('state')) {
            $stateName = $request->state;
            $query->where(function($q) use ($stateName) {
                $q->where('state', 'LIKE', "%{$stateName}%")
                  ->orWhereJsonContains('google_data->address_components->administrative_area_level_1', $stateName);
            });
        }

        // Category filtering
        if ($request->filled('category')) {
            $categoryId = $request->category;
            $query->whereHas('categories', function($q) use ($categoryId) {
                $q->where('categories.id', $categoryId);
            });
        }

        // Cuisine filtering
        if ($request->filled('cuisine')) {
            $cuisine = $request->cuisine;
            $query->where(function($q) use ($cuisine) {
                $q->where('cuisine_type', 'LIKE', "%{$cuisine}%")
                  ->orWhere('cuisine_country', 'LIKE', "%{$cuisine}%");
            });
        }

        // Restaurant type filtering
        if ($request->filled('restaurant_type')) {
            $restaurantType = $request->restaurant_type;
            $query->where('restaurant_type', 'LIKE', "%{$restaurantType}%");
        }

        // Price range filtering (based on average product price)
        if ($request->filled('price_range')) {
            $priceRange = $request->price_range;
            switch ($priceRange) {
                case 'low':
                    $query->whereHas('products', function($q) {
                        $q->havingRaw('AVG(price) <= 15');
                    });
                    break;
                case 'medium':
                    $query->whereHas('products', function($q) {
                        $q->havingRaw('AVG(price) BETWEEN 15 AND 30');
                    });
                    break;
                case 'high':
                    $query->whereHas('products', function($q) {
                        $q->havingRaw('AVG(price) >= 30');
                    });
                    break;
            }
        }

        // Rating filtering
        if ($request->filled('min_rating')) {
            $minRating = $request->min_rating;
            $query->where('rating', '>=', $minRating);
        }

        // Search by name or description
        if ($request->filled('search')) {
            $searchTerm = $request->search;
            $query->where(function($q) use ($searchTerm) {
                $q->where('name', 'LIKE', "%{$searchTerm}%")
                  ->orWhere('brand_name', 'LIKE', "%{$searchTerm}%")
                  ->orWhere('description', 'LIKE', "%{$searchTerm}%")
                  ->orWhereHas('products', function($subQuery) use ($searchTerm) {
                      $subQuery->where('name', 'LIKE', "%{$searchTerm}%");
                  });
            });
        }

        // Delivery options filtering
        if ($request->filled('delivery_type')) {
            $deliveryType = $request->delivery_type;
            if ($deliveryType === 'delivery') {
                $query->where('is_delivery_enabled', true);
            } elseif ($deliveryType === 'pickup') {
                $query->where('is_pickup_enabled', true);
            }
        }

        // Sorting options
        $sortBy = $request->get('sort_by', 'distance');
        switch ($sortBy) {
            case 'rating':
                $query->orderByDesc('rating');
                break;
            case 'name':
                $query->orderBy('name');
                break;
            case 'newest':
                $query->orderByDesc('created_at');
                break;
            case 'featured':
                $query->orderByDesc('is_featured');
                break;
            default:
                // Distance sorting is already applied above if coordinates provided
                if (!$request->filled('latitude')) {
                    $query->orderByDesc('is_featured')->orderBy('name');
                }
        }

        // Pagination
        $perPage = $request->get('per_page', 12);
        $restaurants = $query->paginate($perPage)->withQueryString();

        // Get filter options for the view
        $categories = Category::where('is_active', true)->orderBy('name')->get();
        $cities = $this->getActiveCities();
        $states = $this->getActiveStates();
        $cuisineTypes = $this->getUniqueCuisineTypes();
        $cuisineCountries = $this->getUniqueCuisineCountries();
        $restaurantTypes = $this->getUniqueRestaurantTypes();

        return view('restaurants.index', compact(
            'restaurants',
            'categories',
            'cities',
            'states',
            'cuisineTypes',
            'cuisineCountries',
            'restaurantTypes'
        ));
    }

    /**
     * Show the specified restaurant
     */
    public function show(Restaurant $restaurant)
    {
        // Load relationships
        $restaurant->load([
            'categories',
            'products' => function($query) {
                $query->where('is_available', true)
                ->with('category')
                      ->orderBy('category_id')
                      ->orderBy('name');
            },
            'reviews' => function($query) {
                $query->with('user')
                      ->orderByDesc('created_at')
                      ->limit(10);
            }
        ]);

        // Group products by category
        $productsByCategory = $restaurant->products->groupBy('category.name');

        // Calculate average rating
            $averageRating = $restaurant->reviews->avg('rating') ?? 0;
        $totalReviews = $restaurant->reviews->count();

        // Get user's location for delivery estimation (if available)
        $estimatedDeliveryTime = null;
        if (session('user_latitude') && session('user_longitude')) {
            $distance = $this->geoLocationService->calculateDistance(
                session('user_latitude'),
                session('user_longitude'),
                $restaurant->latitude,
                $restaurant->longitude
            );
            
            // Estimate delivery time based on distance (rough calculation)
            $estimatedDeliveryTime = max(20, round($distance * 3 + 15)); // minutes
        }

        return view('restaurants.show', compact(
            'restaurant',
            'productsByCategory',
            'averageRating',
            'totalReviews',
            'estimatedDeliveryTime'
        ));
    }

    /**
     * Show product detail
     */
    public function productDetail(Restaurant $restaurant, Product $product)
    {
        // Ensure product belongs to restaurant
        if ($product->restaurant_id !== $restaurant->id) {
            abort(404);
        }

        $product->load(['category', 'productOptions.optionValues']);

        // Get related products from same category
        $relatedProducts = Product::where('restaurant_id', $restaurant->id)
            ->where('category_id', $product->category_id)
            ->where('id', '!=', $product->id)
            ->where('is_available', true)
            ->limit(6)
            ->get();

        return view('restaurants.product-detail', compact(
            'restaurant',
            'product',
            'relatedProducts'
        ));
    }

    /**
     * Search restaurants by location using Google Places
     */
    public function searchByLocation(Request $request)
    {
        $request->validate([
            'query' => 'required|string|min:3',
            'latitude' => 'nullable|numeric',
            'longitude' => 'nullable|numeric',
            'radius' => 'nullable|numeric|min:1|max:50'
        ]);

        try {
            $query = $request->query;
            $radius = $request->get('radius', 10);
            
            // If coordinates provided, use them for location-based search
            if ($request->filled('latitude') && $request->filled('longitude')) {
                $restaurants = $this->searchRestaurantsByCoordinates(
                    $request->latitude,
                    $request->longitude,
                    $radius,
                    $query
                );
            } else {
                // Try to geocode the query first
                $coordinates = $this->geoLocationService->getCoordinatesFromAddress($query);
                
                if ($coordinates) {
                    $restaurants = $this->searchRestaurantsByCoordinates(
                        $coordinates['lat'],
                        $coordinates['lng'],
                        $radius
                    );
                } else {
                    // Fall back to text-based search
                    $restaurants = $this->searchRestaurantsByText($query);
                }
            }

            return response()->json([
                'success' => true,
                'restaurants' => $restaurants,
                'total' => count($restaurants)
            ]);

        } catch (\Exception $e) {
            Log::error('Restaurant location search error: ' . $e->getMessage());
            
            return response()->json([
                'success' => false,
                'message' => 'Error searching restaurants',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get active cities with restaurants
     */
    protected function getActiveCities()
    {
        return DB::table('restaurants')
            ->select('city')
            ->where('is_active', true)
            ->whereNotNull('city')
            ->where('city', '!=', '')
            ->groupBy('city')
            ->orderBy('city')
            ->pluck('city')
            ->unique()
            ->values();
    }

    /**
     * Get active states with restaurants
     */
    protected function getActiveStates()
    {
        return DB::table('restaurants')
            ->select('state')
            ->where('is_active', true)
            ->whereNotNull('state')
            ->where('state', '!=', '')
            ->groupBy('state')
            ->orderBy('state')
            ->pluck('state')
            ->unique()
            ->values();
    }

    /**
     * Get unique cuisine types
     */
    protected function getUniqueCuisineTypes()
    {
        return DB::table('restaurants')
            ->select('cuisine_type')
            ->where('is_active', true)
            ->whereNotNull('cuisine_type')
            ->where('cuisine_type', '!=', '')
            ->groupBy('cuisine_type')
            ->orderBy('cuisine_type')
            ->pluck('cuisine_type')
            ->unique()
            ->values();
    }

    /**
     * Get unique cuisine countries
     */
    protected function getUniqueCuisineCountries()
    {
        return DB::table('restaurants')
            ->select('cuisine_country')
            ->where('is_active', true)
            ->whereNotNull('cuisine_country')
            ->where('cuisine_country', '!=', '')
            ->groupBy('cuisine_country')
            ->orderBy('cuisine_country')
            ->pluck('cuisine_country')
            ->unique()
            ->values();
    }

    /**
     * Get unique restaurant types
     */
    protected function getUniqueRestaurantTypes()
    {
        return DB::table('restaurants')
            ->select('restaurant_type')
            ->where('is_active', true)
            ->whereNotNull('restaurant_type')
            ->where('restaurant_type', '!=', '')
            ->groupBy('restaurant_type')
            ->orderBy('restaurant_type')
            ->pluck('restaurant_type')
            ->unique()
            ->values();
    }

    /**
     * Search restaurants by coordinates
     */
    protected function searchRestaurantsByCoordinates($latitude, $longitude, $radius, $searchTerm = null)
    {
        $query = Restaurant::selectRaw("
            restaurants.*,
            (6371 * acos(cos(radians(?)) * cos(radians(latitude)) * 
            cos(radians(longitude) - radians(?)) + sin(radians(?)) * 
            sin(radians(latitude)))) AS distance
        ", [$latitude, $longitude, $latitude])
        ->where('is_active', true)
        ->havingRaw('distance <= ?', [$radius])
        ->orderBy('distance');

        if ($searchTerm) {
            $query->where(function($q) use ($searchTerm) {
                $q->where('name', 'LIKE', "%{$searchTerm}%")
                  ->orWhere('brand_name', 'LIKE', "%{$searchTerm}%")
                  ->orWhere('cuisine_type', 'LIKE', "%{$searchTerm}%");
            });
        }

        return $query->with(['categories', 'reviews'])
            ->limit(20)
            ->get()
            ->map(function($restaurant) {
                return [
                    'id' => $restaurant->id,
                    'name' => $restaurant->name,
                    'brand_name' => $restaurant->brand_name,
                    'address' => $restaurant->formatted_address ?: $restaurant->address,
                    'city' => $restaurant->city,
                    'state' => $restaurant->state,
                    'distance' => round($restaurant->distance, 2),
                    'rating' => $restaurant->rating,
                    'cuisine_type' => $restaurant->cuisine_type,
                    'is_open' => $restaurant->is_open,
                    'delivery_enabled' => $restaurant->is_delivery_enabled,
                    'pickup_enabled' => $restaurant->is_pickup_enabled,
                ];
            });
    }

    /**
     * Search restaurants by text
     */
    protected function searchRestaurantsByText($searchTerm)
    {
        return Restaurant::where('is_active', true)
            ->where(function($q) use ($searchTerm) {
                $q->where('name', 'LIKE', "%{$searchTerm}%")
                  ->orWhere('brand_name', 'LIKE', "%{$searchTerm}%")
                  ->orWhere('city', 'LIKE', "%{$searchTerm}%")
                  ->orWhere('state', 'LIKE', "%{$searchTerm}%")
                  ->orWhere('cuisine_type', 'LIKE', "%{$searchTerm}%");
            })
            ->with(['categories', 'reviews'])
            ->orderByDesc('is_featured')
            ->orderBy('name')
            ->limit(20)
            ->get()
            ->map(function($restaurant) {
                return [
                    'id' => $restaurant->id,
                    'name' => $restaurant->name,
                    'brand_name' => $restaurant->brand_name,
                    'address' => $restaurant->formatted_address ?: $restaurant->address,
                    'city' => $restaurant->city,
                    'state' => $restaurant->state,
                    'distance' => null,
                    'rating' => $restaurant->rating,
                    'cuisine_type' => $restaurant->cuisine_type,
                    'is_open' => $restaurant->is_open,
                    'delivery_enabled' => $restaurant->is_delivery_enabled,
                    'pickup_enabled' => $restaurant->is_pickup_enabled,
                ];
            });
    }
} 