<?php

namespace App\Http\Controllers\Restaurant;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Category;
use App\Models\Restaurant;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ProductController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $restaurant = Restaurant::where('user_id', Auth::id())->first();
        
        if (!$restaurant) {
            return redirect()->route('home')->with('error', 'You do not have a restaurant associated with your account.');
        }
        
        $products = Product::where('restaurant_id', $restaurant->id)
            ->with('category')
            ->orderBy('name')
            ->paginate(10);
            
        return view('restaurant.products.index', compact('products', 'restaurant'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $restaurant = Restaurant::where('user_id', Auth::id())->first();
        
        if (!$restaurant) {
            return redirect()->route('home')->with('error', 'You do not have a restaurant associated with your account.');
        }
        
        $categories = Category::all();
        
        // Si es un restaurante principal, permitir seleccionar para qué sucursales crear el producto
        $branches = collect();
        if (!$restaurant->is_branch) {
            $branches = $restaurant->branches;
        }
        
        return view('restaurant.products.create', compact('restaurant', 'categories', 'branches'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $restaurant = Restaurant::where('user_id', Auth::id())->first();
        
        if (!$restaurant) {
            return redirect()->route('home')->with('error', 'You do not have a restaurant associated with your account.');
        }
        
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'discount_price' => 'nullable|numeric|min:0',
            'category_id' => 'required|exists:categories,id',
            'is_available' => 'required|in:0,1',
            'is_customizable' => 'nullable|in:0,1',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:5120',
            'branches' => 'nullable|array',
            'branches.*' => 'exists:restaurants,id',
        ]);
        
        // Crear el producto para el restaurante actual
        $product = new Product();
        $product->name = $request->name;
        $product->description = $request->description;
        $product->price = $request->price;
        $product->discount_price = $request->discount_price;
        $product->category_id = $request->category_id;
        $product->restaurant_id = $restaurant->id;
        $product->is_available = $request->is_available;
        $product->is_customizable = $request->is_customizable ?? 0;
        $product->product_code = $request->product_code ?? Str::random(8);
        
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('products', 'public');
            $product->image = $imagePath;
        }
        
        $product->save();
        
        // Si se seleccionaron sucursales y es un restaurante principal, crear copia del producto para cada sucursal
        if (!$restaurant->is_branch && $request->has('branches') && is_array($request->branches)) {
            foreach ($request->branches as $branchId) {
                $branch = Restaurant::where('id', $branchId)
                    ->where('parent_restaurant_id', $restaurant->id)
                    ->first();
                
                if ($branch) {
                    $branchProduct = $product->replicate();
                    $branchProduct->restaurant_id = $branch->id;
                    
                    // Si se subió una imagen, copiarla para la sucursal
                    if ($product->image) {
                        $branchProduct->image = $product->image;
                    }
                    
                    $branchProduct->save();
                }
            }
        }
        
        return redirect()->route('restaurant.menu')
            ->with('success', 'Product created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $restaurant = Restaurant::where('user_id', Auth::id())->first();
        
        if (!$restaurant) {
            return redirect()->route('home')->with('error', 'You do not have a restaurant associated with your account.');
        }
        
        $product = Product::where('id', $id)
            ->where('restaurant_id', $restaurant->id)
            ->with('category')
            ->firstOrFail();
            
        return view('restaurant.products.show', compact('product', 'restaurant'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $restaurant = Restaurant::where('user_id', Auth::id())->first();
        
        if (!$restaurant) {
            return redirect()->route('home')->with('error', 'You do not have a restaurant associated with your account.');
        }
        
        $product = Product::where('id', $id)
            ->where('restaurant_id', $restaurant->id)
            ->firstOrFail();
            
        $categories = Category::all();
        
        return view('restaurant.products.edit', compact('product', 'restaurant', 'categories'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $restaurant = Restaurant::where('user_id', Auth::id())->first();
        
        if (!$restaurant) {
            return redirect()->route('home')->with('error', 'You do not have a restaurant associated with your account.');
        }
        
        $product = Product::where('id', $id)
            ->where('restaurant_id', $restaurant->id)
            ->firstOrFail();
            
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'discount_price' => 'nullable|numeric|min:0',
            'category_id' => 'required|exists:categories,id',
            'is_available' => 'required|in:0,1',
            'is_customizable' => 'nullable|in:0,1',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:5120',
            'update_branches' => 'nullable|in:0,1',
        ]);
        
        $product->name = $request->name;
        $product->description = $request->description;
        $product->price = $request->price;
        $product->discount_price = $request->discount_price;
        $product->category_id = $request->category_id;
        $product->is_available = $request->is_available;
        $product->is_customizable = $request->is_customizable ?? $product->is_customizable;
        $product->product_code = $request->product_code ?? $product->product_code;
        
        $oldImage = $product->image;
        $newImage = null;
        
        if ($request->hasFile('image')) {
            $newImage = $request->file('image')->store('products', 'public');
            $product->image = $newImage;
        }
        
        $product->save();
        
        // Si es un restaurante principal y se solicita actualizar las sucursales
        if (!$restaurant->is_branch && $request->update_branches) {
            // Buscar todas las sucursales
            $branches = $restaurant->branches;
            
            foreach ($branches as $branch) {
                // Buscar productos con el mismo nombre en cada sucursal
                $branchProducts = Product::where('restaurant_id', $branch->id)
                    ->where('name', $product->name)
                    ->get();
                
                foreach ($branchProducts as $branchProduct) {
                    $branchProduct->name = $product->name;
                    $branchProduct->description = $product->description;
                    $branchProduct->price = $product->price;
                    $branchProduct->discount_price = $product->discount_price;
                    $branchProduct->category_id = $product->category_id;
                    $branchProduct->is_available = $product->is_available;
                    $branchProduct->is_customizable = $product->is_customizable;
                    
                    // Si se actualizó la imagen, actualizar también en las sucursales
                    if ($newImage) {
                        $branchProduct->image = $newImage;
                    }
                    
                    $branchProduct->save();
                }
            }
            
            // Si se cambió la imagen y había una anterior, borrarla
            if ($newImage && $oldImage) {
                Storage::disk('public')->delete($oldImage);
            }
        } else {
            // Si no se actualizan sucursales y se cambió la imagen, borrar la anterior
            if ($newImage && $oldImage) {
                Storage::disk('public')->delete($oldImage);
            }
        }
        
        return redirect()->route('restaurant.menu')
            ->with('success', 'Product updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $restaurant = Restaurant::where('user_id', Auth::id())->first();
        
        if (!$restaurant) {
            return redirect()->route('home')->with('error', 'You do not have a restaurant associated with your account.');
        }
        
        $product = Product::where('id', $id)
            ->where('restaurant_id', $restaurant->id)
            ->firstOrFail();
            
        // Eliminar imagen si existe
        if ($product->image) {
            Storage::disk('public')->delete($product->image);
        }
        
        $product->delete();
        
        return redirect()->route('restaurant.menu')
            ->with('success', 'Product deleted successfully.');
    }
    
    /**
     * Mostrar formulario para configurar horarios del producto
     */
    public function editHours(string $id)
    {
        $restaurant = Restaurant::where('user_id', Auth::id())->first();
        
        if (!$restaurant) {
            return redirect()->route('home')->with('error', 'You do not have a restaurant associated with your account.');
        }
        
        $product = Product::where('id', $id)
            ->where('restaurant_id', $restaurant->id)
            ->firstOrFail();
        
        return view('restaurant.products.hours', compact('product', 'restaurant'));
    }
    
    /**
     * Actualizar horarios específicos del producto
     */
    public function updateHours(Request $request, string $id)
    {
        $restaurant = Restaurant::where('user_id', Auth::id())->first();
        
        if (!$restaurant) {
            return redirect()->route('home')->with('error', 'You do not have a restaurant associated with your account.');
        }
        
        $product = Product::where('id', $id)
            ->where('restaurant_id', $restaurant->id)
            ->firstOrFail();
        
        $request->validate([
            'has_specific_hours' => 'required|in:0,1',
            'default_start_time' => 'nullable|date_format:H:i',
            'default_end_time' => 'nullable|date_format:H:i',
            'hours' => 'nullable|array',
            'hours.*.day' => 'required|integer|between:0,6',
            'hours.*.is_available' => 'required|in:0,1',
            'hours.*.start_time' => 'nullable|date_format:H:i',
            'hours.*.end_time' => 'nullable|date_format:H:i',
        ]);
        
        $product->has_specific_hours = $request->has_specific_hours;
        $product->default_start_time = $request->default_start_time;
        $product->default_end_time = $request->default_end_time;
        
        // Procesar horarios específicos por día
        if ($request->has_specific_hours && $request->has('hours')) {
            $availabilityHours = [];
            foreach ($request->hours as $hour) {
                if ($hour['is_available']) {
                    $availabilityHours[] = [
                        'day' => (int)$hour['day'],
                        'is_available' => (bool)$hour['is_available'],
                        'start_time' => $hour['start_time'] ?? null,
                        'end_time' => $hour['end_time'] ?? null,
                    ];
                }
            }
            $product->availability_hours = $availabilityHours;
        } else {
            $product->availability_hours = null;
        }
        
        $product->save();
        
        return redirect()->back()->with('success', 'Product hours updated successfully.');
    }
    
    /**
     * Verificar disponibilidad del producto vía AJAX
     */
    public function checkAvailability(string $id)
    {
        $restaurant = Restaurant::where('user_id', Auth::id())->first();
        
        if (!$restaurant) {
            return response()->json(['error' => 'Restaurant not found'], 404);
        }
        
        $product = Product::where('id', $id)
            ->where('restaurant_id', $restaurant->id)
            ->firstOrFail();
        
        return response()->json([
            'is_available' => $product->isAvailableNow(),
            'status' => $product->availability_status,
            'formatted_hours' => $product->getFormattedAvailabilityHours(),
            'has_specific_hours' => $product->has_specific_hours,
        ]);
    }
    
    /**
     * Toggle product availability
     */
    public function toggleAvailability(Product $product)
    {
        $restaurant = Restaurant::where('user_id', Auth::id())->first();
        
        if (!$restaurant) {
            return response()->json([
                'success' => false,
                'message' => 'No restaurant associated with your account.'
            ], 403);
        }
        
        // Verify product belongs to this restaurant
        if ($product->restaurant_id !== $restaurant->id) {
            return response()->json([
                'success' => false,
                'message' => 'Product does not belong to your restaurant.'
            ], 403);
        }
        
        // Toggle availability
        $product->is_available = !$product->is_available;
        $product->save();
        
        return response()->json([
            'success' => true,
            'message' => 'Product availability updated successfully.',
            'is_available' => $product->is_available
        ]);
    }
    
    /**
     * Import products from CSV file
     */
    public function import(Request $request)
    {
        $request->validate([
            'products_csv' => 'required|file|mimes:csv,txt'
        ]);
        
        $restaurant = Restaurant::where('user_id', Auth::id())->first();
        
        if (!$restaurant) {
            return redirect()->route('restaurant.menu')
                ->with('error', 'No restaurant associated with your account.');
        }
        
        try {
            $file = $request->file('products_csv');
            $csv = array_map('str_getcsv', file($file));
            
            if (empty($csv)) {
                return redirect()->route('restaurant.menu')
                    ->with('error', 'CSV file is empty.');
            }
            
            $imported = 0;
            $errors = [];
            
            foreach ($csv as $index => $row) {
                // Skip header row if present
                if ($index === 0 && strtolower($row[0]) === 'name') {
                    continue;
                }
                
                // Validate row has minimum required columns
                if (count($row) < 5) {
                    $errors[] = "Row " . ($index + 1) . ": Missing required columns";
                    continue;
                }
                
                try {
                    $product = new Product();
                    $product->restaurant_id = $restaurant->id;
                    $product->name = trim($row[0]);
                    $product->description = trim($row[1]);
                    $product->price = floatval($row[2]);
                    $product->category_id = intval($row[3]);
                    $product->is_available = boolval($row[4]);
                    $product->product_code = 'PROD-' . strtoupper(Str::random(8));
                    
                    $product->save();
                    $imported++;
                    
                } catch (\Exception $e) {
                    $errors[] = "Row " . ($index + 1) . ": " . $e->getMessage();
                }
            }
            
            $message = "Successfully imported {$imported} products.";
            if (!empty($errors)) {
                $message .= " Errors: " . implode(', ', array_slice($errors, 0, 3));
                if (count($errors) > 3) {
                    $message .= " and " . (count($errors) - 3) . " more...";
                }
            }
            
            return redirect()->route('restaurant.menu')
                ->with('success', $message);
                
        } catch (\Exception $e) {
            return redirect()->route('restaurant.menu')
                ->with('error', 'Error importing products: ' . $e->getMessage());
        }
    }
    
    /**
     * Bulk update products
     */
    public function bulkUpdate(Request $request)
    {
        $request->validate([
            'product_ids' => 'required|array|min:1',
            'product_ids.*' => 'exists:products,id',
            'availability' => 'nullable|in:available,unavailable',
            'category_id' => 'nullable|exists:categories,id',
            'price_type' => 'nullable|in:increase_percent,decrease_percent,increase_amount,decrease_amount',
            'price_value' => 'nullable|numeric|min:0',
        ]);
        
        $restaurant = Restaurant::where('user_id', Auth::id())->first();
        
        if (!$restaurant) {
            return response()->json([
                'success' => false,
                'message' => 'No restaurant associated with your account.'
            ], 403);
        }
        
        try {
            $updatedCount = 0;
            
            // Get products that belong to this restaurant
            $products = Product::whereIn('id', $request->product_ids)
                              ->where('restaurant_id', $restaurant->id)
                              ->get();
            
            foreach ($products as $product) {
                $updated = false;
                
                // Update availability
                if ($request->availability) {
                    $product->is_available = $request->availability === 'available';
                    $updated = true;
                }
                
                // Update category
                if ($request->category_id) {
                    $product->category_id = $request->category_id;
                    $updated = true;
                }
                
                // Update price
                if ($request->price_type && $request->price_value) {
                    $currentPrice = $product->price;
                    $adjustment = floatval($request->price_value);
                    
                    switch ($request->price_type) {
                        case 'increase_percent':
                            $product->price = $currentPrice * (1 + ($adjustment / 100));
                            break;
                        case 'decrease_percent':
                            $product->price = max(0.01, $currentPrice * (1 - ($adjustment / 100)));
                            break;
                        case 'increase_amount':
                            $product->price = $currentPrice + $adjustment;
                            break;
                        case 'decrease_amount':
                            $product->price = max(0.01, $currentPrice - $adjustment);
                            break;
                    }
                    $updated = true;
                }
                
                if ($updated) {
                    $product->save();
                    $updatedCount++;
                }
            }
            
            return response()->json([
                'success' => true,
                'message' => "Successfully updated {$updatedCount} products.",
                'updated_count' => $updatedCount
            ]);
            
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error updating products: ' . $e->getMessage()
            ], 500);
        }
    }
} 