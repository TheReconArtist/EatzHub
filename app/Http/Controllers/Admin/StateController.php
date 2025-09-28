<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\State;
use Illuminate\Http\Request;

class StateController extends Controller
{
    public function __construct()
    {
        // Nota: El acceso ya está protegido por el grupo de rutas admin con 'role:admin'.
        // Para evitar dependencias a alias externos de permisos en entornos locales,
        // no aplicamos middlewares 'permission:*' aquí.
    }

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = State::query();

        // Search functionality
        if ($request->filled('search')) {
            $search = $request->get('search');
            $query->where(function ($q) use ($search) {
                $q->where('name', 'LIKE', "%{$search}%")
                  ->orWhere('code', 'LIKE', "%{$search}%")
                  ->orWhere('description', 'LIKE', "%{$search}%");
            });
        }

        // Filter by status
        if ($request->filled('status')) {
            $query->where('is_active', $request->get('status') === 'active');
        }

        // Filter by country
        if ($request->filled('country')) {
            $query->where('country', $request->get('country'));
        }

        // Order by sort_order and name
        $states = $query->orderBy('sort_order')
                       ->orderBy('name')
                       ->paginate(15);

        // Work with the underlying collection to avoid calling collection methods on paginator
        $statesCollection = $states->getCollection();

        // Add related counts to each state item in the current page
        $statesCollection->each(function ($state) {
            $state->restaurants_count = \App\Models\Restaurant::where('state', $state->name)->count();
            $state->cities_count = $state->cities()->count();
        });

        // Calculate page-level stats (for the items shown on the current page)
        $activeOnPage = $statesCollection->where('is_active', true)->count();
        $totalRestaurantsOnPage = $statesCollection->sum('restaurants_count');
        $totalCitiesOnPage = $statesCollection->sum('cities_count');

        // Get available countries for filter
        $countries = State::distinct()->pluck('country')->sort();

        return view('admin.states.index', [
            'states' => $states,
            'countries' => $countries,
            'activeOnPage' => $activeOnPage,
            'totalRestaurantsOnPage' => $totalRestaurantsOnPage,
            'totalCitiesOnPage' => $totalCitiesOnPage,
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.states.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:states,name',
            'code' => 'required|string|max:10|unique:states,code',
            'country' => 'required|string|max:255',
            'description' => 'nullable|string|max:1000',
            'is_active' => 'boolean',
            'sort_order' => 'nullable|integer|min:0',
        ]);

        // Set default sort order if not provided
        if (!isset($validated['sort_order'])) {
            $validated['sort_order'] = State::max('sort_order') + 1;
        }

        State::create($validated);

        return redirect()->route('admin.states.index')
                        ->with('success', 'State created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(State $state)
    {
        // Get restaurants in this state
        $restaurants = \App\Models\Restaurant::where('state', $state->name)
                                           ->with(['user'])
                                           ->paginate(10);

        // Get cities in this state
        $cities = $state->cities()->paginate(10, ['*'], 'cities_page');

        return view('admin.states.show', compact('state', 'restaurants', 'cities'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(State $state)
    {
        return view('admin.states.edit', compact('state'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, State $state)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:states,name,' . $state->id,
            'code' => 'required|string|max:10|unique:states,code,' . $state->id,
            'country' => 'required|string|max:255',
            'description' => 'nullable|string|max:1000',
            'is_active' => 'boolean',
            'sort_order' => 'nullable|integer|min:0',
        ]);

        $state->update($validated);

        return redirect()->route('admin.states.show', $state)
                        ->with('success', 'State updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(State $state)
    {
        // Check if state is being used by restaurants
        $restaurantsCount = \App\Models\Restaurant::where('state', $state->name)->count();
        
        if ($restaurantsCount > 0) {
            return redirect()->route('admin.states.index')
                           ->with('error', "Cannot delete state '{$state->name}' because it is being used by {$restaurantsCount} restaurant(s).");
        }

        // Check if state has cities
        $citiesCount = $state->cities()->count();
        
        if ($citiesCount > 0) {
            return redirect()->route('admin.states.index')
                           ->with('error', "Cannot delete state '{$state->name}' because it has {$citiesCount} cities associated.");
        }

        $state->delete();

        return redirect()->route('admin.states.index')
                        ->with('success', 'State deleted successfully.');
    }

    /**
     * Toggle the active status of the state.
     */
    public function toggle(State $state)
    {
        $state->update(['is_active' => !$state->is_active]);

        $status = $state->is_active ? 'activated' : 'deactivated';
        return redirect()->back()
                        ->with('success', "State '{$state->name}' has been {$status}.");
    }
}
