<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\CommissionSetting;
use App\Models\Restaurant;
use App\Models\Commission;
use App\Services\CommissionService;
use Carbon\Carbon;

class CommissionController extends Controller
{
    protected $commissionService;
    
    public function __construct(CommissionService $commissionService)
    {
        $this->commissionService = $commissionService;
    }
    
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $globalSettings = CommissionSetting::where('type', 'global')->get();
        $restaurantSettings = CommissionSetting::where('type', 'restaurant')->get();
        $specialEventSettings = CommissionSetting::whereIn('type', ['special_event', 'weather_based', 'demand_based', 'time_based'])->get();
        
        return view('admin.commissions.index', compact('globalSettings', 'restaurantSettings', 'specialEventSettings'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $restaurants = Restaurant::where('is_active', true)->get();
        $types = [
            'global' => 'Global (Afecta a todos los restaurantes)',
            'restaurant' => 'Específico por restaurante',
            'special_event' => 'Evento especial',
            'time_based' => 'Basado en horario',
            'weather_based' => 'Basado en clima',
            'demand_based' => 'Basado en demanda'
        ];
        
        return view('admin.commissions.create', compact('restaurants', 'types'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'type' => 'required|string|in:global,restaurant,special_event,time_based,weather_based,demand_based',
            'rate' => 'required|numeric|min:0|max:100',
            'description' => 'nullable|string',
            'restaurant_id' => 'nullable|exists:restaurants,id',
            'start_time' => 'nullable|date',
            'end_time' => 'nullable|date|after:start_time',
            'conditions' => 'nullable|json',
            'priority' => 'integer|min:0',
            'is_active' => 'boolean'
        ]);
        
        // Validar que restaurant_id sea requerido para el tipo 'restaurant'
        if ($request->type === 'restaurant' && empty($request->restaurant_id)) {
            return back()->withErrors(['restaurant_id' => 'El restaurante es requerido para comisiones específicas de restaurante.']);
        }
        
        // Convertir condiciones a JSON si es necesario
        if (isset($validated['conditions']) && !is_null($validated['conditions'])) {
            $validated['conditions'] = json_decode($validated['conditions'], true);
        }
        
        // Crear la configuración de comisión
        CommissionSetting::create($validated);
        
        return redirect()->route('admin.commissions.index')
            ->with('success', 'Commission configuration created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $commissionSetting = CommissionSetting::findOrFail($id);
        return view('admin.commissions.show', compact('commissionSetting'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $commissionSetting = CommissionSetting::findOrFail($id);
        $restaurants = Restaurant::where('is_active', true)->get();
        $types = [
            'global' => 'Global (Afecta a todos los restaurantes)',
            'restaurant' => 'Específico por restaurante',
            'special_event' => 'Evento especial',
            'time_based' => 'Basado en horario',
            'weather_based' => 'Basado en clima',
            'demand_based' => 'Basado en demanda'
        ];
        
        return view('admin.commissions.edit', compact('commissionSetting', 'restaurants', 'types'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $commissionSetting = CommissionSetting::findOrFail($id);
        
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'type' => 'required|string|in:global,restaurant,special_event,time_based,weather_based,demand_based',
            'rate' => 'required|numeric|min:0|max:100',
            'description' => 'nullable|string',
            'restaurant_id' => 'nullable|exists:restaurants,id',
            'start_time' => 'nullable|date',
            'end_time' => 'nullable|date|after:start_time',
            'conditions' => 'nullable|json',
            'priority' => 'integer|min:0',
            'is_active' => 'boolean'
        ]);
        
        // Validar que restaurant_id sea requerido para el tipo 'restaurant'
        if ($request->type === 'restaurant' && empty($request->restaurant_id)) {
            return back()->withErrors(['restaurant_id' => 'El restaurante es requerido para comisiones específicas de restaurante.']);
        }
        
        // Convertir condiciones a JSON si es necesario
        if (isset($validated['conditions']) && !is_null($validated['conditions'])) {
            $validated['conditions'] = json_decode($validated['conditions'], true);
        }
        
        // Actualizar la configuración de comisión
        $commissionSetting->update($validated);
        
        return redirect()->route('admin.commissions.index')
            ->with('success', 'Commission configuration updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $commissionSetting = CommissionSetting::findOrFail($id);
        $commissionSetting->delete();
        
        return redirect()->route('admin.commissions.index')
            ->with('success', 'Commission configuration deleted successfully.');
    }
    
    /**
     * Cambiar estado de activación de una configuración de comisión
     */
    public function toggleStatus(string $id)
    {
        $commissionSetting = CommissionSetting::findOrFail($id);
        $commissionSetting->is_active = !$commissionSetting->is_active;
        $commissionSetting->save();
        
        return redirect()->route('admin.commissions.index')
            ->with('success', 'Commission configuration status updated successfully.');
    }
    
    /**
     * Vista del panel de control general de comisiones (override)
     */
    public function overridePanel()
    {
        $currentGlobalOverride = CommissionSetting::where('type', 'global')
            ->where('is_active', true)
            ->orderBy('priority', 'desc')
            ->first();
        
        return view('admin.commissions.override', compact('currentGlobalOverride'));
    }
    
    /**
     * Activar o desactivar override global
     */
    public function setGlobalOverride(Request $request)
    {
        $validated = $request->validate([
            'is_active' => 'required|boolean',
            'rate' => 'required_if:is_active,1|numeric|min:0|max:100',
            'name' => 'required_if:is_active,1|string|max:255',
            'duration_hours' => 'nullable|integer|min:1'
        ]);
        
        // Desactivar todos los overrides globales actuales
        CommissionSetting::where('type', 'global')
            ->update(['is_active' => false]);
        
        if ($request->is_active) {
            // Crear nuevo override global
            $endTime = null;
            if ($request->has('duration_hours') && $request->duration_hours > 0) {
                $endTime = Carbon::now()->addHours($request->duration_hours);
            }
            
            CommissionSetting::create([
                'type' => 'global',
                'name' => $request->name,
                'description' => $request->description ?? 'Override manual desde panel de control',
                'rate' => $request->rate,
                'is_active' => true,
                'priority' => 999, // Máxima prioridad
                'start_time' => Carbon::now(),
                'end_time' => $endTime
            ]);
            
            return redirect()->route('admin.commissions.override')
                ->with('success', 'Global override activated successfully with rate of ' . $request->rate . '%.');
        } else {
            return redirect()->route('admin.commissions.override')
                ->with('success', 'Global override deactivated successfully.');
        }
    }
    
    /**
     * Mostrar historial de comisiones
     */
    public function history()
    {
        $commissions = Commission::with(['order', 'restaurant', 'seller'])
            ->orderBy('created_at', 'desc')
            ->paginate(15);
        
        $totalCommissions = Commission::sum('platform_commission_amount');
        $totalSellerCommissions = Commission::sum('seller_commission_amount');
        
        return view('admin.commissions.history', compact('commissions', 'totalCommissions', 'totalSellerCommissions'));
    }
    
    /**
     * Simulador de cálculo de comisiones
     */
    public function simulator()
    {
        $restaurants = Restaurant::where('is_active', true)->get();
        return view('admin.commissions.simulator', compact('restaurants'));
    }
    
    /**
     * Simular cálculo de comisiones
     */
    public function simulateCalculation(Request $request)
    {
        $validated = $request->validate([
            'restaurant_id' => 'required|exists:restaurants,id',
            'subtotal' => 'required|numeric|min:0',
            'delivery_type' => 'required|in:delivery,pickup',
            'distance' => 'nullable|numeric|min:0',
            'tip_percentage' => 'nullable|numeric|min:0|max:100',
            'coupon_amount' => 'nullable|numeric|min:0'
        ]);
        
        $restaurant = Restaurant::findOrFail($request->restaurant_id);
        
        // Calcular comisión aplicable
        $commissionRate = $this->commissionService->getCommissionRate($restaurant, null);
        
        // Calcular propina si se proporcionó un porcentaje
        $tipAmount = 0;
        if ($request->has('tip_percentage') && $request->tip_percentage > 0) {
            $tipAmount = $request->subtotal * ($request->tip_percentage / 100);
        }
        
        // Realizar cálculo de desglose
        $breakdown = $this->commissionService->calculateOrderBreakdown(
            $request->subtotal,
            $request->delivery_type,
            $request->distance ?? 0,
            $commissionRate,
            $request->coupon_amount ?? 0,
            $tipAmount
        );
        
        // Añadir información de comisión del vendedor si aplica
        if ($restaurant->seller_id) {
            $seller = $restaurant->seller;
            $sellerCommissionRate = $seller->commission_percentage;
            $sellerCommissionAmount = $breakdown['commission_amount'] * ($sellerCommissionRate / 100);
            
            $breakdown['seller_commission_rate'] = $sellerCommissionRate;
            $breakdown['seller_commission_amount'] = $sellerCommissionAmount;
        }
        
        return response()->json([
            'breakdown' => $breakdown,
            'applied_commission_rate' => $commissionRate,
            'restaurant' => $restaurant->name
        ]);
    }
    
    /**
     * Resetear todas las configuraciones personalizadas (desactivar)
     */
    public function resetSettings()
    {
        CommissionSetting::where('type', '!=', 'default')->update(['is_active' => false]);
        
        return redirect()->route('admin.commissions.index')
            ->with('success', 'Todas las configuraciones personalizadas han sido desactivadas.');
    }
    
    /**
     * Activar o desactivar todas las configuraciones de comisión
     */
    public function toggleAll(Request $request)
    {
        $action = $request->input('action');
        
        if ($action === 'activate') {
            CommissionSetting::query()->update(['is_active' => true]);
            $message = 'Todas las configuraciones de comisión han sido activadas.';
        } elseif ($action === 'deactivate') {
            CommissionSetting::query()->update(['is_active' => false]);
            $message = 'Todas las configuraciones de comisión han sido desactivadas.';
        } else {
            $message = 'Acción no válida.';
        }
        
        return redirect()->route('admin.commissions.index')
            ->with('success', $message);
    }
}
