<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CartItem extends Model
{
    use HasFactory;

    protected $fillable = [
        'cart_id',
        'product_id',
        'quantity',
        'unit_price',
        'total_price',
        'special_instructions',
        'customizations',
    ];

    protected $casts = [
        'quantity' => 'integer',
        'unit_price' => 'decimal:2',
        'total_price' => 'decimal:2',
        'customizations' => 'array',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    /**
     * Relación con el carrito
     */
    public function cart()
    {
        return $this->belongsTo(Cart::class);
    }

    /**
     * Relación con el producto
     */
    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    /**
     * Actualizar el precio total cuando cambie la cantidad
     */
    protected static function boot()
    {
        parent::boot();

        static::saving(function ($cartItem) {
            $cartItem->total_price = $cartItem->quantity * $cartItem->unit_price;
        });
    }

    /**
     * Incrementar cantidad
     */
    public function incrementQuantity($amount = 1)
    {
        $this->quantity += $amount;
        $this->save();
        return $this;
    }

    /**
     * Decrementar cantidad
     */
    public function decrementQuantity($amount = 1)
    {
        $this->quantity = max(1, $this->quantity - $amount);
        $this->save();
        return $this;
    }
} 