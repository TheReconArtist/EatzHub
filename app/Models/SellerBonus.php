<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SellerBonus extends Model
{
    use HasFactory;

    protected $fillable = [
        'seller_id', 'goal_id', 'title', 'description', 'type', 'amount', 'amount_type',
        'base_amount', 'achievement_criteria', 'required_value', 'metric_type',
        'valid_from', 'valid_until', 'is_recurring', 'status', 'achieved_at',
        'paid_at', 'payment_reference', 'priority', 'auto_calculate',
        'notification_config', 'admin_notes'
    ];

    protected $casts = [
        'amount' => 'decimal:2',
        'base_amount' => 'decimal:2',
        'required_value' => 'decimal:2',
        'achievement_criteria' => 'array',
        'valid_from' => 'date',
        'valid_until' => 'date',
        'is_recurring' => 'boolean',
        'achieved_at' => 'datetime',
        'paid_at' => 'datetime',
        'auto_calculate' => 'boolean',
        'notification_config' => 'array',
    ];

    /**
     * Obtener el vendedor
     */
    public function seller(): BelongsTo
    {
        return $this->belongsTo(Seller::class);
    }

    /**
     * Obtener la meta asociada (si la hay)
     */
    public function goal(): BelongsTo
    {
        return $this->belongsTo(SellerGoal::class, 'goal_id');
    }

    /**
     * Verificar si el bono está vigente
     */
    public function isValid(): bool
    {
        $today = now()->toDateString();
        
        if ($this->valid_from && $today < $this->valid_from) {
            return false;
        }
        
        if ($this->valid_until && $today > $this->valid_until) {
            return false;
        }
        
        return true;
    }

    /**
     * Verificar si el bono puede ser logrado
     */
    public function canBeAchieved(): bool
    {
        return $this->status === 'pending' && $this->isValid();
    }

    /**
     * Calcular el monto del bono
     */
    public function calculateAmount(): float
    {
        if ($this->amount_type === 'fixed') {
            return (float) $this->amount;
        }
        
        // Para porcentaje, necesitamos un monto base
        if ($this->amount_type === 'percentage' && $this->base_amount) {
            return ($this->base_amount * $this->amount) / 100;
        }
        
        return 0;
    }

    /**
     * Verificar si se cumplen los criterios para el bono
     */
    public function checkAchievementCriteria(): bool
    {
        if (!$this->auto_calculate || !$this->canBeAchieved()) {
            return false;
        }

        $criteria = $this->achievement_criteria;
        
        if (empty($criteria)) {
            return false;
        }

        // Verificar criterios según el tipo de bono
        switch ($this->type) {
            case 'goal_completion':
                return $this->checkGoalCompletion();
                
            case 'milestone':
                return $this->checkMilestone();
                
            case 'performance':
                return $this->checkPerformance();
                
            case 'recruitment':
                return $this->checkRecruitment();
                
            case 'retention':
                return $this->checkRetention();
                
            default:
                return false;
        }
    }

    /**
     * Verificar criterios de meta completada
     */
    protected function checkGoalCompletion(): bool
    {
        if (!$this->goal) {
            return false;
        }

        return $this->goal->isCompleted();
    }

    /**
     * Verificar criterios de hito
     */
    protected function checkMilestone(): bool
    {
        $criteria = $this->achievement_criteria;
        $metric = $criteria['metric'] ?? null;
        $threshold = $criteria['threshold'] ?? 0;

        if (!$metric || !$threshold) {
            return false;
        }

        $currentValue = $this->getCurrentMetricValue($metric);
        
        return $currentValue >= $threshold;
    }

    /**
     * Verificar criterios de rendimiento
     */
    protected function checkPerformance(): bool
    {
        // Implementar lógica específica de rendimiento
        return false;
    }

    /**
     * Verificar criterios de reclutamiento
     */
    protected function checkRecruitment(): bool
    {
        $criteria = $this->achievement_criteria;
        $requiredRestaurants = $criteria['restaurants'] ?? 0;
        $timeframe = $criteria['timeframe'] ?? 'month'; // month, quarter, year

        $startDate = match($timeframe) {
            'month' => now()->startOfMonth(),
            'quarter' => now()->startOfQuarter(),
            'year' => now()->startOfYear(),
            default => now()->startOfMonth()
        };

        $restaurantsCount = Restaurant::where('seller_id', $this->seller_id)
            ->where('created_at', '>=', $startDate)
            ->count();

        return $restaurantsCount >= $requiredRestaurants;
    }

    /**
     * Verificar criterios de retención
     */
    protected function checkRetention(): bool
    {
        // Implementar lógica de retención
        return false;
    }

    /**
     * Obtener valor actual de una métrica
     */
    protected function getCurrentMetricValue(string $metric): float
    {
        switch ($metric) {
            case 'restaurants_count':
                return Restaurant::where('seller_id', $this->seller_id)->count();
                
            case 'monthly_revenue':
                return Commission::where('seller_id', $this->seller_id)
                    ->whereMonth('created_at', now()->month)
                    ->sum('seller_commission_amount');
                    
            case 'total_revenue':
                return Commission::where('seller_id', $this->seller_id)
                    ->sum('seller_commission_amount');
                    
            default:
                return 0;
        }
    }

    /**
     * Marcar como logrado
     */
    public function markAsAchieved(): void
    {
        $this->update([
            'status' => 'achieved',
            'achieved_at' => now(),
        ]);

        // Aquí se puede disparar una notificación
    }

    /**
     * Marcar como pagado
     */
    public function markAsPaid(string $paymentReference = null): void
    {
        $this->update([
            'status' => 'paid',
            'paid_at' => now(),
            'payment_reference' => $paymentReference,
        ]);
    }

    /**
     * Obtener el estado en español
     */
    public function getStatusLabel(): string
    {
        return match($this->status) {
            'pending' => 'Pendiente',
            'achieved' => 'Logrado',
            'paid' => 'Pagado',
            'expired' => 'Expirado',
            'cancelled' => 'Cancelado',
            default => 'Desconocido'
        };
    }

    /**
     * Obtener el tipo en español
     */
    public function getTypeLabel(): string
    {
        return match($this->type) {
            'goal_completion' => 'Completar Meta',
            'milestone' => 'Hito',
            'performance' => 'Rendimiento',
            'recruitment' => 'Reclutamiento',
            'retention' => 'Retención',
            'seasonal' => 'Estacional',
            'manual' => 'Manual',
            default => 'Desconocido'
        };
    }

    /**
     * Obtener el color del estado
     */
    public function getStatusColor(): string
    {
        return match($this->status) {
            'pending' => 'text-yellow-600',
            'achieved' => 'text-blue-600',
            'paid' => 'text-green-600',
            'expired' => 'text-gray-600',
            'cancelled' => 'text-red-600',
            default => 'text-gray-600'
        };
    }
}
