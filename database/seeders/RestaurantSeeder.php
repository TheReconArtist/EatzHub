<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use App\Models\User;

class RestaurantSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Desactivar temporalmente las restricciones de clave foránea
        Schema::disableForeignKeyConstraints();
        
        // Buscar un usuario existente con rol de restaurante
        $restaurantUser = User::where('role', 'restaurant')->first();
        
        if (!$restaurantUser) {
            // Si no hay usuario de restaurante, crear uno
            $restaurantUser = User::create([
                'name' => 'Restaurant Demo',
                'email' => 'restaurant@example.com',
                'password' => bcrypt('password123'),
                'role' => 'restaurant',
            ]);
        }
        
        // Buscar un usuario existente con rol de seller
        $sellerUser = User::where('role', 'seller')->first();
        $sellerId = null;
        
        if ($sellerUser) {
            // Si hay seller, buscar su ID en la tabla sellers
            $seller = DB::table('sellers')->where('user_id', $sellerUser->id)->first();
            if ($seller) {
                $sellerId = $seller->id;
            }
        }
        
        // Eliminar restaurantes existentes para evitar duplicados
        DB::table('restaurants')->truncate();
        
        // Insertar algunos restaurantes de ejemplo
        DB::table('restaurants')->insert([
            [
                'name' => 'Burger Palace',
                'description' => 'Las mejores hamburguesas de la ciudad con ingredientes frescos y preparadas al momento. Especialistas en hamburguesas gourmet y clásicas.',
                'address' => 'Calle Principal 123, Ciudad Ejemplo',
                'latitude' => 10.9201404,
                'longitude' => -74.8129715,
                'phone' => '555-1234',
                'email' => 'info@burgerpalace.com',
                'logo' => 'restaurants/burger-logo.png',
                'cover_image' => 'restaurants/burger-cover.jpg',
                'is_active' => true,
                'is_open' => true,
                'opening_time' => '09:00',
                'closing_time' => '22:00',
                'seller_id' => $sellerId,
                'user_id' => $restaurantUser->id,
                'base_commission_rate' => 10.0,
                'delivery_radius' => 5.0,
                'delivery_fee' => 2.50,
                'delivery_time' => '30-45 min',
                'minimum_order' => 10.00,
                'cuisine_type' => 'Hamburguesas, Fast Food',
                'rating' => 4.7,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Pizza Heaven',
                'description' => 'Pizzas artesanales con ingredientes frescos importados de Italia. Masa preparada diariamente y hornos tradicionales de piedra.',
                'address' => 'Avenida Central 456, Ciudad Ejemplo',
                'latitude' => 10.9205404,
                'longitude' => -74.8132715,
                'phone' => '555-5678',
                'email' => 'info@pizzaheaven.com',
                'logo' => 'restaurants/pizza-logo.png',
                'cover_image' => 'restaurants/pizza-cover.jpg',
                'is_active' => true,
                'is_open' => true,
                'opening_time' => '11:00',
                'closing_time' => '23:00',
                'seller_id' => $sellerId,
                'user_id' => $restaurantUser->id,
                'base_commission_rate' => 12.0,
                'delivery_radius' => 4.0,
                'delivery_fee' => 3.00,
                'delivery_time' => '35-50 min',
                'minimum_order' => 15.00,
                'cuisine_type' => 'Italiana, Pizza',
                'rating' => 4.5,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Taquería El Mariachi',
                'description' => 'Auténtica comida mexicana con recetas tradicionales. Tacos, burritos, enchiladas y más, preparados con ingredientes frescos.',
                'address' => 'Boulevard del Sol 789, Ciudad Ejemplo',
                'latitude' => 10.9210404,
                'longitude' => -74.8135715,
                'phone' => '555-9012',
                'email' => 'info@elmariachi.com',
                'logo' => 'restaurants/taco-logo.png',
                'cover_image' => 'restaurants/taco-cover.jpg',
                'is_active' => true,
                'is_open' => true,
                'opening_time' => '10:00',
                'closing_time' => '22:00',
                'seller_id' => $sellerId,
                'user_id' => $restaurantUser->id,
                'base_commission_rate' => 11.0,
                'delivery_radius' => 6.0,
                'delivery_fee' => 2.75,
                'delivery_time' => '25-40 min',
                'minimum_order' => 12.00,
                'cuisine_type' => 'Mexicana, Latina',
                'rating' => 4.8,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
        
        // Reactivar las restricciones de clave foránea
        Schema::enableForeignKeyConstraints();
    }
}
