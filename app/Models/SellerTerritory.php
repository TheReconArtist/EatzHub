<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SellerTerritory extends Model
{
    use HasFactory;

    protected $fillable = [
        'seller_id',
        'state',
        'city',
        'zip_code',
        'is_exclusive',
        'is_active'
    ];

    protected $casts = [
        'is_exclusive' => 'boolean',
        'is_active' => 'boolean'
    ];

    /**
     * Relación con Seller
     */
    public function seller()
    {
        return $this->belongsTo(Seller::class);
    }

    /**
     * Scope para territorios activos
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    /**
     * Scope para territorios exclusivos
     */
    public function scopeExclusive($query)
    {
        return $query->where('is_exclusive', true);
    }

    /**
     * Verificar si un seller tiene territorio en un estado/ciudad específica
     */
    public static function hasTerritory($sellerId, $state, $city = null)
    {
        $query = self::where('seller_id', $sellerId)
                    ->where('is_active', true)
                    ->where('state', $state);
        
        if ($city) {
            $query->where(function($q) use ($city) {
                $q->where('city', $city)->orWhereNull('city');
            });
        }

        return $query->exists();
    }

    /**
     * Obtener seller que tiene territorio exclusivo en una ubicación
     */
    public static function getExclusiveSeller($state, $city = null)
    {
        $query = self::with('seller')
                    ->where('is_active', true)
                    ->where('is_exclusive', true)
                    ->where('state', $state);
        
        if ($city) {
            $query->where(function($q) use ($city) {
                $q->where('city', $city)->orWhereNull('city');
            });
        }

        return $query->first();
    }

    /**
     * Verificar conflictos de territorio
     */
    public static function hasConflict($state, $city = null, $excludeSellerId = null)
    {
        $query = self::where('is_active', true)
                    ->where('is_exclusive', true)
                    ->where('state', $state);
        
        if ($city) {
            $query->where(function($q) use ($city) {
                $q->where('city', $city)->orWhereNull('city');
            });
        }

        if ($excludeSellerId) {
            $query->where('seller_id', '!=', $excludeSellerId);
        }

        return $query->exists();
    }
}
