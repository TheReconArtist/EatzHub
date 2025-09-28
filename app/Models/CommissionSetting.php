<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CommissionSetting extends Model
{
    use HasFactory;
    
    protected $fillable = [
        'type', 'rate', 'restaurant_id', 'name', 
        'description', 'is_active', 'start_time', 
        'end_time', 'conditions', 'priority'
    ];
    
    protected $casts = [
        'is_active' => 'boolean',
        'rate' => 'decimal:2',
        'priority' => 'integer',
        'start_time' => 'datetime',
        'end_time' => 'datetime',
        'conditions' => 'array',
    ];
    
    /**
     * Obtener el restaurante asociado a la configuración de comisión
     */
    public function restaurant(): BelongsTo
    {
        return $this->belongsTo(Restaurant::class);
    }
}
