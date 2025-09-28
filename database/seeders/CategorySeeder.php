<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Schema;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Desactivar temporalmente las restricciones de clave foránea
        Schema::disableForeignKeyConstraints();
        
        $categories = [
            [
                'name' => 'Hamburguesas',
                'description' => 'Deliciosas hamburguesas con ingredientes frescos',
                'is_active' => true,
                'position' => 1,
            ],
            [
                'name' => 'Pizzas',
                'description' => 'Pizzas artesanales con masa casera',
                'is_active' => true,
                'position' => 2,
            ],
            [
                'name' => 'Tacos',
                'description' => 'Auténticos tacos mexicanos',
                'is_active' => true,
                'position' => 3,
            ],
            [
                'name' => 'Ensaladas',
                'description' => 'Ensaladas frescas y saludables',
                'is_active' => true,
                'position' => 4,
            ],
            [
                'name' => 'Postres',
                'description' => 'Deliciosos postres para endulzar tu día',
                'is_active' => true,
                'position' => 5,
            ],
            [
                'name' => 'Bebidas',
                'description' => 'Refrescantes bebidas para acompañar tu comida',
                'is_active' => true,
                'position' => 6,
            ],
        ];

        foreach ($categories as $category) {
            // Verificar si la categoría ya existe por slug
            $slug = Str::slug($category['name']);
            $existingCategory = DB::table('categories')->where('slug', $slug)->first();
            
            if (!$existingCategory) {
                DB::table('categories')->insert([
                    'name' => $category['name'],
                    'slug' => $slug,
                    'description' => $category['description'],
                    'is_active' => $category['is_active'],
                    'position' => $category['position'],
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
        }
        
        // Reactivar las restricciones de clave foránea
        Schema::enableForeignKeyConstraints();
    }
}
