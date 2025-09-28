<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use App\Models\User;

class SellerSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Desactivar temporalmente las restricciones de clave foránea
        Schema::disableForeignKeyConstraints();
        
        // Limpiar tabla de sellers
        DB::table('sellers')->truncate();
        
        // Buscar o crear un usuario con rol de seller
        $sellerUser = User::firstOrCreate(
            ['email' => 'seller@example.com'],
            [
                'name' => 'Seller Demo',
                'password' => bcrypt('password123'),
                'role' => 'seller',
            ]
        );
        
        // Insertar algunos vendedores de ejemplo
        DB::table('sellers')->insert([
            [
                'user_id' => $sellerUser->id,
                'name' => 'Distribuidor Principal',
                'email' => 'seller@example.com',
                'phone' => '555-123-4567',
                'is_active' => true,
                'total_earnings' => 5000.00,
                'available_balance' => 2500.00,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
        
        // Reactivar las restricciones de clave foránea
        Schema::enableForeignKeyConstraints();
    }
}
