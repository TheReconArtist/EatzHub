<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\RestaurantType;
use Illuminate\Http\Request;

class RestaurantTypeController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = RestaurantType::query();

        // Search functionality
        if ($request->filled('search')) {
            $search = $request->get('search');
            $query->where(function($q) use ($search) {
                $q->where('name', 'LIKE', "%{$search}%")
                  ->orWhere('description', 'LIKE', "%{$search}%");
            });
        }

        // Filter by status
        if ($request->filled('status')) {
            $query->where('is_active', $request->get('status') === 'active');
        }

        $restaurantTypes = $query->ordered()->paginate(15);

        return view('admin.restaurant-types.index', compact('restaurantTypes'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.restaurant-types.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:restaurant_types,name',
            'description' => 'nullable|string|max:1000',
            'is_active' => 'boolean',
            'sort_order' => 'nullable|integer|min:0'
        ]);

        $validated['is_active'] = $request->has('is_active');
        $validated['sort_order'] = $validated['sort_order'] ?? 0;

        RestaurantType::create($validated);

        return redirect()->route('admin.restaurant-types.index')
            ->with('success', 'Restaurant type created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(RestaurantType $restaurantType)
    {
        $restaurantType->load('restaurants');
        return view('admin.restaurant-types.show', compact('restaurantType'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(RestaurantType $restaurantType)
    {
        return view('admin.restaurant-types.edit', compact('restaurantType'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, RestaurantType $restaurantType)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:restaurant_types,name,' . $restaurantType->id,
            'description' => 'nullable|string|max:1000',
            'is_active' => 'boolean',
            'sort_order' => 'nullable|integer|min:0'
        ]);

        $validated['is_active'] = $request->has('is_active');
        $validated['sort_order'] = $validated['sort_order'] ?? 0;

        $restaurantType->update($validated);

        return redirect()->route('admin.restaurant-types.index')
            ->with('success', 'Restaurant type updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(RestaurantType $restaurantType)
    {
        // Check if there are restaurants using this type
        $restaurantCount = $restaurantType->restaurants()->count();
        
        if ($restaurantCount > 0) {
            return redirect()->back()
                ->with('error', "Cannot delete this restaurant type. It is being used by {$restaurantCount} restaurant(s).");
        }

        $restaurantType->delete();

        return redirect()->route('admin.restaurant-types.index')
            ->with('success', 'Restaurant type deleted successfully.');
    }

    /**
     * Toggle the status of the specified resource.
     */
    public function toggle(RestaurantType $restaurantType)
    {
        $restaurantType->update(['is_active' => !$restaurantType->is_active]);
        
        $status = $restaurantType->is_active ? 'activated' : 'deactivated';
        
        return redirect()->back()
            ->with('success', "Restaurant type {$status} successfully.");
    }
}
