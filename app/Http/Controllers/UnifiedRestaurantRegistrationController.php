<?php

namespace App\Http\Controllers;

use App\Models\Restaurant;
use App\Models\RestaurantType;
use App\Models\CuisineOrigin;
use App\Models\CuisineType;
use App\Models\Category;
use App\Models\User;
use App\Models\Setting;
use App\Services\GeoLocationService;
use App\Services\EmailService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rules\Password;

class UnifiedRestaurantRegistrationController extends Controller
{
    protected $geoLocationService;
    protected $emailService;
    
    public function __construct(GeoLocationService $geoLocationService, EmailService $emailService)
    {
        $this->geoLocationService = $geoLocationService;
        $this->emailService = $emailService;
    }
    
    /**
     * Show the unified registration form
     */
    public function showRegistrationForm()
    {
        // Get Google Maps settings from database
        $googleMapsSettings = [
            'api_key' => Setting::getValue('google_maps_api_key', ''),
            'enable_geolocation' => Setting::getValue('enable_geolocation', '1'),
            'enable_address_autocomplete' => Setting::getValue('enable_address_autocomplete', '1'),
            'country_restriction' => Setting::getValue('country_restriction', 'US,MX,CA'),
            'distance_limit' => Setting::getValue('distance_limit', '5')
        ];
        
        // Get form data
        $restaurantTypes = RestaurantType::orderBy('name')->get();
        $cuisineOrigins = CuisineOrigin::orderBy('name')->get();
        $cuisineTypes = CuisineType::orderBy('name')->get();
        $categories = Category::orderBy('name')->get();
        
        return view('restaurant.unified-register', compact(
            'restaurantTypes',
            'cuisineOrigins', 
            'cuisineTypes',
            'categories',
            'googleMapsSettings'
        ));
    }
    
    /**
     * Handle the registration submission
     */
    public function register(Request $request)
    {
        // LOGS DETALLADOS PARA DEBUGGEAR
        Log::info('=== INICIO UnifiedRestaurantRegistrationController::register ===', [
            'timestamp' => now(),
            'request_data' => $request->all(),
            'is_ajax' => $request->ajax(),
            'wants_json' => $request->wantsJson()
        ]);
        
        // Check if this is an AJAX request
        if (!$request->ajax() && !$request->wantsJson()) {
            Log::warning('Registro rechazado - no es AJAX', [
                'ajax' => $request->ajax(),
                'wants_json' => $request->wantsJson()
            ]);
            return response()->json([
                'success' => false,
                'message' => 'Esta solicitud debe ser AJAX'
            ], 400);
        }

        // Add CSRF token validation
        try {
            $request->validate(['_token' => 'required']);
            Log::info('CSRF token validado correctamente');
        } catch (\Exception $e) {
            Log::error('Error de CSRF token', ['error' => $e->getMessage()]);
            return response()->json([
                'success' => false,
                'message' => 'Token CSRF inválido. Por favor, recarga la página e intenta de nuevo.',
                'error' => 'csrf_token_mismatch'
            ], 419);
        }

        // Validate the request - simplified version
        $validator = Validator::make($request->all(), [
            // Personal Information
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'country_code' => 'required|string|max:5',
            'mobile_phone' => 'required|string|max:20',
            
            // Restaurant Information
            'store_name' => 'required|string|max:255',
            'brand_name' => 'nullable|string|max:255',
            'store_address' => 'required|string|max:500',
            'floor_suite' => 'nullable|string|max:100',
            'city' => 'required|string|max:100',
            'state' => 'required|string|max:100',
            'postal_code' => 'required|string|max:20',
            'country' => 'required|string|max:100',
            'latitude' => 'nullable|numeric|between:-90,90',
            'longitude' => 'nullable|numeric|between:-180,180',
            'google_place_id' => 'nullable|string|max:255',
            'formatted_address' => 'nullable|string|max:500',
            
            // Business Information - NOW OPTIONAL
            'business_type' => 'nullable|exists:restaurant_types,id',
            'cuisine_origin' => 'nullable|exists:cuisine_origins,id',
            'cuisine_type' => 'nullable|exists:cuisine_types,id',
            'categories' => 'nullable|array',
            'categories.*' => 'exists:categories,id',
            'ein_number' => 'nullable|string|max:20',
            
            // Account Information
            'password' => ['required', Password::defaults()],
            'terms_agreed' => 'required',
            'marketing_consent' => 'nullable'
        ]);
        
        // Convert checkbox values to boolean
        $request->merge([
            'terms_agreed' => $request->has('terms_agreed') && ($request->terms_agreed === 'on' || $request->terms_agreed === true),
            'marketing_consent' => $request->has('marketing_consent') && ($request->marketing_consent === 'on' || $request->marketing_consent === true)
        ]);
        
        // Validate terms_agreed is true after conversion
        if (!$request->terms_agreed) {
            return response()->json([
                'success' => false,
                'errors' => ['terms_agreed' => ['You must accept the terms and conditions']]
            ], 422);
        }
        
        // Log validation errors for debugging
        if ($validator->fails()) {
            Log::error('Validation failed for restaurant registration', [
                'errors' => $validator->errors()->toArray(),
                'request_data' => $request->all()
            ]);
            
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
            ], 422);
        }
        
        DB::beginTransaction();
        
        try {
            // Create user account
            $user = User::create([
                'first_name' => $request->first_name,
                'last_name' => $request->last_name,
                'name' => $request->first_name . ' ' . $request->last_name,
                'email' => $request->email,
                'phone' => $request->country_code . $request->mobile_phone,
                'password' => Hash::make($request->password),
                'role' => 'restaurant',
                'is_active' => true,
                'email_verified_at' => now(), // Auto-verify for restaurant owners
                'marketing_consent' => $request->boolean('marketing_consent', false)
            ]);
            
            // Get or geocode coordinates if not provided
            $latitude = $request->latitude;
            $longitude = $request->longitude;
            
            // Build full address for geocoding
            $fullAddress = $request->store_address . ', ' . $request->city . ', ' . $request->state . ' ' . $request->postal_code . ', ' . $request->country;
            
            if (!$latitude || !$longitude) {
                try {
                    $coordinates = $this->geoLocationService->getCoordinatesFromAddress($fullAddress);
                    if ($coordinates) {
                        $latitude = $coordinates['lat'];
                        $longitude = $coordinates['lng'];
                    }
                } catch (\Exception $e) {
                    Log::warning('Failed to geocode address during registration: ' . $e->getMessage());
                }
            }
            
            // Create restaurant with default values for business info
            $restaurant = Restaurant::create([
                'name' => $request->store_name,
                'brand_name' => $request->brand_name ?: $request->store_name,
                'owner_name' => $request->first_name . ' ' . $request->last_name,
                'email' => $request->email,
                'phone' => $request->country_code . $request->mobile_phone,
                'address' => $request->store_address,
                'floor_suite' => $request->floor_suite,
                'city' => $request->city,
                'state' => $request->state,
                'zip_code' => $request->postal_code,
                'country' => $request->country,
                'latitude' => $latitude,
                'longitude' => $longitude,
                'google_place_id' => $request->google_place_id,
                'formatted_address' => $request->formatted_address ?: $fullAddress,
                'restaurant_type_id' => $request->business_type ?? 1, // Default to first type
                'cuisine_origin_id' => $request->cuisine_origin ?? 1, // Default to first origin
                'cuisine_type_id' => $request->cuisine_type ?? 1, // Default to first type
                'ein_number' => $request->ein_number,
                'user_id' => $user->id,
                'is_active' => false, // Requires admin approval
                'is_open' => false,
                'onboarding_step' => 1,
                'base_commission_rate' => 15.0, // Default commission rate
                'delivery_radius' => 5.0, // Default delivery radius
                'timezone' => $this->getTimezoneFromCoordinates($latitude, $longitude),
                'business_status' => 'pending_approval'
            ]);
            
            // Attach categories if provided, otherwise skip
            if ($request->has('categories') && is_array($request->categories)) {
                $restaurant->categories()->attach($request->categories);
            }
            
            // Update user with restaurant_id
            $user->update(['restaurant_id' => $restaurant->id]);
            
            // Log the registration
            Log::info('Restaurant registration successful', [
                'user_id' => $user->id,
                'restaurant_id' => $restaurant->id,
                'email' => $user->email,
                'restaurant_name' => $restaurant->name
            ]);
            
            // Send welcome notification email
            Log::info('ANTES DE ENVIAR EMAIL - UnifiedRestaurantRegistrationController', [
                'user_id' => $user->id,
                'restaurant_id' => $restaurant->id,
                'user_email' => $user->email,
                'restaurant_name' => $restaurant->name
            ]);
            
            try {
                $this->emailService->sendRestaurantWelcomeEmail($user, $restaurant);
                Log::info('EMAIL ENVIADO EXITOSAMENTE - UnifiedRestaurantRegistrationController', [
                    'user_id' => $user->id,
                    'restaurant_id' => $restaurant->id
                ]);
            } catch (\Exception $e) {
                Log::error('ERROR AL ENVIAR EMAIL - UnifiedRestaurantRegistrationController', [
                    'error' => $e->getMessage(),
                    'user_id' => $user->id,
                    'restaurant_id' => $restaurant->id,
                    'stack_trace' => $e->getTraceAsString()
                ]);
                // No fallar el registro si el email falla
            }
            
            Log::info('DESPUÉS DE ENVIAR EMAIL - UnifiedRestaurantRegistrationController', [
                'user_id' => $user->id,
                'restaurant_id' => $restaurant->id
            ]);
            
            DB::commit();
            
            return response()->json([
                'success' => true,
                'message' => '¡Registro exitoso! Tu cuenta ha sido creada y está pendiente de aprobación.',
                'user_id' => $user->id,
                'restaurant_id' => $restaurant->id,
                'redirect_url' => route('restaurant.dashboard')
            ]);
            
        } catch (\Exception $e) {
            DB::rollBack();
            
            Log::error('Restaurant registration failed: ' . $e->getMessage(), [
                'email' => $request->email,
                'error' => $e->getTraceAsString()
            ]);
            
            return response()->json([
                'success' => false,
                'message' => 'Error en el registro. Por favor, intenta nuevamente.'
            ], 500);
        }
    }
    
    /**
     * Get timezone from coordinates
     */
    private function getTimezoneFromCoordinates($latitude, $longitude)
    {
        if (!$latitude || !$longitude) {
            return 'America/New_York'; // Default timezone
        }
        
        // Simple timezone mapping based on coordinates
        // This is a basic implementation - for production, consider using a proper timezone API
        if ($latitude >= 24.396308 && $latitude <= 49.384358 && $longitude >= -125.0 && $longitude <= -66.93457) {
            // United States
            if ($longitude >= -125.0 && $longitude <= -114.0) {
                return 'America/Los_Angeles'; // Pacific
            } elseif ($longitude >= -114.0 && $longitude <= -104.0) {
                return 'America/Denver'; // Mountain
            } elseif ($longitude >= -104.0 && $longitude <= -87.0) {
                return 'America/Chicago'; // Central
            } else {
                return 'America/New_York'; // Eastern
            }
        } elseif ($latitude >= -4.0 && $latitude <= 12.0 && $longitude >= -79.0 && $longitude <= -66.0) {
            // Colombia
            return 'America/Bogota';
        } elseif ($latitude >= 14.0 && $latitude <= 33.0 && $longitude >= -118.0 && $longitude <= -86.0) {
            // Mexico
            return 'America/Mexico_City';
        }
        
        return 'America/New_York'; // Default fallback
    }
    
    /**
     * Search places via Google Places API
     */
    public function searchPlaces(Request $request)
    {
        $query = $request->get('query');
        
        if (strlen($query) < 2) {
            return response()->json([
                'success' => false,
                'message' => 'Query too short'
            ]);
        }
        
        try {
            $suggestions = $this->geoLocationService->getAutocompleteSuggestions($query);
            
            return response()->json([
                'success' => true,
                'suggestions' => $suggestions
            ]);
            
        } catch (\Exception $e) {
            Log::error('Failed to search places: ' . $e->getMessage());
            
            return response()->json([
                'success' => false,
                'message' => 'Failed to search places'
            ], 500);
        }
    }
    
    /**
     * Get places suggestions via API endpoint
     */
    public function getPlacesSuggestions(Request $request)
    {
        $query = $request->get('query');
        
        if (strlen($query) < 2) {
            return response()->json([
                'success' => false,
                'message' => 'Query too short'
            ]);
        }
        
        try {
            $suggestions = $this->geoLocationService->getAutocompleteSuggestions($query);
            
            return response()->json([
                'success' => true,
                'suggestions' => $suggestions
            ]);
            
        } catch (\Exception $e) {
            Log::error('Failed to get places suggestions: ' . $e->getMessage());
            
            return response()->json([
                'success' => false,
                'message' => 'Failed to get suggestions'
            ], 500);
        }
    }
    
    /**
     * Get place details via API endpoint
     */
    public function getPlaceDetails(Request $request)
    {
        $placeId = $request->get('place_id');
        
        if (!$placeId) {
            return response()->json([
                'success' => false,
                'message' => 'Place ID is required'
            ]);
        }
        
        try {
            $details = $this->geoLocationService->getPlaceDetails($placeId);
            
            return response()->json([
                'success' => true,
                'details' => $details
            ]);
            
        } catch (\Exception $e) {
            Log::error('Failed to get place details: ' . $e->getMessage());
            
            return response()->json([
                'success' => false,
                'message' => 'Failed to get place details'
            ], 500);
        }
    }
} 