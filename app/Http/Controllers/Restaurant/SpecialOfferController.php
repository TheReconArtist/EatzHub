<?php

namespace App\Http\Controllers\Restaurant;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\SpecialOffer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class SpecialOfferController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $restaurant = Auth::user()->restaurant;
        
        if (!$restaurant) {
            return redirect()->route('restaurant.dashboard')
                ->with('error', 'You do not have a restaurant associated with your account.');
        }
        
        $specialOffers = $restaurant->specialOffers()->with('product')->latest()->paginate(10);
        
        return view('restaurant.special-offers.index', compact('specialOffers'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $restaurant = Auth::user()->restaurant;
        
        if (!$restaurant) {
            return redirect()->route('restaurant.dashboard')
                ->with('error', 'You do not have a restaurant associated with your account.');
        }
        
        $products = $restaurant->products;
        
        return view('restaurant.special-offers.create', compact('products'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $restaurant = Auth::user()->restaurant;
        
        if (!$restaurant) {
            return redirect()->route('restaurant.dashboard')
                ->with('error', 'You do not have a restaurant associated with your account.');
        }
        
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'discount_amount' => 'nullable|numeric|min:0',
            'discount_percentage' => 'nullable|numeric|min:0|max:100',
            'min_order_amount' => 'nullable|numeric|min:0',
            'product_id' => 'nullable|exists:products,id',
            'image' => 'nullable|image|max:2048',
            'code' => 'nullable|string|max:50|unique:special_offers,code',
            'is_active' => 'boolean',
            'is_featured' => 'boolean',
            'start_date' => 'nullable|date',
            'end_date' => 'nullable|date|after_or_equal:start_date',
        ]);

        // Verificar que el producto pertenezca al restaurante si se especificó
        if ($request->product_id) {
            $product = Product::find($request->product_id);
            if ($product->restaurant_id != $restaurant->id) {
                return back()
                    ->withInput()
                    ->withErrors(['product_id' => 'The selected product does not belong to your restaurant.']);
            }
        }
        
        // Verificar que al menos uno de los descuentos esté presente
        if (empty($request->discount_amount) && empty($request->discount_percentage)) {
            return back()
                ->withInput()
                ->withErrors(['discount' => 'You must specify at least one type of discount (amount or percentage).']);
        }

        // Crear la oferta especial
        $specialOffer = new SpecialOffer($request->except('image'));
        $specialOffer->restaurant_id = $restaurant->id;
        
        // Procesar la imagen si se proporcionó
        if ($request->hasFile('image')) {
            $path = $request->file('image')->store('special-offers', 'public');
            $specialOffer->image = $path;
        }

        $specialOffer->save();

        return redirect()->route('restaurant.special-offers.index')
            ->with('success', 'Special offer created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(SpecialOffer $specialOffer)
    {
        $restaurant = Auth::user()->restaurant;
        
        if (!$restaurant || $specialOffer->restaurant_id != $restaurant->id) {
            return redirect()->route('restaurant.special-offers.index')
                ->with('error', 'You do not have permission to view this special offer.');
        }
        
        $specialOffer->load('product');
        
        return view('restaurant.special-offers.show', compact('specialOffer'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(SpecialOffer $specialOffer)
    {
        $restaurant = Auth::user()->restaurant;
        
        if (!$restaurant || $specialOffer->restaurant_id != $restaurant->id) {
            return redirect()->route('restaurant.special-offers.index')
                ->with('error', 'You do not have permission to edit this special offer.');
        }
        
        $products = $restaurant->products;
        
        return view('restaurant.special-offers.edit', compact('specialOffer', 'products'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, SpecialOffer $specialOffer)
    {
        $restaurant = Auth::user()->restaurant;
        
        if (!$restaurant || $specialOffer->restaurant_id != $restaurant->id) {
            return redirect()->route('restaurant.special-offers.index')
                ->with('error', 'You do not have permission to update this special offer.');
        }
        
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'discount_amount' => 'nullable|numeric|min:0',
            'discount_percentage' => 'nullable|numeric|min:0|max:100',
            'min_order_amount' => 'nullable|numeric|min:0',
            'product_id' => 'nullable|exists:products,id',
            'image' => 'nullable|image|max:2048',
            'code' => [
                'nullable',
                'string',
                'max:50',
                Rule::unique('special_offers', 'code')->ignore($specialOffer->id)
            ],
            'is_active' => 'boolean',
            'is_featured' => 'boolean',
            'start_date' => 'nullable|date',
            'end_date' => 'nullable|date|after_or_equal:start_date',
        ]);

        // Verificar que el producto pertenezca al restaurante si se especificó
        if ($request->product_id) {
            $product = Product::find($request->product_id);
            if ($product->restaurant_id != $restaurant->id) {
                return back()
                    ->withInput()
                    ->withErrors(['product_id' => 'The selected product does not belong to your restaurant.']);
            }
        }
        
        // Verificar que al menos uno de los descuentos esté presente
        if (empty($request->discount_amount) && empty($request->discount_percentage)) {
            return back()
                ->withInput()
                ->withErrors(['discount' => 'You must specify at least one type of discount (amount or percentage).']);
        }

        // Actualizar los datos de la oferta
        $specialOffer->fill($request->except('image'));
        
        // Procesar la imagen si se proporcionó una nueva
        if ($request->hasFile('image')) {
            // Eliminar la imagen anterior si existe
            if ($specialOffer->image) {
                Storage::disk('public')->delete($specialOffer->image);
            }
            
            $path = $request->file('image')->store('special-offers', 'public');
            $specialOffer->image = $path;
        }

        $specialOffer->save();

        return redirect()->route('restaurant.special-offers.index')
            ->with('success', 'Special offer updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(SpecialOffer $specialOffer)
    {
        $restaurant = Auth::user()->restaurant;
        
        if (!$restaurant || $specialOffer->restaurant_id != $restaurant->id) {
            return redirect()->route('restaurant.special-offers.index')
                ->with('error', 'You do not have permission to delete this special offer.');
        }
        
        // Eliminar la imagen si existe
        if ($specialOffer->image) {
            Storage::disk('public')->delete($specialOffer->image);
        }
        
        $specialOffer->delete();

        return redirect()->route('restaurant.special-offers.index')
            ->with('success', 'Special offer deleted successfully.');
    }

    /**
     * Activar o desactivar una oferta especial
     */
    public function toggleStatus(SpecialOffer $specialOffer)
    {
        $restaurant = Auth::user()->restaurant;
        
        if (!$restaurant || $specialOffer->restaurant_id != $restaurant->id) {
            return redirect()->route('restaurant.special-offers.index')
                ->with('error', 'You do not have permission to modify this special offer.');
        }
        
        $specialOffer->is_active = !$specialOffer->is_active;
        $specialOffer->save();

        return back()->with('success', 'Offer status updated successfully.');
    }

    /**
     * Marcar o desmarcar una oferta como destacada
     */
    public function toggleFeatured(SpecialOffer $specialOffer)
    {
        $restaurant = Auth::user()->restaurant;
        
        if (!$restaurant || $specialOffer->restaurant_id != $restaurant->id) {
            return redirect()->route('restaurant.special-offers.index')
                ->with('error', 'You do not have permission to modify this special offer.');
        }
        
        $specialOffer->is_featured = !$specialOffer->is_featured;
        $specialOffer->save();

        return back()->with('success', 'Featured status updated successfully.');
    }
}
