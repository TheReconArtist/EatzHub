<?php

namespace App\Http\Controllers\Restaurant;

use App\Http\Controllers\Controller;
use App\Models\MenuTemplate;
use App\Models\MenuTemplateItem;
use App\Models\Category;
use App\Models\Restaurant;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class MenuTemplateEditorController extends Controller
{
    /**
     * Show the form for creating a new menu template.
     */
    public function create()
    {
        $restaurant = Restaurant::where('user_id', Auth::id())->first();
        
        if (!$restaurant) {
            return redirect()->route('home')->with('error', 'You do not have a restaurant associated with your account.');
        }

        $cuisineTypes = MenuTemplate::getCuisineTypes();
        $restaurantTypes = MenuTemplate::getRestaurantTypes();
        $categories = Category::orderBy('name')->get();

        return view('restaurant.menu-templates.create', compact(
            'restaurant',
            'cuisineTypes', 
            'restaurantTypes', 
            'categories'
        ));
    }

    /**
     * Store a newly created menu template.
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

        try {
            DB::beginTransaction();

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
            
            DB::commit();

            return redirect()->route('restaurant.menu-templates.edit', $template)
                           ->with('success', 'Menu template created successfully. You can now add items to your template.');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withInput()->withErrors(['error' => 'Error creating template: ' . $e->getMessage()]);
        }
    }

    /**
     * Show the editor for the specified menu template.
     */
    public function edit(MenuTemplate $menuTemplate)
    {
        $restaurant = Restaurant::where('user_id', Auth::id())->first();
        
        if (!$restaurant) {
            return redirect()->route('home')->with('error', 'You do not have a restaurant associated with your account.');
        }

        $menuTemplate->load(['items.category']);
        $itemsByCategory = $menuTemplate->getItemsByCategory();
        
        $cuisineTypes = MenuTemplate::getCuisineTypes();
        $restaurantTypes = MenuTemplate::getRestaurantTypes();
        $categories = Category::orderBy('name')->get();

        return view('restaurant.menu-templates.edit', compact(
            'menuTemplate',
            'itemsByCategory', 
            'cuisineTypes', 
            'restaurantTypes', 
            'categories',
            'restaurant'
        ));
    }

    /**
     * Update the specified menu template.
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

        try {
            DB::beginTransaction();

            $menuTemplate->name = $request->name;
            $menuTemplate->description = $request->description;
            $menuTemplate->cuisine_type = $request->cuisine_type;
            $menuTemplate->restaurant_type = $request->restaurant_type;
            $menuTemplate->estimated_setup_cost = $request->estimated_setup_cost;
            $menuTemplate->setup_notes = $request->setup_notes;
            $menuTemplate->is_active = $request->boolean('is_active', true);
            $menuTemplate->is_featured = $request->boolean('is_featured', false);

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
            
            DB::commit();

            return back()->with('success', 'Menu template updated successfully.');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withInput()->withErrors(['error' => 'Error updating template: ' . $e->getMessage()]);
        }
    }

    /**
     * Duplicate the specified menu template.
     */
    public function duplicate(MenuTemplate $menuTemplate)
    {
        try {
            DB::beginTransaction();

            $newTemplate = $menuTemplate->replicate();
            $newTemplate->name = $menuTemplate->name . ' (Copy)';
            $newTemplate->usage_count = 0;
            $newTemplate->is_featured = false;
            $newTemplate->save();

            // Duplicate all items
            foreach ($menuTemplate->items as $item) {
                $newItem = $item->replicate();
                $newItem->menu_template_id = $newTemplate->id;
                $newItem->save();
            }

            DB::commit();

            return redirect()->route('restaurant.menu-templates.edit', $newTemplate)
                           ->with('success', 'Menu template duplicated successfully.');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withErrors(['error' => 'Error duplicating template: ' . $e->getMessage()]);
        }
    }

    /**
     * Add a new item to the menu template.
     */
    public function addItem(Request $request, MenuTemplate $menuTemplate)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'category_id' => 'required|exists:categories,id',
            'suggested_price' => 'required|regex:/^\d+\.\d{2}$/|min:0',
            'min_price' => 'nullable|regex:/^\d+\.\d{2}$/|min:0',
            'max_price' => 'nullable|regex:/^\d+\.\d{2}$/|min:0',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:5120',
            'ingredients' => 'nullable|string',
            'preparation_notes' => 'nullable|string',
            'popularity_score' => 'nullable|integer|min:0|max:100',
            'is_signature' => 'boolean',
            'is_optional' => 'boolean',
            'suggested_options' => 'nullable|string',
        ]);

        try {
            DB::beginTransaction();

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
            $item->is_signature = $request->boolean('is_signature', false);
            $item->is_optional = $request->boolean('is_optional', true);
            
            // Get the highest sort order for this category
            $maxOrder = MenuTemplateItem::where('menu_template_id', $menuTemplate->id)
                                      ->where('category_id', $request->category_id)
                                      ->max('sort_order');
            $item->sort_order = ($maxOrder ?? 0) + 1;

            // Handle ingredients
            if ($request->filled('ingredients')) {
                $ingredients = array_map('trim', explode(',', $request->ingredients));
                $item->ingredients = $ingredients;
            }

            // Handle suggested options
            if ($request->filled('suggested_options')) {
                $options = array_map('trim', explode(',', $request->suggested_options));
                $item->suggested_options = $options;
            }

            // Handle image upload
            if ($request->hasFile('image')) {
                $imagePath = $request->file('image')->store('menu-template-items', 'public');
                $item->image = $imagePath;
            }

            $item->save();
            
            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Item added successfully.',
                'item' => $item->load('category')
            ]);

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Error adding item: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Update the specified menu template item.
     */
    public function updateItem(Request $request, MenuTemplate $menuTemplate, MenuTemplateItem $item)
    {
        // Log incoming request for debugging
        \Log::info('UpdateItem request received', [
            'template_id' => $menuTemplate->id,
            'item_id' => $item->id,
            'request_data' => $request->all()
        ]);

        // Verify the item belongs to this template
        if ($item->menu_template_id !== $menuTemplate->id) {
            return response()->json([
                'success' => false,
                'message' => 'Item does not belong to this template.'
            ], 403);
        }

        try {
            $request->validate([
                'name' => 'required|string|max:255',
                'description' => 'nullable|string',
                'category_id' => 'required|exists:categories,id',
                'suggested_price' => 'required|regex:/^\d+\.\d{2}$/|min:0',
                'min_price' => 'nullable|regex:/^\d+\.\d{2}$/|min:0',
                'max_price' => 'nullable|regex:/^\d+\.\d{2}$/|min:0',
                'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:5120',
                'ingredients' => 'nullable|string',
                'preparation_notes' => 'nullable|string',
                'popularity_score' => 'nullable|integer|min:0|max:100',
                'is_signature' => 'nullable|boolean',
                'is_optional' => 'nullable|boolean',
                'suggested_options' => 'nullable|string',
            ]);
        } catch (\Illuminate\Validation\ValidationException $e) {
            \Log::error('Validation failed', ['errors' => $e->errors()]);
            return response()->json([
                'success' => false,
                'message' => 'Validation error: ' . implode(', ', $e->errors()),
                'errors' => $e->errors()
            ], 422);
        }

        try {
            DB::beginTransaction();

            $item->category_id = $request->category_id;
            $item->name = $request->name;
            $item->description = $request->description;
            $item->suggested_price = $request->suggested_price;
            $item->min_price = $request->min_price;
            $item->max_price = $request->max_price;
            $item->preparation_notes = $request->preparation_notes;
            $item->popularity_score = $request->popularity_score ?? 50;
            $item->is_signature = $request->boolean('is_signature', false);
            $item->is_optional = $request->boolean('is_optional', true);

            // Handle ingredients
            if ($request->filled('ingredients')) {
                $ingredients = array_map('trim', explode(',', $request->ingredients));
                $item->ingredients = $ingredients;
            } else {
                $item->ingredients = null;
            }

            // Handle suggested options
            if ($request->filled('suggested_options')) {
                $options = array_map('trim', explode(',', $request->suggested_options));
                $item->suggested_options = $options;
            } else {
                $item->suggested_options = null;
            }

            // Handle image upload
            if ($request->hasFile('image')) {
                // Delete old image
                if ($item->image) {
                    Storage::disk('public')->delete($item->image);
                }
                
                $imagePath = $request->file('image')->store('menu-template-items', 'public');
                $item->image = $imagePath;
            }

            $item->save();
            
            DB::commit();

            \Log::info('Item updated successfully', ['item_id' => $item->id]);

            return response()->json([
                'success' => true,
                'message' => 'Item updated successfully.',
                'item' => $item->load('category')
            ]);

        } catch (\Exception $e) {
            DB::rollBack();
            \Log::error('Error updating item', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            
            return response()->json([
                'success' => false,
                'message' => 'Error updating item: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Remove the specified menu template item.
     */
    public function deleteItem(MenuTemplate $menuTemplate, MenuTemplateItem $item)
    {
        // Verify the item belongs to this template
        if ($item->menu_template_id !== $menuTemplate->id) {
            return response()->json([
                'success' => false,
                'message' => 'Item does not belong to this template.'
            ], 403);
        }

        try {
            DB::beginTransaction();

            // Delete image if exists
            if ($item->image) {
                Storage::disk('public')->delete($item->image);
            }

            $item->delete();
            
            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Item deleted successfully.'
            ]);

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Error deleting item: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Reorder menu template items.
     */
    public function reorderItems(Request $request, MenuTemplate $menuTemplate)
    {
        $request->validate([
            'items' => 'required|array',
            'items.*.id' => 'required|integer|exists:menu_template_items,id',
            'items.*.sort_order' => 'required|integer|min:0',
        ]);

        try {
            DB::beginTransaction();

            foreach ($request->items as $itemData) {
                $item = MenuTemplateItem::where('id', $itemData['id'])
                                      ->where('menu_template_id', $menuTemplate->id)
                                      ->first();
                
                if ($item) {
                    $item->sort_order = $itemData['sort_order'];
                    $item->save();
                }
            }
            
            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Items reordered successfully.'
            ]);

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Error reordering items: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get the specified menu template item for editing.
     */
    public function getItem(MenuTemplate $menuTemplate, MenuTemplateItem $item)
    {
        // Verify the item belongs to this template
        if ($item->menu_template_id !== $menuTemplate->id) {
            return response()->json([
                'success' => false,
                'message' => 'Item does not belong to this template.'
            ], 403);
        }

        return response()->json([
            'success' => true,
            'item' => [
                'id' => $item->id,
                'name' => $item->name,
                'description' => $item->description,
                'category_id' => $item->category_id,
                'suggested_price' => $item->suggested_price,
                'min_price' => $item->min_price,
                'max_price' => $item->max_price,
                'ingredients' => $item->ingredients,
                'preparation_notes' => $item->preparation_notes,
                'popularity_score' => $item->popularity_score,
                'is_signature' => $item->is_signature,
                'is_optional' => $item->is_optional,
                'suggested_options' => $item->suggested_options,
                'image' => $item->image ? asset('storage/' . $item->image) : null,
            ]
        ]);
    }
} 