<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Restaurant;
use App\Models\Product;
use App\Models\Category;
use App\Models\ProductOption;
use App\Models\CustomizationGroup;
use App\Models\Ingredient;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class RestaurantMenuController extends Controller
{
    /**
     * Display the restaurant menu management interface
     */
    public function index(Restaurant $restaurant)
    {
        // Get all products grouped by category for this restaurant
        $products = Product::where('restaurant_id', $restaurant->id)
            ->with(['category', 'productOptions.optionValues', 'customizationGroups.ingredients'])
            ->orderBy('category_id')
            ->orderBy('name')
            ->get();

        $groupedProducts = $products->groupBy('category.name');
        
        // Get available categories
        $categories = Category::orderBy('name')->get();
        
        return view('admin.restaurants.menu.index', compact('restaurant', 'groupedProducts', 'categories'));
    }

    /**
     * Show the form for creating a new product for the restaurant
     */
    public function createProduct(Restaurant $restaurant)
    {
        $categories = Category::orderBy('name')->get();
        
        return view('admin.restaurants.menu.create-product', compact('restaurant', 'categories'));
    }

    /**
     * Store a newly created product for the restaurant
     */
    public function storeProduct(Request $request, Restaurant $restaurant)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'category_id' => 'required|exists:categories,id',
            'price' => 'required|numeric|min:0',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'is_available' => 'boolean',
            'is_featured' => 'boolean',
            'preparation_time' => 'nullable|integer|min:1',
            'allergens' => 'nullable|string',
            'ingredients' => 'nullable|string',
            'nutritional_info' => 'nullable|string',
        ]);

        $validated['restaurant_id'] = $restaurant->id;
        $validated['is_available'] = $request->has('is_available');
        $validated['is_featured'] = $request->has('is_featured');

        // Convert comma-separated strings to arrays for JSON fields
        if (isset($validated['allergens'])) {
            $validated['allergens'] = !empty($validated['allergens']) 
                ? array_map('trim', explode(',', $validated['allergens'])) 
                : [];
        }
        
        if (isset($validated['nutritional_info'])) {
            $validated['nutritional_info'] = !empty($validated['nutritional_info']) 
                ? array_map('trim', explode(',', $validated['nutritional_info'])) 
                : [];
        }

        // Handle image upload
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('products', 'public');
            $validated['image'] = $imagePath;
        }

        $product = Product::create($validated);

        return redirect()->route('admin.restaurants.menu.index', $restaurant)
            ->with('success', 'Product created successfully.');
    }

    /**
     * Show the form for editing a specific product
     */
    public function editProduct(Restaurant $restaurant, Product $product)
    {
        // Ensure the product belongs to this restaurant
        if ($product->restaurant_id !== $restaurant->id) {
            abort(404);
        }

        $categories = Category::orderBy('name')->get();
        
        return view('admin.restaurants.menu.edit-product', compact('restaurant', 'product', 'categories'));
    }

    /**
     * Update the specified product
     */
    public function updateProduct(Request $request, Restaurant $restaurant, Product $product)
    {
        // Ensure the product belongs to this restaurant
        if ($product->restaurant_id !== $restaurant->id) {
            abort(404);
        }

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'category_id' => 'required|exists:categories,id',
            'price' => 'required|numeric|min:0',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'is_available' => 'boolean',
            'is_featured' => 'boolean',
            'preparation_time' => 'nullable|integer|min:1',
            'allergens' => 'nullable|string',
            'ingredients' => 'nullable|string',
            'nutritional_info' => 'nullable|string',
        ]);

        $validated['is_available'] = $request->has('is_available');
        $validated['is_featured'] = $request->has('is_featured');

        // Convert comma-separated strings to arrays for JSON fields
        if (isset($validated['allergens'])) {
            $validated['allergens'] = !empty($validated['allergens']) 
                ? array_map('trim', explode(',', $validated['allergens'])) 
                : [];
        }
        
        if (isset($validated['nutritional_info'])) {
            $validated['nutritional_info'] = !empty($validated['nutritional_info']) 
                ? array_map('trim', explode(',', $validated['nutritional_info'])) 
                : [];
        }

        // Handle image upload
        if ($request->hasFile('image')) {
            // Delete old image if exists
            if ($product->image) {
                Storage::disk('public')->delete($product->image);
            }
            
            $imagePath = $request->file('image')->store('products', 'public');
            $validated['image'] = $imagePath;
        }

        $product->update($validated);

        return redirect()->route('admin.restaurants.menu.index', $restaurant)
            ->with('success', 'Product updated successfully.');
    }

    /**
     * Remove the specified product from storage
     */
    public function destroyProduct(Restaurant $restaurant, Product $product)
    {
        // Ensure the product belongs to this restaurant
        if ($product->restaurant_id !== $restaurant->id) {
            abort(404);
        }

        // Delete image if exists
        if ($product->image) {
            Storage::disk('public')->delete($product->image);
        }

        $product->delete();

        return redirect()->route('admin.restaurants.menu.index', $restaurant)
            ->with('success', 'Product deleted successfully.');
    }

    /**
     * Show product customization options
     */
    public function showCustomization(Restaurant $restaurant, Product $product)
    {
        // Ensure the product belongs to this restaurant
        if ($product->restaurant_id !== $restaurant->id) {
            abort(404);
        }

        $product->load([
            'productOptions.optionValues',
            'customizationGroups.ingredients'
        ]);

        return view('admin.restaurants.menu.customize-product', compact('restaurant', 'product'));
    }

    /**
     * Toggle product availability
     */
    public function toggleAvailability(Restaurant $restaurant, Product $product)
    {
        // Ensure the product belongs to this restaurant
        if ($product->restaurant_id !== $restaurant->id) {
            abort(404);
        }

        $product->update([
            'is_available' => !$product->is_available
        ]);

        $status = $product->is_available ? 'available' : 'unavailable';
        
        return response()->json([
            'success' => true,
            'message' => "Product marked as {$status}",
            'status' => $product->is_available
        ]);
    }

    /**
     * Toggle product featured status
     */
    public function toggleFeatured(Restaurant $restaurant, Product $product)
    {
        // Ensure the product belongs to this restaurant
        if ($product->restaurant_id !== $restaurant->id) {
            abort(404);
        }

        $product->update([
            'is_featured' => !$product->is_featured
        ]);

        $status = $product->is_featured ? 'featured' : 'not featured';
        
        return response()->json([
            'success' => true,
            'message' => "Product marked as {$status}",
            'status' => $product->is_featured
        ]);
    }

    /**
     * Show restaurant menu analytics
     */
    public function analytics(Restaurant $restaurant)
    {
        $products = Product::where('restaurant_id', $restaurant->id)
            ->withCount('orderItems')
            ->withSum('orderItems', 'total_price')
            ->orderByDesc('order_items_count')
            ->get();

        $topSellingProducts = $products->take(10);
        $totalProducts = $products->count();
        $availableProducts = $products->where('is_available', true)->count();
        $featuredProducts = $products->where('is_featured', true)->count();

        return view('admin.restaurants.menu.analytics', compact(
            'restaurant',
            'topSellingProducts',
            'totalProducts',
            'availableProducts',
            'featuredProducts'
        ));
    }

    /**
     * Bulk update product availability
     */
    public function bulkUpdateAvailability(Request $request, Restaurant $restaurant)
    {
        $validated = $request->validate([
            'product_ids' => 'required|array',
            'product_ids.*' => 'exists:products,id',
            'availability' => 'required|boolean'
        ]);

        // Ensure all products belong to this restaurant
        Product::whereIn('id', $validated['product_ids'])
            ->where('restaurant_id', $restaurant->id)
            ->update(['is_available' => $validated['availability']]);

        $count = count($validated['product_ids']);
        $status = $validated['availability'] ? 'available' : 'unavailable';

        return response()->json([
            'success' => true,
            'message' => "{$count} products marked as {$status}"
        ]);
    }
} 