<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\MenuTemplate;
use App\Models\MenuTemplateItem;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class MenuTemplateController extends Controller
{
    /**
     * Display a listing of the menu templates.
     */
    public function index(Request $request)
    {
        $query = MenuTemplate::query();

        // Apply filters
        if ($request->filled('cuisine_type')) {
            $query->byCuisineType($request->cuisine_type);
        }

        if ($request->filled('restaurant_type')) {
            $query->byRestaurantType($request->restaurant_type);
        }

        if ($request->filled('search')) {
            $query->where('name', 'like', '%' . $request->search . '%');
        }

        // Order by featured first, then by popularity
        $templates = $query->orderBy('is_featured', 'desc')
                          ->orderBy('usage_count', 'desc')
                          ->orderBy('created_at', 'desc')
                          ->paginate(12);

        $cuisineTypes = MenuTemplate::getCuisineTypes();
        $restaurantTypes = MenuTemplate::getRestaurantTypes();

        return view('admin.menu-templates.index', compact('templates', 'cuisineTypes', 'restaurantTypes'));
    }

    /**
     * Show the form for creating a new menu template.
     */
    public function create()
    {
        $cuisineTypes = MenuTemplate::getCuisineTypes();
        $restaurantTypes = MenuTemplate::getRestaurantTypes();
        $categories = Category::all();

        return view('admin.menu-templates.create', compact('cuisineTypes', 'restaurantTypes', 'categories'));
    }

    /**
     * Store a newly created menu template in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'cuisine_type' => 'nullable|string|max:255',
            'restaurant_type' => 'nullable|string|max:255',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:5120',
            'tags' => 'nullable|string',
            'estimated_setup_cost' => 'nullable|numeric|min:0',
            'setup_notes' => 'nullable|string',
            'is_active' => 'boolean',
            'is_featured' => 'boolean',
        ]);

        $template = new MenuTemplate();
        $template->name = $request->name;
        $template->description = $request->description;
        $template->cuisine_type = $request->cuisine_type;
        $template->restaurant_type = $request->restaurant_type;
        $template->estimated_setup_cost = $request->estimated_setup_cost;
        $template->setup_notes = $request->setup_notes;
        $template->is_active = $request->boolean('is_active', true);
        $template->is_featured = $request->boolean('is_featured', false);

        // Handle tags
        if ($request->filled('tags')) {
            $template->tags = array_map('trim', explode(',', $request->tags));
        }

        // Handle image upload
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('menu-templates', 'public');
            $template->image = $imagePath;
        }

        $template->save();

        return redirect()->route('admin.menu-templates.show', $template)
                        ->with('success', 'Menu template created successfully.');
    }

    /**
     * Display the specified menu template.
     */
    public function show(MenuTemplate $menuTemplate)
    {
        $menuTemplate->load(['items.category']);
        $itemsByCategory = $menuTemplate->getItemsByCategory();

        return view('admin.menu-templates.show', compact('menuTemplate', 'itemsByCategory'));
    }

    /**
     * Show the form for editing the specified menu template.
     */
    public function edit(MenuTemplate $menuTemplate)
    {
        $cuisineTypes = MenuTemplate::getCuisineTypes();
        $restaurantTypes = MenuTemplate::getRestaurantTypes();
        $categories = Category::all();

        return view('admin.menu-templates.edit', compact('menuTemplate', 'cuisineTypes', 'restaurantTypes', 'categories'));
    }

    /**
     * Update the specified menu template in storage.
     */
    public function update(Request $request, MenuTemplate $menuTemplate)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'cuisine_type' => 'nullable|string|max:255',
            'restaurant_type' => 'nullable|string|max:255',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:5120',
            'tags' => 'nullable|string',
            'estimated_setup_cost' => 'nullable|numeric|min:0',
            'setup_notes' => 'nullable|string',
            'is_active' => 'boolean',
            'is_featured' => 'boolean',
        ]);

        $menuTemplate->name = $request->name;
        $menuTemplate->description = $request->description;
        $menuTemplate->cuisine_type = $request->cuisine_type;
        $menuTemplate->restaurant_type = $request->restaurant_type;
        $menuTemplate->estimated_setup_cost = $request->estimated_setup_cost;
        $menuTemplate->setup_notes = $request->setup_notes;
        $menuTemplate->is_active = $request->boolean('is_active');
        $menuTemplate->is_featured = $request->boolean('is_featured');

        // Handle tags
        if ($request->filled('tags')) {
            $menuTemplate->tags = array_map('trim', explode(',', $request->tags));
        } else {
            $menuTemplate->tags = null;
        }

        // Handle image upload
        if ($request->hasFile('image')) {
            // Delete old image
            if ($menuTemplate->image) {
                Storage::disk('public')->delete($menuTemplate->image);
            }
            
            $imagePath = $request->file('image')->store('menu-templates', 'public');
            $menuTemplate->image = $imagePath;
        }

        $menuTemplate->save();

        return redirect()->route('admin.menu-templates.show', $menuTemplate)
                        ->with('success', 'Menu template updated successfully.');
    }

    /**
     * Remove the specified menu template from storage.
     */
    public function destroy(MenuTemplate $menuTemplate)
    {
        // Delete image if exists
        if ($menuTemplate->image) {
            Storage::disk('public')->delete($menuTemplate->image);
        }

        $menuTemplate->delete();

        return redirect()->route('admin.menu-templates.index')
                        ->with('success', 'Menu template deleted successfully.');
    }

    /**
     * Add an item to the menu template.
     */
    public function addItem(Request $request, MenuTemplate $menuTemplate)
    {
        $request->validate([
            'category_id' => 'required|exists:categories,id',
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'suggested_price' => 'required|numeric|min:0',
            'min_price' => 'nullable|numeric|min:0',
            'max_price' => 'nullable|numeric|min:0',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:5120',
            'ingredients' => 'nullable|string',
            'preparation_notes' => 'nullable|string',
            'popularity_score' => 'nullable|integer|between:0,100',
            'is_signature' => 'boolean',
            'is_optional' => 'boolean',
        ]);

        $item = new MenuTemplateItem();
        $item->menu_template_id = $menuTemplate->id;
        $item->category_id = $request->category_id;
        $item->name = $request->name;
        $item->description = $request->description;
        $item->suggested_price = $request->suggested_price;
        $item->min_price = $request->min_price;
        $item->max_price = $request->max_price;
        $item->preparation_notes = $request->preparation_notes;
        $item->popularity_score = $request->popularity_score ?? 50;
        $item->is_signature = $request->boolean('is_signature');
        $item->is_optional = $request->boolean('is_optional');

        // Handle ingredients
        if ($request->filled('ingredients')) {
            $item->ingredients = array_map('trim', explode(',', $request->ingredients));
        }

        // Handle image upload
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('menu-template-items', 'public');
            $item->image = $imagePath;
        }

        // Set sort order
        $item->sort_order = $menuTemplate->items()->where('category_id', $request->category_id)->max('sort_order') + 1;

        $item->save();

        return redirect()->route('admin.menu-templates.show', $menuTemplate)
                        ->with('success', 'Item added to template successfully.');
    }

    /**
     * Toggle template active status.
     */
    public function toggleStatus(MenuTemplate $menuTemplate)
    {
        $menuTemplate->is_active = !$menuTemplate->is_active;
        $menuTemplate->save();

        $status = $menuTemplate->is_active ? 'activated' : 'deactivated';
        
        return response()->json([
            'success' => true,
            'message' => "Template {$status} successfully.",
            'is_active' => $menuTemplate->is_active
        ]);
    }

    /**
     * Toggle template featured status.
     */
    public function toggleFeatured(MenuTemplate $menuTemplate)
    {
        $menuTemplate->is_featured = !$menuTemplate->is_featured;
        $menuTemplate->save();

        $status = $menuTemplate->is_featured ? 'featured' : 'unfeatured';
        
        return response()->json([
            'success' => true,
            'message' => "Template {$status} successfully.",
            'is_featured' => $menuTemplate->is_featured
        ]);
    }

    /**
     * Clone/duplicate a menu template.
     */
    public function clone(MenuTemplate $menuTemplate)
    {
        $newTemplate = $menuTemplate->replicate();
        $newTemplate->name = $menuTemplate->name . ' (Copy)';
        $newTemplate->usage_count = 0;
        $newTemplate->is_featured = false;
        $newTemplate->save();

        // Clone all items
        foreach ($menuTemplate->items as $item) {
            $newItem = $item->replicate();
            $newItem->menu_template_id = $newTemplate->id;
            $newItem->save();
        }

        return redirect()->route('admin.menu-templates.show', $newTemplate)
                        ->with('success', 'Template cloned successfully.');
    }
}
