<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class SellerInvitationLink extends Model
{
    use HasFactory;

    protected $fillable = [
        'seller_id', 'name', 'description', 'unique_code', 'full_url', 'link_type',
        'total_clicks', 'unique_clicks', 'conversions', 'conversion_rate',
        'expires_at', 'max_uses', 'current_uses', 'is_active', 'utm_parameters',
        'custom_data', 'last_clicked_at', 'last_clicked_ip', 'user_agent'
    ];

    protected $casts = [
        'conversion_rate' => 'decimal:2',
        'expires_at' => 'datetime',
        'is_active' => 'boolean',
        'utm_parameters' => 'array',
        'custom_data' => 'array',
        'last_clicked_at' => 'datetime',
    ];

    /**
     * Generar código único al crear
     */
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($model) {
            if (empty($model->unique_code)) {
                $model->unique_code = static::generateUniqueCode();
            }
        });
    }

    /**
     * Obtener el vendedor asociado
     */
    public function seller(): BelongsTo
    {
        return $this->belongsTo(Seller::class);
    }

    /**
     * Obtener los clicks del enlace
     */
    public function clicks(): HasMany
    {
        return $this->hasMany(InvitationLinkClick::class, 'invitation_link_id');
    }

    /**
     * Generar código único
     */
    public static function generateUniqueCode(): string
    {
        do {
            $code = Str::random(16);
        } while (static::where('unique_code', $code)->exists());

        return $code;
    }

    /**
     * Generar URL completa
     */
    public function generateFullUrl(): string
    {
        try {
            // Generar la URL base usando la ruta existente
            $url = route('invitation.redirect', ['invitationCode' => $this->unique_code]);

            // Agregar parámetros UTM si están configurados
            if (!empty($this->utm_parameters) && is_array($this->utm_parameters)) {
                $params = http_build_query($this->utm_parameters);
                $url .= (strpos($url, '?') !== false ? '&' : '?') . $params;
            }

            return $url;
        } catch (\Exception $e) {
            // Fallback en caso de error
            $baseUrl = config('app.url', 'http://localhost');
            return $baseUrl . '/invite/' . $this->unique_code;
        }
    }

    /**
     * Verificar si el enlace está activo
     */
    public function isActive(): bool
    {
        if (!$this->is_active) {
            return false;
        }

        // Verificar expiración
        if ($this->expires_at && $this->expires_at->isPast()) {
            return false;
        }

        // Verificar máximo de usos
        if ($this->max_uses && $this->current_uses >= $this->max_uses) {
            return false;
        }

        return true;
    }

    /**
     * Registrar un click
     */
    public function registerClick(array $data): InvitationLinkClick
    {
        // Crear registro de click
        $click = $this->clicks()->create(array_merge($data, [
            'seller_id' => $this->seller_id,
        ]));

        // Actualizar estadísticas del enlace
        $this->increment('total_clicks');

        // Verificar si es click único (por IP en las últimas 24 horas)
        $recentClick = $this->clicks()
            ->where('ip_address', $data['ip_address'])
            ->where('created_at', '>=', now()->subDay())
            ->where('id', '!=', $click->id)
            ->exists();

        if (!$recentClick) {
            $this->increment('unique_clicks');
        }

        // Actualizar información del último click
        $this->update([
            'last_clicked_at' => now(),
            'last_clicked_ip' => $data['ip_address'],
            'user_agent' => $data['user_agent'] ?? null,
        ]);

        return $click;
    }

    /**
     * Registrar una conversión
     */
    public function registerConversion(int $restaurantId): void
    {
        $this->increment('conversions');
        
        // Actualizar tasa de conversión
        $this->updateConversionRate();

        // Marcar el click más reciente como convertido
        $recentClick = $this->clicks()
            ->where('converted', false)
            ->orderBy('created_at', 'desc')
            ->first();

        if ($recentClick) {
            $recentClick->update([
                'converted' => true,
                'restaurant_id' => $restaurantId,
                'converted_at' => now(),
            ]);
        }
    }

    /**
     * Actualizar tasa de conversión
     */
    public function updateConversionRate(): void
    {
        $rate = $this->unique_clicks > 0 
            ? ($this->conversions / $this->unique_clicks) * 100 
            : 0;

        $this->update(['conversion_rate' => $rate]);
    }

    /**
     * Obtener estadísticas del enlace
     */
    public function getStats(): array
    {
        return [
            'total_clicks' => $this->total_clicks,
            'unique_clicks' => $this->unique_clicks,
            'conversions' => $this->conversions,
            'conversion_rate' => $this->conversion_rate,
            'clicks_today' => $this->clicks()->whereDate('created_at', today())->count(),
            'clicks_this_week' => $this->clicks()->where('created_at', '>=', now()->startOfWeek())->count(),
            'clicks_this_month' => $this->clicks()->whereMonth('created_at', now()->month)->count(),
        ];
    }

    /**
     * Obtener el tipo en español
     */
    public function getTypeLabel(): string
    {
        return match($this->link_type) {
            'registration' => 'Registro de Restaurante',
            'landing' => 'Página de Aterrizaje',
            'promotion' => 'Promoción Especial',
            default => 'Desconocido'
        };
    }

    /**
     * Obtener el estado del enlace
     */
    public function getStatusLabel(): string
    {
        if (!$this->is_active) return 'Inactivo';
        if ($this->expires_at && $this->expires_at->isPast()) return 'Expirado';
        if ($this->max_uses && $this->current_uses >= $this->max_uses) return 'Límite alcanzado';
        return 'Activo';
    }

    /**
     * Obtener el color del estado
     */
    public function getStatusColor(): string
    {
        if ($this->isActive()) return 'text-green-600';
        return 'text-red-600';
    }
}
