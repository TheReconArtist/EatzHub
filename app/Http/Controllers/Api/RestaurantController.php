<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Restaurant;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Support\Facades\DB;

class RestaurantController extends Controller
{
    /**
     * Listar restaurantes con filtros y paginación
     */
    public function index(Request $request)
    {
        try {
            $query = Restaurant::with(['categories', 'products' => function($q) {
                $q->where('is_available', true)->take(5);
            }])->where('is_active', true);

            // Filtros
            if ($request->has('category_id')) {
                $query->whereHas('categories', function($q) use ($request) {
                    $q->where('categories.id', $request->category_id);
                });
            }

            if ($request->has('cuisine_type')) {
                $query->where('cuisine_type', 'like', '%' . $request->cuisine_type . '%');
            }

            if ($request->has('search')) {
                $search = $request->search;
                $query->where(function($q) use ($search) {
                    $q->where('name', 'like', '%' . $search . '%')
                      ->orWhere('description', 'like', '%' . $search . '%')
                      ->orWhere('cuisine_type', 'like', '%' . $search . '%');
                });
            }

            // Filtro por ubicación (si se proporcionan coordenadas)
            if ($request->has('latitude') && $request->has('longitude')) {
                $lat = $request->latitude;
                $lng = $request->longitude;
                $radius = $request->radius ?? 10; // Radio en km, por defecto 10km

                $query->whereRaw("
                    (6371 * acos(cos(radians(?)) * cos(radians(latitude)) * 
                    cos(radians(longitude) - radians(?)) + sin(radians(?)) * 
                    sin(radians(latitude)))) <= ?
                ", [$lat, $lng, $lat, $radius]);
            }

            // Ordenamiento
            $sortBy = $request->sort_by ?? 'name';
            $sortOrder = $request->sort_order ?? 'asc';

            switch ($sortBy) {
                case 'rating':
                    $query->orderBy('rating', $sortOrder);
                    break;
                case 'distance':
                    if ($request->has('latitude') && $request->has('longitude')) {
                        $lat = $request->latitude;
                        $lng = $request->longitude;
                        $query->orderByRaw("
                            (6371 * acos(cos(radians(?)) * cos(radians(latitude)) * 
                            cos(radians(longitude) - radians(?)) + sin(radians(?)) * 
                            sin(radians(latitude))))
                        ", [$lat, $lng, $lat]);
                    }
                    break;
                case 'featured':
                    $query->orderBy('is_featured', 'desc');
                    break;
                default:
                    $query->orderBy($sortBy, $sortOrder);
            }

            $perPage = $request->per_page ?? 15;
            $restaurants = $query->paginate($perPage);

            // Transformar datos para la respuesta
            $transformedRestaurants = $restaurants->getCollection()->map(function($restaurant) use ($request) {
                $data = [
                    'id' => $restaurant->id,
                    'name' => $restaurant->name,
                    'description' => $restaurant->description,
                    'address' => $restaurant->address,
                    'city' => $restaurant->city,
                    'state' => $restaurant->state,
                    'zip_code' => $restaurant->zip_code,
                    'phone' => $restaurant->phone,
                    'email' => $restaurant->email,
                    'logo' => $restaurant->logo ? asset('storage/' . $restaurant->logo) : null,
                    'cover_image' => $restaurant->cover_image ? asset('storage/' . $restaurant->cover_image) : null,
                    'cuisine_type' => $restaurant->cuisine_type,
                    'rating' => (float) $restaurant->rating,
                    'delivery_radius' => (float) $restaurant->delivery_radius,
                    'opening_time' => $restaurant->opening_time,
                    'closing_time' => $restaurant->closing_time,
                    'is_featured' => (bool) $restaurant->is_featured,
                    'is_open' => $restaurant->is_open,
                    'categories' => $restaurant->categories->map(function($category) {
                        return [
                            'id' => $category->id,
                            'name' => $category->name,
                            'slug' => $category->slug,
                        ];
                    }),
                    'sample_products' => $restaurant->products->map(function($product) {
                        return [
                            'id' => $product->id,
                            'name' => $product->name,
                            'price' => (float) $product->price,
                            'image' => $product->image ? asset('storage/' . $product->image) : null,
                        ];
                    }),
                ];

                // Agregar distancia si se proporcionaron coordenadas
                if ($request->has('latitude') && $request->has('longitude')) {
                    $distance = $this->calculateDistance(
                        $request->latitude, 
                        $request->longitude,
                        $restaurant->latitude,
                        $restaurant->longitude
                    );
                    $data['distance'] = round($distance, 2);
                }

                return $data;
            });

            return response()->json([
                'success' => true,
                'restaurants' => $transformedRestaurants,
                'pagination' => [
                    'current_page' => $restaurants->currentPage(),
                    'per_page' => $restaurants->perPage(),
                    'total' => $restaurants->total(),
                    'last_page' => $restaurants->lastPage(),
                    'has_more' => $restaurants->hasMorePages(),
                ]
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al obtener restaurantes: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Obtener detalles de un restaurante específico
     */
    public function show(Request $request, $id)
    {
        try {
            $restaurant = Restaurant::with(['categories', 'products' => function($q) {
                $q->where('is_available', true)->with('categories');
            }])->where('is_active', true)->findOrFail($id);

            $data = [
                'id' => $restaurant->id,
                'name' => $restaurant->name,
                'description' => $restaurant->description,
                'address' => $restaurant->address,
                'city' => $restaurant->city,
                'state' => $restaurant->state,
                'zip_code' => $restaurant->zip_code,
                'phone' => $restaurant->phone,
                'email' => $restaurant->email,
                'logo' => $restaurant->logo ? asset('storage/' . $restaurant->logo) : null,
                'cover_image' => $restaurant->cover_image ? asset('storage/' . $restaurant->cover_image) : null,
                'cuisine_type' => $restaurant->cuisine_type,
                'rating' => (float) $restaurant->rating,
                'delivery_radius' => (float) $restaurant->delivery_radius,
                'opening_time' => $restaurant->opening_time,
                'closing_time' => $restaurant->closing_time,
                'base_commission_rate' => (float) $restaurant->base_commission_rate,
                'is_featured' => (bool) $restaurant->is_featured,
                'is_open' => $restaurant->is_open,
                'latitude' => $restaurant->latitude,
                'longitude' => $restaurant->longitude,
                'categories' => $restaurant->categories->map(function($category) {
                    return [
                        'id' => $category->id,
                        'name' => $category->name,
                        'slug' => $category->slug,
                    ];
                }),
            ];

            // Agregar distancia si se proporcionaron coordenadas
            if ($request->has('latitude') && $request->has('longitude')) {
                $distance = $this->calculateDistance(
                    $request->latitude, 
                    $request->longitude,
                    $restaurant->latitude,
                    $restaurant->longitude
                );
                $data['distance'] = round($distance, 2);
            }

            return response()->json([
                'success' => true,
                'restaurant' => $data
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Restaurante no encontrado'
            ], 404);
        }
    }

    /**
     * Obtener menú completo de un restaurante
     */
    public function menu(Request $request, $id)
    {
        try {
            $restaurant = Restaurant::with(['products' => function($q) {
                $q->where('is_available', true)->with('category');
            }])->where('is_active', true)->findOrFail($id);

            // Agrupar productos por categoría
            $menuByCategory = [];
            
            foreach ($restaurant->products as $product) {
                $category = $product->category;
                if ($category) {
                    if (!isset($menuByCategory[$category->id])) {
                        $menuByCategory[$category->id] = [
                            'category_id' => $category->id,
                            'category_name' => $category->name,
                            'category_slug' => $category->slug,
                            'products' => []
                        ];
                    }
                    
                    $menuByCategory[$category->id]['products'][] = [
                        'id' => $product->id,
                        'name' => $product->name,
                        'description' => $product->description,
                        'price' => (float) $product->price,
                        'image' => $product->image ? asset('storage/' . $product->image) : null,
                        'is_customizable' => (bool) $product->is_customizable,
                        'product_code' => $product->product_code,
                        'is_available' => (bool) $product->is_available,
                    ];
                }
            }

            return response()->json([
                'success' => true,
                'restaurant' => [
                    'id' => $restaurant->id,
                    'name' => $restaurant->name,
                    'is_open' => $restaurant->is_open,
                ],
                'menu' => array_values($menuByCategory)
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Restaurante no encontrado'
            ], 404);
        }
    }

    /**
     * Buscar restaurantes cercanos
     */
    public function nearby(Request $request)
    {
        $request->validate([
            'latitude' => 'required|numeric|between:-90,90',
            'longitude' => 'required|numeric|between:-180,180',
            'radius' => 'nullable|numeric|min:0.1|max:50',
        ]);

        try {
            $lat = $request->latitude;
            $lng = $request->longitude;
            $radius = $request->radius ?? 10; // Radio en km, por defecto 10km

            $restaurants = Restaurant::with(['categories', 'products' => function($q) {
                $q->where('is_available', true)->take(3);
            }])
            ->where('is_active', true)
            ->whereRaw("
                (6371 * acos(cos(radians(?)) * cos(radians(latitude)) * 
                cos(radians(longitude) - radians(?)) + sin(radians(?)) * 
                sin(radians(latitude)))) <= ?
            ", [$lat, $lng, $lat, $radius])
            ->orderByRaw("
                (6371 * acos(cos(radians(?)) * cos(radians(latitude)) * 
                cos(radians(longitude) - radians(?)) + sin(radians(?)) * 
                sin(radians(latitude))))
            ", [$lat, $lng, $lat])
            ->take(20)
            ->get();

            $transformedRestaurants = $restaurants->map(function($restaurant) use ($lat, $lng) {
                $distance = $this->calculateDistance($lat, $lng, $restaurant->latitude, $restaurant->longitude);
                
                return [
                    'id' => $restaurant->id,
                    'name' => $restaurant->name,
                    'description' => $restaurant->description,
                    'address' => $restaurant->address,
                    'phone' => $restaurant->phone,
                    'logo' => $restaurant->logo ? asset('storage/' . $restaurant->logo) : null,
                    'cuisine_type' => $restaurant->cuisine_type,
                    'rating' => (float) $restaurant->rating,
                    'is_open' => $restaurant->is_open,
                    'distance' => round($distance, 2),
                    'categories' => $restaurant->categories->map(function($category) {
                        return [
                            'id' => $category->id,
                            'name' => $category->name,
                        ];
                    }),
                ];
            });

            return response()->json([
                'success' => true,
                'restaurants' => $transformedRestaurants,
                'search_params' => [
                    'latitude' => $lat,
                    'longitude' => $lng,
                    'radius' => $radius,
                ]
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al buscar restaurantes cercanos: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Obtener lista de categorías disponibles
     */
    public function getCategories()
    {
        try {
            $categories = Category::where('is_active', true)
                ->orderBy('position')
                ->get(['id', 'name', 'slug', 'description']);

            return response()->json([
                'success' => true,
                'categories' => $categories
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al obtener categorías: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Agregar a favoritos
     */
    public function addToFavorites(Request $request, $restaurantId)
    {
        try {
            $user = $request->user();
            $restaurant = Restaurant::findOrFail($restaurantId);

            // Verificar si ya está en favoritos
            $exists = $user->favorites()->where('restaurant_id', $restaurantId)->exists();
            
            if ($exists) {
                return response()->json([
                    'success' => false,
                    'message' => 'El restaurante ya está en favoritos'
                ], 400);
            }

            $user->favorites()->create(['restaurant_id' => $restaurantId]);

            return response()->json([
                'success' => true,
                'message' => 'Restaurante agregado a favoritos'
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al agregar a favoritos: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Remover de favoritos
     */
    public function removeFromFavorites(Request $request, $restaurantId)
    {
        try {
            $user = $request->user();
            $deleted = $user->favorites()->where('restaurant_id', $restaurantId)->delete();

            if (!$deleted) {
                return response()->json([
                    'success' => false,
                    'message' => 'El restaurante no está en favoritos'
                ], 400);
            }

            return response()->json([
                'success' => true,
                'message' => 'Restaurante removido de favoritos'
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al remover de favoritos: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Obtener favoritos del usuario
     */
    public function getFavorites(Request $request)
    {
        try {
            $user = $request->user();
            $favorites = $user->favorites()->with(['restaurant' => function($q) {
                $q->where('is_active', true)->with('categories');
            }])->get();

            $transformedFavorites = $favorites->map(function($favorite) {
                if (!$favorite->restaurant) {
                    return null;
                }

                $restaurant = $favorite->restaurant;
                return [
                    'id' => $restaurant->id,
                    'name' => $restaurant->name,
                    'description' => $restaurant->description,
                    'address' => $restaurant->address,
                    'phone' => $restaurant->phone,
                    'logo' => $restaurant->logo ? asset('storage/' . $restaurant->logo) : null,
                    'cuisine_type' => $restaurant->cuisine_type,
                    'rating' => (float) $restaurant->rating,
                    'is_open' => $restaurant->is_open,
                    'categories' => $restaurant->categories->map(function($category) {
                        return [
                            'id' => $category->id,
                            'name' => $category->name,
                        ];
                    }),
                ];
            })->filter(); // Remover valores null

            return response()->json([
                'success' => true,
                'favorites' => $transformedFavorites->values()
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al obtener favoritos: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Calcular distancia entre dos puntos geográficos
     */
    private function calculateDistance($lat1, $lng1, $lat2, $lng2)
    {
        $earthRadius = 6371; // Radio de la Tierra en kilómetros

        $dLat = deg2rad($lat2 - $lat1);
        $dLng = deg2rad($lng2 - $lng1);

        $a = sin($dLat/2) * sin($dLat/2) + cos(deg2rad($lat1)) * cos(deg2rad($lat2)) * sin($dLng/2) * sin($dLng/2);
        $c = 2 * atan2(sqrt($a), sqrt(1-$a));

        return $earthRadius * $c;
    }
} 