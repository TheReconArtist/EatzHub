<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Cache;

class FeeSetting extends Model
{
    use HasFactory;

    protected $fillable = [
        'key',
        'name',
        'description',
        'type',
        'value',
        'min_amount',
        'max_amount',
        'is_active',
        'applies_to_delivery',
        'applies_to_pickup',
        'conditions',
        'sort_order',
    ];

    protected $casts = [
        'value' => 'decimal:4',
        'min_amount' => 'decimal:2',
        'max_amount' => 'decimal:2',
        'is_active' => 'boolean',
        'applies_to_delivery' => 'boolean',
        'applies_to_pickup' => 'boolean',
        'conditions' => 'json',
    ];

    /**
     * Get restaurant assignments for this fee setting
     */
    public function restaurantAssignments(): HasMany
    {
        return $this->hasMany(RestaurantFeeSetting::class);
    }

    /**
     * Get active restaurant assignments for this fee setting
     */
    public function activeRestaurantAssignments(): HasMany
    {
        return $this->hasMany(RestaurantFeeSetting::class)->where('is_active', true);
    }

    /**
     * Obtener configuración de tarifa por clave
     */
    public static function getByKey($key)
    {
        return Cache::remember("fee_setting_{$key}", 3600, function () use ($key) {
            return self::where('key', $key)->where('is_active', true)->first();
        });
    }

    /**
     * Calcular todas las tarifas para un pedido (método global, usado como fallback)
     */
    public static function calculateOrderFees($subtotal, $deliveryType = 'delivery', $tipAmount = 0)
    {
        $fees = [];
        $totalFees = 0;

        // Obtener todas las configuraciones activas
        $feeSettings = Cache::remember('active_fee_settings', 3600, function () {
            return self::where('is_active', true)
                ->orderBy('sort_order')
                ->get();
        });

        foreach ($feeSettings as $setting) {
            // Verificar si aplica al tipo de entrega
            if ($deliveryType === 'delivery' && !$setting->applies_to_delivery) {
                continue;
            }
            if ($deliveryType === 'pickup' && !$setting->applies_to_pickup) {
                continue;
            }

            $amount = self::calculateFeeAmount($setting, $subtotal);
            
            $fees[] = [
                'key' => $setting->key,
                'name' => $setting->name,
                'type' => $setting->type,
                'value' => $setting->value,
                'amount' => $amount,
                'description' => $setting->description,
            ];
            
            $totalFees += $amount;
        }

        return [
            'subtotal' => $subtotal,
            'fees' => $fees,
            'total_fees' => round($totalFees, 2),
            'total' => round($subtotal + $totalFees + $tipAmount, 2),
            'restaurant_specific' => false,
        ];
    }

    /**
     * Calcular el monto de una tarifa específica
     */
    public static function calculateFeeAmount($setting, $baseAmount)
    {
        if ($setting->type === 'percentage') {
            $amount = $baseAmount * ($setting->value / 100);
        } else {
            $amount = $setting->value;
        }

        // Aplicar límites mínimos y máximos
        if ($setting->min_amount && $amount < $setting->min_amount) {
            $amount = $setting->min_amount;
        }
        if ($setting->max_amount && $amount > $setting->max_amount) {
            $amount = $setting->max_amount;
        }

        return round($amount, 2);
    }

    /**
     * Obtener desglose detallado de tarifas para mostrar al usuario (legacy method)
     */
    public static function getOrderBreakdown($subtotal, $deliveryType = 'delivery', $tipAmount = 0)
    {
        $calculation = self::calculateOrderFees($subtotal, $deliveryType, $tipAmount);
        
        // Convert to legacy format for backward compatibility
        $breakdown = [
            'subtotal' => $calculation['subtotal'],
            'tax_amount' => 0,
            'platform_fee' => 0,
            'delivery_fee' => 0,
            'merchant_fee' => 0,
            'tip_amount' => $tipAmount,
            'total_amount' => $calculation['total']
        ];

        // Map fees to legacy fields
        foreach ($calculation['fees'] as $fee) {
            switch ($fee['key']) {
                case 'sales_tax_rate':
                    $breakdown['tax_amount'] = $fee['amount'];
                    break;
                case 'platform_fee_delivery':
                case 'platform_fee_pickup':
                    $breakdown['platform_fee'] = $fee['amount'];
                    break;
                case 'delivery_fee':
                    $breakdown['delivery_fee'] = $fee['amount'];
                    break;
                case 'merchant_fee_rate':
                    $breakdown['merchant_fee'] = $fee['amount'];
                    break;
            }
        }

        // Format numbers
        foreach ($breakdown as $key => $value) {
            $breakdown[$key] = number_format($value, 2);
        }

        return $breakdown;
    }

    /**
     * Check if this fee setting is assigned to any restaurants
     */
    public function hasRestaurantAssignments(): bool
    {
        return $this->restaurantAssignments()->exists();
    }

    /**
     * Get count of restaurants using this fee setting
     */
    public function getRestaurantCountAttribute(): int
    {
        return $this->activeRestaurantAssignments()->count();
    }

    /**
     * Limpiar caché de configuraciones
     */
    public static function clearCache()
    {
        Cache::forget('active_fee_settings');
        
        $keys = ['sales_tax_rate', 'platform_fee_delivery', 'platform_fee_pickup', 'delivery_fee', 'merchant_fee_rate'];
        foreach ($keys as $key) {
            Cache::forget("fee_setting_{$key}");
        }
    }

    /**
     * Boot method para limpiar caché cuando se modifica
     */
    protected static function boot()
    {
        parent::boot();

        static::saved(function () {
            self::clearCache();
        });

        static::deleted(function () {
            self::clearCache();
        });
    }
}
