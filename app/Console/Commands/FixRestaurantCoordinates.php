<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Restaurant;
use App\Services\GeoLocationService;
use Illuminate\Support\Facades\Log;

class FixRestaurantCoordinates extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'restaurants:fix-coordinates';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Corrige las coordenadas de los restaurantes basándose en sus direcciones';

    /**
     * Create a new command instance.
     *
     * @return void
     */
    public function __construct()
    {
        parent::__construct();
    }

    /**
     * Execute the console command.
     */
    public function handle(GeoLocationService $geoLocationService)
    {
        $this->info('Iniciando corrección de coordenadas de restaurantes...');
        
        // Obtener todos los restaurantes
        $restaurants = Restaurant::all();
        $total = $restaurants->count();
        $fixed = 0;
        $errors = 0;
        
        $this->output->progressStart($total);
        
        foreach ($restaurants as $restaurant) {
            $this->output->progressAdvance();
            
            // Verificar si tiene dirección completa
            if (empty($restaurant->address) || empty($restaurant->city) || empty($restaurant->state)) {
                $this->warn("Restaurante {$restaurant->name} (ID: {$restaurant->id}) no tiene dirección completa");
                continue;
            }
            
            // Construir dirección completa
            $fullAddress = "{$restaurant->address}, {$restaurant->city}, {$restaurant->state}";
            if (!empty($restaurant->zip_code)) {
                $fullAddress .= " {$restaurant->zip_code}";
            }
            
            try {
                // Obtener coordenadas para esta dirección
                $coordinates = $geoLocationService->getCoordinatesFromAddress($fullAddress);
                
                if ($coordinates) {
                    // Actualizar las coordenadas en la base de datos
                    $oldLat = $restaurant->latitude;
                    $oldLng = $restaurant->longitude;
                    
                    $restaurant->latitude = $coordinates['lat'];
                    $restaurant->longitude = $coordinates['lng'];
                    $restaurant->save();
                    
                    $this->line("Restaurante actualizado: {$restaurant->name}");
                    $this->line("  Dirección: {$fullAddress}");
                    $this->line("  Coordenadas antiguas: ({$oldLat}, {$oldLng})");
                    $this->line("  Coordenadas nuevas: ({$coordinates['lat']}, {$coordinates['lng']})");
                    
                    $fixed++;
                } else {
                    $this->error("No se pudieron obtener coordenadas para: {$restaurant->name} (Dirección: {$fullAddress})");
                    $errors++;
                }
            } catch (\Exception $e) {
                $this->error("Error al procesar restaurante {$restaurant->name}: " . $e->getMessage());
                Log::error("Error al obtener coordenadas para restaurante {$restaurant->id}: " . $e->getMessage());
                $errors++;
            }
            
            // Pausa para no sobrecargar la API
            sleep(1);
        }
        
        $this->output->progressFinish();
        
        $this->info("Proceso completado: {$fixed} restaurantes actualizados, {$errors} errores");
        
        return 0;
    }
}
