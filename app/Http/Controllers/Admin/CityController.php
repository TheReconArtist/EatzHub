<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\City;
use App\Models\State;
use Illuminate\Http\Request;

class CityController extends Controller
{
    public function __construct()
    {
        // Acceso ya protegido por grupo 'admin' con 'role:admin'.
        // Se eliminan middlewares 'permission:*' para evitar dependencia local del alias 'permission'.
    }

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = City::with('state');

        // Search functionality
        if ($request->filled('search')) {
            $search = $request->get('search');
            $query->where(function ($q) use ($search) {
                $q->where('name', 'LIKE', "%{$search}%")
                  ->orWhere('zip_code', 'LIKE', "%{$search}%")
                  ->orWhere('description', 'LIKE', "%{$search}%")
                  ->orWhereHas('state', function ($stateQuery) use ($search) {
                      $stateQuery->where('name', 'LIKE', "%{$search}%")
                                ->orWhere('code', 'LIKE', "%{$search}%");
                  });
            });
        }

        // Filter by status
        if ($request->filled('status')) {
            $query->where('is_active', $request->get('status') === 'active');
        }

        // Filter by state
        if ($request->filled('state_id')) {
            $query->where('state_id', $request->get('state_id'));
        }

        // Order by sort_order and name
        $cities = $query->orderBy('sort_order')
                       ->orderBy('name')
                       ->paginate(15);

        // Add restaurant count for each city
        $cities->each(function ($city) {
            $city->restaurants_count = \App\Models\Restaurant::where('city', $city->name)->count();
        });

        // Get states for filter dropdown
        $states = State::active()->ordered()->get();

        return view('admin.cities.index', compact('cities', 'states'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $states = State::active()->ordered()->get();
        return view('admin.cities.create', compact('states'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'state_id' => 'required|exists:states,id',
            'zip_code' => 'nullable|string|max:20',
            'latitude' => 'nullable|numeric|between:-90,90',
            'longitude' => 'nullable|numeric|between:-180,180',
            'description' => 'nullable|string|max:1000',
            'is_active' => 'boolean',
            'sort_order' => 'nullable|integer|min:0',
        ]);

        // Check if city name already exists in the same state
        $existingCity = City::where('name', $validated['name'])
                           ->where('state_id', $validated['state_id'])
                           ->first();
        
        if ($existingCity) {
            return redirect()->back()
                           ->withInput()
                           ->withErrors(['name' => 'A city with this name already exists in the selected state.']);
        }

        // Set default sort order if not provided
        if (!isset($validated['sort_order'])) {
            $validated['sort_order'] = City::max('sort_order') + 1;
        }

        City::create($validated);

        return redirect()->route('admin.cities.index')
                        ->with('success', 'City created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(City $city)
    {
        $city->load('state');
        
        // Get restaurants in this city
        $restaurants = \App\Models\Restaurant::where('city', $city->name)
                                           ->with(['user'])
                                           ->paginate(10);

        return view('admin.cities.show', compact('city', 'restaurants'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(City $city)
    {
        $city->load('state');
        $states = State::active()->ordered()->get();
        return view('admin.cities.edit', compact('city', 'states'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, City $city)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'state_id' => 'required|exists:states,id',
            'zip_code' => 'nullable|string|max:20',
            'latitude' => 'nullable|numeric|between:-90,90',
            'longitude' => 'nullable|numeric|between:-180,180',
            'description' => 'nullable|string|max:1000',
            'is_active' => 'boolean',
            'sort_order' => 'nullable|integer|min:0',
        ]);

        // Check if city name already exists in the same state (excluding current city)
        $existingCity = City::where('name', $validated['name'])
                           ->where('state_id', $validated['state_id'])
                           ->where('id', '!=', $city->id)
                           ->first();
        
        if ($existingCity) {
            return redirect()->back()
                           ->withInput()
                           ->withErrors(['name' => 'A city with this name already exists in the selected state.']);
        }

        $city->update($validated);

        return redirect()->route('admin.cities.show', $city)
                        ->with('success', 'City updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(City $city)
    {
        // Check if city is being used by restaurants
        $restaurantsCount = \App\Models\Restaurant::where('city', $city->name)->count();
        
        if ($restaurantsCount > 0) {
            return redirect()->route('admin.cities.index')
                           ->with('error', "Cannot delete city '{$city->name}' because it is being used by {$restaurantsCount} restaurant(s).");
        }

        $city->delete();

        return redirect()->route('admin.cities.index')
                        ->with('success', 'City deleted successfully.');
    }

    /**
     * Toggle the active status of the city.
     */
    public function toggle(City $city)
    {
        $city->update(['is_active' => !$city->is_active]);

        $status = $city->is_active ? 'activated' : 'deactivated';
        return redirect()->back()
                        ->with('success', "City '{$city->name}' has been {$status}.");
    }

    /**
     * Get cities by state (AJAX endpoint).
     */
    public function byState(Request $request, $stateId)
    {
        $cities = City::where('state_id', $stateId)
                     ->active()
                     ->ordered()
                     ->get(['id', 'name', 'zip_code']);

        return response()->json($cities);
    }
}
