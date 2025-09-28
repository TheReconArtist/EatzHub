<?php

namespace App\Http\Controllers\Restaurant;

use App\Http\Controllers\Controller;
use App\Services\StripePaymentService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class StripeController extends Controller
{
    /**
     * Create Stripe Express account
     */
    public function createAccount()
    {
        try {
            $restaurant = Auth::user()->restaurant;
            
            if (!$restaurant) {
                return response()->json([
                    'success' => false,
                    'error' => 'Restaurant not found'
                ], 404);
            }

            // Check if account already exists
            if ($restaurant->paymentSettings && $restaurant->paymentSettings->stripe_account_id) {
                return response()->json([
                    'success' => false,
                    'error' => 'Stripe account already exists'
                ], 400);
            }

            $stripeService = app(StripePaymentService::class);
            
            // Intentar primero con Express
            $result = $stripeService->createExpressAccount($restaurant, 'express');
            
            // Si falla Express (probablemente por email existente), usar Standard
            if (!$result['success'] && strpos($result['error'], 'already exists') !== false) {
                Log::info('Express account failed, trying Standard account', [
                    'restaurant_id' => $restaurant->id,
                    'error' => $result['error']
                ]);
                
                $result = $stripeService->createExpressAccount($restaurant, 'standard');
            }

            if ($result['success']) {
                return response()->json([
                    'success' => true,
                    'account_id' => $result['account_id'],
                    'message' => 'Stripe account created successfully',
                    'account_type' => $result['account']->type ?? 'unknown'
                ]);
            }

            return response()->json([
                'success' => false,
                'error' => $result['error']
            ], 400);

        } catch (\Exception $e) {
            Log::error('Error creating Stripe account: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'error' => 'Error creating Stripe account: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Create onboarding link
     */
    public function createOnboardingLink()
    {
        try {
            $restaurant = Auth::user()->restaurant;
            
            if (!$restaurant || !$restaurant->paymentSettings || !$restaurant->paymentSettings->stripe_account_id) {
                return response()->json([
                    'success' => false,
                    'error' => 'Stripe account not found. Please create an account first.'
                ], 404);
            }

            $returnUrl = route('restaurant.settings.payment') . '?setup=complete';
            $refreshUrl = route('restaurant.settings.payment') . '?setup=refresh';

            $stripeService = app(StripePaymentService::class);
            $result = $stripeService->createAccountLink(
                $restaurant->paymentSettings->stripe_account_id,
                $returnUrl,
                $refreshUrl
            );

            if ($result['success']) {
                return response()->json([
                    'success' => true,
                    'url' => $result['url']
                ]);
            }

            return response()->json([
                'success' => false,
                'error' => $result['error']
            ], 400);

        } catch (\Exception $e) {
            Log::error('Error creating onboarding link: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'error' => 'Error creating onboarding link: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get account status
     */
    public function getAccountStatus()
    {
        try {
            $restaurant = Auth::user()->restaurant;
            
            if (!$restaurant || !$restaurant->paymentSettings || !$restaurant->paymentSettings->stripe_account_id) {
                return response()->json([
                    'success' => false,
                    'error' => 'Stripe account not found'
                ], 404);
            }

            $stripeService = app(StripePaymentService::class);
            $result = $stripeService->getAccountStatus($restaurant->paymentSettings->stripe_account_id);

            if ($result['success']) {
                // Update local settings based on Stripe status
                $paymentSettings = $restaurant->paymentSettings;
                $paymentSettings->update([
                    'is_active' => $result['charges_enabled'] && $result['details_submitted'],
                    'onboarding_complete' => $result['details_submitted']
                ]);

                return response()->json([
                    'success' => true,
                    'account_status' => [
                        'charges_enabled' => $result['charges_enabled'],
                        'details_submitted' => $result['details_submitted'],
                        'payouts_enabled' => $result['payouts_enabled'],
                        'requirements' => $result['requirements']
                    ]
                ]);
            }

            return response()->json([
                'success' => false,
                'error' => $result['error']
            ], 400);

        } catch (\Exception $e) {
            Log::error('Error getting account status: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'error' => 'Error getting account status: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Handle return from Stripe onboarding
     */
    public function handleOnboardingReturn(Request $request)
    {
        $restaurant = Auth::user()->restaurant;
        
        if ($request->get('setup') === 'complete') {
            // Check account status and update local database
            if ($restaurant && $restaurant->paymentSettings && $restaurant->paymentSettings->stripe_account_id) {
                try {
                    $stripeService = app(StripePaymentService::class);
                    $result = $stripeService->getAccountStatus($restaurant->paymentSettings->stripe_account_id);
                    
                    if ($result['success']) {
                        // Update local settings based on Stripe status
                        $paymentSettings = $restaurant->paymentSettings;
                        $paymentSettings->update([
                            'is_active' => $result['charges_enabled'] && $result['details_submitted'],
                            'onboarding_complete' => $result['details_submitted']
                        ]);
                        
                        Log::info('Payment settings updated after onboarding', [
                            'restaurant_id' => $restaurant->id,
                            'charges_enabled' => $result['charges_enabled'],
                            'details_submitted' => $result['details_submitted'],
                            'is_active' => $result['charges_enabled'] && $result['details_submitted']
                        ]);
                    }
                } catch (\Exception $e) {
                    Log::error('Error updating payment settings after onboarding: ' . $e->getMessage());
                }
            }
            
            return redirect()->route('restaurant.settings.payment')
                ->with('success', 'Stripe onboarding completed! Your account is being reviewed.');
        }

        if ($request->get('setup') === 'refresh') {
            return redirect()->route('restaurant.settings.payment')
                ->with('info', 'Onboarding session expired. Please try again.');
        }

        return redirect()->route('restaurant.settings.payment');
    }

    /**
     * Disconnect Stripe account
     */
    public function disconnect()
    {
        try {
            $restaurant = Auth::user()->restaurant;
            
            if (!$restaurant || !$restaurant->paymentSettings) {
                return response()->json([
                    'success' => false,
                    'error' => 'No payment settings found'
                ], 404);
            }

            // Clear Stripe settings
            $restaurant->paymentSettings->update([
                'stripe_account_id' => null,
                'stripe_publishable_key' => null,
                'stripe_secret_key' => null,
                'is_active' => false,
                'onboarding_complete' => false
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Stripe account disconnected successfully'
            ]);

        } catch (\Exception $e) {
            Log::error('Error disconnecting account: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'error' => 'Error disconnecting account: ' . $e->getMessage()
            ], 500);
        }
    }
}
