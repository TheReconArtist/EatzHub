<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CuisineType;
use Illuminate\Http\Request;

class CuisineTypeController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = CuisineType::query();

        // Search functionality
        if ($request->filled('search')) {
            $search = $request->get('search');
            $query->where(function ($q) use ($search) {
                $q->where('name', 'LIKE', "%{$search}%")
                  ->orWhere('description', 'LIKE', "%{$search}%");
            });
        }

        // Filter by status
        if ($request->filled('status')) {
            $query->where('is_active', $request->get('status') === 'active');
        }

        // Order by sort_order and name
        $cuisineTypes = $query->orderBy('sort_order')
                             ->orderBy('name')
                             ->paginate(15);

        // Add restaurant count for each cuisine type
        $cuisineTypes->each(function ($cuisineType) {
            $cuisineType->restaurants_count = \App\Models\Restaurant::where('cuisine_type', 'LIKE', '%' . $cuisineType->name . '%')->count();
        });

        return view('admin.cuisine-types.index', compact('cuisineTypes'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.cuisine-types.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:cuisine_types,name',
            'description' => 'nullable|string|max:1000',
            'color' => 'nullable|string|max:7',
            'is_active' => 'boolean',
            'sort_order' => 'nullable|integer|min:0',
        ]);

        // Set default sort order if not provided
        if (!isset($validated['sort_order'])) {
            $validated['sort_order'] = CuisineType::max('sort_order') + 1;
        }

        CuisineType::create($validated);

        return redirect()->route('admin.cuisine-types.index')
                        ->with('success', 'Cuisine type created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(CuisineType $cuisineType)
    {
        // Get restaurants that have this cuisine type
        $restaurants = \App\Models\Restaurant::where('cuisine_type', 'LIKE', '%' . $cuisineType->name . '%')
                                           ->with(['user'])
                                           ->paginate(10);

        return view('admin.cuisine-types.show', compact('cuisineType', 'restaurants'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(CuisineType $cuisineType)
    {
        return view('admin.cuisine-types.edit', compact('cuisineType'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, CuisineType $cuisineType)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:cuisine_types,name,' . $cuisineType->id,
            'description' => 'nullable|string|max:1000',
            'color' => 'nullable|string|max:7',
            'is_active' => 'boolean',
            'sort_order' => 'nullable|integer|min:0',
        ]);

        $cuisineType->update($validated);

        return redirect()->route('admin.cuisine-types.show', $cuisineType)
                        ->with('success', 'Cuisine type updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(CuisineType $cuisineType)
    {
        // Check if cuisine type is being used by restaurants
        $restaurantsCount = \App\Models\Restaurant::where('cuisine_type', 'LIKE', '%' . $cuisineType->name . '%')->count();
        
        if ($restaurantsCount > 0) {
            return redirect()->route('admin.cuisine-types.index')
                           ->with('error', "Cannot delete cuisine type '{$cuisineType->name}' because it is being used by {$restaurantsCount} restaurant(s).");
        }

        $cuisineType->delete();

        return redirect()->route('admin.cuisine-types.index')
                        ->with('success', 'Cuisine type deleted successfully.');
    }

    /**
     * Toggle the active status of the cuisine type.
     */
    public function toggle(CuisineType $cuisineType)
    {
        $cuisineType->update(['is_active' => !$cuisineType->is_active]);

        $status = $cuisineType->is_active ? 'activated' : 'deactivated';
        return redirect()->back()
                        ->with('success', "Cuisine type '{$cuisineType->name}' has been {$status}.");
    }
}
