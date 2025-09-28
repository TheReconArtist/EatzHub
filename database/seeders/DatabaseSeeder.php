<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Seller;
use App\Models\Restaurant;
use App\Models\CommissionSetting;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Crear usuario administrador si no existe
        User::firstOrCreate(
            ['email' => 'admin@eatzhub.com'],
            [
                'name' => 'Administrador',
                'password' => Hash::make('admin123'),
                'role' => 'admin',
            ]
        );
        
        // Crear usuario de cliente si no existe
        User::firstOrCreate(
            ['email' => 'cliente@example.com'],
            [
                'name' => 'Cliente Demo',
                'password' => Hash::make('password123'),
                'role' => 'customer',
            ]
        );
        
        // Ejecutamos todos los seeders en el orden adecuado
        $this->call([
            SellerSeeder::class,
            RestaurantSeeder::class,
            RestaurantImagesSeeder::class,
            RestaurantUserSeeder::class,
            NewRestaurantSeeder::class,
            FeaturedRestaurantSeeder::class,
            CategorySeeder::class,
            RestaurantCategorySeeder::class,
            ProductSeeder::class,
            ReviewSeeder::class,
            OrderSeeder::class,
            // Ejecutamos el seeder de configuraciones al final para asegurar que tenga toda la información
            SettingsSeeder::class,
        ]);
    }
}
