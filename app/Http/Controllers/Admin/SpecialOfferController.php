<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Restaurant;
use App\Models\Product;
use App\Models\SpecialOffer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class SpecialOfferController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $specialOffers = SpecialOffer::with(['restaurant', 'product'])->latest()->paginate(10);
        $restaurants = Restaurant::all();
        return view('admin.special-offers.index', compact('specialOffers', 'restaurants'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $restaurants = Restaurant::all();
        return view('admin.special-offers.create', compact('restaurants'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'restaurant_id' => 'required|exists:restaurants,id',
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

        // Verificar que al menos uno de los descuentos esté presente
        if (empty($request->discount_amount) && empty($request->discount_percentage)) {
            return back()
                ->withInput()
                ->withErrors(['discount' => 'Debe especificar al menos un tipo de descuento (monto o porcentaje).']);
        }

        // Crear la oferta especial
        $specialOffer = new SpecialOffer($request->except('image'));
        
        // Procesar la imagen si se proporcionó
        if ($request->hasFile('image')) {
            $path = $request->file('image')->store('special-offers', 'public');
            $specialOffer->image = $path;
        }

        $specialOffer->save();

        return redirect()->route('admin.special-offers.index')
            ->with('success', 'Oferta especial creada exitosamente.');
    }

    /**
     * Display the specified resource.
     */
    public function show(SpecialOffer $specialOffer)
    {
        $specialOffer->load(['restaurant', 'product']);
        return view('admin.special-offers.show', compact('specialOffer'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(SpecialOffer $specialOffer)
    {
        $specialOffer->load(['restaurant', 'product']);
        $restaurants = Restaurant::all();
        return view('admin.special-offers.edit', compact('specialOffer', 'restaurants'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, SpecialOffer $specialOffer)
    {
        $request->validate([
            'restaurant_id' => 'required|exists:restaurants,id',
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

        // Verificar que al menos uno de los descuentos esté presente
        if (empty($request->discount_amount) && empty($request->discount_percentage)) {
            return back()
                ->withInput()
                ->withErrors(['discount' => 'Debe especificar al menos un tipo de descuento (monto o porcentaje).']);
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

        return redirect()->route('admin.special-offers.index')
            ->with('success', 'Oferta especial actualizada exitosamente.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(SpecialOffer $specialOffer)
    {
        // Eliminar la imagen si existe
        if ($specialOffer->image) {
            Storage::disk('public')->delete($specialOffer->image);
        }
        
        $specialOffer->delete();

        return redirect()->route('admin.special-offers.index')
            ->with('success', 'Oferta especial eliminada exitosamente.');
    }

    /**
     * Activar o desactivar una oferta especial
     */
    public function toggleStatus(SpecialOffer $specialOffer)
    {
        $specialOffer->is_active = !$specialOffer->is_active;
        $specialOffer->save();

        return back()->with('success', 'Estado de la oferta actualizado exitosamente.');
    }

    /**
     * Destacar o quitar destacado de una oferta especial
     */
    public function toggleFeatured(SpecialOffer $specialOffer)
    {
        $specialOffer->is_featured = !$specialOffer->is_featured;
        $specialOffer->save();

        return back()->with('success', 'Estado destacado de la oferta actualizado exitosamente.');
    }
}
