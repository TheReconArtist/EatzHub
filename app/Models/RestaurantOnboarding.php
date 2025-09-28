<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class RestaurantOnboarding extends Model
{
    use HasFactory;

    protected $table = 'restaurant_onboarding';

    protected $fillable = [
        'restaurant_id',
        'completed_steps',
        'step_data',
        'current_step',
        'total_steps',
        'progress_percentage',
        'is_completed',
        'started_at',
        'completed_at',
        'last_activity_at',
    ];

    protected $casts = [
        'completed_steps' => 'array',
        'step_data' => 'array',
        'progress_percentage' => 'decimal:2',
        'is_completed' => 'boolean',
        'started_at' => 'datetime',
        'completed_at' => 'datetime',
        'last_activity_at' => 'datetime',
    ];

    // Relationship
    public function restaurant(): BelongsTo
    {
        return $this->belongsTo(Restaurant::class);
    }

    // Onboarding steps configuration
    public static function getSteps(): array
    {
        return [
            1 => [
                'id' => 'welcome',
                'title' => 'Welcome to EatzHub!',
                'description' => 'Learn the basics of your restaurant dashboard',
                'icon' => 'fas fa-rocket',
                'route' => 'restaurant.dashboard',
                'required' => true,
            ],
            2 => [
                'id' => 'profile_setup',
                'title' => 'Complete Your Profile',
                'description' => 'Add your restaurant details, hours, and contact info',
                'icon' => 'fas fa-store',
                'route' => 'restaurant.settings.general',
                'required' => true,
            ],
            3 => [
                'id' => 'menu_setup',
                'title' => 'Create Your Menu',
                'description' => 'Add your first products and categories',
                'icon' => 'fas fa-utensils',
                'route' => 'restaurant.menu',
                'required' => true,
            ],
            4 => [
                'id' => 'delivery_setup',
                'title' => 'Configure Delivery',
                'description' => 'Set up delivery zones and fees',
                'icon' => 'fas fa-truck',
                'route' => 'restaurant.settings.delivery',
                'required' => true,
            ],
            5 => [
                'id' => 'banking_setup',
                'title' => 'Payment Setup',
                'description' => 'Configure your payment and banking details',
                'icon' => 'fas fa-credit-card',
                'route' => 'restaurant.settings.banking',
                'required' => true,
            ],
            6 => [
                'id' => 'test_order',
                'title' => 'Test Your Setup',
                'description' => 'Place a test order to see how everything works',
                'icon' => 'fas fa-shopping-cart',
                'route' => 'restaurant.orders',
                'required' => false,
            ],
            7 => [
                'id' => 'special_offers',
                'title' => 'Create Special Offers',
                'description' => 'Attract customers with promotions and discounts',
                'icon' => 'fas fa-percent',
                'route' => 'restaurant.special-offers.index',
                'required' => false,
            ],
            8 => [
                'id' => 'go_live',
                'title' => 'Go Live!',
                'description' => 'Make your restaurant visible to customers',
                'icon' => 'fas fa-eye',
                'route' => 'restaurant.dashboard',
                'required' => true,
            ],
        ];
    }

    // Helper methods
    public function getStepById(string $stepId): ?array
    {
        $steps = self::getSteps();
        foreach ($steps as $step) {
            if ($step['id'] === $stepId) {
                return $step;
            }
        }
        return null;
    }

    public function isStepCompleted(string $stepId): bool
    {
        return in_array($stepId, $this->completed_steps ?? []);
    }

    public function markStepCompleted(string $stepId): self
    {
        $completedSteps = $this->completed_steps ?? [];
        
        if (!in_array($stepId, $completedSteps)) {
            $completedSteps[] = $stepId;
            $this->completed_steps = $completedSteps;
            $this->updateProgress();
            $this->last_activity_at = now();
            $this->save();
        }
        
        return $this;
    }

    public function updateProgress(): self
    {
        $totalSteps = $this->total_steps;
        $completedCount = count($this->completed_steps ?? []);
        $this->progress_percentage = ($completedCount / $totalSteps) * 100;
        
        if ($this->progress_percentage >= 100) {
            $this->is_completed = true;
            $this->completed_at = now();
        }
        
        return $this;
    }

    public function getNextStep(): ?array
    {
        $steps = self::getSteps();
        $completedSteps = $this->completed_steps ?? [];
        
        foreach ($steps as $step) {
            if (!in_array($step['id'], $completedSteps)) {
                return $step;
            }
        }
        
        return null; // All steps completed
    }

    public function getProgressStats(): array
    {
        $completedCount = count($this->completed_steps ?? []);
        $totalSteps = $this->total_steps;
        $percentage = ($completedCount / $totalSteps) * 100;
        
        return [
            'completed' => $completedCount,
            'total' => $totalSteps,
            'percentage' => round($percentage, 1),
            'remaining' => $totalSteps - $completedCount,
        ];
    }
} 