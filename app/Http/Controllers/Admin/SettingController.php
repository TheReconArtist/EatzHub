<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Setting;
use App\Models\Timezone;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;


class SettingController extends Controller
{
    /**
     * Show all settings.
     */
    public function index()
    {
        $settings = Setting::all()->keyBy('key');
        return view('admin.settings.index', compact('settings'));
    }

    /**
     * Show settings for a specific group.
     */
    public function showGroup($group)
    {
        // Handle the special case of 'payment' group
        if ($group === 'payment') {
            $settings = Setting::where('group', $group)
                ->get()
                ->keyBy('key')
                ->map(function ($setting) {
                    return $setting->value;
                })
                ->toArray();
                
            return view('admin.settings.payment', compact('settings'));
        }
        
        $settings = Setting::where('group', $group)
            ->get()
            ->keyBy('key')
            ->map(function ($setting) {
                return $setting->value;
            })
            ->toArray();
            
        return view('admin.settings.' . $group, compact('settings'));
    }

    /**
     * Update settings.
     */
    public function update(Request $request, $group)
    {
        $data = $request->except('_token', '_method');
        
        foreach ($data as $key => $value) {
            Setting::updateOrCreate(
                ['key' => $key],
                ['value' => $value, 'group' => $group]
            );
        }
        
        // Limpiar caché de configuraciones
        Setting::clearCache();
        Cache::flush();
        
        // Si son configuraciones de Pusher, actualizar el archivo .env
        if ($group === 'notifications') {
            $this->updatePusherEnv($request);
        }
        
        return redirect()->back()->with('success', __('Settings updated successfully'));
    }
    
    /**
     * Update Pusher environment variables
     */
    private function updatePusherEnv(Request $request)
    {
        $path = base_path('.env');
        if (file_exists($path)) {
            $content = file_get_contents($path);
            
            $content = preg_replace('/PUSHER_APP_ID=(.*)/', 'PUSHER_APP_ID=' . $request->input('pusher_app_id', ''), $content);
            $content = preg_replace('/PUSHER_APP_KEY=(.*)/', 'PUSHER_APP_KEY=' . $request->input('pusher_app_key', ''), $content);
            $content = preg_replace('/PUSHER_APP_SECRET=(.*)/', 'PUSHER_APP_SECRET=' . $request->input('pusher_app_secret', ''), $content);
            $content = preg_replace('/PUSHER_APP_CLUSTER=(.*)/', 'PUSHER_APP_CLUSTER=' . $request->input('pusher_app_cluster', 'mt1'), $content);
            
            file_put_contents($path, $content);
        }
    }
    
    /**
     * Verify email configuration.
     */
    public function testEmail(Request $request)
    {
        try {
            // Verificar si es una petición AJAX
            $isAjax = $request->ajax() || $request->wantsJson() || $request->header('Content-Type') === 'application/json';
            
            $to = $request->input('email', $request->input('test_email', Setting::getValue('mail_from_address', 'test@example.com')));
            
            // Validar email
            if (!filter_var($to, FILTER_VALIDATE_EMAIL)) {
                if ($isAjax) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Please provide a valid email address.'
                    ], 400);
                }
                return redirect()->back()->with('error', 'Please provide a valid email address.');
            }
            
            // Obtener configuración de email de la base de datos
            $mailDriver = Setting::getValue('mail_driver', 'smtp');
            $mailHost = Setting::getValue('mail_host', 'smtp.hostinger.com');
            $mailPort = Setting::getValue('mail_port', '465');
            $mailUsername = Setting::getValue('mail_username', '');
            $mailPassword = Setting::getValue('mail_password', '');
            $mailEncryption = Setting::getValue('mail_encryption', 'ssl');
            $mailFromAddress = Setting::getValue('mail_from_address', 'noreply@eatzhub.com');
            $mailFromName = Setting::getValue('mail_from_name', 'EatzHub');
            
            // Log de configuración para debug
            \Log::info('Email test configuration:', [
                'driver' => $mailDriver,
                'host' => $mailHost,
                'port' => $mailPort,
                'encryption' => $mailEncryption,
                'username' => $mailUsername,
                'from_address' => $mailFromAddress,
                'to' => $to
            ]);
            
            // Configurar Laravel Mail dinámicamente
            if ($mailDriver === 'mailhog') {
                // Configuración para MailHog
                config([
                    'mail.default' => 'mailhog',
                    'mail.mailers.mailhog' => [
                        'transport' => 'smtp',
                        'host' => 'localhost',
                        'port' => 1025,
                        'encryption' => null,
                        'username' => null,
                        'password' => null,
                        'timeout' => null,
                    ],
                ]);
            } else {
                // Configuración SMTP dinámica
                config([
                    'mail.default' => 'smtp',
                    'mail.mailers.smtp' => [
                        'transport' => 'smtp',
                        'host' => $mailHost,
                        'port' => (int)$mailPort,
                        'encryption' => $mailEncryption ?: null,
                        'username' => $mailUsername ?: null,
                        'password' => $mailPassword ?: null,
                        'timeout' => 30,
                    ],
                ]);
            }
            
            // Configurar dirección de envío
            config([
                'mail.from.address' => $mailFromAddress,
                'mail.from.name' => $mailFromName,
            ]);
            
            $isMailHog = $mailDriver === 'mailhog';
            
            $testMessage = $isMailHog 
                ? 'This is a test email from EatzHub using MailHog. If you receive this, the email configuration is working correctly!'
                : 'This is a test email from EatzHub. If you receive this, the email configuration is working correctly!';
            
            Mail::raw($testMessage, function ($message) use ($to) {
                $message->to($to)
                    ->subject('Email Test - ' . config('app.name') . ' - ' . now()->format('Y-m-d H:i:s'));
            });
            
            $successMessage = 'Test email successfully sent to ' . $to;
            
            if ($isMailHog) {
                $successMessage .= '. Check MailHog at http://localhost:8025 to see the email.';
            }
            
            if ($isAjax) {
                return response()->json([
                    'success' => true,
                    'message' => $successMessage,
                    'mailhog' => $isMailHog
                ]);
            }
            
            return redirect()->back()->with('success', $successMessage);
            
        } catch (\Exception $e) {
            \Log::error('Error sending test email: ' . $e->getMessage(), [
                'trace' => $e->getTraceAsString()
            ]);
            
            $errorMessage = 'Error sending email: ' . $e->getMessage();
            
            // Verificar si es una petición AJAX
            $isAjax = $request->ajax() || $request->wantsJson() || $request->header('Content-Type') === 'application/json';
            
            if ($isAjax) {
                return response()->json([
                    'success' => false,
                    'message' => $errorMessage
                ], 500);
            }
            
            return redirect()->back()->with('error', $errorMessage);
        }
    }

    /**
     * Test Pusher notifications.
     */
    public function testPusher(Request $request)
    {
        try {
            // Disparar el evento de prueba
            event(new \App\Events\TestNotification());
            
            // Registrar en log
            Log::info('Pusher test initiated from admin panel');
            
            return redirect()->back()->with('success', __('Test notification sent. Check the screen to see the notification.'));
        } catch (\Exception $e) {
            Log::error('Error sending test notification: ' . $e->getMessage());
            return redirect()->back()->with('error', __('Error sending notification: ') . $e->getMessage());
        }
    }

    /**
     * Test the connection to payment providers
     */
    public function testConnection()
    {
        try {
            $stripeSecretKey = Setting::getValue('stripe_secret_key');
            $stripePublishableKey = Setting::getValue('stripe_publishable_key');
            
            if (empty($stripeSecretKey) || empty($stripePublishableKey)) {
                return response()->json([
                    'success' => false,
                    'message' => 'Stripe keys are not configured. Please set your Stripe publishable and secret keys first.'
                ], 400);
            }
            
            // Test Stripe connection
            \Stripe\Stripe::setApiKey($stripeSecretKey);
            
            // Try to retrieve account information
            $account = \Stripe\Account::retrieve();
            
            return response()->json([
                'success' => true,
                'message' => 'Stripe connection successful! Account ID: ' . $account->id,
                'account_email' => $account->email ?? 'N/A',
                'account_country' => $account->country ?? 'N/A'
            ]);
            
        } catch (\Stripe\Exception\InvalidRequestException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Invalid Stripe API key: ' . $e->getMessage()
            ], 400);
        } catch (\Stripe\Exception\AuthenticationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Stripe authentication failed: ' . $e->getMessage()
            ], 401);
        } catch (\Exception $e) {
            Log::error('Stripe connection test error: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Error testing Stripe connection: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Update payment provider settings (Stripe only)
     */
    public function updatePaymentSettings(Request $request)
    {
        $request->validate([
            'stripe_commission_rate' => 'required|numeric|min:0|max:100',
            'stripe_publishable_key' => 'nullable|string|starts_with:pk_',
            'stripe_secret_key' => 'nullable|string|starts_with:sk_',
            'payment_currency' => 'required|string|in:usd,eur,gbp',
        ]);

        try {
            Setting::updateOrCreate(['key' => 'stripe_commission_rate'], ['value' => $request->stripe_commission_rate, 'group' => 'payment']);
            Setting::updateOrCreate(['key' => 'stripe_publishable_key'], ['value' => $request->stripe_publishable_key, 'group' => 'payment']);
            Setting::updateOrCreate(['key' => 'stripe_secret_key'], ['value' => $request->stripe_secret_key, 'group' => 'payment']);
            Setting::updateOrCreate(['key' => 'payment_currency'], ['value' => $request->payment_currency, 'group' => 'payment']);

            return back()->with('success', 'Payment configuration updated successfully');
        } catch (\Exception $e) {
            Log::error('Error updating payment settings: ' . $e->getMessage());
            return back()->with('error', 'Error updating payment configuration: ' . $e->getMessage());
        }
    }

    /**
     * Test Google Maps API connection
     */
    public function testGoogleMaps(Request $request)
    {
        try {
            $apiKey = $request->input('google_maps_api_key');
            
            if (empty($apiKey)) {
                return redirect()->back()->with('error', __('API Key is required for testing'));
            }
            
            // Hacer una solicitud de prueba a la API de Google Maps (Geocoding)
            $client = new \GuzzleHttp\Client();
            $response = $client->get('https://maps.googleapis.com/maps/api/geocode/json', [
                'query' => [
                    'address' => 'New York, NY',
                    'key' => $apiKey
                ]
            ]);
            
            $data = json_decode($response->getBody(), true);
            
            if ($data['status'] === 'OK') {
                return redirect()->back()->with('success', __('Google Maps API connection successful!'));
            } else {
                return redirect()->back()->with('error', __('Google Maps API error: ') . $data['status']);
            }
        } catch (\Exception $e) {
            Log::error('Error testing Google Maps API: ' . $e->getMessage());
            return redirect()->back()->with('error', __('Error testing Google Maps API: ') . $e->getMessage());
        }
    }

    /**
     * Update Location settings and update the .env file
     */
    public function updateLocationSettings(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'google_maps_api_key' => 'required|string',
            'distance_limit' => 'required|numeric|min:0.1',
            'enable_geolocation' => 'required|in:0,1',
            'enable_address_autocomplete' => 'required|in:0,1',
            'country_restriction' => 'nullable|string|max:255',
        ]);
        
        if ($validator->fails()) {
            return redirect()
                ->back()
                ->withErrors($validator)
                ->withInput();
        }
        
        // Guardar configuraciones en la base de datos
        Setting::updateOrCreate(['key' => 'google_maps_api_key'], ['value' => $request->google_maps_api_key, 'group' => 'location']);
        Setting::updateOrCreate(['key' => 'distance_limit'], ['value' => $request->distance_limit, 'group' => 'location']);
        Setting::updateOrCreate(['key' => 'enable_geolocation'], ['value' => $request->enable_geolocation, 'group' => 'location']);
        Setting::updateOrCreate(['key' => 'enable_address_autocomplete'], ['value' => $request->enable_address_autocomplete, 'group' => 'location']);
        Setting::updateOrCreate(['key' => 'country_restriction'], ['value' => $request->country_restriction, 'group' => 'location']);
        
        // Actualizar archivo .env
        $this->updateGoogleMapsEnv($request);
        
        return redirect()
            ->back()
            ->with('success', __('Location settings updated successfully'));
    }
    
    /**
     * Update Google Maps environment variables
     */
    private function updateGoogleMapsEnv(Request $request)
    {
        $path = base_path('.env');
        if (file_exists($path)) {
            $content = file_get_contents($path);
            
            // Actualizar o añadir variables de entorno
            if (strpos($content, 'GOOGLE_MAPS_API_KEY=') !== false) {
                $content = preg_replace('/GOOGLE_MAPS_API_KEY=(.*)/', 'GOOGLE_MAPS_API_KEY=' . $request->input('google_maps_api_key', ''), $content);
            } else {
                $content .= "\nGOOGLE_MAPS_API_KEY=" . $request->input('google_maps_api_key', '');
            }
            
            if (strpos($content, 'DISTANCE_LIMIT_MILES=') !== false) {
                $content = preg_replace('/DISTANCE_LIMIT_MILES=(.*)/', 'DISTANCE_LIMIT_MILES=' . $request->input('distance_limit', '5'), $content);
            } else {
                $content .= "\nDISTANCE_LIMIT_MILES=" . $request->input('distance_limit', '5');
            }
            
            file_put_contents($path, $content);
        }
    }
} 