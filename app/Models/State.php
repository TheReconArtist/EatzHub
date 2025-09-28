<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class State extends Model
{
    protected $fillable = [
        'name',
        'code',
        'country',
        'description',
        'is_active',
        'sort_order'
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    // Relationships
    public function cities(): HasMany
    {
        return $this->hasMany(City::class);
    }

    public function restaurants(): HasMany
    {
        return $this->hasMany(Restaurant::class, 'state', 'name');
    }

    // Scopes
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeOrdered($query)
    {
        return $query->orderBy('sort_order')->orderBy('name');
    }

    public function scopeByCountry($query, $country = 'USA')
    {
        return $query->where('country', $country);
    }

    // Accessors
    public function getDisplayNameAttribute()
    {
        return $this->name . ' (' . $this->code . ')';
    }
}
