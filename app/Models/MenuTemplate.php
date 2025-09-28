<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class MenuTemplate extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'description',
        'cuisine_type',
        'restaurant_type',
        'image',
        'tags',
        'is_active',
        'is_featured',
        'usage_count',
        'estimated_setup_cost',
        'setup_notes',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array
     */
    protected $casts = [
        'tags' => 'array',
        'is_active' => 'boolean',
        'is_featured' => 'boolean',
        'usage_count' => 'integer',
        'estimated_setup_cost' => 'decimal:2',
    ];

    /**
     * Get the template items for this menu template.
     */
    public function items(): HasMany
    {
        return $this->hasMany(MenuTemplateItem::class)->orderBy('sort_order');
    }

    /**
     * Get signature items for this template.
     */
    public function signatureItems(): HasMany
    {
        return $this->hasMany(MenuTemplateItem::class)->where('is_signature', true)->orderBy('popularity_score', 'desc');
    }

    /**
     * Get items grouped by category.
     */
    public function getItemsByCategory()
    {
        return $this->items()->with('category')->get()->groupBy('category.name');
    }

    /**
     * Increment usage count when template is applied.
     */
    public function incrementUsage(): void
    {
        $this->increment('usage_count');
    }

    /**
     * Check if template is available for use.
     */
    public function isAvailable(): bool
    {
        return $this->is_active;
    }

    /**
     * Get estimated total items count.
     */
    public function getTotalItemsAttribute(): int
    {
        return $this->items()->count();
    }

    /**
     * Get signature items count.
     */
    public function getSignatureItemsCountAttribute(): int
    {
        return $this->signatureItems()->count();
    }

    /**
     * Get price range for this template.
     */
    public function getPriceRangeAttribute(): array
    {
        $items = $this->items;
        if ($items->isEmpty()) {
            return ['min' => 0, 'max' => 0];
        }

        return [
            'min' => $items->min('suggested_price'),
            'max' => $items->max('suggested_price'),
        ];
    }

    /**
     * Get template tags as a formatted string.
     */
    public function getFormattedTagsAttribute(): string
    {
        if (empty($this->tags)) {
            return '';
        }

        return implode(', ', $this->tags);
    }

    /**
     * Scope to get only active templates.
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    /**
     * Scope to get featured templates.
     */
    public function scopeFeatured($query)
    {
        return $query->where('is_featured', true);
    }

    /**
     * Scope to filter by cuisine type.
     */
    public function scopeByCuisineType($query, $cuisineType)
    {
        return $query->where('cuisine_type', $cuisineType);
    }

    /**
     * Scope to filter by restaurant type.
     */
    public function scopeByRestaurantType($query, $restaurantType)
    {
        return $query->where('restaurant_type', $restaurantType);
    }

    /**
     * Scope to order by popularity (usage count).
     */
    public function scopePopular($query)
    {
        return $query->orderBy('usage_count', 'desc');
    }

    /**
     * Get available cuisine types.
     */
    public static function getCuisineTypes(): array
    {
        return [
            'italian' => 'Italian',
            'mexican' => 'Mexican',
            'asian' => 'Asian',
            'american' => 'American',
            'mediterranean' => 'Mediterranean',
            'indian' => 'Indian',
            'chinese' => 'Chinese',
            'japanese' => 'Japanese',
            'thai' => 'Thai',
            'french' => 'French',
            'greek' => 'Greek',
            'spanish' => 'Spanish',
            'middle_eastern' => 'Middle Eastern',
            'seafood' => 'Seafood',
            'steakhouse' => 'Steakhouse',
            'vegetarian' => 'Vegetarian',
            'vegan' => 'Vegan',
            'fusion' => 'Fusion',
        ];
    }

    /**
     * Get available restaurant types.
     */
    public static function getRestaurantTypes(): array
    {
        return [
            'fast_food' => 'Fast Food',
            'casual_dining' => 'Casual Dining',
            'fine_dining' => 'Fine Dining',
            'cafe' => 'Café',
            'bistro' => 'Bistro',
            'pizzeria' => 'Pizzeria',
            'bakery' => 'Bakery',
            'bar_grill' => 'Bar & Grill',
            'food_truck' => 'Food Truck',
            'buffet' => 'Buffet',
            'delivery_only' => 'Delivery Only',
            'deli' => 'Deli',
            'pub' => 'Pub',
            'family_restaurant' => 'Family Restaurant',
        ];
    }
}
