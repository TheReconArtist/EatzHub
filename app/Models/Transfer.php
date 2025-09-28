<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Transfer extends Model
{
    use HasFactory;
    
    protected $fillable = [
        'stripe_transfer_id',
        'order_id',
        'restaurant_id',
        'payment_intent_id',
        'amount',
        'currency',
        'status',
        'description',
        'metadata',
        'processed_at',
        'failed_at',
        'failure_reason'
    ];
    
    protected $casts = [
        'amount' => 'decimal:2',
        'metadata' => 'array',
        'processed_at' => 'datetime',
        'failed_at' => 'datetime',
    ];
    
    // Estados de transferencia
    const STATUS_PENDING = 'pending';
    const STATUS_PAID = 'paid';
    const STATUS_FAILED = 'failed';
    const STATUS_CANCELED = 'canceled';
    
    /**
     * Obtener la orden asociada
     */
    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }
    
    /**
     * Obtener el restaurante asociado
     */
    public function restaurant(): BelongsTo
    {
        return $this->belongsTo(Restaurant::class);
    }
    
    /**
     * Scope para transferencias exitosas
     */
    public function scopeSuccessful($query)
    {
        return $query->where('status', self::STATUS_PAID);
    }
    
    /**
     * Scope para transferencias fallidas
     */
    public function scopeFailed($query)
    {
        return $query->where('status', self::STATUS_FAILED);
    }
    
    /**
     * Scope para transferencias pendientes
     */
    public function scopePending($query)
    {
        return $query->where('status', self::STATUS_PENDING);
    }
    
    /**
     * Marcar como procesada
     */
    public function markAsProcessed()
    {
        $this->update([
            'status' => self::STATUS_PAID,
            'processed_at' => now(),
        ]);
    }
    
    /**
     * Marcar como fallida
     */
    public function markAsFailed($reason = null)
    {
        $this->update([
            'status' => self::STATUS_FAILED,
            'failed_at' => now(),
            'failure_reason' => $reason,
        ]);
    }
    
    /**
     * Obtener el monto en formato legible
     */
    public function getFormattedAmountAttribute()
    {
        return '$' . number_format($this->amount, 2);
    }
}
