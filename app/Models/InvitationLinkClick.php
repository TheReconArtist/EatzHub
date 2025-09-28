<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class InvitationLinkClick extends Model
{
    use HasFactory;

    protected $fillable = [
        'invitation_link_id', 'seller_id', 'ip_address', 'user_agent', 'referer_url',
        'landing_page', 'country', 'city', 'region', 'device_type', 'browser',
        'operating_system', 'converted', 'restaurant_id', 'converted_at',
        'session_id', 'fingerprint_hash', 'is_unique_visitor'
    ];

    protected $casts = [
        'converted' => 'boolean',
        'converted_at' => 'datetime',
        'is_unique_visitor' => 'boolean',
    ];

    /**
     * Obtener el enlace de invitación
     */
    public function invitationLink(): BelongsTo
    {
        return $this->belongsTo(SellerInvitationLink::class, 'invitation_link_id');
    }

    /**
     * Obtener el vendedor
     */
    public function seller(): BelongsTo
    {
        return $this->belongsTo(Seller::class);
    }

    /**
     * Obtener el restaurante (si hubo conversión)
     */
    public function restaurant(): BelongsTo
    {
        return $this->belongsTo(Restaurant::class);
    }

    /**
     * Verificar si el click se convirtió
     */
    public function isConverted(): bool
    {
        return $this->converted;
    }

    /**
     * Obtener información del dispositivo formateada
     */
    public function getDeviceInfo(): string
    {
        $parts = array_filter([
            $this->device_type,
            $this->browser,
            $this->operating_system
        ]);

        return implode(' | ', $parts) ?: 'Desconocido';
    }

    /**
     * Obtener ubicación formateada
     */
    public function getLocationInfo(): string
    {
        $parts = array_filter([
            $this->city,
            $this->region,
            $this->country
        ]);

        return implode(', ', $parts) ?: 'Desconocido';
    }

    /**
     * Obtener el tiempo transcurrido hasta la conversión
     */
    public function getConversionTime(): ?string
    {
        if (!$this->converted || !$this->converted_at) {
            return null;
        }

        $diffInMinutes = $this->created_at->diffInMinutes($this->converted_at);
        
        if ($diffInMinutes < 60) {
            return $diffInMinutes . ' minutos';
        }
        
        $diffInHours = $this->created_at->diffInHours($this->converted_at);
        if ($diffInHours < 24) {
            return $diffInHours . ' horas';
        }
        
        return $this->created_at->diffInDays($this->converted_at) . ' días';
    }

    /**
     * Scope para clicks convertidos
     */
    public function scopeConverted($query)
    {
        return $query->where('converted', true);
    }

    /**
     * Scope para clicks únicos
     */
    public function scopeUnique($query)
    {
        return $query->where('is_unique_visitor', true);
    }

    /**
     * Scope para clicks por período
     */
    public function scopeInPeriod($query, $startDate, $endDate)
    {
        return $query->whereBetween('created_at', [$startDate, $endDate]);
    }
}
