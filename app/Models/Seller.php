<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Seller extends Model
{
    use HasFactory;
    
    protected $fillable = [
        'user_id', 'name', 'phone', 'email', 
        'commission_percentage', 'total_earnings', 
        'available_balance', 'is_active',
        'seller_type', 'territorial_commission_rate', 
        'assigned_zones', 'exclusive_territory'
    ];
    
    protected $casts = [
        'is_active' => 'boolean',
        'commission_percentage' => 'decimal:2',
        'total_earnings' => 'decimal:2',
        'available_balance' => 'decimal:2',
        'territorial_commission_rate' => 'decimal:2',
        'assigned_zones' => 'array',
        'exclusive_territory' => 'boolean',
    ];
    
    // Constantes para tipos de seller
    const TYPE_LOCAL = 'local';
    const TYPE_TERRITORIAL = 'territorial';

    public static function getSellerTypes()
    {
        return [
            self::TYPE_LOCAL => 'Local',
            self::TYPE_TERRITORIAL => 'Territorial'
        ];
    }

    /**
     * Obtener el usuario asociado al vendedor
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
    
    /**
     * Obtener los restaurantes del vendedor
     */
    public function restaurants(): HasMany
    {
        return $this->hasMany(Restaurant::class);
    }
    
    /**
     * Obtener las comisiones del vendedor
     */
    public function commissions(): HasMany
    {
        return $this->hasMany(Commission::class);
    }

    /**
     * Obtener las metas del vendedor
     */
    public function goals(): HasMany
    {
        return $this->hasMany(SellerGoal::class);
    }

    /**
     * Obtener los enlaces de invitación del vendedor
     */
    public function invitationLinks(): HasMany
    {
        return $this->hasMany(SellerInvitationLink::class);
    }

    /**
     * Obtener los bonos del vendedor
     */
    public function bonuses(): HasMany
    {
        return $this->hasMany(SellerBonus::class);
    }

    /**
     * Obtener los retiros del vendedor
     */
    public function withdrawals(): HasMany
    {
        return $this->hasMany(Withdrawal::class);
    }

    /**
     * Obtener las metas activas
     */
    public function activeGoals(): HasMany
    {
        return $this->goals()->where('status', 'active')->where('is_active', true);
    }

    /**
     * Obtener los bonos pendientes
     */
    public function pendingBonuses(): HasMany
    {
        return $this->bonuses()->where('status', 'pending');
    }

    /**
     * Obtener los enlaces activos
     */
    public function activeInvitationLinks(): HasMany
    {
        return $this->invitationLinks()->where('is_active', true);
    }

    /**
     * Obtener los territorios del vendedor
     */
    public function territories(): HasMany
    {
        return $this->hasMany(SellerTerritory::class);
    }

    /**
     * Obtener los territorios activos
     */
    public function activeTerritories(): HasMany
    {
        return $this->territories()->where('is_active', true);
    }

    /**
     * Obtener los restaurantes afiliados por este seller
     */
    public function affiliatedRestaurants(): HasMany
    {
        return $this->hasMany(Restaurant::class, 'affiliated_by_seller_id');
    }

    /**
     * Verificar si es seller territorial
     */
    public function isTerritorial(): bool
    {
        return $this->seller_type === self::TYPE_TERRITORIAL;
    }

    /**
     * Verificar si es seller local
     */
    public function isLocal(): bool
    {
        return $this->seller_type === self::TYPE_LOCAL;
    }

    /**
     * Verificar si tiene territorio en una ubicación específica
     */
    public function hasTerritory(?string $state, ?string $city = null): bool
    {
        // Si no hay estado, no puede tener territorio
        if (empty($state)) {
            return false;
        }
        
        return SellerTerritory::hasTerritory($this->id, $state, $city);
    }

    /**
     * Obtener comisión aplicable según el tipo de seller
     */
    public function getApplicableCommission(): float
    {
        if ($this->isTerritorial()) {
            return $this->territorial_commission_rate ?? 0;
        }
        
        return $this->commission_percentage ?? 0;
    }

    /**
     * Scope para sellers territoriales
     */
    public function scopeTerritorial($query)
    {
        return $query->where('seller_type', self::TYPE_TERRITORIAL);
    }

    /**
     * Scope para sellers locales
     */
    public function scopeLocal($query)
    {
        return $query->where('seller_type', self::TYPE_LOCAL);
    }
}
