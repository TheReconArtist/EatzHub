<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;

class RestaurantImagesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Asegurarse de que exista el directorio de restaurantes
        $storagePath = storage_path('app/public/restaurants');
        $publicPath = public_path('storage/restaurants');
        
        if (!File::exists($storagePath)) {
            File::makeDirectory($storagePath, 0755, true);
        }
        
        // Verificar si existen las imágenes base
        $hasBaseImages = File::exists($publicPath . '/burger-logo.png') && 
                        File::exists($publicPath . '/burger-cover.jpg') &&
                        File::exists($publicPath . '/pizza-logo.png') &&
                        File::exists($publicPath . '/pizza-cover.jpg') &&
                        File::exists($publicPath . '/taco-logo.png') &&
                        File::exists($publicPath . '/taco-cover.jpg');
        
        if (!$hasBaseImages) {
            $this->command->error('No se encontraron las imágenes base necesarias. Asegúrese de que existan las imágenes de ejemplo en public/storage/restaurants.');
            return;
        }
        
        // Crear copias de las imágenes existentes para los nuevos restaurantes
        $restaurantImages = [
            'sushi' => ['source' => 'burger'],
            'trattoria' => ['source' => 'pizza'],
            'bbq' => ['source' => 'burger'],
            'veggie' => ['source' => 'pizza'],
            'seafood' => ['source' => 'burger'],
            'indian' => ['source' => 'taco'],
            'noodle' => ['source' => 'pizza'],
            'greek' => ['source' => 'taco'],
            'bakery' => ['source' => 'pizza'],
            'steak' => ['source' => 'burger'],
            'pho' => ['source' => 'taco'],
            'taco' => ['source' => 'taco'], // Ya existe, pero lo incluimos para completitud
        ];
        
        foreach ($restaurantImages as $restaurant => $imageData) {
            $source = $imageData['source'];
            
            // Copiar logo
            if (File::exists($publicPath . '/' . $source . '-logo.png') && 
                !File::exists($publicPath . '/' . $restaurant . '-logo.png')) {
                File::copy(
                    $publicPath . '/' . $source . '-logo.png',
                    $publicPath . '/' . $restaurant . '-logo.png'
                );
            }
            
            // Copiar imagen de portada
            if (File::exists($publicPath . '/' . $source . '-cover.jpg') && 
                !File::exists($publicPath . '/' . $restaurant . '-cover.jpg')) {
                File::copy(
                    $publicPath . '/' . $source . '-cover.jpg',
                    $publicPath . '/' . $restaurant . '-cover.jpg'
                );
            }
        }
        
        $this->command->info('Imágenes de restaurantes copiadas exitosamente.');
    }
} 