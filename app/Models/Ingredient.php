<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Ingredient extends Model
{
    use HasFactory;
    
    /**
     * Los atributos que son asignables en masa.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'customization_group_id',
        'name',
        'description',
        'price_adjustment',
        'image',
        'is_default',
        'is_available',
        'sort_order',
    ];
    
    /**
     * Los atributos que deben convertirse a tipos.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'price_adjustment' => 'decimal:2',
        'is_default' => 'boolean',
        'is_available' => 'boolean',
        'sort_order' => 'integer',
    ];
    
    /**
     * Obtener el grupo de personalización al que pertenece este ingrediente.
     */
    public function customizationGroup(): BelongsTo
    {
        return $this->belongsTo(CustomizationGroup::class);
    }
} 