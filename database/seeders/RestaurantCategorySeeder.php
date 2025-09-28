<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use App\Models\Restaurant;
use App\Models\Category;

class RestaurantCategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Desactivar temporalmente las restricciones de clave foránea
        Schema::disableForeignKeyConstraints();
        
        // Limpiar la tabla pivote para evitar duplicados
        DB::table('category_restaurant')->truncate();
        
        // Obtener todos los restaurantes y categorías
        $restaurants = Restaurant::all();
        $categories = Category::all();
        
        // Verificar si hay restaurantes y categorías
        if ($restaurants->isEmpty() || $categories->isEmpty()) {
            $this->command->info('No hay restaurantes o categorías para asignar.');
            Schema::enableForeignKeyConstraints();
            return;
        }
        
        // Mapeo de restaurantes a categorías basado en el nombre o tipo de cocina
        $restaurantCategories = [
            'Burger Palace' => ['Hamburguesas'],
            'Pizza Heaven' => ['Pizzas'],
            'Taquería El Mariachi' => ['Tacos'],
            'La Trattoria' => ['Pizzas'],
            'BBQ King' => ['Hamburguesas'],
            'Vegetarian Paradise' => ['Ensaladas'],
            'Sea Delight' => ['Ensaladas'],
            'Spice of India' => ['Ensaladas'],
            'Noodle House' => ['Ensaladas'],
            'Greek Taverna' => ['Ensaladas'],
            'Coffee & Bakery' => ['Postres', 'Bebidas'],
            'Steakhouse Prime' => ['Hamburguesas'],
            'Sushi Express' => ['Ensaladas'],
            'Taco Fiesta' => ['Tacos'],
            'Pasta Paradise' => ['Pizzas']
        ];
        
        // Asignar categorías a restaurantes
        foreach ($restaurants as $restaurant) {
            // Obtener las categorías asignadas para este restaurante
            $assignedCategories = $restaurantCategories[$restaurant->name] ?? [];
            
            if (empty($assignedCategories)) {
                // Si no hay categorías específicas asignadas, asignar una aleatoria
                $randomCategory = $categories->random();
                $this->command->info("Asignando categoría aleatoria '{$randomCategory->name}' a '{$restaurant->name}'");
                $restaurant->categories()->attach($randomCategory->id);
            } else {
                // Asignar las categorías especificadas
                foreach ($assignedCategories as $categoryName) {
                    $category = $categories->where('name', $categoryName)->first();
                    if ($category) {
                        $this->command->info("Asignando categoría '{$category->name}' a '{$restaurant->name}'");
                        $restaurant->categories()->attach($category->id);
                    }
                }
            }
        }
        
        $this->command->info('Categorías asignadas a restaurantes exitosamente.');
        
        // Reactivar las restricciones de clave foránea
        Schema::enableForeignKeyConstraints();
    }
}
