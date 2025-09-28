<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TemporaryPermission extends Model
{
    use HasFactory;
    
    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'user_id',
        'permission_id',
        'expires_at',
        'reason',
        'granted_by',
        'is_active',
    ];
    
    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'expires_at' => 'datetime',
        'is_active' => 'boolean',
    ];
    
    /**
     * Get the user that has this temporary permission.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
    
    /**
     * Get the admin who granted the permission.
     */
    public function admin(): BelongsTo
    {
        return $this->belongsTo(User::class, 'granted_by');
    }
    
    /**
     * Get the permission associated with this temporary assignment.
     */
    public function permission(): BelongsTo
    {
        return $this->belongsTo(Permission::class);
    }
    
    /**
     * Check if the temporary permission is expired.
     */
    public function isExpired(): bool
    {
        return $this->expires_at->isPast();
    }
    
    /**
     * Check if the temporary permission is valid.
     */
    public function isValid(): bool
    {
        return $this->is_active && !$this->isExpired();
    }
}
