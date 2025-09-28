<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Product extends Model
{
    use HasFactory;

    /**
     * Los atributos que son asignables en masa.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'description',
        'price',
        'image',
        'is_available',
        'restaurant_id',
        'category_id',
        'preparation_time',
        'is_featured',
        'discount_price',
        'options',
        'allergens',
        'nutritional_info',
        'is_customizable',
        'has_specific_hours',
        'availability_hours',
        'default_start_time',
        'default_end_time',
    ];

    /**
     * Los atributos que deben convertirse a tipos nativos.
     *
     * @var array
     */
    protected $casts = [
        'price' => 'decimal:2',
        'discount_price' => 'decimal:2',
        'is_available' => 'boolean',
        'is_featured' => 'boolean',
        'is_customizable' => 'boolean',
        'has_specific_hours' => 'boolean',
        'preparation_time' => 'integer',
        'options' => 'array',
        'allergens' => 'array',
        'nutritional_info' => 'array',
        'availability_hours' => 'json',
    ];

    /**
     * Obtener el restaurante al que pertenece el producto.
     */
    public function restaurant(): BelongsTo
    {
        return $this->belongsTo(Restaurant::class);
    }

    /**
     * Obtener la categoría a la que pertenece el producto.
     */
    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    /**
     * Obtener las opciones adicionales del producto (tamaños, tipos de masa, etc.)
     */
    public function productOptions(): HasMany
    {
        return $this->hasMany(ProductOption::class);
    }
    
    /**
     * Obtener los grupos de personalización del producto (ingredientes, salsas, etc.)
     */
    public function customizationGroups(): HasMany
    {
        return $this->hasMany(CustomizationGroup::class);
    }
    
    /**
     * Verificar si el producto es personalizable (como una pizza)
     */
    public function isCustomizable(): bool
    {
        return $this->is_customizable && ($this->customizationGroups()->count() > 0 || $this->productOptions()->count() > 0);
    }
    
    /**
     * Obtener el precio con descuento si está disponible
     */
    public function getEffectivePrice()
    {
        return $this->discount_price > 0 ? $this->discount_price : $this->price;
    }
    
    /**
     * Verificar si el producto está disponible en este momento según sus horarios específicos
     *
     * @return bool
     */
    public function isAvailableNow(): bool
    {
        // Si el producto está marcado como no disponible, retornar false
        if (!$this->is_available) {
            return false;
        }
        
        // Si no tiene horarios específicos, retornar true (disponible siempre)
        if (!$this->has_specific_hours) {
            return true;
        }
        
        return $this->isAvailableAtTime(now());
    }
    
    /**
     * Verificar si el producto está disponible en una hora específica
     *
     * @param \Carbon\Carbon $dateTime
     * @return bool
     */
    public function isAvailableAtTime($dateTime): bool
    {
        if (!$this->has_specific_hours || !$this->is_available) {
            return $this->is_available;
        }
        
        $currentDay = $dateTime->dayOfWeek; // 0 = Domingo, 1 = Lunes, etc.
        $currentTime = $dateTime->format('H:i');
        
        // Si tiene horarios específicos por día, usarlos
        if (!empty($this->availability_hours) && is_array($this->availability_hours)) {
            return $this->checkSpecificDayAvailability($currentDay, $currentTime);
        }
        
        // Si solo tiene horarios por defecto, usarlos
        if ($this->default_start_time && $this->default_end_time) {
            return $this->isTimeInRange($currentTime, $this->default_start_time, $this->default_end_time);
        }
        
        // Si tiene horarios específicos habilitados pero no configurados, no está disponible
        return false;
    }
    
    /**
     * Verificar disponibilidad en un día específico
     *
     * @param int $currentDay
     * @param string $currentTime
     * @return bool
     */
    private function checkSpecificDayAvailability($currentDay, $currentTime): bool
    {
        foreach ($this->availability_hours as $daySchedule) {
            if (isset($daySchedule['day']) && (int)$daySchedule['day'] === $currentDay) {
                // Si el día está marcado como no disponible
                if (empty($daySchedule['is_available']) || !$daySchedule['is_available']) {
                    return false;
                }
                
                // Verificar horarios de disponibilidad
                $startTime = $daySchedule['start_time'] ?? $this->default_start_time;
                $endTime = $daySchedule['end_time'] ?? $this->default_end_time;
                
                if (!$startTime || !$endTime) {
                    return true; // Si no tiene horarios específicos, asumir disponible
                }
                
                return $this->isTimeInRange($currentTime, $startTime, $endTime);
            }
        }
        
        // Si no encuentra configuración para este día, usar horarios por defecto
        if ($this->default_start_time && $this->default_end_time) {
            return $this->isTimeInRange($currentTime, $this->default_start_time, $this->default_end_time);
        }
        
        return false;
    }
    
    /**
     * Verificar si la hora actual está dentro del rango especificado
     *
     * @param string $currentTime
     * @param string $startTime
     * @param string $endTime
     * @return bool
     */
    private function isTimeInRange($currentTime, $startTime, $endTime): bool
    {
        // Manejar horarios que cruzan medianoche (ej: 22:00 - 02:00)
        if ($endTime < $startTime) {
            return $currentTime >= $startTime || $currentTime <= $endTime;
        }
        
        return $currentTime >= $startTime && $currentTime <= $endTime;
    }
    
    /**
     * Scope para filtrar solo productos disponibles ahora según sus horarios
     *
     * @param \Illuminate\Database\Eloquent\Builder $query
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeAvailableNow($query)
    {
        return $query->where('is_available', true)->get()->filter(function ($product) {
            return $product->isAvailableNow();
        });
    }
    
    /**
     * Obtener el estado de disponibilidad del producto como texto
     *
     * @return string
     */
    public function getAvailabilityStatusAttribute(): string
    {
        if (!$this->is_available) {
            return 'Not available';
        }
        
        if (!$this->has_specific_hours) {
            return 'Always available';
        }
        
        if ($this->isAvailableNow()) {
            return 'Available now';
        }
        
        return 'Outside hours';
    }
    
    /**
     * Obtener los horarios de disponibilidad formateados para mostrar
     *
     * @return string
     */
    public function getFormattedAvailabilityHours(): string
    {
        if (!$this->has_specific_hours) {
            return 'Always available';
        }
        
        if ($this->default_start_time && $this->default_end_time) {
            return $this->default_start_time . ' - ' . $this->default_end_time . ' (all days)';
        }
        
        if (!empty($this->availability_hours)) {
            $days = ['Sun', 'Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat'];
            $schedule = [];
            
            foreach ($this->availability_hours as $daySchedule) {
                if (!empty($daySchedule['is_available'])) {
                    $dayName = $days[$daySchedule['day']] ?? '';
                    $startTime = $daySchedule['start_time'] ?? '';
                    $endTime = $daySchedule['end_time'] ?? '';
                    $schedule[] = $dayName . ': ' . $startTime . '-' . $endTime;
                }
            }
            
            return implode(', ', $schedule);
        }
        
        return 'Hours not configured';
    }
} 