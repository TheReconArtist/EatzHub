<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Seller;
use App\Models\SellerTerritory;
use App\Models\Restaurant;
use Illuminate\Support\Facades\Hash;

class TerritorialSystemSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Crear sellers territoriales de ejemplo
        $territorialSellers = [
            [
                'name' => 'Seller Territorial California',
                'email' => 'territorial.ca@eatzhub.com',
                'phone' => '+1-555-0101',
                'commission_rate' => 15.0,
                'territories' => [
                    ['state' => 'California', 'city' => null, 'is_exclusive' => true],
                ]
            ],
            [
                'name' => 'Seller Territorial Texas',
                'email' => 'territorial.tx@eatzhub.com', 
                'phone' => '+1-555-0102',
                'commission_rate' => 12.0,
                'territories' => [
                    ['state' => 'Texas', 'city' => 'Houston', 'is_exclusive' => true],
                    ['state' => 'Texas', 'city' => 'Dallas', 'is_exclusive' => true],
                ]
            ],
            [
                'name' => 'Seller Territorial Florida',
                'email' => 'territorial.fl@eatzhub.com',
                'phone' => '+1-555-0103', 
                'commission_rate' => 18.0,
                'territories' => [
                    ['state' => 'Florida', 'city' => 'Miami', 'is_exclusive' => true],
                    ['state' => 'Florida', 'city' => 'Orlando', 'is_exclusive' => true],
                ]
            ],
        ];

        // Crear sellers locales de ejemplo
        $localSellers = [
            [
                'name' => 'Seller Local Centro',
                'email' => 'local.centro@eatzhub.com',
                'phone' => '+1-555-0201',
                'commission_rate' => 5.0,
            ],
            [
                'name' => 'Seller Local Norte',
                'email' => 'local.norte@eatzhub.com',
                'phone' => '+1-555-0202',
                'commission_rate' => 5.0,
            ],
        ];

        // Crear sellers territoriales
        foreach ($territorialSellers as $sellerData) {
            // Crear usuario
            $user = User::create([
                'name' => $sellerData['name'],
                'email' => $sellerData['email'],
                'password' => Hash::make('password123'),
                'role' => 'seller',
                'email_verified_at' => now(),
            ]);

            // Crear seller
            $seller = Seller::create([
                'user_id' => $user->id,
                'name' => $sellerData['name'],
                'phone' => $sellerData['phone'],
                'email' => $sellerData['email'],
                'seller_type' => 'territorial',
                'territorial_commission_rate' => $sellerData['commission_rate'],
                'commission_percentage' => 0, // No usan comisión local
                'exclusive_territory' => true,
                'is_active' => true,
                'total_earnings' => 0,
                'available_balance' => 0,
            ]);

            // Crear territorios
            foreach ($sellerData['territories'] as $territory) {
                SellerTerritory::create([
                    'seller_id' => $seller->id,
                    'state' => $territory['state'],
                    'city' => $territory['city'],
                    'is_exclusive' => $territory['is_exclusive'],
                    'is_active' => true,
                ]);
            }

            $this->command->info("Seller territorial creado: {$seller->name}");
        }

        // Crear sellers locales
        foreach ($localSellers as $sellerData) {
            // Crear usuario
            $user = User::create([
                'name' => $sellerData['name'],
                'email' => $sellerData['email'],
                'password' => Hash::make('password123'),
                'role' => 'seller',
                'email_verified_at' => now(),
            ]);

            // Crear seller
            $seller = Seller::create([
                'user_id' => $user->id,
                'name' => $sellerData['name'],
                'phone' => $sellerData['phone'],
                'email' => $sellerData['email'],
                'seller_type' => 'local',
                'territorial_commission_rate' => null,
                'commission_percentage' => $sellerData['commission_rate'],
                'exclusive_territory' => false,
                'is_active' => true,
                'total_earnings' => 0,
                'available_balance' => 0,
            ]);

            $this->command->info("Seller local creado: {$seller->name}");
        }

        // Asignar algunos restaurantes existentes a sellers territoriales (si existen)
        $this->assignRestaurantsToTerritorialSellers();
    }

    private function assignRestaurantsToTerritorialSellers()
    {
        // Buscar restaurantes por estado y asignarlos a sellers territoriales
        $stateAssignments = [
            'California' => 'territorial.ca@eatzhub.com',
            'Texas' => 'territorial.tx@eatzhub.com', 
            'Florida' => 'territorial.fl@eatzhub.com',
        ];

        foreach ($stateAssignments as $state => $sellerEmail) {
            $seller = Seller::where('email', $sellerEmail)->first();
            if (!$seller) continue;

            $restaurants = Restaurant::where('state', $state)
                                   ->whereNull('affiliated_by_seller_id')
                                   ->limit(3) // Asignar máximo 3 por seller para prueba
                                   ->get();

            foreach ($restaurants as $restaurant) {
                $restaurant->update([
                    'affiliated_by_seller_id' => $seller->id,
                    'affiliated_at' => now(),
                ]);

                $this->command->info("Restaurante '{$restaurant->name}' asignado a {$seller->name}");
            }
        }
    }
}
