<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Services\GeoLocationService;
use Illuminate\Support\Facades\Log;
use GuzzleHttp\Client;

class TestGoogleMapsApi extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'google:test-api {key? : La clave de API de Google Maps a probar} {--debug : Mostrar información detallada de depuración} {--domain= : Dominio para simular en el referrer}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Prueba la configuración de la API de Google Maps para verificar problemas de clave o restricciones de dominio';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('Probando la API de Google Maps...');
        
        // Obtener la clave de API de los argumentos o del servicio
        $apiKey = $this->argument('key');
        $domain = $this->option('domain') ?? 'eatzhub.aldairflorez.com';
        
        if (!$apiKey) {
            $geoService = app(GeoLocationService::class);
            $this->info('Usando la clave de API configurada en el sistema.');
            
            // Obtener la clave del servicio
            $apiKey = $geoService->getApiKey();
            
            if (empty($apiKey)) {
                $this->error('❌ No hay clave de API configurada en el sistema.');
                return 1;
            }
        }
        
        $this->info('Probando con la clave: ' . substr($apiKey, 0, 10) . '...');
        $this->info('Dominio para referrer: ' . $domain);
        
        // Prueba 1: Sin restricciones de referrer
        $this->line("\n<fg=yellow>Prueba 1: Solicitud estándar sin referrer</>:");
        $result1 = $this->testApiWithoutReferrer($apiKey);
        
        // Prueba 2: Con restricciones de referrer
        $this->line("\n<fg=yellow>Prueba 2: Solicitud con referrer simulado</>:");
        $result2 = $this->testApiWithReferrer($apiKey, $domain);
        
        // Analizar los resultados y sugerir soluciones
        $this->line("\n<fg=blue>Resultados y recomendaciones:</>");
        
        if ($result1['status'] === 'OK') {
            $this->info('✅ La clave API funciona correctamente sin restricciones de referrer.');
        } elseif (strpos($result1['error_message'] ?? '', 'referer restrictions') !== false) {
            $this->line('⚠️ La clave API tiene restricciones de referrer configuradas.');
            
            if ($result2['status'] === 'OK') {
                $this->info('✅ La clave API funciona correctamente con el dominio de referrer: ' . $domain);
            } else {
                $this->error('❌ La clave API no funciona con el dominio de referrer proporcionado.');
                $this->line("   Error: " . ($result2['error_message'] ?? $result2['status']));
            }
        } else {
            $this->error('❌ La clave API no funciona: ' . ($result1['error_message'] ?? $result1['status']));
        }
        
        // Mostrar instrucciones para solucionar problemas
        $this->line("\n<fg=blue>Soluciones para problemas comunes:</>");
        
        if (strpos($result1['error_message'] ?? '', 'referer restrictions') !== false) {
            $this->line('1. <fg=green>Problema con restricciones de referrer</>:');
            $this->line('   La API de Geocoding no puede usar claves API con restricciones de referrer cuando se llama desde el servidor.');
            $this->line('   La solución más simple es quitar las restricciones de referrer de tu clave API:');
            $this->line('');
            $this->line('   - Ve a la consola de Google Cloud: https://console.cloud.google.com/apis/credentials');
            $this->line('   - Edita tu clave API');
            $this->line('   - En "Application restrictions", selecciona "None" (Ninguna)');
            $this->line('   - En "API restrictions", mantén las APIs que necesitas');
            $this->line('   - Guarda los cambios y espera unos 5 minutos para que se apliquen');
            $this->line('');
            $this->line('   Esto permitirá que la misma clave funcione tanto para el navegador como para el servidor,');
            $this->line('   simplificando la configuración y evitando posibles gastos duplicados.');
        }
        
        if (strpos($result1['error_message'] ?? '', 'not authorized') !== false) {
            $this->line('2. <fg=green>Problema con APIs no habilitadas</>:');
            $this->line('   - Ve a la consola de Google Cloud: https://console.cloud.google.com/apis/library');
            $this->line('   - Asegúrate de que las siguientes APIs estén habilitadas:');
            $this->line('     * Geocoding API');
            $this->line('     * Places API');
            $this->line('     * Maps JavaScript API');
            $this->line('     * Distance Matrix API');
        }
        
        if (strpos($result1['error_message'] ?? '', 'billing') !== false) {
            $this->line('3. <fg=green>Problema con la facturación</>:');
            $this->line('   - Ve a la consola de Google Cloud: https://console.cloud.google.com/billing');
            $this->line('   - Asegúrate de que la facturación esté habilitada para tu proyecto');
            $this->line('   - Añade un método de pago si es necesario');
        }
        
        return ($result1['status'] === 'OK' || $result2['status'] === 'OK') ? 0 : 1;
    }
    
    /**
     * Prueba la API sin referrer
     */
    private function testApiWithoutReferrer($apiKey)
    {
        try {
            $client = new Client();
            $response = $client->get('https://maps.googleapis.com/maps/api/geocode/json', [
                'query' => [
                    'address' => 'New York, NY',
                    'key' => $apiKey
                ]
            ]);
            
            $data = json_decode($response->getBody(), true);
            
            if ($this->option('debug')) {
                $this->line('Respuesta completa (sin referrer):');
                $this->line(json_encode($data, JSON_PRETTY_PRINT));
            }
            
            return $data;
        } catch (\Exception $e) {
            $this->error('Error en la solicitud sin referrer: ' . $e->getMessage());
            return ['status' => 'ERROR', 'error_message' => $e->getMessage()];
        }
    }
    
    /**
     * Prueba la API con un referrer simulado
     */
    private function testApiWithReferrer($apiKey, $domain)
    {
        try {
            $client = new Client();
            $response = $client->get('https://maps.googleapis.com/maps/api/geocode/json', [
                'query' => [
                    'address' => 'New York, NY',
                    'key' => $apiKey
                ],
                'headers' => [
                    'Referer' => 'https://' . $domain . '/'
                ]
            ]);
            
            $data = json_decode($response->getBody(), true);
            
            if ($this->option('debug')) {
                $this->line('Respuesta completa (con referrer):');
                $this->line(json_encode($data, JSON_PRETTY_PRINT));
            }
            
            return $data;
        } catch (\Exception $e) {
            $this->error('Error en la solicitud con referrer: ' . $e->getMessage());
            return ['status' => 'ERROR', 'error_message' => $e->getMessage()];
        }
    }
}
