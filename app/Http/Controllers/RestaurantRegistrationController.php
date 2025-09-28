<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Seller;
use App\Models\Restaurant;
use App\Models\Category;
use App\Models\RestaurantType;
use App\Models\CuisineOrigin;
use App\Models\CuisineType;
use App\Models\State;
use App\Models\City;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Validation\Rules;
use App\Providers\RouteServiceProvider;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use App\Models\Setting;
use App\Models\InvitationLink;
use App\Services\EmailService;

class RestaurantRegistrationController extends Controller
{
    protected $emailService;

    public function __construct(EmailService $emailService)
    {
        $this->emailService = $emailService;
    }

    /**
     * Muestra el formulario de registro para restaurantes
     */
    public function showRegistrationForm()
    {
        // Obtener todas las categorías disponibles
        $categories = Category::where('is_active', true)
            ->orderBy('position')
            ->get();

        // Obtener filtros para los nuevos campos
        $restaurantTypes = RestaurantType::active()->ordered()->pluck('name', 'id');
        $cuisineOrigins = CuisineOrigin::active()->ordered()->pluck('name', 'id');
        $cuisineTypes = CuisineType::active()->ordered()->pluck('name', 'id');
        $states = State::active()->ordered()->pluck('name', 'id');
        $cities = City::active()->ordered()->pluck('name', 'id');
            
        return view('auth.restaurant-register', compact(
            'categories',
            'restaurantTypes',
            'cuisineOrigins',
            'cuisineTypes',
            'states',
            'cities'
        ));
    }

    /**
     * Get cities by state for AJAX requests
     */
    public function getCitiesByState(Request $request)
    {
        $stateId = $request->get('state_id');
        $cities = City::where('state_id', $stateId)->active()->ordered()->pluck('name', 'id');
        
        return response()->json($cities);
    }
    
    /**
     * Registra un nuevo restaurante
     */
    public function register(Request $request)
    {
        try {
            // Validar los datos del formulario
            $validated = $request->validate([
                'name' => 'required|string|max:255',
                'owner_name' => 'required|string|max:255',
                'email' => 'required|email|unique:users,email',
                'phone' => 'required|string|max:20',
                'address' => 'required|string|max:500',
                'city_id' => 'required|exists:cities,id',
                'state_id' => 'required|exists:states,id',
                'restaurant_type_id' => 'required|exists:restaurant_types,id',
                'cuisine_origin_id' => 'required|exists:cuisine_origins,id',
                'cuisine_type_id' => 'required|exists:cuisine_types,id',
                'ein_number' => 'required|string|max:50',
                'categories' => 'required|array|min:1',
                'categories.*' => 'exists:categories,id',
                'latitude' => 'nullable|numeric|between:-90,90',
                'longitude' => 'nullable|numeric|between:-180,180',
                'password' => 'required|string|min:8|confirmed',
                'terms' => 'required|accepted',
            ]);

            DB::transaction(function () use ($validated, $request) {
                // Crear el usuario
                $user = User::create([
                    'name' => $validated['owner_name'],
                    'email' => $validated['email'],
                    'password' => Hash::make($validated['password']),
                    'role' => 'restaurant',
                    'email_verified_at' => now(),
                ]);

                // Obtener datos relacionales
                $city = City::find($validated['city_id']);
                $state = State::find($validated['state_id']);
                $restaurantType = RestaurantType::find($validated['restaurant_type_id']);
                $cuisineOrigin = CuisineOrigin::find($validated['cuisine_origin_id']);
                $cuisineType = CuisineType::find($validated['cuisine_type_id']);

                // VALIDACIÓN TERRITORIAL - Si hay un invitation link activo
                $seller = null;
                if (session()->has('invitation_link_id')) {
                    $invitationLinkId = session('invitation_link_id');
                    $invitationLink = \App\Models\InvitationLink::find($invitationLinkId);
                    
                    if ($invitationLink && $invitationLink->seller) {
                        $seller = $invitationLink->seller;
                        
                        // Validar territorio para sellers territoriales
                        if ($seller->seller_type === 'territorial') {
                            // Verificar si tiene territorio en el estado (con o sin ciudad específica)
                            if (!$seller->hasTerritory($state->name, $city->name)) {
                                $territoryInfo = $seller->territories()
                                    ->where('state', $state->name)
                                    ->where('is_active', true)
                                    ->get()
                                    ->map(function($territory) {
                                        return $territory->city ? $territory->city : 'todo el estado';
                                    })
                                    ->implode(', ');
                                
                                throw new \Exception("Este enlace de invitación solo es válido para restaurantes ubicados en: {$territoryInfo}. Por favor, contacta al vendedor para más información.");
                            }
                        }
                    }
                }

                // Crear el restaurante
                $restaurant = Restaurant::create([
                    'user_id' => $user->id,
                    'seller_id' => $seller ? $seller->id : null, // Asignar seller si existe
                    'affiliated_by_seller_id' => $seller ? $seller->id : null, // Para sellers territoriales
                    'affiliated_at' => $seller ? now() : null,
                    'name' => $validated['name'],
                    'email' => $validated['email'], // Campo requerido que faltaba
                    'phone' => $validated['phone'],
                    'address' => $validated['address'],
                    'city' => $city->name,
                    'state' => $state->name,
                    'restaurant_type' => $restaurantType->slug,
                    'cuisine_country' => $cuisineOrigin->slug,
                    'cuisine_type' => $cuisineType->name,
                    'latitude' => $validated['latitude'],
                    'longitude' => $validated['longitude'],
                    'is_active' => true, // Activar automáticamente al registrarse
                ]);

                // Asociar categorías
                $restaurant->categories()->sync($validated['categories']);

                // Tracking de conversión para enlaces de invitación
                if (session()->has('invitation_link_id')) {
                    $this->trackInvitationConversion($request, $restaurant);
                }

                // Autenticar al usuario
                Auth::login($user);

                // Enviar email de bienvenida
                $this->emailService->sendRestaurantWelcomeEmail($user, $restaurant);
            });

            return redirect()->route('restaurant.onboarding.start')
                ->with('success', '¡Registro exitoso! Te guiaremos paso a paso para configurar tu restaurante.');

        } catch (ValidationException $e) {
            return back()
                ->withErrors($e->errors())
                ->withInput();
        } catch (\Exception $e) {
            \Log::error('Error en registro de restaurante: ' . $e->getMessage());
            \Log::error('Stack trace: ' . $e->getTraceAsString());
            \Log::error('Request data: ' . json_encode($request->all()));
            return back()
                ->with('error', 'Hubo un error al procesar tu registro. Error: ' . $e->getMessage())
                ->withInput();
        }
    }

    /**
     * Track invitation conversion if applicable
     */
    private function trackInvitationConversion(Request $request, Restaurant $restaurant)
    {
        try {
            $invitationLinkId = session('invitation_link_id');
            
            if ($invitationLinkId) {
                \Log::info('Conversión de enlace de invitación detectada', [
                    'invitation_link_id' => $invitationLinkId,
                    'restaurant_id' => $restaurant->id,
                    'ip' => $request->ip(),
                    'user_agent' => $request->userAgent()
                ]);
                
                session()->forget('invitation_link_id');
            }
        } catch (\Exception $e) {
            \Log::error('Error tracking invitation conversion: ' . $e->getMessage());
        }
    }
}
