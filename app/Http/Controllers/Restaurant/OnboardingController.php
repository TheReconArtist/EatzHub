<?php

namespace App\Http\Controllers\Restaurant;

use App\Http\Controllers\Controller;
use App\Models\Restaurant;
use App\Models\RestaurantOnboarding;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class OnboardingController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('role:restaurant');
    }

    /**
     * Show the onboarding dashboard
     */
    public function index()
    {
        $restaurant = Auth::user()->restaurant;
        
        if (!$restaurant) {
            return redirect()->route('restaurant.register')
                ->with('error', 'Please complete your restaurant registration first.');
        }
        
        $onboarding = $this->getOrCreateOnboarding($restaurant);
        
        $steps = RestaurantOnboarding::getSteps();
        $progressStats = $onboarding->getProgressStats();
        $nextStep = $onboarding->getNextStep();
        
        return view('restaurant.onboarding.index', compact(
            'onboarding',
            'steps',
            'progressStats',
            'nextStep',
            'restaurant'
        ));
    }

    /**
     * Start the onboarding tour
     */
    public function start()
    {
        $restaurant = Auth::user()->restaurant;
        
        if (!$restaurant) {
            return redirect()->route('restaurant.register')
                ->with('error', 'Please complete your restaurant registration first.');
        }
        
        $onboarding = $this->getOrCreateOnboarding($restaurant);
        
        if (!$onboarding->started_at) {
            $onboarding->update([
                'started_at' => now(),
                'last_activity_at' => now(),
            ]);
        }
        
        return redirect()->route('restaurant.onboarding.step', ['step' => 'welcome']);
    }

    /**
     * Show a specific onboarding step
     */
    public function showStep(string $stepId)
    {
        $restaurant = Auth::user()->restaurant;
        
        if (!$restaurant) {
            return redirect()->route('restaurant.register')
                ->with('error', 'Please complete your restaurant registration first.');
        }
        
        $onboarding = $this->getOrCreateOnboarding($restaurant);
        
        $step = $onboarding->getStepById($stepId);
        if (!$step) {
            return redirect()->route('restaurant.onboarding.index')
                ->with('error', 'Step not found.');
        }
        
        $steps = RestaurantOnboarding::getSteps();
        $progressStats = $onboarding->getProgressStats();
        
        return view('restaurant.onboarding.step', compact(
            'step',
            'steps',
            'onboarding',
            'progressStats',
            'restaurant'
        ));
    }

    /**
     * Mark a step as completed
     */
    public function completeStep(Request $request, string $stepId)
    {
        $restaurant = Auth::user()->restaurant;
        $onboarding = $this->getOrCreateOnboarding($restaurant);
        
        $step = $onboarding->getStepById($stepId);
        if (!$step) {
            return response()->json(['error' => 'Step not found'], 404);
        }
        
        $onboarding->markStepCompleted($stepId);
        
        // Store any additional step data
        if ($request->has('step_data')) {
            $stepData = $onboarding->step_data ?? [];
            $stepData[$stepId] = $request->input('step_data');
            $onboarding->update(['step_data' => $stepData]);
        }
        
        $nextStep = $onboarding->getNextStep();
        
        return response()->json([
            'success' => true,
            'message' => 'Step completed successfully!',
            'progress' => $onboarding->getProgressStats(),
            'next_step' => $nextStep,
            'is_completed' => $onboarding->is_completed,
        ]);
    }

    /**
     * Skip the onboarding (for now)
     */
    public function skip()
    {
        $restaurant = Auth::user()->restaurant;
        $onboarding = $this->getOrCreateOnboarding($restaurant);
        
        $onboarding->update([
            'last_activity_at' => now(),
        ]);
        
        return redirect()->route('restaurant.dashboard')
            ->with('info', 'You can continue the setup tour anytime from your dashboard.');
    }

    /**
     * Get onboarding progress for AJAX requests
     */
    public function getProgress()
    {
        $restaurant = Auth::user()->restaurant;
        $onboarding = $this->getOrCreateOnboarding($restaurant);
        
        return response()->json([
            'progress' => $onboarding->getProgressStats(),
            'completed_steps' => $onboarding->completed_steps,
            'next_step' => $onboarding->getNextStep(),
            'is_completed' => $onboarding->is_completed,
        ]);
    }

    /**
     * Show onboarding checklist widget
     */
    public function checklist()
    {
        $restaurant = Auth::user()->restaurant;
        $onboarding = $this->getOrCreateOnboarding($restaurant);
        
        if ($onboarding->is_completed) {
            return response()->json(['show_checklist' => false]);
        }
        
        $steps = RestaurantOnboarding::getSteps();
        $progressStats = $onboarding->getProgressStats();
        
        return response()->json([
            'show_checklist' => true,
            'steps' => $steps,
            'completed_steps' => $onboarding->completed_steps,
            'progress' => $progressStats,
            'next_step' => $onboarding->getNextStep(),
        ]);
    }

    /**
     * Auto-detect and mark steps as completed based on restaurant data
     */
    public function detectProgress()
    {
        $restaurant = Auth::user()->restaurant;
        $onboarding = $this->getOrCreateOnboarding($restaurant);
        
        // Auto-detect completed steps based on restaurant data
        $this->autoDetectCompletedSteps($restaurant, $onboarding);
        
        return response()->json([
            'progress' => $onboarding->getProgressStats(),
            'completed_steps' => $onboarding->completed_steps,
        ]);
    }

    /**
     * Get or create onboarding record
     */
    private function getOrCreateOnboarding(Restaurant $restaurant): RestaurantOnboarding
    {
        return RestaurantOnboarding::firstOrCreate(
            ['restaurant_id' => $restaurant->id],
            [
                'current_step' => 1,
                'total_steps' => count(RestaurantOnboarding::getSteps()),
                'completed_steps' => [],
                'progress_percentage' => 0,
            ]
        );
    }

    /**
     * Auto-detect completed steps based on restaurant data
     */
    private function autoDetectCompletedSteps(Restaurant $restaurant, RestaurantOnboarding $onboarding): void
    {
        // Welcome step - always completed if they're here
        if (!$onboarding->isStepCompleted('welcome')) {
            $onboarding->markStepCompleted('welcome');
        }

        // Profile setup - check if basic info is complete
        if ($restaurant->description && $restaurant->phone && $restaurant->address && 
            !$onboarding->isStepCompleted('profile_setup')) {
            $onboarding->markStepCompleted('profile_setup');
        }

        // Menu setup - check if they have products
        if ($restaurant->products()->count() > 0 && !$onboarding->isStepCompleted('menu_setup')) {
            $onboarding->markStepCompleted('menu_setup');
        }

        // Banking setup - check if banking info is provided
        if ($restaurant->bank_account_number && !$onboarding->isStepCompleted('banking_setup')) {
            $onboarding->markStepCompleted('banking_setup');
        }

        // Go live - check if restaurant is active
        if ($restaurant->is_active && !$onboarding->isStepCompleted('go_live')) {
            $onboarding->markStepCompleted('go_live');
        }
    }
} 