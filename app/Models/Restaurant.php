<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOneThrough;

class Restaurant extends Model
{
    use HasFactory;
    
    /**
     * Los atributos que son asignables en masa.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'brand_name',
        'description',
        'logo',
        'cover_image',
        'phone',
        'address',
        'floor_suite',
        'city',
        'state',
        'zip_code',
        'country',
        'latitude',
        'longitude',
        'email',
        'website',
        'facebook_url',
        'instagram_url',
        'twitter_url',
        'linkedin_url',
        'youtube_url',
        'tiktok_url',
        'whatsapp_number',
        'opening_time',
        'closing_time',
        'hours',
        'is_featured',
        'is_active',
        'is_open',
        'user_id',
        'seller_id',
        'is_delivery_enabled',
        'is_pickup_enabled',
        'cuisine_type',
        'cuisine_country',
        'restaurant_type',
        'rating',
        'tax_percentage',
        'notification_settings',
        'contact_settings',
        'privacy_policy',
        'terms_of_service',
        'restaurant_policies',
        'cancellation_policy',
        'parent_restaurant_id',
        'is_branch',
        'google_place_id',
        'formatted_address',
        'google_data',
        'timezone',
        'business_status',
        'marketing_consent',
        'ein_number',
        'base_commission_rate',
        'delivery_radius',
    ];
    
    /**
     * Los atributos que deben convertirse a tipos nativos.
     *
     * @var array
     */
    protected $casts = [
        'is_featured' => 'boolean',
        'is_active' => 'boolean',
        'is_open' => 'boolean',
        'is_branch' => 'boolean',
        'is_delivery_enabled' => 'boolean',
        'is_pickup_enabled' => 'boolean',
        'marketing_consent' => 'boolean',
        'opening_time' => 'string',
        'closing_time' => 'string',
        'hours' => 'json',
        'rating' => 'float',
        'tax_percentage' => 'decimal:2',
        'base_commission_rate' => 'decimal:2',
        'delivery_radius' => 'decimal:2',
        'notification_settings' => 'json',
        'contact_settings' => 'json',
        'google_data' => 'json',
    ];
    
    /**
     * Obtener el vendedor asociado al restaurante
     */
    public function seller(): BelongsTo
    {
        return $this->belongsTo(Seller::class);
    }

    /**
     * Obtener el seller que afilió este restaurante
     */
    public function affiliatedBySeller(): BelongsTo
    {
        return $this->belongsTo(Seller::class, 'affiliated_by_seller_id');
    }
    
    /**
     * Obtener el usuario asociado al restaurante a través del vendedor
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
    
    /**
     * Obtener el restaurante principal (si es una sucursal)
     */
    public function parentRestaurant(): BelongsTo
    {
        return $this->belongsTo(Restaurant::class, 'parent_restaurant_id');
    }
    
    /**
     * Obtener las sucursales de este restaurante
     */
    public function branches(): HasMany
    {
        return $this->hasMany(Restaurant::class, 'parent_restaurant_id');
    }
    
    /**
     * Obtener los menús del restaurante
     */
    public function menus(): HasMany
    {
        return $this->hasMany(Menu::class);
    }
    
    /**
     * Obtener las órdenes del restaurante
     */
    public function orders(): HasMany
    {
        return $this->hasMany(Order::class);
    }
    
    /**
     * Obtener las comisiones del restaurante
     */
    public function commissions(): HasMany
    {
        return $this->hasMany(Commission::class);
    }
    
    /**
     * Obtener las configuraciones de comisión específicas del restaurante
     */
    public function commissionSettings(): HasMany
    {
        return $this->hasMany(CommissionSetting::class);
    }
    
    /**
     * Obtener los cupones específicos del restaurante
     */
    public function coupons(): HasMany
    {
        return $this->hasMany(Coupon::class);
    }

    /**
     * Get the fee settings assigned to this restaurant by administrators
     */
    public function feeSettings(): HasMany
    {
        return $this->hasMany(RestaurantFeeSetting::class);
    }

    /**
     * Get active fee settings for this restaurant
     */
    public function activeFeeSettings(): HasMany
    {
        return $this->hasMany(RestaurantFeeSetting::class)
                    ->where('restaurant_fee_settings.is_active', true)
                    ->with(['feeSetting' => function($q) {
                        $q->where('fee_settings.is_active', true);
                    }]);
    }

    /**
     * Get the onboarding progress for this restaurant
     */
    public function onboarding(): \Illuminate\Database\Eloquent\Relations\HasOne
    {
        return $this->hasOne(RestaurantOnboarding::class);
    }

    /**
     * Calcular todas las tarifas para un pedido específico de este restaurante.
     *
     * @param float $subtotal
     * @param string $orderType
     * @return array
     */
    public function calculateOrderFees(float $subtotal, string $orderType = 'delivery'): array
    {
        $fees = [];
        $totalFees = 0;

        // Get restaurant-specific fee settings
        $restaurantFees = $this->activeFeeSettings()
            ->when($orderType === 'delivery', function($q) {
                $q->whereHas('feeSetting', function($subQ) {
                    $subQ->where('fee_settings.applies_to_delivery', true);
                });
            })
            ->when($orderType === 'pickup', function($q) {
                $q->whereHas('feeSetting', function($subQ) {
                    $subQ->where('fee_settings.applies_to_pickup', true);
                });
            })
            ->with('feeSetting')
            ->join('fee_settings', 'restaurant_fee_settings.fee_setting_id', '=', 'fee_settings.id')
            ->orderBy('fee_settings.sort_order')
            ->select('restaurant_fee_settings.*')
            ->get();

        foreach ($restaurantFees as $restaurantFee) {
            $feeAmount = $restaurantFee->calculateFeeAmount($subtotal);
            
            $fees[] = [
                'key' => $restaurantFee->feeSetting->key,
                'name' => $restaurantFee->feeSetting->name,
                'type' => $restaurantFee->feeSetting->type,
                'value' => $restaurantFee->effective_value,
                'amount' => $feeAmount,
                'description' => $restaurantFee->feeSetting->description,
            ];
            
            $totalFees += $feeAmount;
        }

        // If no restaurant-specific fees, fall back to global settings
        if (empty($fees)) {
            return FeeSetting::calculateOrderFees($subtotal, $orderType);
        }

        return [
            'subtotal' => $subtotal,
            'fees' => $fees,
            'total_fees' => round($totalFees, 2),
            'total' => round($subtotal + $totalFees, 2),
            'restaurant_specific' => true,
        ];
    }

    /**
     * Accesorio para determinar si el restaurante está abierto.
     *
     * @return bool
     */
    public function getIsOpenAttribute()
    {
        // Si el campo is_open existe, respetar override manual completo
        if (array_key_exists('is_open', $this->attributes)) {
            return (bool) $this->attributes['is_open'];
        }
        // Si no hay override manual, calcular basado en horarios
        return $this->isOpenBySchedule();
    }
    
    /**
     * Verificar si el restaurante está abierto según su horario configurado
     *
     * @return bool
     */
    public function isOpenBySchedule()
    {
        // Usar timezone del restaurante si está configurada; de lo contrario, la de la app
        $timezone = $this->timezone ?: config('app.timezone');
        $now = \Carbon\Carbon::now($timezone);
        $currentDay = $now->dayOfWeek; // 0 = Domingo, 1 = Lunes, etc.
        $currentTime = $now->format('H:i');
        
        // Priorizar horarios avanzados si existen
        if (!empty($this->hours) && is_array($this->hours)) {
            return $this->checkAdvancedSchedule($currentDay, $currentTime);
        }
        
        // Usar horarios básicos como respaldo
        return $this->checkBasicSchedule($currentTime);
    }
    
    /**
     * Verificar horarios avanzados (por día de la semana)
     *
     * @param int $currentDay
     * @param string $currentTime
     * @return bool
     */
    private function checkAdvancedSchedule($currentDay, $currentTime)
    {
        foreach ($this->hours as $daySchedule) {
            if (isset($daySchedule['day']) && (int)$daySchedule['day'] === $currentDay) {
                // Si el día está marcado como cerrado
                if (empty($daySchedule['is_open']) || !$daySchedule['is_open']) {
                    return false;
                }
                
                // Verificar horarios de apertura y cierre
                $openingTime = $daySchedule['opening_time'] ?? null;
                $closingTime = $daySchedule['closing_time'] ?? null;
                
                if (!$openingTime || !$closingTime) {
                    return true; // Si no tiene horarios específicos, asumir abierto
                }
                
                return $this->isTimeInRange($currentTime, $openingTime, $closingTime);
            }
        }
        
        // Si no encuentra configuración para este día, usar horarios básicos
        return $this->checkBasicSchedule($currentTime);
    }
    
    /**
     * Verificar horarios básicos (opening_time y closing_time)
     *
     * @param string $currentTime
     * @return bool
     */
    private function checkBasicSchedule($currentTime)
    {
        if (!$this->opening_time || !$this->closing_time) {
            return true; // Por defecto si no tienen horarios
        }
        
        return $this->isTimeInRange($currentTime, $this->opening_time, $this->closing_time);
    }
    
    /**
     * Verificar si la hora actual está dentro del rango especificado
     *
     * @param string $currentTime
     * @param string $openingTime
     * @param string $closingTime
     * @return bool
     */
    private function isTimeInRange($currentTime, $openingTime, $closingTime)
    {
        // Manejar horarios que cruzan medianoche (ej: 22:00 - 02:00)
        if ($closingTime < $openingTime) {
            return $currentTime >= $openingTime || $currentTime <= $closingTime;
        }
        
        return $currentTime >= $openingTime && $currentTime <= $closingTime;
    }
    
    /**
     * Obtener las categorías del restaurante.
     */
    public function categories()
    {
        return $this->belongsToMany(Category::class);
    }

    /**
     * Obtener los productos del restaurante.
     */
    public function products()
    {
        return $this->hasMany(Product::class);
    }

    /**
     * Obtener las reseñas del restaurante.
     */
    public function reviews()
    {
        return $this->hasMany(Review::class);
    }

    /**
     * Obtener las ofertas especiales de este restaurante
     */
    public function specialOffers()
    {
        return $this->hasMany(SpecialOffer::class);
    }

    /**
     * Relación con la configuración de pago del restaurante
     */
    public function paymentSettings()
    {
        return $this->hasOne(RestaurantPaymentSetting::class);
    }

    /**
     * Obtener la información bancaria del restaurante
     */
    public function bankingInfo()
    {
        return $this->hasOne(RestaurantBankingInfo::class);
    }
    
    /**
     * Crear una nueva sucursal basada en este restaurante
     *
     * @param array $branchData
     * @return self
     */
    public function createBranch(array $branchData): self
    {
        // Crear nueva instancia de restaurante con datos personalizados
        $branch = new self(array_merge([
            'parent_restaurant_id' => $this->id,
            'is_branch' => true,
            'seller_id' => $this->seller_id,
            'base_commission_rate' => $this->base_commission_rate,
            'cuisine_type' => $this->cuisine_type,
            'delivery_radius' => $this->delivery_radius,
            'opening_time' => $this->opening_time,
            'closing_time' => $this->closing_time,
        ], $branchData));
        
        $branch->save();
        
        // Copiar categorías
        $categoryIds = $this->categories->pluck('id')->toArray();
        if (!empty($categoryIds)) {
            $branch->categories()->sync($categoryIds);
        }
        
        // Copiar productos
        $this->copyProductsToBranch($branch);
        
        return $branch;
    }
    
    /**
     * Copiar todos los productos de este restaurante a una sucursal
     *
     * @param Restaurant $branch
     * @return void
     */
    public function copyProductsToBranch(Restaurant $branch): void
    {
        foreach ($this->products as $product) {
            // Crear copia del producto para la sucursal
            $newProduct = $product->replicate();
            $newProduct->restaurant_id = $branch->id;
            $newProduct->save();
            
            // Copiar opciones de personalización si existen
            if ($product->productOptions->count() > 0) {
                foreach ($product->productOptions as $option) {
                    $newOption = $option->replicate();
                    $newOption->product_id = $newProduct->id;
                    $newOption->save();
                    
                    // Copiar valores de opciones
                    foreach ($option->optionValues as $value) {
                        $newValue = $value->replicate();
                        $newValue->product_option_id = $newOption->id;
                        $newValue->save();
                    }
                }
            }
            
            // Copiar grupos de personalización si existen
            if ($product->customizationGroups->count() > 0) {
                foreach ($product->customizationGroups as $group) {
                    $newGroup = $group->replicate();
                    $newGroup->product_id = $newProduct->id;
                    $newGroup->save();
                    
                    // Copiar ingredientes
                    foreach ($group->ingredients as $ingredient) {
                        $newIngredient = $ingredient->replicate();
                        $newIngredient->customization_group_id = $newGroup->id;
                        $newIngredient->save();
                    }
                }
            }
        }
    }

    /**
     * Scope para filtrar solo restaurantes que estén abiertos según sus horarios
     *
     * @param \Illuminate\Database\Eloquent\Builder $query
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeOpenNow($query)
    {
        return $query->where('is_active', true)->get()->filter(function ($restaurant) {
            return $restaurant->is_open;
        });
    }
    
    /**
     * Scope para filtrar restaurantes disponibles (activos y abiertos)
     *
     * @param \Illuminate\Database\Eloquent\Builder $query
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeAvailable($query)
    {
        return $query->where('is_active', true);
    }
    
    /**
     * Obtener el estado de disponibilidad del restaurante como texto
     *
     * @return string
     */
    public function getAvailabilityStatusAttribute()
    {
        if (!$this->is_active) {
            return 'Inactivo';
        }
        
        if (array_key_exists('is_open', $this->attributes) && !(bool)$this->attributes['is_open']) {
            return 'Cerrado temporalmente';
        }
        
        return $this->isOpenBySchedule() ? 'Abierto' : 'Cerrado por horario';
    }

    /**
     * Get available restaurant types
     */
    public static function getRestaurantTypes(): array
    {
        return [
            'fast_food' => 'Fast Food',
            'casual_dining' => 'Casual Dining',
            'fine_dining' => 'Fine Dining',
            'cafe' => 'Café',
            'bistro' => 'Bistro',
            'pizzeria' => 'Pizzeria',
            'bakery' => 'Bakery',
            'bar_grill' => 'Bar & Grill',
            'food_truck' => 'Food Truck',
            'buffet' => 'Buffet',
            'delivery_only' => 'Delivery Only',
            'deli' => 'Deli',
            'pub' => 'Pub',
            'family_restaurant' => 'Family Restaurant',
        ];
    }

    /**
     * Get available cuisine countries
     */
    public static function getCuisineCountries(): array
    {
        return [
            'usa' => 'United States',
            'italy' => 'Italy',
            'mexico' => 'Mexico',
            'china' => 'China',
            'india' => 'India',
            'japan' => 'Japan',
            'thailand' => 'Thailand',
            'france' => 'France',
            'greece' => 'Greece',
            'spain' => 'Spain',
            'lebanon' => 'Lebanon',
            'turkey' => 'Turkey',
            'korea' => 'South Korea',
            'vietnam' => 'Vietnam',
            'brazil' => 'Brazil',
            'argentina' => 'Argentina',
            'morocco' => 'Morocco',
            'ethiopia' => 'Ethiopia',
        ];
    }

    /**
     * Get available cuisine types
     */
    public static function getCuisineTypes(): array
    {
        return [
            'italian' => 'Italian',
            'mexican' => 'Mexican',
            'asian' => 'Asian',
            'american' => 'American',
            'mediterranean' => 'Mediterranean',
            'indian' => 'Indian',
            'chinese' => 'Chinese',
            'japanese' => 'Japanese',
            'thai' => 'Thai',
            'french' => 'French',
            'greek' => 'Greek',
            'spanish' => 'Spanish',
            'middle_eastern' => 'Middle Eastern',
            'seafood' => 'Seafood',
            'steakhouse' => 'Steakhouse',
            'vegetarian' => 'Vegetarian',
            'vegan' => 'Vegan',
            'fusion' => 'Fusion',
            'bbq' => 'BBQ',
            'korean' => 'Korean',
            'vietnamese' => 'Vietnamese',
            'brazilian' => 'Brazilian',
            'moroccan' => 'Moroccan',
        ];
    }

    /**
     * Get US states for filtering (return full names to match DB)
     */
    public static function getUSStates(): array
    {
        return [
            'Alabama' => 'Alabama',
            'Alaska' => 'Alaska', 
            'Arizona' => 'Arizona',
            'Arkansas' => 'Arkansas',
            'California' => 'California',
            'Colorado' => 'Colorado',
            'Connecticut' => 'Connecticut',
            'Delaware' => 'Delaware',
            'Florida' => 'Florida',
            'Georgia' => 'Georgia',
            'Hawaii' => 'Hawaii',
            'Idaho' => 'Idaho',
            'Illinois' => 'Illinois',
            'Indiana' => 'Indiana',
            'Iowa' => 'Iowa',
            'Kansas' => 'Kansas',
            'Kentucky' => 'Kentucky',
            'Louisiana' => 'Louisiana',
            'Maine' => 'Maine',
            'Maryland' => 'Maryland',
            'Massachusetts' => 'Massachusetts',
            'Michigan' => 'Michigan',
            'Minnesota' => 'Minnesota',
            'Mississippi' => 'Mississippi',
            'Missouri' => 'Missouri',
            'Montana' => 'Montana',
            'Nebraska' => 'Nebraska',
            'Nevada' => 'Nevada',
            'New Hampshire' => 'New Hampshire',
            'New Jersey' => 'New Jersey',
            'New Mexico' => 'New Mexico',
            'New York' => 'New York',
            'North Carolina' => 'North Carolina',
            'North Dakota' => 'North Dakota',
            'Ohio' => 'Ohio',
            'Oklahoma' => 'Oklahoma',
            'Oregon' => 'Oregon',
            'Pennsylvania' => 'Pennsylvania',
            'Rhode Island' => 'Rhode Island',
            'South Carolina' => 'South Carolina',
            'South Dakota' => 'South Dakota',
            'Tennessee' => 'Tennessee',
            'Texas' => 'Texas',
            'Utah' => 'Utah',
            'Vermont' => 'Vermont',
            'Virginia' => 'Virginia',
            'Washington' => 'Washington',
            'West Virginia' => 'West Virginia',
            'Wisconsin' => 'Wisconsin',
            'Wyoming' => 'Wyoming',
        ];
    }
}
