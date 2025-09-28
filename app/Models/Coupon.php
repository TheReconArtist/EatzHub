<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Coupon extends Model
{
    use HasFactory;
    
    protected $fillable = [
        'code', 'name', 'description', 'type',
        'value', 'min_order_amount', 'max_discount_amount',
        'usage_limit', 'usage_limit_per_user', 'restaurant_id',
        'is_active', 'starts_at', 'expires_at'
    ];
    
    protected $casts = [
        'is_active' => 'boolean',
        'value' => 'decimal:2',
        'min_order_amount' => 'decimal:2',
        'max_discount_amount' => 'decimal:2',
        'usage_limit' => 'integer',
        'usage_limit_per_user' => 'integer',
        'starts_at' => 'datetime',
        'expires_at' => 'datetime',
    ];
    
    /**
     * Obtener el restaurante asociado al cupón
     */
    public function restaurant(): BelongsTo
    {
        return $this->belongsTo(Restaurant::class);
    }
    
    /**
     * Obtener los pedidos que han usado este cupón
     */
    public function orders(): HasMany
    {
        return $this->hasMany(Order::class);
    }
}
