<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Restaurant;
use App\Models\FeeSetting;
use App\Models\RestaurantFeeSetting;
use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class RestaurantTaxController extends Controller
{
    /**
     * Show the tax configuration form for a specific restaurant
     */
    public function index($restaurantId)
    {
        try {
            $restaurant = Restaurant::with([
                'activeFeeSettings.feeSetting',
                'user'
            ])->findOrFail($restaurantId);

            // Get all available fee settings (only essential ones or restaurant-assigned)
            $availableFeeSettings = FeeSetting::where('is_active', true)
                ->where(function($query) use ($restaurantId) {
                    $query->whereIn('key', [
                        'sales_tax_rate', 
                        'platform_fee_delivery', 
                        'platform_fee_pickup', 
                        'delivery_fee', 
                        'merchant_fee_rate'
                    ])
                    ->orWhereHas('restaurantAssignments', function($q) use ($restaurantId) {
                        $q->where('restaurant_id', $restaurantId)->where('is_active', true);
                    });
                })
                ->orderBy('sort_order')
                ->get();

            // Get current restaurant-specific fee assignments
            $currentFeeSettings = RestaurantFeeSetting::where('restaurant_id', $restaurantId)
                ->where('is_active', true)
                ->with('feeSetting')
                ->get()
                ->keyBy('fee_setting_id');

            // Get global Service Fee Rate
            $globalServiceFeeRate = Setting::where('key', 'service_fee_rate')->value('value') ?? 15.00;

            // Calculate current tax breakdown for display
            $sampleOrderAmount = 100; // Sample order for calculations
            $taxBreakdown = $this->calculateTaxBreakdown($restaurant, $sampleOrderAmount, $globalServiceFeeRate);

            return view('admin.restaurants.tax-settings', compact(
                'restaurant', 
                'availableFeeSettings', 
                'currentFeeSettings',
                'taxBreakdown',
                'sampleOrderAmount',
                'globalServiceFeeRate'
            ));

        } catch (\Exception $e) {
            Log::error('Error loading restaurant tax settings', [
                'restaurant_id' => $restaurantId,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);

            return redirect()->route('admin.restaurants.index')
                ->with('error', 'Unable to load tax settings for this restaurant.');
        }
    }

    /**
     * Update tax settings for a specific restaurant
     */
    public function update(Request $request, $restaurantId)
    {
        $request->validate([
            'tax_percentage' => 'required|numeric|min:0|max:100',
            'fee_settings' => 'array',
            'fee_settings.*.value' => 'nullable|numeric|min:0',
            'fee_settings.*.is_active' => 'boolean'
        ]);

        try {
            DB::beginTransaction();

            $restaurant = Restaurant::findOrFail($restaurantId);

            // Update restaurant tax percentage
            $restaurant->update([
                'tax_percentage' => $request->tax_percentage
            ]);

            // Update fee settings assignments
            if ($request->has('fee_settings')) {
                foreach ($request->fee_settings as $feeSettingId => $data) {
                    $isActive = isset($data['is_active']) && $data['is_active'];
                    $customValue = !empty($data['value']) ? $data['value'] : null;

                    // Find or create restaurant fee setting
                    $restaurantFeeSetting = RestaurantFeeSetting::where('restaurant_id', $restaurantId)
                        ->where('fee_setting_id', $feeSettingId)
                        ->first();

                    if ($restaurantFeeSetting) {
                        // Update existing
                        $restaurantFeeSetting->update([
                            'custom_value' => $customValue,
                            'is_active' => $isActive,
                            'assigned_by' => auth()->id(),
                            'assigned_at' => now(),
                            'notes' => $data['notes'] ?? null
                        ]);
                    } else if ($isActive) {
                        // Create new assignment only if active
                        RestaurantFeeSetting::create([
                            'restaurant_id' => $restaurantId,
                            'fee_setting_id' => $feeSettingId,
                            'custom_value' => $customValue,
                            'is_active' => true,
                            'assigned_by' => auth()->id(),
                            'assigned_at' => now(),
                            'notes' => $data['notes'] ?? null
                        ]);
                    }
                }
            }

            // Clear cache for fee settings
            FeeSetting::clearCache();

            DB::commit();

            Log::info('Restaurant tax settings updated', [
                'restaurant_id' => $restaurantId,
                'updated_by' => auth()->id(),
                'tax_percentage' => $request->tax_percentage
            ]);

            return redirect()->route('admin.restaurants.tax-settings', $restaurantId)
                ->with('success', 'Tax settings updated successfully for ' . $restaurant->name);

        } catch (\Exception $e) {
            DB::rollBack();

            Log::error('Error updating restaurant tax settings', [
                'restaurant_id' => $restaurantId,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);

            return redirect()->back()
                ->withInput()
                ->with('error', 'Failed to update tax settings. Please try again.');
        }
    }

    /**
     * Calculate tax breakdown for a sample order
     */
    private function calculateTaxBreakdown(Restaurant $restaurant, float $orderAmount, float $globalServiceFeeRate = 15.00): array
    {
        $breakdown = [
            'subtotal' => $orderAmount,
            'restaurant_tax' => 0,
            'service_fee' => 0,
            'fees' => [],
            'total_fees' => 0,
            'total' => $orderAmount
        ];

        // Calculate restaurant-specific tax
        if ($restaurant->tax_percentage > 0) {
            $breakdown['restaurant_tax'] = round(($orderAmount * $restaurant->tax_percentage) / 100, 2);
        }

        // Calculate global Service Fee
        if ($globalServiceFeeRate > 0) {
            $breakdown['service_fee'] = round(($orderAmount * $globalServiceFeeRate) / 100, 2);
        }

        // Calculate assigned fee settings
        $restaurantFeeSettings = RestaurantFeeSetting::where('restaurant_id', $restaurant->id)
            ->where('is_active', true)
            ->with('feeSetting')
            ->get();

        foreach ($restaurantFeeSettings as $rfs) {
            if (!$rfs->feeSetting || !$rfs->feeSetting->is_active) {
                continue;
            }

            $feeSetting = $rfs->feeSetting;
            $value = $rfs->custom_value ?? $feeSetting->value;

            if ($feeSetting->type === 'percentage') {
                $amount = round(($orderAmount * $value) / 100, 2);
            } else {
                $amount = $value;
            }

            // Apply min/max limits
            if ($feeSetting->min_amount && $amount < $feeSetting->min_amount) {
                $amount = $feeSetting->min_amount;
            }
            if ($feeSetting->max_amount && $amount > $feeSetting->max_amount) {
                $amount = $feeSetting->max_amount;
            }

            $breakdown['fees'][] = [
                'name' => $feeSetting->name,
                'type' => $feeSetting->type,
                'value' => $value,
                'amount' => $amount,
                'is_custom' => !is_null($rfs->custom_value)
            ];

            $breakdown['total_fees'] += $amount;
        }

        $breakdown['total'] = $breakdown['subtotal'] + $breakdown['restaurant_tax'] + $breakdown['service_fee'] + $breakdown['total_fees'];

        return $breakdown;
    }
}