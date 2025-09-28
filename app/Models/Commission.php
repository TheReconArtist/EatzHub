<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Commission extends Model
{
    use HasFactory;
    
    protected $fillable = [
        'order_id', 'restaurant_id', 'seller_id',
        'amount', 'commission_rate', 'order_total',
        'seller_type', 'status', 'calculated_at', 'notes',
        // Campos legacy para compatibilidad
        'order_amount', 'platform_commission_amount', 'seller_commission_amount',
        'platform_commission_rate', 'seller_commission_rate',
        'paid_at', 'payment_reference'
    ];
    
    protected $casts = [
        'amount' => 'decimal:2',
        'commission_rate' => 'decimal:2',
        'order_total' => 'decimal:2',
        'calculated_at' => 'datetime',
        // Campos legacy
        'order_amount' => 'decimal:2',
        'platform_commission_amount' => 'decimal:2',
        'seller_commission_amount' => 'decimal:2',
        'platform_commission_rate' => 'decimal:2',
        'seller_commission_rate' => 'decimal:2',
        'paid_at' => 'datetime',
    ];
    
    /**
     * Obtener la orden asociada a la comisión
     */
    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }
    
    /**
     * Obtener el restaurante asociado a la comisión
     */
    public function restaurant(): BelongsTo
    {
        return $this->belongsTo(Restaurant::class);
    }
    
    /**
     * Obtener el vendedor asociado a la comisión
     */
    public function seller(): BelongsTo
    {
        return $this->belongsTo(Seller::class);
    }
    
    /**
     * Scope para comisiones territoriales
     */
    public function scopeTerritorial($query)
    {
        return $query->where('seller_type', 'territorial');
    }
    
    /**
     * Scope para comisiones locales
     */
    public function scopeLocal($query)
    {
        return $query->where('seller_type', 'local');
    }
    
    /**
     * Scope para comisiones pendientes
     */
    public function scopePending($query)
    {
        return $query->where('status', 'pending');
    }
    
    /**
     * Scope para comisiones pagadas
     */
    public function scopePaid($query)
    {
        return $query->where('status', 'paid');
    }
    
    /**
     * Obtener el porcentaje de comisión de la plataforma
     */
    public function getPlatformCommissionPercentageAttribute()
    {
        return $this->platform_commission_rate ?? (100 - ($this->seller_commission_rate ?? 0));
    }
    
    /**
     * Obtener la ganancia de la plataforma
     */
    public function getPlatformEarningsAttribute()
    {
        return $this->platform_commission_amount ?? ($this->order_amount - ($this->seller_commission_amount ?? 0));
    }
    
    /**
     * Obtener la ganancia del seller
     */
    public function getSellerEarningsAttribute()
    {
        return $this->seller_commission_amount ?? 0;
    }
    
    /**
     * Obtener el total de la orden
     */
    public function getOrderTotalAttribute()
    {
        return $this->order_amount ?? 0;
    }
    
    /**
     * Obtener la tasa de comisión
     */
    public function getCommissionRateAttribute()
    {
        return $this->seller_commission_rate ?? 0;
    }
}
