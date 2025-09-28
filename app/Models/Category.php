<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    use HasFactory;

    /**
     * Los atributos que son asignables en masa.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'slug',
        'description',
        'image',
        'position',
        'is_active',
        'icon',
        'color',
    ];

    /**
     * Obtener los restaurantes que pertenecen a esta categoría.
     */
    public function restaurants()
    {
        return $this->belongsToMany(Restaurant::class);
    }
} 