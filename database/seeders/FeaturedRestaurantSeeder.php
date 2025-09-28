<?php

namespace Database\Seeders;

use App\Models\Restaurant;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Schema;

class FeaturedRestaurantSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Desactivar temporalmente las restricciones de clave foránea
        Schema::disableForeignKeyConstraints();
        
        // Obtener 6 restaurantes aleatorios para marcarlos como destacados
        $restaurants = Restaurant::inRandomOrder()->take(6)->get();
        
        foreach ($restaurants as $restaurant) {
            $restaurant->is_featured = true;
            $restaurant->save();
            
            $this->command->info("Restaurante '{$restaurant->name}' marcado como destacado.");
        }
        
        $this->command->info('Restaurantes destacados actualizados exitosamente.');
        
        // Reactivar las restricciones de clave foránea
        Schema::enableForeignKeyConstraints();
    }
} 