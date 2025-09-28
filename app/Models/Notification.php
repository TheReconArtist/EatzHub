<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Notification extends Model
{
    use HasFactory, SoftDeletes;
    
    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'user_id',
        'restaurant_id',
        'title',
        'body',
        'type',
        'data',
        'read_at',
        'icon',
        'url',
        'sound',
        'source_type',
        'source_id',
    ];
    
    /**
     * The attributes that should be cast.
     *
     * @var array
     */
    protected $casts = [
        'data' => 'array',
        'read_at' => 'datetime',
    ];
    
    /**
     * Get the user that owns the notification.
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }
    
    /**
     * Get the restaurant that owns the notification.
     */
    public function restaurant()
    {
        return $this->belongsTo(Restaurant::class);
    }
    
    /**
     * Scope a query to only include unread notifications.
     */
    public function scopeUnread($query)
    {
        return $query->whereNull('read_at');
    }
    
    /**
     * Scope a query to only include read notifications.
     */
    public function scopeRead($query)
    {
        return $query->whereNotNull('read_at');
    }
    
    /**
     * Mark the notification as read.
     */
    public function markAsRead()
    {
        if (is_null($this->read_at)) {
            $this->update(['read_at' => now()]);
        }
    }
    
    /**
     * Mark the notification as unread.
     */
    public function markAsUnread()
    {
        $this->update(['read_at' => null]);
    }
    
    /**
     * Get the notification icon based on type.
     */
    public function getIconClass()
    {
        // Si ya tiene un icono personalizado, devolverlo
        if ($this->icon) {
            return $this->icon;
        }
        
        // Si no, usar un icono por defecto según el tipo
        return match($this->type) {
            'order.new' => 'fas fa-shopping-bag text-green-500',
            'order.status' => 'fas fa-exchange-alt text-blue-500',
            'order.cancelled' => 'fas fa-times-circle text-red-500',
            'order.completed' => 'fas fa-check-circle text-green-500',
            'restaurant.approved' => 'fas fa-store text-green-500',
            'restaurant.rejected' => 'fas fa-store-alt-slash text-red-500',
            'restaurant.suspended' => 'fas fa-ban text-yellow-500',
            'user.registered' => 'fas fa-user-plus text-blue-500',
            'user.verified' => 'fas fa-user-check text-green-500',
            'user.suspended' => 'fas fa-user-slash text-red-500',
            default => 'fas fa-bell text-gray-500',
        };
    }
    
    /**
     * Get the notification color based on type.
     */
    public function getColorClass()
    {
        return match($this->type) {
            'order.new' => 'border-green-500 bg-green-50',
            'order.status' => 'border-blue-500 bg-blue-50',
            'order.cancelled' => 'border-red-500 bg-red-50',
            'order.completed' => 'border-green-500 bg-green-50',
            'restaurant.approved' => 'border-green-500 bg-green-50',
            'restaurant.rejected' => 'border-red-500 bg-red-50',
            'restaurant.suspended' => 'border-yellow-500 bg-yellow-50',
            'user.registered' => 'border-blue-500 bg-blue-50',
            'user.verified' => 'border-green-500 bg-green-50',
            'user.suspended' => 'border-red-500 bg-red-50',
            default => 'border-gray-300 bg-gray-50',
        };
    }
    
    /**
     * Get timeago formatted date.
     */
    public function getTimeAgo()
    {
        return $this->created_at->diffForHumans();
    }
} 