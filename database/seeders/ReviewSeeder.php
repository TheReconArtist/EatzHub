<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class ReviewSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Desactivar temporalmente las restricciones de clave foránea
        Schema::disableForeignKeyConstraints();
        
        // Insertar algunas reseñas de ejemplo
        DB::table('reviews')->insert([
            [
                'user_id' => 2, // Asegúrate de que este ID exista en tu tabla users
                'restaurant_id' => 1, // Asegúrate de que este ID exista en tu tabla restaurants
                'rating' => 5,
                'comment' => 'Excelente servicio y comida deliciosa',
                'is_approved' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'user_id' => 2,
                'restaurant_id' => 1,
                'rating' => 4,
                'comment' => 'Buen servicio pero tardaron un poco en entregar',
                'is_approved' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'user_id' => 2,
                'restaurant_id' => 2,
                'rating' => 3,
                'comment' => 'La comida estaba bien, pero esperaba más',
                'is_approved' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
        
        // Reactivar las restricciones de clave foránea
        Schema::enableForeignKeyConstraints();
    }
}
