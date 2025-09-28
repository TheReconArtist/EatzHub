<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Carbon\Carbon;

class ShipdayEarning extends Model
{
    use HasFactory;

    protected $fillable = [
        'order_id',
        'order_number',
        'delivery_fee_fixed',
        'tip_amount',
        'total_amount',
        'status',
        'earned_at',
        'paid_at',
        'payment_reference',
        'payment_details',
        'notes',
    ];

    protected $casts = [
        'delivery_fee_fixed' => 'decimal:2',
        'tip_amount' => 'decimal:2',
        'total_amount' => 'decimal:2',
        'earned_at' => 'datetime',
        'paid_at' => 'datetime',
        'payment_details' => 'json',
    ];

    // Estados del pago
    const STATUS_PENDING = 'pending';
    const STATUS_PAID = 'paid';
    const STATUS_CANCELLED = 'cancelled';

    /**
     * Obtener la orden asociada
     */
    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }

    /**
     * Scope para earnings pendientes
     */
    public function scopePending($query)
    {
        return $query->where('status', self::STATUS_PENDING);
    }

    /**
     * Scope para earnings pagados
     */
    public function scopePaid($query)
    {
        return $query->where('status', self::STATUS_PAID);
    }

    /**
     * Scope para earnings de esta semana
     */
    public function scopeCurrentWeek($query)
    {
        $startOfWeek = Carbon::now()->startOfWeek(); // Lunes
        $endOfWeek = Carbon::now()->endOfWeek();     // Domingo
        
        return $query->whereBetween('earned_at', [$startOfWeek, $endOfWeek]);
    }

    /**
     * Scope para earnings de semana pasada
     */
    public function scopeLastWeek($query)
    {
        $startOfLastWeek = Carbon::now()->subWeek()->startOfWeek();
        $endOfLastWeek = Carbon::now()->subWeek()->endOfWeek();
        
        return $query->whereBetween('earned_at', [$startOfLastWeek, $endOfLastWeek]);
    }

    /**
     * Calcular total a pagar a Shipday (delivery fijo + tips)
     */
    public static function calculateShipdayAmount($deliveryType, $tipAmount = 0)
    {
        // Solo deliveries pagan a Shipday, pickup no
        if ($deliveryType !== 'delivery') {
            return 0;
        }

        $deliveryFeeFixed = 5.90; // Cantidad fija que cobra Shipday
        $tipTotal = $tipAmount;   // 100% del tip va a Shipday
        
        return round($deliveryFeeFixed + $tipTotal, 2);
    }

    /**
     * Crear earning para una orden
     */
    public static function createForOrder(Order $order)
    {
        // Solo crear si es delivery
        if ($order->delivery_type !== 'delivery') {
            return null;
        }

        // Verificar si ya existe
        $existing = self::where('order_id', $order->id)->first();
        if ($existing) {
            return $existing;
        }

        $totalAmount = self::calculateShipdayAmount($order->delivery_type, $order->tip_amount);

        return self::create([
            'order_id' => $order->id,
            'order_number' => $order->order_number,
            'delivery_fee_fixed' => 5.90,
            'tip_amount' => $order->tip_amount,
            'total_amount' => $totalAmount,
            'status' => self::STATUS_PENDING,
            'earned_at' => now(),
        ]);
    }

    /**
     * Marcar como pagado
     */
    public function markAsPaid($paymentReference = null, $paymentDetails = null)
    {
        $this->update([
            'status' => self::STATUS_PAID,
            'paid_at' => now(),
            'payment_reference' => $paymentReference,
            'payment_details' => $paymentDetails,
        ]);
    }

    /**
     * Obtener total pendiente para pagar
     */
    public static function getTotalPending()
    {
        return self::pending()->sum('total_amount');
    }

    /**
     * Obtener total pendiente de esta semana
     */
    public static function getTotalPendingThisWeek()
    {
        return self::pending()->currentWeek()->sum('total_amount');
    }

    /**
     * Obtener total pagado esta semana
     */
    public static function getTotalPaidThisWeek()
    {
        return self::paid()->currentWeek()->sum('total_amount');
    }

    /**
     * Obtener estadísticas semanales
     */
    public static function getWeeklyStats()
    {
        return [
            'pending_total' => self::getTotalPending(),
            'pending_this_week' => self::getTotalPendingThisWeek(),
            'paid_this_week' => self::getTotalPaidThisWeek(),
            'pending_count' => self::pending()->count(),
            'avg_per_delivery' => self::pending()->avg('total_amount') ?? 0,
        ];
    }

    /**
     * Verificar si está pagado
     */
    public function isPaid()
    {
        return $this->status === self::STATUS_PAID;
    }

    /**
     * Verificar si está pendiente
     */
    public function isPending()
    {
        return $this->status === self::STATUS_PENDING;
    }
} 