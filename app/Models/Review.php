<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Review extends Model
{
    use HasFactory;

    /**
     * Los atributos que son asignables en masa.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'restaurant_id',
        'user_id',
        'order_id',
        'rating',
        'comment',
        'is_approved',
    ];

    /**
     * Los atributos que deben convertirse a tipos nativos.
     *
     * @var array
     */
    protected $casts = [
        'rating' => 'integer',
        'is_approved' => 'boolean',
    ];

    /**
     * Obtener el restaurante al que pertenece esta reseña.
     */
    public function restaurant()
    {
        return $this->belongsTo(Restaurant::class);
    }

    /**
     * Obtener el usuario que hizo la reseña.
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Obtener el pedido asociado a esta reseña.
     */
    public function order()
    {
        return $this->belongsTo(Order::class);
    }
} 