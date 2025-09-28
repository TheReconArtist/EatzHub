<?php

namespace App\Http\Controllers\Restaurant;

use App\Http\Controllers\Controller;
use App\Models\MenuTemplate;
use App\Models\Restaurant;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class MenuTemplateController extends Controller
{
    /**
     * Display a listing of available menu templates.
     */
    public function index(Request $request)
    {
        $restaurant = Restaurant::where('user_id', Auth::id())->first();
        
        if (!$restaurant) {
            return redirect()->route('home')->with('error', 'You do not have a restaurant associated with your account.');
        }

        $query = MenuTemplate::active();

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
        $templates = $query->featured()
                          ->popular()
                          ->with(['items'])
                          ->paginate(9);

        // Get all templates for filters
        $allTemplates = MenuTemplate::active()->get();
        $featuredTemplates = $allTemplates->where('is_featured', true)->take(3);

        $cuisineTypes = MenuTemplate::getCuisineTypes();
        $restaurantTypes = MenuTemplate::getRestaurantTypes();

        return view('restaurant.menu-templates.index', compact(
            'templates', 
            'featuredTemplates',
            'cuisineTypes', 
            'restaurantTypes', 
            'restaurant'
        ));
    }

    /**
     * Display the specified menu template.
     */
    public function show(MenuTemplate $menuTemplate)
    {
        $restaurant = Restaurant::where('user_id', Auth::id())->first();
        
        if (!$restaurant) {
            return redirect()->route('home')->with('error', 'You do not have a restaurant associated with your account.');
        }

        if (!$menuTemplate->isAvailable()) {
            return redirect()->route('restaurant.menu-templates.index')
                           ->with('error', 'This template is not available.');
        }

        $menuTemplate->load(['items.category']);
        $itemsByCategory = $menuTemplate->getItemsByCategory();

        return view('restaurant.menu-templates.show', compact('menuTemplate', 'itemsByCategory', 'restaurant'));
    }

    /**
     * Apply the template to the restaurant's menu.
     */
    public function apply(Request $request, MenuTemplate $menuTemplate)
    {
        $restaurant = Restaurant::where('user_id', Auth::id())->first();
        
        if (!$restaurant) {
            return redirect()->route('home')->with('error', 'You do not have a restaurant associated with your account.');
        }

        if (!$menuTemplate->isAvailable()) {
            return redirect()->route('restaurant.menu-templates.index')
                           ->with('error', 'This template is not available.');
        }

        $request->validate([
            'selected_items' => 'nullable|array',
            'selected_items.*' => 'exists:menu_template_items,id',
            'price_adjustments' => 'nullable|array',
            'price_adjustments.*' => 'numeric|min:0',
            'replace_existing' => 'boolean',
        ]);

        try {
            DB::beginTransaction();

            // Optionally clear existing menu
            if ($request->boolean('replace_existing')) {
                Product::where('restaurant_id', $restaurant->id)->delete();
            }

            $selectedItems = $request->input('selected_items', []);
            $priceAdjustments = $request->input('price_adjustments', []);
            $createdProducts = 0;

            // If no items selected, use all required items
            if (empty($selectedItems)) {
                $selectedItems = $menuTemplate->items()->required()->pluck('id')->toArray();
            }

            foreach ($menuTemplate->items()->whereIn('id', $selectedItems)->get() as $templateItem) {
                // Check if product already exists
                $existingProduct = Product::where('restaurant_id', $restaurant->id)
                                         ->where('name', $templateItem->name)
                                         ->first();

                if ($existingProduct && !$request->boolean('replace_existing')) {
                    continue; // Skip if product exists and not replacing
                }

                // Convert template item to product
                $productData = $templateItem->toProduct($restaurant->id);

                // Apply price adjustments if provided
                if (isset($priceAdjustments[$templateItem->id])) {
                    $productData['price'] = $priceAdjustments[$templateItem->id];
                }

                // Create or update product
                if ($existingProduct && $request->boolean('replace_existing')) {
                    $existingProduct->update($productData);
                } else {
                    Product::create($productData);
                    $createdProducts++;
                }
            }

            // Increment template usage count
            $menuTemplate->incrementUsage();

            DB::commit();

            $message = $createdProducts > 0 
                ? "Template applied successfully! {$createdProducts} products added to your menu."
                : "Template applied successfully! Your existing products were updated.";

            return redirect()->route('restaurant.menu')
                           ->with('success', $message);

        } catch (\Exception $e) {
            DB::rollBack();
            
            return redirect()->back()
                           ->with('error', 'Failed to apply template. Please try again.');
        }
    }

    /**
     * Preview template application without saving.
     */
    public function preview(MenuTemplate $menuTemplate)
    {
        $restaurant = Restaurant::where('user_id', Auth::id())->first();
        
        if (!$restaurant) {
            return redirect()->route('home')->with('error', 'You do not have a restaurant associated with your account.');
        }

        if (!$menuTemplate->isAvailable()) {
            return redirect()->route('restaurant.menu-templates.index')
                           ->with('error', 'This template is not available.');
        }

        $menuTemplate->load(['items.category']);
        $itemsByCategory = $menuTemplate->getItemsByCategory();

        // Check which items already exist in restaurant's menu
        $existingProducts = Product::where('restaurant_id', $restaurant->id)
                                  ->pluck('name')
                                  ->toArray();

        return view('restaurant.menu-templates.preview', compact(
            'menuTemplate', 
            'itemsByCategory', 
            'restaurant',
            'existingProducts'
        ));
    }

    /**
     * Get template items via AJAX for dynamic preview.
     */
    public function getItems(MenuTemplate $menuTemplate)
    {
        if (!$menuTemplate->isAvailable()) {
            return response()->json(['error' => 'Template not available'], 404);
        }

        $items = $menuTemplate->items()->with('category')->ordered()->get();

        return response()->json([
            'template' => [
                'id' => $menuTemplate->id,
                'name' => $menuTemplate->name,
                'description' => $menuTemplate->description,
                'total_items' => $menuTemplate->total_items,
                'signature_items_count' => $menuTemplate->signature_items_count,
                'price_range' => $menuTemplate->price_range,
            ],
            'items' => $items->map(function ($item) {
                return [
                    'id' => $item->id,
                    'name' => $item->name,
                    'description' => $item->description,
                    'suggested_price' => $item->suggested_price,
                    'price_range' => $item->price_range,
                    'category' => $item->category->name,
                    'popularity_level' => $item->popularity_level,
                    'is_signature' => $item->is_signature,
                    'is_optional' => $item->is_optional,
                    'formatted_ingredients' => $item->formatted_ingredients,
                ];
            }),
            'items_by_category' => $items->groupBy('category.name')
        ]);
    }

    /**
     * Get recommended templates based on restaurant type.
     */
    public function recommended()
    {
        $restaurant = Restaurant::where('user_id', Auth::id())->first();
        
        if (!$restaurant) {
            return response()->json(['error' => 'Restaurant not found'], 404);
        }

        // Get templates based on restaurant category or type
        $recommendedTemplates = MenuTemplate::active()
                                           ->featured()
                                           ->limit(6)
                                           ->get();

        return response()->json([
            'templates' => $recommendedTemplates->map(function ($template) {
                return [
                    'id' => $template->id,
                    'name' => $template->name,
                    'description' => $template->description,
                    'cuisine_type' => $template->cuisine_type,
                    'restaurant_type' => $template->restaurant_type,
                    'total_items' => $template->total_items,
                    'usage_count' => $template->usage_count,
                    'estimated_setup_cost' => $template->estimated_setup_cost,
                    'image' => $template->image ? asset('storage/' . $template->image) : null,
                ];
            })
        ]);
    }
}
