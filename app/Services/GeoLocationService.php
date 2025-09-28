<?php

namespace App\Services;

use GuzzleHttp\Client;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Cache;
use App\Models\Setting;
use Exception;

class GeoLocationService
{
    protected $client;
    protected $apiKey;
    protected $distanceLimit;

    public function __construct()
    {
        $this->client = new Client();
        
        // Intentar obtener la clave de la base de datos de manera segura
        try {
            $setting = Setting::where('key', 'google_maps_api_key')->first();
            $this->apiKey = $setting ? $setting->value : config('services.google_maps.key', '');
        } catch (Exception $e) {
            // Si hay un error con la base de datos, usar la clave del .env
            Log::warning('Error obteniendo API key de Google Maps desde la base de datos: ' . $e->getMessage());
            $this->apiKey = config('services.google_maps.key', '');
        }
        
        $this->distanceLimit = config('services.google_maps.distance_limit', 5); // 5 millas por defecto
    }

    /**
     * Obtener la clave API de Google Maps configurada
     * 
     * @return string La clave API
     */
    public function getApiKey()
    {
        return $this->apiKey;
    }

    /**
     * Search places using Google Places API Text Search
     *
     * @param string $query Search query
     * @param array $options Additional options (location, radius, type, etc.)
     * @return array Search results
     */
    public function searchPlaces($query, $options = [])
    {
        if (empty($this->apiKey)) {
            throw new Exception('Google Maps API key is not set');
        }

        $cacheKey = 'places_search_' . md5($query . serialize($options));
        
        return Cache::remember($cacheKey, 60*5, function() use ($query, $options) {
            try {
                $params = [
                    'query' => $query,
                    'key' => $this->apiKey,
                    'fields' => 'place_id,name,formatted_address,geometry,types,business_status'
                ];

                // Add optional parameters
                if (isset($options['location'])) {
                    $params['location'] = $options['location'];
                }
                if (isset($options['radius'])) {
                    $params['radius'] = $options['radius'];
                }
                if (isset($options['type'])) {
                    $params['type'] = $options['type'];
                }

                $response = $this->client->get('https://maps.googleapis.com/maps/api/place/textsearch/json', [
                    'query' => $params
                ]);
                
                $data = json_decode($response->getBody(), true);
                
                if ($data['status'] === 'OK') {
                    return array_map(function($place) {
                        return [
                            'place_id' => $place['place_id'],
                            'name' => $place['name'],
                            'formatted_address' => $place['formatted_address'],
                            'latitude' => $place['geometry']['location']['lat'],
                            'longitude' => $place['geometry']['location']['lng'],
                            'types' => $place['types'],
                            'business_status' => $place['business_status'] ?? null
                        ];
                    }, $data['results']);
                }

                return [];
            } catch (\Exception $e) {
                Log::error('Error searching places: ' . $e->getMessage());
                throw $e;
            }
        });
    }

    /**
     * Get autocomplete suggestions using Google Places API Autocomplete
     *
     * @param string $input Input text
     * @param array $options Additional options
     * @return array Autocomplete suggestions
     */
    public function getAutocompleteSuggestions($input, $options = [])
    {
        if (empty($this->apiKey)) {
            throw new Exception('Google Maps API key is not set');
        }

        $cacheKey = 'places_autocomplete_' . md5($input . serialize($options));
        
        return Cache::remember($cacheKey, 60*5, function() use ($input, $options) {
            try {
                $params = [
                    'input' => $input,
                    'key' => $this->apiKey,
                    'types' => 'address'
                ];

                // Add optional parameters
                if (isset($options['location'])) {
                    $params['location'] = $options['location'];
                }
                if (isset($options['radius'])) {
                    $params['radius'] = $options['radius'];
                }
                if (isset($options['components'])) {
                    $params['components'] = $options['components'];
                }

                $response = $this->client->get('https://maps.googleapis.com/maps/api/place/autocomplete/json', [
                    'query' => $params
                ]);
                
                $data = json_decode($response->getBody(), true);
                
                if ($data['status'] === 'OK') {
                    return array_map(function($prediction) {
                        return [
                            'place_id' => $prediction['place_id'],
                            'description' => $prediction['description'],
                            'main_text' => $prediction['structured_formatting']['main_text'] ?? '',
                            'secondary_text' => $prediction['structured_formatting']['secondary_text'] ?? '',
                            'types' => $prediction['types']
                        ];
                    }, $data['predictions']);
                }

                return [];
            } catch (\Exception $e) {
                Log::error('Error getting autocomplete suggestions: ' . $e->getMessage());
                throw $e;
            }
        });
    }

    /**
     * Get detailed information about a place using Google Places API Place Details
     *
     * @param string $placeId Google Place ID
     * @param array $fields Fields to retrieve
     * @return array Place details
     */
    public function getPlaceDetails($placeId, $fields = [])
    {
        if (empty($this->apiKey)) {
            throw new Exception('Google Maps API key is not set');
        }

        $defaultFields = [
            'place_id',
            'name',
            'formatted_address',
            'geometry',
            'address_components',
            'types',
            'business_status',
            'utc_offset_minutes'
        ];

        $requestedFields = empty($fields) ? $defaultFields : $fields;
        $cacheKey = 'place_details_' . md5($placeId . serialize($requestedFields));
        
        return Cache::remember($cacheKey, 60*60*24, function() use ($placeId, $requestedFields) {
            try {
                $response = $this->client->get('https://maps.googleapis.com/maps/api/place/details/json', [
                    'query' => [
                        'place_id' => $placeId,
                        'fields' => implode(',', $requestedFields),
                        'key' => $this->apiKey
                    ]
                ]);
                
                $data = json_decode($response->getBody(), true);
                
                if ($data['status'] === 'OK' && isset($data['result'])) {
                    $place = $data['result'];
                    
                    // Parse address components
                    $addressComponents = $this->parseAddressComponents($place['address_components'] ?? []);
                    
                    return [
                        'place_id' => $place['place_id'],
                        'name' => $place['name'] ?? '',
                        'formatted_address' => $place['formatted_address'] ?? '',
                        'latitude' => $place['geometry']['location']['lat'] ?? null,
                        'longitude' => $place['geometry']['location']['lng'] ?? null,
                        'address_components' => $addressComponents,
                        'types' => $place['types'] ?? [],
                        'business_status' => $place['business_status'] ?? null,
                        'timezone' => $this->calculateTimezone($place['utc_offset_minutes'] ?? null)
                    ];
                }

                throw new Exception('Place not found or API error: ' . ($data['status'] ?? 'Unknown error'));
            } catch (\Exception $e) {
                Log::error('Error getting place details: ' . $e->getMessage());
                throw $e;
            }
        });
    }

    /**
     * Parse Google Places address components into structured data
     *
     * @param array $components Address components from Google Places
     * @return array Parsed address data
     */
    protected function parseAddressComponents($components)
    {
        $parsed = [
            'street_number' => '',
            'route' => '',
            'locality' => '',
            'administrative_area_level_1' => '',
            'administrative_area_level_2' => '',
            'country' => '',
            'postal_code' => ''
        ];

        foreach ($components as $component) {
            $types = $component['types'];
            $longName = $component['long_name'];
            $shortName = $component['short_name'];

            if (in_array('street_number', $types)) {
                $parsed['street_number'] = $longName;
            } elseif (in_array('route', $types)) {
                $parsed['route'] = $longName;
            } elseif (in_array('locality', $types)) {
                $parsed['locality'] = $longName;
            } elseif (in_array('administrative_area_level_1', $types)) {
                $parsed['administrative_area_level_1'] = $longName;
                $parsed['state_code'] = $shortName;
            } elseif (in_array('administrative_area_level_2', $types)) {
                $parsed['administrative_area_level_2'] = $longName;
            } elseif (in_array('country', $types)) {
                $parsed['country'] = $longName;
                $parsed['country_code'] = $shortName;
            } elseif (in_array('postal_code', $types)) {
                $parsed['postal_code'] = $longName;
            }
        }

        return $parsed;
    }

    /**
     * Calculate timezone from UTC offset minutes
     *
     * @param int|null $utcOffsetMinutes
     * @return string|null
     */
    protected function calculateTimezone($utcOffsetMinutes)
    {
        if ($utcOffsetMinutes === null) {
            return null;
        }

        $hours = intval($utcOffsetMinutes / 60);
        $minutes = abs($utcOffsetMinutes % 60);
        
        $sign = $hours >= 0 ? '+' : '-';
        $hours = abs($hours);
        
        return sprintf('UTC%s%02d:%02d', $sign, $hours, $minutes);
    }

    /**
     * Calcular la distancia entre dos puntos usando la fórmula Haversine
     *
     * @param float $lat1 Latitud del punto 1
     * @param float $lon1 Longitud del punto 1
     * @param float $lat2 Latitud del punto 2
     * @param float $lon2 Longitud del punto 2
     * @return float Distancia en millas
     */
    public function calculateDistance($lat1, $lon1, $lat2, $lon2)
    {
        // Depuración: Registrar los valores de entrada
        Log::debug("Calculando distancia entre: ({$lat1}, {$lon1}) y ({$lat2}, {$lon2})");
        
        // NUEVA SOLUCIÓN: Si hay coordenadas faltantes o inválidas, devolver un valor alto
        // para que estos restaurantes aparezcan al final de la lista
        if (!$lat1 || !$lon1 || !$lat2 || !$lon2) {
            Log::debug("Coordenadas faltantes o inválidas, asignando distancia predeterminada alta");
            return 999; // Distancia alta predeterminada
        }

        // Verificar que las coordenadas son números válidos
        if (!is_numeric($lat1) || !is_numeric($lon1) || !is_numeric($lat2) || !is_numeric($lon2)) {
            Log::debug("Coordenadas no numéricas, asignando distancia predeterminada alta");
            return 999; // Distancia alta predeterminada
        }

        // Convertir de grados a radianes
        $lat1 = deg2rad($lat1);
        $lon1 = deg2rad($lon1);
        $lat2 = deg2rad($lat2);
        $lon2 = deg2rad($lon2);

        // Radio de la Tierra en millas
        $radius = 3958.8; // 6371 km

        // Fórmula Haversine
        $dlat = $lat2 - $lat1;
        $dlon = $lon2 - $lon1;
        $a = sin($dlat/2) * sin($dlat/2) + cos($lat1) * cos($lat2) * sin($dlon/2) * sin($dlon/2);
        $c = 2 * atan2(sqrt($a), sqrt(1-$a));
        $distance = $radius * $c;

        Log::debug("Distancia calculada: {$distance} millas");
        return round($distance, 2);
    }

    /**
     * Obtener coordenadas a partir de una dirección usando Google Geocoding API
     *
     * @param string $address Dirección a geocodificar
     * @return array|null Coordenadas [lat, lng] o null si hay error
     */
    public function getCoordinatesFromAddress($address)
    {
        if (empty($this->apiKey)) {
            Log::warning('Google Maps API key is not set');
            return null;
        }

        // Usar caché para reducir llamadas a la API
        $cacheKey = 'geocode_' . md5($address);
        
        return Cache::remember($cacheKey, 60*24*7, function() use ($address) {
            try {
                $response = $this->client->get('https://maps.googleapis.com/maps/api/geocode/json', [
                    'query' => [
                        'address' => $address,
                        'key' => $this->apiKey
                    ]
                ]);
                
                $data = json_decode($response->getBody(), true);
                
                if ($data['status'] === 'OK' && !empty($data['results'])) {
                    $location = $data['results'][0]['geometry']['location'];
                    return [
                        'lat' => $location['lat'],
                        'lng' => $location['lng']
                    ];
                }
            } catch (\Exception $e) {
                Log::error('Error getting coordinates from address: ' . $e->getMessage());
            }
            
            return null;
        });
    }

    /**
     * Comprobar si un restaurante está dentro del radio de entrega
     *
     * @param float $userLat Latitud del usuario
     * @param float $userLng Longitud del usuario
     * @param float $restaurantLat Latitud del restaurante
     * @param float $restaurantLng Longitud del restaurante
     * @return bool True si está dentro del radio, false si no
     */
    public function isWithinDeliveryRadius($userLat, $userLng, $restaurantLat, $restaurantLng)
    {
        $distance = $this->calculateDistance($userLat, $userLng, $restaurantLat, $restaurantLng);
        
        if ($distance === null) {
            return false;
        }
        
        return $distance <= $this->distanceLimit;
    }
    
    /**
     * Verifica si la clave API de Google Maps está configurada correctamente
     * y si el dominio actual está autorizado.
     *
     * @return array Con estado y mensaje
     */
    public function checkApiKeyAndDomain()
    {
        if (empty($this->apiKey)) {
            return [
                'status' => false,
                'message' => 'La clave de API de Google Maps no está configurada'
            ];
        }
        
        try {
            // Hacer una solicitud simple para verificar el estado de la API y las restricciones de dominio
            $response = $this->client->get('https://maps.googleapis.com/maps/api/geocode/json', [
                'query' => [
                    'address' => 'New York, NY',
                    'key' => $this->apiKey
                ]
            ]);
            
            $data = json_decode($response->getBody(), true);
            
            // Verificar el estado de la respuesta
            if ($data['status'] === 'OK') {
                return [
                    'status' => true,
                    'message' => 'La clave de API de Google Maps está configurada correctamente y el dominio está autorizado'
                ];
            } elseif ($data['status'] === 'REQUEST_DENIED') {
                // Este error generalmente ocurre cuando el dominio no está autorizado o la API no está habilitada
                $errorMessage = $data['error_message'] ?? 'Se denegó la solicitud. Verifique que su dominio esté autorizado en la consola de Google Cloud y que la API esté habilitada.';
                Log::error('Google Maps API error: ' . $errorMessage);
                
                return [
                    'status' => false,
                    'message' => $errorMessage
                ];
            } else {
                return [
                    'status' => false,
                    'message' => 'Error en la API de Google Maps: ' . ($data['status'] ?? 'Error desconocido')
                ];
            }
        } catch (\Exception $e) {
            Log::error('Error verificando la clave API de Google Maps: ' . $e->getMessage());
            return [
                'status' => false,
                'message' => 'Error de conexión: ' . $e->getMessage()
            ];
        }
    }
} 