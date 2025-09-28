<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Restaurant;
use App\Models\FeeSetting;
use App\Models\RestaurantFeeSetting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class RestaurantFeeController extends Controller
{
    /**
     * Display restaurant fee management page
     */
    public function index(Request $request)
    {
        $query = Restaurant::with(['feeSettings.feeSetting', 'user'])
            ->where('is_active', true);

        // Search functionality
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhereHas('user', function($userQuery) use ($search) {
                      $userQuery->where('name', 'like', "%{$search}%");
                  });
            });
        }

        // Filter by fee assignment status
        if ($request->filled('fee_status')) {
            if ($request->fee_status === 'assigned') {
                $query->whereHas('feeSettings');
            } elseif ($request->fee_status === 'unassigned') {
                $query->whereDoesntHave('feeSettings');
            }
        }

        $restaurants = $query->paginate(15);
        $availableFees = FeeSetting::where('is_active', true)
            ->orderBy('sort_order')
            ->get();

        $stats = [
            'total_restaurants' => Restaurant::where('is_active', true)->count(),
            'with_custom_fees' => Restaurant::whereHas('feeSettings')->count(),
            'using_global_fees' => Restaurant::whereDoesntHave('feeSettings')->count(),
            'total_assignments' => RestaurantFeeSetting::where('is_active', true)->count(),
        ];

        return view('admin.restaurant-fees.index', compact('restaurants', 'availableFees', 'stats'));
    }

    /**
     * Show fee management for specific restaurant
     */
    public function show(Restaurant $restaurant)
    {
        $restaurant->load(['feeSettings.feeSetting', 'user']);
        
        $availableFees = FeeSetting::where('is_active', true)
            ->orderBy('sort_order')
            ->get();

        $assignedFeeIds = $restaurant->feeSettings->pluck('fee_setting_id')->toArray();
        $unassignedFees = $availableFees->whereNotIn('id', $assignedFeeIds);

        // Calculate preview with current settings
        $preview = $this->calculatePreview($restaurant, 35.00, 'delivery');

        return view('admin.restaurant-fees.show', compact('restaurant', 'availableFees', 'unassignedFees', 'preview'));
    }

    /**
     * Assign fee setting to restaurant
     */
    public function assign(Request $request, Restaurant $restaurant)
    {
        $request->validate([
            'fee_setting_id' => 'required|exists:fee_settings,id',
            'custom_value' => 'nullable|numeric|min:0',
            'notes' => 'nullable|string|max:500',
        ]);

        // Check if already assigned
        $existing = RestaurantFeeSetting::where('restaurant_id', $restaurant->id)
            ->where('fee_setting_id', $request->fee_setting_id)
            ->first();

        if ($existing) {
            return response()->json([
                'success' => false,
                'message' => 'This fee is already assigned to the restaurant'
            ]);
        }

        $assignment = RestaurantFeeSetting::create([
            'restaurant_id' => $restaurant->id,
            'fee_setting_id' => $request->fee_setting_id,
            'custom_value' => $request->custom_value,
            'notes' => $request->notes,
            'assigned_by' => Auth::id(),
            'assigned_at' => now(),
            'is_active' => true,
        ]);

        $feeSetting = FeeSetting::find($request->fee_setting_id);

        return response()->json([
            'success' => true,
            'message' => "Fee '{$feeSetting->name}' assigned successfully",
            'assignment' => $assignment->load('feeSetting')
        ]);
    }

    /**
     * Get assignment data for editing
     */
    public function getAssignment(Restaurant $restaurant, RestaurantFeeSetting $assignment)
    {
        return response()->json([
            'success' => true,
            'assignment' => $assignment->load('feeSetting')
        ]);
    }

    /**
     * Update restaurant fee assignment
     */
    public function update(Request $request, Restaurant $restaurant, RestaurantFeeSetting $assignment)
    {
        $request->validate([
            'custom_value' => 'nullable|numeric|min:0',
            'notes' => 'nullable|string|max:500',
            'is_active' => 'required|boolean',
        ]);

        $assignment->update([
            'custom_value' => $request->custom_value,
            'notes' => $request->notes,
            'is_active' => $request->is_active,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Fee assignment updated successfully',
            'assignment' => $assignment->load('feeSetting')
        ]);
    }

    /**
     * Remove fee assignment from restaurant
     */
    public function unassign(Restaurant $restaurant, RestaurantFeeSetting $assignment)
    {
        $feeName = $assignment->feeSetting->name;
        $assignment->delete();

        return response()->json([
            'success' => true,
            'message' => "Fee '{$feeName}' removed from restaurant"
        ]);
    }

    /**
     * Bulk assign fees to multiple restaurants
     */
    public function bulkAssign(Request $request)
    {
        $request->validate([
            'restaurant_ids' => 'required|array',
            'restaurant_ids.*' => 'exists:restaurants,id',
            'fee_setting_id' => 'required|exists:fee_settings,id',
            'custom_value' => 'nullable|numeric|min:0',
            'notes' => 'nullable|string|max:500',
        ]);

        $assigned = 0;
        $skipped = 0;

        DB::transaction(function() use ($request, &$assigned, &$skipped) {
            foreach ($request->restaurant_ids as $restaurantId) {
                // Check if already assigned
                $exists = RestaurantFeeSetting::where('restaurant_id', $restaurantId)
                    ->where('fee_setting_id', $request->fee_setting_id)
                    ->exists();

                if ($exists) {
                    $skipped++;
                    continue;
                }

                RestaurantFeeSetting::create([
                    'restaurant_id' => $restaurantId,
                    'fee_setting_id' => $request->fee_setting_id,
                    'custom_value' => $request->custom_value,
                    'notes' => $request->notes,
                    'assigned_by' => Auth::id(),
                    'assigned_at' => now(),
                    'is_active' => true,
                ]);

                $assigned++;
            }
        });

        $feeSetting = FeeSetting::find($request->fee_setting_id);

        return response()->json([
            'success' => true,
            'message' => "Fee '{$feeSetting->name}' assigned to {$assigned} restaurants" . 
                        ($skipped > 0 ? " ({$skipped} already had this fee)" : "")
        ]);
    }

    /**
     * Calculate fee preview for restaurant
     */
    public function preview(Request $request, Restaurant $restaurant)
    {
        $request->validate([
            'subtotal' => 'required|numeric|min:0',
            'order_type' => 'required|in:delivery,pickup',
        ]);

        $preview = $this->calculatePreview($restaurant, $request->subtotal, $request->order_type);

        return response()->json([
            'success' => true,
            'preview' => $preview
        ]);
    }

    /**
     * Reset restaurant to global fee settings
     */
    public function resetToGlobal(Restaurant $restaurant)
    {
        $count = $restaurant->feeSettings()->count();
        $restaurant->feeSettings()->delete();

        return response()->json([
            'success' => true,
            'message' => "Restaurant reset to global fee settings ({$count} custom fees removed)"
        ]);
    }

    /**
     * Copy fee settings from one restaurant to another
     */
    public function copyFees(Request $request, Restaurant $restaurant)
    {
        $request->validate([
            'source_restaurant_id' => 'required|exists:restaurants,id',
        ]);

        $sourceRestaurant = Restaurant::find($request->source_restaurant_id);
        $sourceFees = $sourceRestaurant->feeSettings;

        if ($sourceFees->isEmpty()) {
            return response()->json([
                'success' => false,
                'message' => 'Source restaurant has no custom fee settings'
            ]);
        }

        $copied = 0;
        $skipped = 0;

        DB::transaction(function() use ($restaurant, $sourceFees, &$copied, &$skipped) {
            foreach ($sourceFees as $sourceFee) {
                // Check if already assigned
                $exists = RestaurantFeeSetting::where('restaurant_id', $restaurant->id)
                    ->where('fee_setting_id', $sourceFee->fee_setting_id)
                    ->exists();

                if ($exists) {
                    $skipped++;
                    continue;
                }

                RestaurantFeeSetting::create([
                    'restaurant_id' => $restaurant->id,
                    'fee_setting_id' => $sourceFee->fee_setting_id,
                    'custom_value' => $sourceFee->custom_value,
                    'notes' => "Copied from {$sourceRestaurant->name}",
                    'assigned_by' => Auth::id(),
                    'assigned_at' => now(),
                    'is_active' => $sourceFee->is_active,
                ]);

                $copied++;
            }
        });

        return response()->json([
            'success' => true,
            'message' => "Copied {$copied} fee settings from {$sourceRestaurant->name}" . 
                        ($skipped > 0 ? " ({$skipped} already existed)" : "")
        ]);
    }

    /**
     * Helper method to calculate fee preview
     */
    private function calculatePreview(Restaurant $restaurant, float $subtotal, string $orderType): array
    {
        // Check if restaurant has custom fees
        if ($restaurant->feeSettings()->exists()) {
            $calculation = $restaurant->calculateOrderFees($subtotal, $orderType);
        } else {
            $calculation = FeeSetting::calculateOrderFees($subtotal, $orderType);
        }

        return [
            'subtotal' => number_format($subtotal, 2),
            'fees' => collect($calculation['fees'])->map(function($fee) {
                return [
                    'name' => $fee['name'],
                    'type' => $fee['type'],
                    'value' => $fee['value'],
                    'amount' => number_format($fee['amount'], 2),
                ];
            }),
            'total_fees' => number_format($calculation['total_fees'], 2),
            'total' => number_format($calculation['total'], 2),
            'using_custom_fees' => $calculation['restaurant_specific'] ?? false,
        ];
    }
}
