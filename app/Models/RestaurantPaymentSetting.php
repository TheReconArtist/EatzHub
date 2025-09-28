<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RestaurantPaymentSetting extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'restaurant_id',
        // Solo campos Stripe
        'stripe_account_id',
        'stripe_secret_key',
        'stripe_publishable_key',
        'stripe_connect_account_id',
        // Estado y configuración
        'is_active',
        'onboarding_complete',
        'additional_settings',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array
     */
    protected $casts = [
        'is_active' => 'boolean',
        'onboarding_complete' => 'boolean',
        'additional_settings' => 'array',
    ];

    /**
     * The attributes that should be hidden for arrays.
     *
     * @var array
     */
    protected $hidden = [
        'stripe_secret_key',
    ];

    /**
     * Relationship with restaurant
     */
    public function restaurant()
    {
        return $this->belongsTo(Restaurant::class);
    }

    /**
     * Check if Stripe payment settings are fully configured
     *
     * @return bool
     */
    public function isConfigured()
    {
        return !empty($this->stripe_account_id) && $this->onboarding_complete === true;
    }

    /**
     * Check if this is ready for processing payments
     *
     * @return bool
     */
    public function isReadyForPayments()
    {
        return $this->isConfigured() && $this->is_active === true;
    }

    /**
     * Mark onboarding as complete
     *
     * @return void
     */
    public function markOnboardingComplete()
    {
        $this->update([
            'onboarding_complete' => true,
            'is_active' => true,
        ]);
    }

    /**
     * Mark onboarding as incomplete
     *
     * @return void
     */
    public function markOnboardingIncomplete()
    {
        $this->update([
            'onboarding_complete' => false,
            'is_active' => false,
        ]);
    }
} 