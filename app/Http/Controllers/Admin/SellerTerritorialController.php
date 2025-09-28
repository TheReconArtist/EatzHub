<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Seller;
use App\Models\SellerTerritory;
use App\Models\Restaurant;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class SellerTerritorialController extends Controller
{
    /**
     * Display territorial system dashboard
     */
    public function index(Request $request)
    {
        $query = Seller::with(['user', 'territories', 'affiliatedRestaurants']);

        // Filters
        if ($request->filled('type')) {
            $query->where('seller_type', $request->type);
        }

        if ($request->filled('status')) {
            if ($request->status === 'active') {
                $query->where('is_active', true);
            } elseif ($request->status === 'inactive') {
                $query->where('is_active', false);
            }
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhereHas('user', function($userQuery) use ($search) {
                      $userQuery->where('name', 'like', "%{$search}%");
                  });
            });
        }

        $sellers = $query->orderBy('seller_type')->orderBy('name')->paginate(20);

        // Statistics
        $stats = [
            'total_sellers' => Seller::count(),
            'territorial_sellers' => Seller::territorial()->count(),
            'assigned_restaurants' => Restaurant::whereNotNull('affiliated_by_seller_id')->count(),
            'total_territories' => SellerTerritory::count(),
        ];

        return view('admin.sellers.territorial.index', compact('sellers', 'stats'));
    }

    /**
     * Mostrar formulario para configurar seller territorial
     */
    public function edit(Seller $seller)
    {
        $seller->load(['territories', 'affiliatedRestaurants.user']);
        
        // Estados disponibles - convertir a array simple para JavaScript
        $statesArray = Restaurant::getUSStates();
        $states = array_keys($statesArray); // Solo las claves (nombres de estados)
        
        // Ciudades únicas en la base de datos
        $cities = Restaurant::select('city', 'state')
                           ->whereNotNull('city')
                           ->distinct()
                           ->orderBy('state')
                           ->orderBy('city')
                           ->get()
                           ->groupBy('state');

        return view('admin.sellers.territorial.edit', compact('seller', 'states', 'cities'));
    }

    /**
     * Actualizar configuración territorial del seller
     */
    public function update(Request $request, Seller $seller)
    {
        $validated = $request->validate([
            'seller_type' => 'required|in:local,territorial',
            // Comisión territorial solo si es territorial
            'territorial_commission_rate' => 'nullable|numeric|min:0|max:100',
            // Comisión local solo si es local
            'commission_percentage' => 'nullable|numeric|min:0|max:100',
            'exclusive_territory' => 'boolean',
            'territories' => 'nullable|array',
            'territories.*.state' => 'required|string',
            'territories.*.city' => 'nullable|string',
            'territories.*.is_exclusive' => 'boolean',
            'territories.*.is_active' => 'boolean',
        ]);

        DB::beginTransaction();
        try {
            // Actualizar datos básicos del seller y su comisión según tipo
            if ($validated['seller_type'] === 'territorial') {
                $seller->update([
                    'seller_type' => 'territorial',
                    'territorial_commission_rate' => $validated['territorial_commission_rate'] ?? 0,
                    'commission_percentage' => 0, // no aplica para territorial
                    'exclusive_territory' => $validated['exclusive_territory'] ?? false,
                ]);
            } else {
                $seller->update([
                    'seller_type' => 'local',
                    'commission_percentage' => $validated['commission_percentage'] ?? $seller->commission_percentage,
                    'territorial_commission_rate' => null,
                    'exclusive_territory' => false,
                ]);
            }

            // Si es territorial, manejar territorios
            if ($validated['seller_type'] === 'territorial' && isset($validated['territories'])) {
                
                // Eliminar territorios existentes
                $seller->territories()->delete();
                
                // Crear nuevos territorios
                foreach ($validated['territories'] as $territory) {
                    // Verificar conflictos si es exclusivo
                    if ($territory['is_exclusive'] ?? false) {
                        $hasConflict = SellerTerritory::hasConflict(
                            $territory['state'], 
                            $territory['city'] ?? null, 
                            $seller->id
                        );
                        
                        if ($hasConflict) {
                            throw new \Exception("Conflicto de territorio exclusivo en {$territory['state']}" . 
                                               ($territory['city'] ? ", {$territory['city']}" : ""));
                        }
                    }
                    
                    $seller->territories()->create([
                        'state' => $territory['state'],
                        'city' => $territory['city'] ?? null,
                        'is_exclusive' => $territory['is_exclusive'] ?? false,
                        'is_active' => $territory['is_active'] ?? true,
                    ]);
                }
            }

            DB::commit();
            
            return redirect()->route('admin.sellers.territorial.index')
                           ->with('success', 'Seller configuration updated successfully.');

        } catch (\Exception $e) {
            Log::error('Error updating territorial seller', [
                'seller_id' => $seller->id,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            
            DB::rollback();
            return redirect()->back()
                           ->with('error', 'Error updating seller configuration: ' . $e->getMessage());
        }
    }

    /**
     * Mostrar vista de asignación de restaurantes
     */
    public function assignRestaurants(Seller $seller)
    {
        // Get available restaurants (not assigned to any territorial seller)
        $availableRestaurants = Restaurant::whereNull('affiliated_by_seller_id')
            ->orWhere('affiliated_by_seller_id', $seller->id)
            ->with('user')
            ->get();

        // If seller is territorial, filter by territory
        if ($seller->isTerritorial()) {
            $availableRestaurants = $availableRestaurants->filter(function ($restaurant) use ($seller) {
                // Skip restaurants without state information
                if (empty($restaurant->state)) {
                    return false;
                }
                
                return $restaurant->affiliated_by_seller_id === $seller->id || 
                       $seller->hasTerritory($restaurant->state, $restaurant->city);
            });
        }

        return view('admin.sellers.territorial.assign-restaurants', compact('seller', 'availableRestaurants'));
    }

    /**
     * Store restaurant assignments
     */
    public function storeRestaurantAssignment(Request $request, Seller $seller)
    {
        $request->validate([
            'restaurant_ids' => 'required|array',
            'restaurant_ids.*' => 'exists:restaurants,id'
        ]);

        try {
            $assignedCount = 0;
            
            foreach ($request->restaurant_ids as $restaurantId) {
                $restaurant = Restaurant::find($restaurantId);
                
                // Verify restaurant is not already assigned
                if ($restaurant->affiliated_by_seller_id) {
                    continue;
                }
                
                // For territorial sellers, verify territory match
                if ($seller->isTerritorial() && !$seller->hasTerritory($restaurant->state, $restaurant->city)) {
                    continue;
                }
                
                $restaurant->update([
                    'affiliated_by_seller_id' => $seller->id,
                    'affiliated_at' => now()
                ]);
                
                $assignedCount++;
            }
            
            return redirect()->back()->with('success', "Successfully assigned {$assignedCount} restaurants to seller.");
            
        } catch (\Exception $e) {
            Log::error('Error assigning restaurants', [
                'seller_id' => $seller->id,
                'error' => $e->getMessage()
            ]);
            
            return redirect()->back()->with('error', 'Error assigning restaurants: ' . $e->getMessage());
        }
    }

    /**
     * Remove restaurant assignment
     */
    public function removeRestaurantAssignment(Request $request, Seller $seller)
    {
        $request->validate([
            'restaurant_id' => 'required|exists:restaurants,id'
        ]);

        try {
            $restaurant = Restaurant::find($request->restaurant_id);
            
            if ($restaurant->affiliated_by_seller_id !== $seller->id) {
                return redirect()->back()->with('error', 'Restaurant is not assigned to this seller.');
            }
            
            $restaurant->update([
                'affiliated_by_seller_id' => null,
                'affiliated_at' => null
            ]);
            
            return redirect()->back()->with('success', 'Restaurant assignment removed successfully.');
            
        } catch (\Exception $e) {
            Log::error('Error removing restaurant assignment', [
                'seller_id' => $seller->id,
                'restaurant_id' => $request->restaurant_id,
                'error' => $e->getMessage()
            ]);
            
            return redirect()->back()->with('error', 'Error removing restaurant assignment: ' . $e->getMessage());
        }
    }

    /**
     * Vista de reportes territoriales
     */
    public function reports(Request $request)
    {
        // Reportes por seller territorial
        $territorialSellers = Seller::territorial()
                                   ->with(['affiliatedRestaurants', 'territories'])
                                   ->get();

        // Estadísticas de ventas por territorio (últimos 30 días)
        $salesByTerritory = [];
        foreach ($territorialSellers as $seller) {
            $totalSales = DB::table('orders')
                           ->join('restaurants', 'orders.restaurant_id', '=', 'restaurants.id')
                           ->where('restaurants.affiliated_by_seller_id', $seller->id)
                           ->where('orders.created_at', '>=', now()->subDays(30))
                           ->where('orders.status', 'delivered')
                           ->sum('orders.total_amount');

            $salesByTerritory[] = [
                'seller' => $seller,
                'total_sales' => $totalSales,
                'restaurants_count' => $seller->affiliatedRestaurants->count(),
                'territories_count' => $seller->territories->count(),
            ];
        }

        // Ordenar por ventas
        usort($salesByTerritory, function($a, $b) {
            return $b['total_sales'] <=> $a['total_sales'];
        });

        return view('admin.sellers.territorial.reports', compact('salesByTerritory'));
    }

    /**
     * API: Obtener ciudades por estado
     */
    public function getCitiesByState(Request $request)
    {
        $state = $request->get('state');
        
        $cities = Restaurant::where('state', $state)
                           ->whereNotNull('city')
                           ->distinct()
                           ->pluck('city')
                           ->sort()
                           ->values();

        return response()->json(['cities' => $cities]);
    }
}
