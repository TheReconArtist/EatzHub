<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class RestaurantFeeSetting extends Model
{
    use HasFactory;

    protected $fillable = [
        'restaurant_id',
        'fee_setting_id',
        'custom_value',
        'is_active',
        'notes',
        'assigned_by',
        'assigned_at',
    ];

    protected $casts = [
        'custom_value' => 'decimal:2',
        'is_active' => 'boolean',
        'assigned_at' => 'datetime',
    ];

    /**
     * Get the restaurant that owns this fee setting assignment
     */
    public function restaurant(): BelongsTo
    {
        return $this->belongsTo(Restaurant::class);
    }

    /**
     * Get the fee setting that is assigned
     */
    public function feeSetting(): BelongsTo
    {
        return $this->belongsTo(FeeSetting::class);
    }

    /**
     * Get the admin user who assigned this fee
     */
    public function assignedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'assigned_by');
    }

    /**
     * Get the effective value for this fee setting
     * Returns custom_value if set, otherwise the default fee setting value
     */
    public function getEffectiveValueAttribute(): float
    {
        return $this->custom_value ?? $this->feeSetting->value;
    }

    /**
     * Calculate the fee amount for a given subtotal
     */
    public function calculateFeeAmount(float $subtotal): float
    {
        $value = $this->effective_value;
        $feeSetting = $this->feeSetting;
        
        if ($feeSetting->type === 'percentage') {
            $amount = ($subtotal * $value) / 100;
        } else {
            $amount = $value;
        }

        // Apply min/max limits if set
        if ($feeSetting->min_amount && $amount < $feeSetting->min_amount) {
            $amount = $feeSetting->min_amount;
        }
        
        if ($feeSetting->max_amount && $amount > $feeSetting->max_amount) {
            $amount = $feeSetting->max_amount;
        }

        return round($amount, 2);
    }

    /**
     * Scope to get active fee settings for a restaurant
     */
    public function scopeActiveForRestaurant($query, $restaurantId)
    {
        return $query->where('restaurant_id', $restaurantId)
                    ->where('is_active', true)
                    ->with(['feeSetting' => function($q) {
                        $q->where('is_active', true);
                    }]);
    }

    /**
     * Scope to get fees that apply to delivery orders
     */
    public function scopeForDelivery($query)
    {
        return $query->whereHas('feeSetting', function($q) {
            $q->where('applies_to_delivery', true);
        });
    }

    /**
     * Scope to get fees that apply to pickup orders
     */
    public function scopeForPickup($query)
    {
        return $query->whereHas('feeSetting', function($q) {
            $q->where('applies_to_pickup', true);
        });
    }
}
