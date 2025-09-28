<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Str;

class EmailTemplate extends Model
{
    use HasFactory;

    protected $fillable = [
        'key',
        'name',
        'description',
        'category',
        'subject',
        'html_content',
        'text_content',
        'variables',
        'default_variables',
        'is_active',
        'is_system',
        'language',
        'sort_order',
        'settings'
    ];

    protected $casts = [
        'variables' => 'array',
        'default_variables' => 'array',
        'settings' => 'array',
        'is_active' => 'boolean',
        'is_system' => 'boolean'
    ];

    /**
     * Categorías disponibles
     */
    const CATEGORIES = [
        'orders' => 'Orders',
        'users' => 'Users', 
        'restaurants' => 'Restaurants',
        'payments' => 'Payments',
        'system' => 'System'
    ];

    /**
     * Plantillas del sistema por defecto
     */
    const DEFAULT_TEMPLATES = [
        // Plantillas de Pedidos
        'order.new' => [
            'name' => 'New Order',
            'description' => 'Notification sent when a new order is received',
            'category' => 'orders',
            'subject' => 'New Order #{order_number}',
            'variables' => ['order_number', 'total_amount', 'customer_name', 'restaurant_name', 'order_items', 'delivery_address', 'payment_method'],
            'sort_order' => 10
        ],
        'order.approved' => [
            'name' => 'Order Approved',
            'description' => 'Notification sent when an order is approved',
            'category' => 'orders',
            'subject' => 'Your order #{order_number} has been approved',
            'variables' => ['order_number', 'customer_name', 'restaurant_name', 'estimated_time', 'total_amount'],
            'sort_order' => 20
        ],
        'order.status' => [
            'name' => 'Order Status Change',
            'description' => 'Notification sent when order status changes',
            'category' => 'orders',
            'subject' => 'Update on your order #{order_number}',
            'variables' => ['order_number', 'customer_name', 'restaurant_name', 'status', 'status_message'],
            'sort_order' => 30
        ],
        'order.cancelled' => [
            'name' => 'Order Cancelled',
            'description' => 'Notification sent when an order is cancelled',
            'category' => 'orders',
            'subject' => 'Your order #{order_number} has been cancelled',
            'variables' => ['order_number', 'customer_name', 'restaurant_name', 'cancel_reason', 'refund_info'],
            'sort_order' => 40
        ],
        'order.completed' => [
            'name' => 'Order Completed',
            'description' => 'Notification sent when an order is completed/delivered',
            'category' => 'orders',
            'subject' => 'Your order #{order_number} has been delivered!',
            'variables' => ['order_number', 'customer_name', 'restaurant_name', 'delivery_time', 'rating_link'],
            'sort_order' => 50
        ],

        // Plantillas de Usuarios
        'user.registered' => [
            'name' => 'User Registered',
            'description' => 'Welcome email sent to new users',
            'category' => 'users',
            'subject' => 'Welcome to {site_name}!',
            'variables' => ['user_name', 'user_email', 'user_role', 'login_url', 'dashboard_url'],
            'sort_order' => 10
        ],
        'user.verified' => [
            'name' => 'Email Verified',
            'description' => 'Notification sent when email is verified',
            'category' => 'users',
            'subject' => 'Your account has been verified',
            'variables' => ['user_name', 'dashboard_url', 'login_url'],
            'sort_order' => 20
        ],
        'user.suspended' => [
            'name' => 'User Suspended',
            'description' => 'Notification sent when user account is suspended',
            'category' => 'users',
            'subject' => 'Your account has been suspended',
            'variables' => ['user_name', 'suspension_reason', 'contact_email'],
            'sort_order' => 30
        ],

        // Plantillas de Restaurantes
        'restaurant.approved' => [
            'name' => 'Restaurant Approved',
            'description' => 'Notification sent when restaurant is approved',
            'category' => 'restaurants',
            'subject' => 'Your restaurant has been approved!',
            'variables' => ['restaurant_name', 'owner_name', 'dashboard_url', 'login_url'],
            'sort_order' => 10
        ],
        'restaurant.rejected' => [
            'name' => 'Restaurant Rejected',
            'description' => 'Notification sent when restaurant application is rejected',
            'category' => 'restaurants',
            'subject' => 'Restaurant application status',
            'variables' => ['restaurant_name', 'owner_name', 'rejection_reason', 'reapply_url'],
            'sort_order' => 20
        ],
        'restaurant.suspended' => [
            'name' => 'Restaurant Suspended',
            'description' => 'Notification sent when restaurant is suspended',
            'category' => 'restaurants',
            'subject' => 'Your restaurant has been suspended',
            'variables' => ['restaurant_name', 'owner_name', 'suspension_reason', 'appeal_url'],
            'sort_order' => 30
        ],

        // Plantillas de Sistema
        'system.test' => [
            'name' => 'Test Email',
            'description' => 'System test email template',
            'category' => 'system',
            'subject' => 'Test Email - {site_name}',
            'variables' => ['admin_name', 'test_time', 'current_date'],
            'sort_order' => 10
        ]
    ];

    /**
     * Get template by key
     */
    public static function getByKey($key, $language = 'en')
    {
        return Cache::remember("email_template_{$key}_{$language}", 3600, function () use ($key, $language) {
            return static::where('key', $key)
                ->where('language', $language)
                ->where('is_active', true)
                ->first();
        });
    }

    /**
     * Render template with variables
     */
    public function render($variables = [])
    {
        // Merge default variables with provided ones
        $allVariables = array_merge(
            $this->default_variables ?? [],
            $variables
        );

        // Add system variables
        $allVariables = array_merge($allVariables, [
            'site_name' => Setting::getValue('site_name', 'EatzHub'),
            'site_url' => url('/'),
            'current_year' => date('Y'),
            'current_date' => now()->format('d/m/Y'),
            'current_time' => now()->format('H:i:s'),
            'contact_email' => Setting::getValue('mail_from_address', 'contact@eatzhub.com')
        ]);

        return [
            'subject' => $this->replaceVariables($this->subject, $allVariables),
            'html_content' => $this->replaceVariables($this->html_content, $allVariables),
            'text_content' => $this->text_content ? $this->replaceVariables($this->text_content, $allVariables) : null
        ];
    }

    /**
     * Replace variables in content
     */
    protected function replaceVariables($content, $variables)
    {
        foreach ($variables as $key => $value) {
            // Support both {variable} and {{variable}}
            $content = str_replace(['{' . $key . '}', '{{' . $key . '}}'], $value, $content);
        }
        return $content;
    }

    /**
     * Get available variables with descriptions
     */
    public function getVariableDescriptions()
    {
        $descriptions = [
            // Order variables
            'order_number' => 'Order number',
            'total_amount' => 'Order total amount',
            'customer_name' => 'Customer name',
            'restaurant_name' => 'Restaurant name',
            'order_items' => 'Order items list',
            'delivery_address' => 'Delivery address',
            'payment_method' => 'Payment method',
            'estimated_time' => 'Estimated delivery time',
            'status' => 'Current order status',
            'status_message' => 'Status descriptive message',
            'cancel_reason' => 'Cancellation reason',
            'refund_info' => 'Refund information',
            'delivery_time' => 'Delivery time',
            'rating_link' => 'Rating link',

            // User variables
            'user_name' => 'User name',
            'user_email' => 'User email',
            'user_role' => 'User role',
            'login_url' => 'Login URL',
            'dashboard_url' => 'Dashboard URL',
            'suspension_reason' => 'Suspension reason',

            // Restaurant variables
            'owner_name' => 'Owner name',
            'rejection_reason' => 'Rejection reason',
            'reapply_url' => 'Reapply URL',
            'appeal_url' => 'Appeal URL',

            // System variables
            'site_name' => 'Site name',
            'site_url' => 'Site URL',
            'current_year' => 'Current year',
            'current_date' => 'Current date',
            'current_time' => 'Current time',
            'contact_email' => 'Contact email',
            'support_email' => 'Support email',
            'admin_name' => 'Administrator name',
            'test_time' => 'Test time'
        ];

        $availableVars = $this->variables ?? [];
        $result = [];

        foreach ($availableVars as $var) {
            $result[$var] = $descriptions[$var] ?? 'Custom variable';
        }

        return $result;
    }

    /**
     * Scopes
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeByCategory($query, $category)
    {
        return $query->where('category', $category);
    }

    public function scopeByLanguage($query, $language = 'en')
    {
        return $query->where('language', $language);
    }

    /**
     * Limpiar caché cuando se actualiza
     */
    protected static function boot()
    {
        parent::boot();

        static::saved(function ($template) {
            Cache::forget("email_template_{$template->key}_{$template->language}");
        });

        static::deleted(function ($template) {
            Cache::forget("email_template_{$template->key}_{$template->language}");
        });
    }
}
