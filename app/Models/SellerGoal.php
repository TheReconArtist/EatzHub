<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Carbon\Carbon;

class SellerGoal extends Model
{
    use HasFactory;

    protected $fillable = [
        'seller_id', 'title', 'description', 'type', 'target_value', 'current_value',
        'unit', 'period_type', 'start_date', 'end_date', 'bonus_amount', 'bonus_type',
        'status', 'completed_at', 'completion_percentage', 'auto_track', 'tracking_config',
        'is_active', 'priority', 'notifications_config'
    ];

    protected $casts = [
        'target_value' => 'decimal:2',
        'current_value' => 'decimal:2',
        'bonus_amount' => 'decimal:2',
        'completion_percentage' => 'decimal:2',
        'start_date' => 'date',
        'end_date' => 'date',
        'completed_at' => 'datetime',
        'auto_track' => 'boolean',
        'is_active' => 'boolean',
        'tracking_config' => 'array',
        'notifications_config' => 'array',
    ];

    /**
     * Obtener el vendedor asociado
     */
    public function seller(): BelongsTo
    {
        return $this->belongsTo(Seller::class);
    }

    /**
     * Obtener los bonos asociados a esta meta
     */
    public function bonuses(): HasMany
    {
        return $this->hasMany(SellerBonus::class, 'goal_id');
    }

    /**
     * Verificar si la meta está activa
     */
    public function isActive(): bool
    {
        return $this->is_active && 
               $this->status === 'active' && 
               Carbon::today()->between($this->start_date, $this->end_date);
    }

    /**
     * Verificar si la meta está completada
     */
    public function isCompleted(): bool
    {
        return $this->status === 'completed' || $this->completion_percentage >= 100;
    }

    /**
     * Calcular el progreso de la meta
     */
    public function calculateProgress(): float
    {
        if ($this->target_value <= 0) {
            return 0;
        }

        $percentage = ($this->current_value / $this->target_value) * 100;
        return min(100, max(0, $percentage));
    }

    /**
     * Actualizar el progreso automáticamente
     */
    public function updateProgress(): void
    {
        if (!$this->auto_track || !$this->isActive()) {
            return;
        }

        $newValue = $this->calculateCurrentValue();
        
        $this->update([
            'current_value' => $newValue,
            'completion_percentage' => $this->calculateProgress()
        ]);

        // Verificar si se completó la meta
        if ($this->completion_percentage >= 100 && $this->status === 'active') {
            $this->update([
                'status' => 'completed',
                'completed_at' => now()
            ]);
        }
    }

    /**
     * Calcular el valor actual basado en el tipo de meta
     */
    protected function calculateCurrentValue(): float
    {
        switch ($this->type) {
            case 'restaurants':
                return Restaurant::where('seller_id', $this->seller_id)
                    ->whereBetween('created_at', [$this->start_date, $this->end_date])
                    ->count();

            case 'revenue':
                return Commission::where('seller_id', $this->seller_id)
                    ->whereBetween('created_at', [$this->start_date, $this->end_date])
                    ->sum('seller_commission_amount');

            case 'orders':
                return Order::whereIn('restaurant_id', function($query) {
                        $query->select('id')
                            ->from('restaurants')
                            ->where('seller_id', $this->seller_id);
                    })
                    ->whereBetween('created_at', [$this->start_date, $this->end_date])
                    ->count();

            default:
                return $this->current_value;
        }
    }

    /**
     * Obtener el color del progreso según el porcentaje
     */
    public function getProgressColor(): string
    {
        if ($this->completion_percentage >= 100) return 'text-green-600';
        if ($this->completion_percentage >= 75) return 'text-blue-600';
        if ($this->completion_percentage >= 50) return 'text-yellow-600';
        if ($this->completion_percentage >= 25) return 'text-orange-600';
        return 'text-red-600';
    }

    /**
     * Obtener el estado en español
     */
    public function getStatusLabel(): string
    {
        return match($this->status) {
            'active' => 'Activa',
            'completed' => 'Completada',
            'failed' => 'No alcanzada',
            'paused' => 'Pausada',
            default => 'Desconocido'
        };
    }

    /**
     * Obtener el tipo en español
     */
    public function getTypeLabel(): string
    {
        return match($this->type) {
            'restaurants' => 'Restaurantes',
            'revenue' => 'Ingresos',
            'orders' => 'Órdenes',
            'custom' => 'Personalizada',
            default => 'Desconocido'
        };
    }
}
