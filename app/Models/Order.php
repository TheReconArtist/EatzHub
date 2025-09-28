<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Order extends Model
{
    use HasFactory;
    
    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'order_number',
        'restaurant_id',
        'user_id',
        'status',
        'delivery_type',
        'delivery_address',
        'latitude',
        'longitude',
        'subtotal',
        'tax_amount',
        'commission_amount',
        'discount_amount',
        'tip_amount',
        'platform_fee',
        'merchant_fee',
        'delivery_fee',
        'total_amount',
        'commission_rate',
        'seller_commission',
        'seller_id',
        'coupon_id',
        'payment_method',
        'payment_status',
        'payment_id',
        'stripe_payment_intent_id',
        'payment_authorized',
        'notes',
        'accepted_by',
        'accepted_at',
        'approved_by',
        'approved_at',
        'approval_notes',
        'prepared_at',
        'delivered_at',
        'refunded_at',
        'refund_reason',
        'refund_amount',
        'refund_notes',
        'refunded_by',
        'refund_photos',
        // Shipday fields
        'shipday_order_id',
        'shipday_reference',
        'shipday_tracking_url',
        'shipday_status',
        'shipday_details',
        'shipday_carrier_id',
        'shipday_carrier_name',
        'shipday_pickup_time',
        'shipday_delivery_time',
        'shipday_fee',
    ];
    
    /**
     * The attributes that should be cast.
     *
     * @var array
     */
    protected $casts = [
        'subtotal' => 'decimal:2',
        'tax_amount' => 'decimal:2',
        'commission_amount' => 'decimal:2',
        'discount_amount' => 'decimal:2',
        'tip_amount' => 'decimal:2',
        'platform_fee' => 'decimal:2',
        'merchant_fee' => 'decimal:2',
        'delivery_fee' => 'decimal:2',
        'total_amount' => 'decimal:2',
        'commission_rate' => 'decimal:2',
        'seller_commission' => 'decimal:2',
        'refund_amount' => 'decimal:2',
        'shipday_fee' => 'decimal:2',
        'latitude' => 'decimal:7',
        'longitude' => 'decimal:7',
        'payment_authorized' => 'boolean',
        'accepted_at' => 'datetime',
        'approved_at' => 'datetime',
        'prepared_at' => 'datetime',
        'delivered_at' => 'datetime',
        'refunded_at' => 'datetime',
        'shipday_pickup_time' => 'datetime',
        'shipday_delivery_time' => 'datetime',
        'refund_photos' => 'json',
        'shipday_details' => 'json',
    ];
    
    /**
     * Get the restaurant associated with the order.
     */
    public function restaurant()
    {
        return $this->belongsTo(Restaurant::class);
    }
    
    /**
     * Get the user (customer) associated with the order.
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }
    
    /**
     * Get the items for the order.
     */
    public function items()
    {
        return $this->hasMany(OrderItem::class);
    }
    
    /**
     * Get the commission for the order.
     */
    public function commission()
    {
        return $this->hasOne(Commission::class);
    }
    
    /**
     * Get all commissions for the order (sistema territorial).
     */
    public function commissions()
    {
        return $this->hasMany(Commission::class);
    }
    
    /**
     * Get the territorial commission for the order.
     */
    public function territorialCommission()
    {
        return $this->hasOne(Commission::class)->where('seller_type', 'territorial');
    }
    
    /**
     * Get the total amount for commission calculation.
     */
    public function getTotalAttribute()
    {
        return $this->total_amount ?? 0;
    }
    
    /**
     * Check if the order can be cancelled.
     */
    public function canBeCancelled()
    {
        $cancelableStatuses = ['pending', 'processing'];
        return in_array($this->status, $cancelableStatuses);
    }
    
    /**
     * Get the order status in a readable format.
     */
    public function getStatusLabelAttribute()
    {
        $statusLabels = [
            'pending' => 'Pending',
            'awaiting_approval' => 'Awaiting Approval',
            'processing' => 'Processing',
            'preparing' => 'Preparing',
            'ready_for_pickup' => 'Ready for pickup',
            'out_for_delivery' => 'On the way',
            'delivered' => 'Delivered',
            'cancelled' => 'Cancelled',
            'refunded' => 'Refunded',
            'refund_requested' => 'Refund Requested',
        ];
        
        return $statusLabels[$this->status] ?? $this->status;
    }
    
    /**
     * Get the status color for UI display.
     */
    public function getStatusColorAttribute()
    {
        $statusColors = [
            'pending' => 'yellow',
            'awaiting_approval' => 'orange',
            'processing' => 'blue',
            'preparing' => 'purple',
            'ready_for_pickup' => 'purple',
            'out_for_delivery' => 'indigo',
            'delivered' => 'green',
            'cancelled' => 'red',
            'refunded' => 'pink',
            'refund_requested' => 'orange',
        ];
        
        return $statusColors[$this->status] ?? 'gray';
    }
    
    /**
     * Get the payment method in a readable format.
     */
    public function getPaymentMethodLabelAttribute()
    {
        $methodLabels = [
            'cash' => 'Cash',
            'card' => 'Card',
        ];
        
        return $methodLabels[$this->payment_method] ?? $this->payment_method;
    }
    
    /**
     * Get the user who processed the refund.
     */
    public function refundedBy()
    {
        return $this->belongsTo(User::class, 'refunded_by');
    }

    /**
     * Get the user who approved the order.
     */
    public function approvedBy()
    {
        return $this->belongsTo(User::class, 'approved_by');
    }
    
    /**
     * Check if the order is eligible for refund.
     * 
     * @return bool
     */
    public function canBeRefunded()
    {
        // Only orders in delivered status and within 30 days can be refunded
        $refundableStatuses = ['delivered'];
        $nonRefundableStatuses = ['refunded', 'refund_requested', 'cancelled'];
        $withinRefundWindow = $this->delivered_at && $this->delivered_at->diffInDays(now()) <= 30;
        
        return in_array($this->status, $refundableStatuses) && 
               !in_array($this->status, $nonRefundableStatuses) && 
               $withinRefundWindow && 
               !$this->refunded_at;
    }

    /**
     * Check if this order has been dispatched to Shipday
     * 
     * @return bool
     */
    public function isDispatched()
    {
        return !empty($this->shipday_order_id);
    }

    /**
     * Get the Shipday tracking URL if available
     * 
     * @return string|null
     */
    public function getTrackingUrl()
    {
        return $this->shipday_tracking_url;
    }
}
