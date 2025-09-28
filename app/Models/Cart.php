<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Cart extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'restaurant_id',
    ];

    protected $casts = [
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    /**
     * Relación con el usuario
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Relación con el restaurante
     */
    public function restaurant()
    {
        return $this->belongsTo(Restaurant::class);
    }

    /**
     * Relación con los items del carrito
     */
    public function items()
    {
        return $this->hasMany(CartItem::class);
    }

    /**
     * Obtener el total de items en el carrito
     */
    public function getTotalItemsAttribute()
    {
        return $this->items->sum('quantity');
    }

    /**
     * Obtener el subtotal del carrito
     */
    public function getSubtotalAttribute()
    {
        return $this->items->sum('total_price');
    }

    /**
     * Verificar si el carrito está vacío
     */
    public function isEmpty()
    {
        return $this->items->count() === 0;
    }

    /**
     * Limpiar el carrito
     */
    public function clear()
    {
        $this->items()->delete();
        $this->delete();
    }
} 