<?php

namespace App\Http\Controllers\Restaurant;

use App\Http\Controllers\Controller;
use App\Models\Restaurant;
use App\Models\RestaurantPaymentSetting;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;

class SettingsController extends Controller
{
    /**
     * Show payment settings
     */
    public function paymentSettings()
    {
        $paymentSettings = auth()->user()->restaurant->paymentSettings;
        
        return view('restaurant.settings.payment', compact('paymentSettings'));
    }

    /**
     * Actualizar configuración de pagos (solo Stripe)
     */
    public function updatePaymentSettings(Request $request)
    {
        $request->validate([
            'stripe_account_id' => 'nullable|string',
            'stripe_publishable_key' => 'nullable|string',
        ]);

        $restaurant = auth()->user()->restaurant;
        
        $paymentSettings = RestaurantPaymentSetting::updateOrCreate(
            ['restaurant_id' => $restaurant->id],
            [
                'stripe_account_id' => $request->stripe_account_id,
                'stripe_publishable_key' => $request->stripe_publishable_key,
            ]
        );

        return redirect()->back()->with('success', 'Payment settings updated successfully');
    }

    /**
     * Toggle payment status
     */
    public function togglePaymentStatus(Request $request)
    {
        $restaurant = auth()->user()->restaurant;
        $paymentSettings = $restaurant->paymentSettings;

        if (!$paymentSettings) {
            return redirect()->back()->with('error', 'No payment settings found');
        }

        $paymentSettings->update([
            'is_active' => $request->has('is_active')
        ]);

        $status = $paymentSettings->is_active ? 'activated' : 'deactivated';
        return redirect()->back()->with('success', "Payment processing {$status} successfully");
    }

    /**
     * Display the general settings form
     */
    public function showGeneralSettings()
    {
        $restaurant = Auth::user()->restaurant;
        
        return view('restaurant.settings.general', compact('restaurant'));
    }
    
    /**
     * Update general settings
     */
    public function updateGeneralSettings(Request $request)
    {
        $restaurant = Auth::user()->restaurant;
        
        // Registrar los datos recibidos para depuración
        \Illuminate\Support\Facades\Log::info("Actualizando restaurante: {$restaurant->name}", [
            'request_data' => $request->all(),
            'current_restaurant_data' => [
                'latitude' => $restaurant->latitude,
                'longitude' => $restaurant->longitude,
                'address' => $restaurant->address,
                'city' => $restaurant->city,
                'state' => $restaurant->state,
                'zip_code' => $restaurant->zip_code,
            ]
        ]);
        
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'phone' => 'required|string|max:20',
            'email' => 'required|email|max:255',
            'address' => 'required|string|max:255',
            'city' => 'required|string|max:100',
            'state' => 'required|string|max:100',
            'zip_code' => 'required|string|max:20',
            'logo' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:5120',
            'cover_image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:5120',

            'latitude' => 'nullable|numeric',
            'longitude' => 'nullable|numeric',
            'timezone' => 'nullable|string',
            // Nuevos campos de redes sociales y contacto
            'website' => 'nullable|url|max:255',
            'facebook_url' => 'nullable|url|max:255',
            'instagram_url' => 'nullable|url|max:255',
            'twitter_url' => 'nullable|url|max:255',
            'linkedin_url' => 'nullable|url|max:255',
            'youtube_url' => 'nullable|url|max:255',
            'tiktok_url' => 'nullable|url|max:255',
            'whatsapp_number' => 'nullable|string|max:20',
            // Nuevos campos de políticas
            'privacy_policy' => 'nullable|string',
            'terms_of_service' => 'nullable|string',
            'restaurant_policies' => 'nullable|string',
            'cancellation_policy' => 'nullable|string',
        ]);
        
        if ($validator->fails()) {
            return redirect()
                ->route('restaurant.settings.general')
                ->withErrors($validator)
                ->withInput();
        }
        
        $data = $request->except(['logo', 'cover_image', 'tax_percentage']);

        // Validar y aplicar timezone si viene en la solicitud
        if ($request->filled('timezone')) {
            try {
                new \DateTimeZone($request->input('timezone'));
                $data['timezone'] = $request->input('timezone');
            } catch (\Exception $e) {
                return redirect()
                    ->route('restaurant.settings.general')
                    ->withErrors(['timezone' => 'Invalid timezone selected'])
                    ->withInput();
            }
        }
        
        // Handle logo upload
        if ($request->hasFile('logo')) {
            // Delete old logo if exists
            if ($restaurant->logo && Storage::disk('public')->exists($restaurant->logo)) {
                Storage::disk('public')->delete($restaurant->logo);
            }
            
            $logoPath = $request->file('logo')->store('restaurant_logos', 'public');
            $data['logo'] = $logoPath;
        }
        
        // Handle cover image upload
        if ($request->hasFile('cover_image')) {
            // Delete old cover image if exists
            if ($restaurant->cover_image && Storage::disk('public')->exists($restaurant->cover_image)) {
                Storage::disk('public')->delete($restaurant->cover_image);
            }
            
            $coverPath = $request->file('cover_image')->store('restaurants/covers', 'public');
            $data['cover_image'] = $coverPath;
        }
        
        // Geocodificar dirección si cambia o si no hay coordenadas manuales
        $addressChanged = $restaurant->address != $request->address || 
                          $restaurant->city != $request->city || 
                          $restaurant->state != $request->state;
                          
        $noManualCoordinates = empty($request->latitude) || empty($request->longitude);
        
        \Illuminate\Support\Facades\Log::info("Análisis de coordenadas y dirección:", [
            'address_changed' => $addressChanged,
            'no_manual_coordinates' => $noManualCoordinates,
            'latitude' => $request->latitude,
            'longitude' => $request->longitude
        ]);
        
        if (($addressChanged || ($restaurant->latitude === null || $restaurant->longitude === null)) && $noManualCoordinates) {
            // Construir dirección completa para geocodificación
            $fullAddress = $request->address . ', ' . $request->city . ', ' . $request->state . ' ' . $request->zip_code;
            
            try {
                $geoLocationService = app(\App\Services\GeoLocationService::class);
                $coordinates = $geoLocationService->getCoordinatesFromAddress($fullAddress);
                
                \Illuminate\Support\Facades\Log::info("Coordenadas obtenidas para dirección: {$fullAddress}", [
                    'coordinates' => $coordinates
                ]);
                
                if ($coordinates) {
                    $data['latitude'] = $coordinates['lat'];
                    $data['longitude'] = $coordinates['lng'];
                }
            } catch (\Exception $e) {
                // Log error but continue with update
                \Illuminate\Support\Facades\Log::error('Error geocodificando dirección: ' . $e->getMessage());
            }
        }
        
        \Illuminate\Support\Facades\Log::info("Datos finales para actualizar:", $data);
        $restaurant->update($data);
        
        return redirect()
            ->route('restaurant.settings.general')
            ->with('success', 'General information has been updated successfully');
    }
    
    /**
     * Display the hours settings form
     */
    public function showHoursSettings()
    {
        $restaurant = Auth::user()->restaurant;
        $hours = $restaurant->hours ?? [];
        
        return view('restaurant.settings.hours', compact('restaurant', 'hours'));
    }
    
    /**
     * Update hours settings
     */
    public function updateHoursSettings(Request $request)
    {
        $restaurant = Auth::user()->restaurant;
        
        $validator = Validator::make($request->all(), [
            'hours' => 'required|array',
            'hours.*.day' => 'required|integer|min:0|max:6',
            'hours.*.is_open' => 'boolean',
            'hours.*.opening_time' => 'required_if:hours.*.is_open,1|nullable|string',
            'hours.*.closing_time' => 'required_if:hours.*.is_open,1|nullable|string',
        ]);
        
        if ($validator->fails()) {
            return redirect()
                ->route('restaurant.settings.hours')
                ->withErrors($validator)
                ->withInput();
        }
        
        $restaurant->update([
            'hours' => $request->hours,
        ]);
        
        return redirect()
            ->route('restaurant.settings.hours')
            ->with('success', 'Restaurant hours have been updated successfully');
    }
    
    /**
     * Display the delivery settings form
     */
    public function showDeliverySettings()
    {
        $restaurant = Auth::user()->restaurant;
        
        return view('restaurant.settings.delivery', compact('restaurant'));
    }
    
    /**
     * Update delivery settings
     */
    public function updateDeliverySettings(Request $request)
    {
        $restaurant = Auth::user()->restaurant;
        
        $validator = Validator::make($request->all(), [
            'is_delivery_enabled' => 'boolean',
            'is_pickup_enabled' => 'boolean',
        ]);
        
        if ($validator->fails()) {
            return redirect()
                ->route('restaurant.settings.delivery')
                ->withErrors($validator)
                ->withInput();
        }
        
        // Validate that at least one service option is enabled
        if (!$request->has('is_delivery_enabled') && !$request->has('is_pickup_enabled')) {
            return redirect()
                ->route('restaurant.settings.delivery')
                ->withErrors(['service_options' => 'You must enable at least one service option (delivery or pickup).'])
                ->withInput();
        }
        
        $restaurant->update([
            'is_delivery_enabled' => $request->has('is_delivery_enabled'),
            'is_pickup_enabled' => $request->has('is_pickup_enabled'),
        ]);
        
        return redirect()
            ->route('restaurant.settings.delivery')
            ->with('success', 'Service options have been updated successfully');
    }
    
    /**
     * Display the notification settings form
     */
    public function showNotificationSettings()
    {
        $restaurant = Auth::user()->restaurant;
        $notificationSettings = $restaurant->notificationSettings ?? [];
        
        return view('restaurant.settings.notification', compact('restaurant', 'notificationSettings'));
    }
    
    /**
     * Update notification settings
     */
    public function updateNotificationSettings(Request $request)
    {
        $restaurant = Auth::user()->restaurant;
        
        $validator = Validator::make($request->all(), [
            'email_notifications' => 'boolean',
            'sms_notifications' => 'boolean',
            'push_notifications' => 'boolean',
            'notification_email' => 'required_if:email_notifications,1|nullable|email',
            'notification_phone' => 'required_if:sms_notifications,1|nullable|string',
            'order_new' => 'boolean',
            'order_status_update' => 'boolean',
            'order_cancelled' => 'boolean',
            'order_delivered' => 'boolean',
            'review_received' => 'boolean',
        ]);
        
        if ($validator->fails()) {
            return redirect()
                ->route('restaurant.settings.notification')
                ->withErrors($validator)
                ->withInput();
        }
        
        $notificationSettings = [
            'email_notifications' => $request->has('email_notifications'),
            'sms_notifications' => $request->has('sms_notifications'),
            'push_notifications' => $request->has('push_notifications'),
            'notification_email' => $request->notification_email,
            'notification_phone' => $request->notification_phone,
            'events' => [
                'order_new' => $request->has('order_new'),
                'order_status_update' => $request->has('order_status_update'),
                'order_cancelled' => $request->has('order_cancelled'),
                'order_delivered' => $request->has('order_delivered'),
                'review_received' => $request->has('review_received'),
            ]
        ];
        
        $restaurant->update([
            'notification_settings' => $notificationSettings,
        ]);
        
        return redirect()
            ->route('restaurant.settings.notification')
            ->with('success', __('notification.settings_updated'));
    }
    
    /**
     * Display the restaurant profile form
     */
    public function showProfile()
    {
        $user = Auth::user();
        $restaurant = $user->restaurant;
        
        return view('restaurant.profile', compact('user', 'restaurant'));
    }
    
    /**
     * Update restaurant profile
     */
    public function updateProfile(Request $request)
    {
        $user = Auth::user();
        
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:users,email,' . $user->id,
            'current_password' => 'nullable|required_with:password',
            'password' => 'nullable|min:8|confirmed',
        ]);
        
        if ($validator->fails()) {
            return redirect()
                ->route('restaurant.profile')
                ->withErrors($validator)
                ->withInput();
        }
        
        // Verify current password if provided
        if ($request->filled('current_password')) {
            if (!Hash::check($request->current_password, $user->password)) {
                return redirect()
                    ->route('restaurant.profile')
                    ->withErrors(['current_password' => 'The current password is incorrect'])
                    ->withInput();
            }
        }
        
        $userData = [
            'name' => $request->name,
            'email' => $request->email,
        ];
        
        // Update password if provided
        if ($request->filled('password')) {
            $userData['password'] = Hash::make($request->password);
        }
        
        $user->update($userData);
        
        return redirect()
            ->route('restaurant.profile')
            ->with('success', 'Your profile has been updated successfully');
    }
} 