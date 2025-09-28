<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\FeeSetting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class FeeSettingController extends Controller
{
    /**
     * Mostrar todas las configuraciones de tarifas
     */
    public function index(Request $request)
    {
        $query = FeeSetting::with(['restaurantAssignments.restaurant'])
            ->withCount(['restaurantAssignments as restaurants_using_count' => function($q) {
                $q->where('is_active', true);
            }]);

        // Filtros
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('key', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%");
            });
        }

        if ($request->filled('type')) {
            $query->where('type', $request->type);
        }

        if ($request->filled('status')) {
            $query->where('is_active', $request->status === 'active');
        }

        if ($request->filled('applies_to')) {
            if ($request->applies_to === 'delivery') {
                $query->where('applies_to_delivery', true);
            } elseif ($request->applies_to === 'pickup') {
                $query->where('applies_to_pickup', true);
            }
        }

        $feeSettings = $query->orderBy('sort_order')->paginate(15);
        
        // Estadísticas
        $stats = [
            'total_settings' => FeeSetting::count(),
            'active_settings' => FeeSetting::where('is_active', true)->count(),
            'percentage_fees' => FeeSetting::where('type', 'percentage')->count(),
            'fixed_fees' => FeeSetting::where('type', 'fixed')->count(),
            'restaurants_with_custom_fees' => \App\Models\Restaurant::whereHas('feeSettings')->count(),
            'total_restaurants' => \App\Models\Restaurant::where('is_active', true)->count(),
        ];
        
        // Ejemplo de cálculo con las tarifas actuales
        $exampleCalculation = FeeSetting::calculateOrderFees(35.00, 'delivery', 7.00);
        
        return view('admin.fee-settings.index', compact('feeSettings', 'exampleCalculation', 'stats'));
    }

    /**
     * Mostrar formulario para crear nueva configuración
     */
    public function create()
    {
        return view('admin.fee-settings.create');
    }

    /**
     * Guardar nueva configuración de tarifa
     */
    public function store(Request $request)
    {
        $request->validate([
            'key' => 'required|string|unique:fee_settings,key|max:255',
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'type' => 'required|in:percentage,fixed',
            'value' => 'required|numeric|min:0',
            'min_amount' => 'nullable|numeric|min:0',
            'max_amount' => 'nullable|numeric|min:0|gte:min_amount',
            'is_active' => 'boolean',
            'applies_to_delivery' => 'boolean',
            'applies_to_pickup' => 'boolean',
            'sort_order' => 'integer|min:0',
        ]);

        try {
            FeeSetting::create($request->all());
            
            return redirect()->route('admin.fee-settings.index')
                ->with('success', 'Fee configuration created successfully.');
        } catch (\Exception $e) {
            Log::error('Error creating fee setting: ' . $e->getMessage());
            return back()->withInput()
                ->with('error', 'Error creating fee configuration.');
        }
    }

    /**
     * Mostrar formulario para editar configuración
     */
    public function edit(FeeSetting $feeSetting)
    {
        return view('admin.fee-settings.edit', compact('feeSetting'));
    }

    /**
     * Actualizar configuración de tarifa
     */
    public function update(Request $request, FeeSetting $feeSetting)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'type' => 'required|in:percentage,fixed',
            'value' => 'required|numeric|min:0',
            'min_amount' => 'nullable|numeric|min:0',
            'max_amount' => 'nullable|numeric|min:0|gte:min_amount',
            'is_active' => 'boolean',
            'applies_to_delivery' => 'boolean',
            'applies_to_pickup' => 'boolean',
            'sort_order' => 'integer|min:0',
        ]);

        try {
            $feeSetting->update($request->all());
            
            return redirect()->route('admin.fee-settings.index')
                ->with('success', 'Fee configuration updated successfully.');
        } catch (\Exception $e) {
            Log::error('Error updating fee setting: ' . $e->getMessage());
            return back()->withInput()
                ->with('error', 'Error updating fee configuration.');
        }
    }

    /**
     * Eliminar configuración de tarifa
     */
    public function destroy(FeeSetting $feeSetting)
    {
        try {
            $feeSetting->delete();
            
            return redirect()->route('admin.fee-settings.index')
                ->with('success', 'Fee configuration deleted successfully.');
        } catch (\Exception $e) {
            Log::error('Error deleting fee setting: ' . $e->getMessage());
            return back()->with('error', 'Error deleting fee configuration.');
        }
    }

    /**
     * Alternar estado activo/inactivo
     */
    public function toggleStatus(FeeSetting $feeSetting)
    {
        try {
            $feeSetting->update(['is_active' => !$feeSetting->is_active]);
            
            $status = $feeSetting->is_active ? 'activada' : 'desactivada';
            
            return response()->json([
                'success' => true,
                'message' => "Configuración {$status} exitosamente.",
                'is_active' => $feeSetting->is_active
            ]);
        } catch (\Exception $e) {
            Log::error('Error toggling fee setting status: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Error al cambiar el estado de la configuración.'
            ], 500);
        }
    }

    /**
     * Actualizar valor de configuración vía AJAX
     */
    public function updateValue(Request $request, FeeSetting $feeSetting)
    {
        $request->validate([
            'value' => 'required|numeric|min:0',
        ]);

        try {
            $feeSetting->update(['value' => $request->value]);
            
            return response()->json([
                'success' => true,
                'message' => 'Valor actualizado exitosamente.',
                'value' => $feeSetting->value
            ]);
        } catch (\Exception $e) {
            Log::error('Error updating fee setting value: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Error al actualizar el valor.'
            ], 500);
        }
    }

    /**
     * Previsualizar cálculo con nuevos valores
     */
    public function preview(Request $request)
    {
        $subtotal = $request->input('subtotal', 35.00);
        $deliveryType = $request->input('delivery_type', 'delivery');
        $tipAmount = $request->input('tip_amount', 7.00);

        try {
            $calculation = FeeSetting::calculateOrderFees($subtotal, $deliveryType, $tipAmount);
            $breakdown = FeeSetting::getOrderBreakdown($subtotal, $deliveryType, $tipAmount);
            
            return response()->json([
                'success' => true,
                'calculation' => $calculation,
                'breakdown' => $breakdown
            ]);
        } catch (\Exception $e) {
            Log::error('Error previewing fee calculation: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Error al calcular previsualización.'
            ], 500);
        }
    }

    /**
     * Actualizar múltiples configuraciones a la vez
     */
    public function bulkUpdate(Request $request)
    {
        $request->validate([
            'settings' => 'required|array',
            'settings.*.id' => 'required|exists:fee_settings,id',
            'settings.*.value' => 'required|numeric|min:0',
            'settings.*.is_active' => 'boolean',
        ]);

        try {
            foreach ($request->settings as $settingData) {
                $feeSetting = FeeSetting::find($settingData['id']);
                $feeSetting->update([
                    'value' => $settingData['value'],
                    'is_active' => $settingData['is_active'] ?? true,
                ]);
            }
            
            return response()->json([
                'success' => true,
                'message' => 'Configuraciones actualizadas exitosamente.'
            ]);
        } catch (\Exception $e) {
            Log::error('Error bulk updating fee settings: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Error al actualizar las configuraciones.'
            ], 500);
        }
    }

    /**
     * Restablecer configuraciones por defecto
     */
    public function resetDefaults()
    {
        try {
            $defaults = [
                'sales_tax_rate' => 10.00,
                'platform_fee_delivery' => 1.50,
                'platform_fee_pickup' => 3.00,
                'delivery_fee' => 5.90,
                'merchant_fee_rate' => 3.42,
            ];

            foreach ($defaults as $key => $value) {
                FeeSetting::where('key', $key)->update(['value' => $value]);
            }
            
            return redirect()->route('admin.fee-settings.index')
                ->with('success', 'Configuraciones restablecidas a valores por defecto.');
        } catch (\Exception $e) {
            Log::error('Error resetting fee settings to defaults: ' . $e->getMessage());
            return back()->with('error', 'Error resetting default configurations.');
        }
    }
}
