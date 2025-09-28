<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Promotion extends Model
{
    use HasFactory;

    /**
     * Los atributos que son asignables en masa.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'title',
        'description',
        'code',
        'discount_type',
        'discount_value',
        'min_order_value',
        'start_date',
        'end_date',
        'is_active',
        'usage_limit',
        'usage_count',
        'url',
        'button_text',
        'gradient_from',
        'gradient_to',
    ];

    /**
     * Los atributos que deben convertirse a tipos nativos.
     *
     * @var array
     */
    protected $casts = [
        'start_date' => 'datetime',
        'end_date' => 'datetime',
        'is_active' => 'boolean',
        'min_order_value' => 'decimal:2',
        'discount_value' => 'decimal:2',
    ];

    /**
     * Obtener los restaurantes relacionados con esta promoción.
     */
    public function restaurants()
    {
        return $this->belongsToMany(Restaurant::class);
    }

    /**
     * Verificar si la promoción está activa actualmente.
     *
     * @return bool
     */
    public function isActive()
    {
        return $this->is_active &&
            now()->between($this->start_date, $this->end_date) &&
            ($this->usage_limit === null || $this->usage_count < $this->usage_limit);
    }
} 