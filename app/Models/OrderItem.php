<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class OrderItem extends Model
{
    use HasFactory;
    
    /**
     * Los atributos que son asignables masivamente.
     *
     * @var array
     */
    protected $fillable = [
        'order_id',
        'product_id',
        'quantity',
        'unit_price',
        'total_price',
        'special_instructions',
        'options',
        'customizations',
    ];
    
    /**
     * Los atributos que deben ser convertidos.
     *
     * @var array
     */
    protected $casts = [
        'options' => 'array',
        'customizations' => 'array',
        'unit_price' => 'decimal:2',
        'total_price' => 'decimal:2',
    ];
    
    /**
     * Obtener la orden asociada con el item.
     */
    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }
    
    /**
     * Obtener el producto asociado con el item.
     */
    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }
    
    /**
     * Obtener la oferta especial asociada con el item, si existe.
     */
    public function specialOffer(): BelongsTo
    {
        return $this->belongsTo(SpecialOffer::class, 'special_offer_id');
    }
    
    /**
     * Calcular el precio total del item (precio * cantidad).
     */
    public function getTotalPriceAttribute()
    {
        return $this->price * $this->quantity;
    }
}
