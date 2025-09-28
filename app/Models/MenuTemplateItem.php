<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MenuTemplateItem extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'menu_template_id',
        'category_id',
        'name',
        'description',
        'suggested_price',
        'min_price',
        'max_price',
        'image',
        'suggested_options',
        'ingredients',
        'preparation_notes',
        'popularity_score',
        'is_signature',
        'is_optional',
        'sort_order',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array
     */
    protected $casts = [
        'suggested_price' => 'decimal:2',
        'min_price' => 'decimal:2',
        'max_price' => 'decimal:2',
        'suggested_options' => 'array',
        'ingredients' => 'array',
        'popularity_score' => 'integer',
        'is_signature' => 'boolean',
        'is_optional' => 'boolean',
        'sort_order' => 'integer',
    ];

    /**
     * Get the menu template that owns this item.
     */
    public function menuTemplate(): BelongsTo
    {
        return $this->belongsTo(MenuTemplate::class);
    }

    /**
     * Get the category that this item belongs to.
     */
    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    /**
     * Check if this is a signature item.
     */
    public function isSignature(): bool
    {
        return $this->is_signature;
    }

    /**
     * Check if this item is optional.
     */
    public function isOptional(): bool
    {
        return $this->is_optional;
    }

    /**
     * Get formatted ingredients list.
     */
    public function getFormattedIngredientsAttribute(): string
    {
        if (empty($this->ingredients)) {
            return '';
        }

        return implode(', ', $this->ingredients);
    }

    /**
     * Get price range for this item.
     */
    public function getPriceRangeAttribute(): string
    {
        if ($this->min_price && $this->max_price) {
            return '$' . number_format($this->min_price, 2) . ' - $' . number_format($this->max_price, 2);
        }
        
        return '$' . number_format($this->suggested_price, 2);
    }

    /**
     * Get popularity level as text.
     */
    public function getPopularityLevelAttribute(): string
    {
        if ($this->popularity_score >= 80) {
            return 'Very Popular';
        } elseif ($this->popularity_score >= 60) {
            return 'Popular';
        } elseif ($this->popularity_score >= 40) {
            return 'Moderate';
        } elseif ($this->popularity_score >= 20) {
            return 'Low';
        } else {
            return 'New Item';
        }
    }

    /**
     * Convert this template item to a regular product.
     */
    public function toProduct(int $restaurantId): array
    {
        return [
            'name' => $this->name,
            'description' => $this->description,
            'price' => $this->suggested_price,
            'category_id' => $this->category_id,
            'restaurant_id' => $restaurantId,
            'is_available' => true,
            'is_featured' => $this->is_signature,
            'preparation_time' => $this->popularity_score >= 60 ? 15 : 20, // Popular items cook faster
            'options' => $this->suggested_options,
            'allergens' => [], // Could be enhanced with allergen info
            'nutritional_info' => [], // Could be enhanced with nutrition info
            'is_customizable' => !empty($this->suggested_options),
        ];
    }

    /**
     * Scope to get signature items.
     */
    public function scopeSignature($query)
    {
        return $query->where('is_signature', true);
    }

    /**
     * Scope to get optional items.
     */
    public function scopeOptional($query)
    {
        return $query->where('is_optional', true);
    }

    /**
     * Scope to get required items.
     */
    public function scopeRequired($query)
    {
        return $query->where('is_optional', false);
    }

    /**
     * Scope to order by popularity.
     */
    public function scopePopular($query)
    {
        return $query->orderBy('popularity_score', 'desc');
    }

    /**
     * Scope to order by sort order.
     */
    public function scopeOrdered($query)
    {
        return $query->orderBy('sort_order');
    }
}
