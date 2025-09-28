<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CuisineOrigin;
use Illuminate\Http\Request;

class CuisineOriginController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = CuisineOrigin::query();

        // Search functionality
        if ($request->filled('search')) {
            $search = $request->get('search');
            $query->where(function ($q) use ($search) {
                $q->where('name', 'LIKE', "%{$search}%")
                  ->orWhere('country_code', 'LIKE', "%{$search}%")
                  ->orWhere('description', 'LIKE', "%{$search}%");
            });
        }

        // Filter by status
        if ($request->filled('status')) {
            $query->where('is_active', $request->get('status') === 'active');
        }

        // Order by sort_order and name
        $cuisineOrigins = $query->orderBy('sort_order')
                               ->orderBy('name')
                               ->paginate(15);

        // Add restaurant count for each cuisine origin
        $cuisineOrigins->each(function ($cuisineOrigin) {
            $cuisineOrigin->restaurants_count = $cuisineOrigin->restaurants()->count();
        });

        return view('admin.cuisine-origins.index', compact('cuisineOrigins'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.cuisine-origins.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:cuisine_origins,name',
            'country_code' => 'required|string|max:2',
            'flag_emoji' => 'nullable|string|max:10',
            'description' => 'nullable|string|max:1000',
            'is_active' => 'boolean',
            'sort_order' => 'nullable|integer|min:0',
        ]);

        // Set default sort order if not provided
        if (!isset($validated['sort_order'])) {
            $validated['sort_order'] = CuisineOrigin::max('sort_order') + 1;
        }

        CuisineOrigin::create($validated);

        return redirect()->route('admin.cuisine-origins.index')
                        ->with('success', 'Cuisine origin created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(CuisineOrigin $cuisineOrigin)
    {
        $cuisineOrigin->load('restaurants');
        return view('admin.cuisine-origins.show', compact('cuisineOrigin'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(CuisineOrigin $cuisineOrigin)
    {
        $cuisineOrigin->load('restaurants');
        return view('admin.cuisine-origins.edit', compact('cuisineOrigin'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, CuisineOrigin $cuisineOrigin)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:cuisine_origins,name,' . $cuisineOrigin->id,
            'country_code' => 'required|string|max:2',
            'flag_emoji' => 'nullable|string|max:10',
            'description' => 'nullable|string|max:1000',
            'is_active' => 'boolean',
            'sort_order' => 'nullable|integer|min:0',
        ]);

        $cuisineOrigin->update($validated);

        return redirect()->route('admin.cuisine-origins.show', $cuisineOrigin)
                        ->with('success', 'Cuisine origin updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(CuisineOrigin $cuisineOrigin)
    {
        // Check if cuisine origin is being used by restaurants
        $restaurantsCount = $cuisineOrigin->restaurants()->count();
        
        if ($restaurantsCount > 0) {
            return redirect()->route('admin.cuisine-origins.index')
                           ->with('error', "Cannot delete cuisine origin '{$cuisineOrigin->name}' because it is being used by {$restaurantsCount} restaurant(s).");
        }

        $cuisineOrigin->delete();

        return redirect()->route('admin.cuisine-origins.index')
                        ->with('success', 'Cuisine origin deleted successfully.');
    }

    /**
     * Toggle the active status of the cuisine origin.
     */
    public function toggle(CuisineOrigin $cuisineOrigin)
    {
        $cuisineOrigin->update(['is_active' => !$cuisineOrigin->is_active]);

        $status = $cuisineOrigin->is_active ? 'activated' : 'deactivated';
        return redirect()->back()
                        ->with('success', "Cuisine origin '{$cuisineOrigin->name}' has been {$status}.");
    }
}
