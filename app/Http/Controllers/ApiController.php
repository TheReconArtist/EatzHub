<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class ApiController extends Controller
{
    /**
     * Realizar geocodificación inversa (obtener dirección desde coordenadas)
     */
    public function reverseGeocode(Request $request)
    {
        $lat = $request->query('lat');
        $lon = $request->query('lon');

        if (!$lat || !$lon) {
            return response()->json(['error' => 'Se requieren latitud y longitud'], 400);
        }

        try {
            // Usar OpenStreetMap Nominatim (geocodificación gratuita)
            // Es necesario agregar un header User-Agent válido según los términos de uso de Nominatim
            $response = Http::withHeaders([
                'User-Agent' => 'EatzHub Restaurant Platform/1.0 (contacto@eatzhub.com)'
            ])->get('https://nominatim.openstreetmap.org/reverse', [
                'lat' => $lat,
                'lon' => $lon,
                'format' => 'json',
                'addressdetails' => 1,
                'zoom' => 18,
                'accept-language' => 'es'
            ]);

            if ($response->successful()) {
                return $response->json();
            } else {
                return response()->json(['error' => 'Error en el servicio de geocodificación', 'details' => $response->body()], 500);
            }
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    /**
     * Realizar geocodificación directa (obtener coordenadas desde dirección)
     */
    public function geocode(Request $request)
    {
        $address = $request->query('address');

        if (!$address) {
            return response()->json(['error' => 'Se requiere una dirección'], 400);
        }

        try {
            // Usar OpenStreetMap Nominatim (geocodificación gratuita)
            // Es necesario agregar un header User-Agent válido según los términos de uso de Nominatim
            $response = Http::withHeaders([
                'User-Agent' => 'EatzHub Restaurant Platform/1.0 (contacto@eatzhub.com)'
            ])->get('https://nominatim.openstreetmap.org/search', [
                'q' => $address,
                'format' => 'json',
                'addressdetails' => 1,
                'limit' => 1,
                'accept-language' => 'es'
            ]);

            if ($response->successful()) {
                $data = $response->json();
                
                if (count($data) > 0) {
                    return response()->json([
                        'lat' => $data[0]['lat'],
                        'lon' => $data[0]['lon'],
                        'display_name' => $data[0]['display_name'],
                        'address' => $data[0]['address'] ?? null
                    ]);
                } else {
                    return response()->json(['error' => 'No se encontraron resultados para esa dirección'], 404);
                }
            } else {
                return response()->json(['error' => 'Error en el servicio de geocodificación', 'details' => $response->body()], 500);
            }
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }
} 