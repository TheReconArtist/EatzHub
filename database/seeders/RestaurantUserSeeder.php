<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Seller;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;

class RestaurantUserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Temporarily disable foreign key constraints
        Schema::disableForeignKeyConstraints();
        
        // Find an existing user with seller role to associate with restaurants
        $sellerUser = User::where('role', 'seller')->where('email', 'seller@example.com')->first();
        $sellerId = null;
        
        if ($sellerUser) {
            // If there's a seller, look for its ID in the sellers table
            $seller = Seller::where('user_id', $sellerUser->id)->first();
            if ($seller) {
                $sellerId = $seller->id;
            } else {
                // If the seller doesn't exist in the sellers table, create it
                $seller = Seller::create([
                    'user_id' => $sellerUser->id,
                    'name' => $sellerUser->name,
                    'email' => $sellerUser->email,
                    'phone' => '555-0000',
                    'commission_percentage' => 10.0,
                    'total_earnings' => 0,
                    'available_balance' => 0,
                    'is_active' => true
                ]);
                $sellerId = $seller->id;
            }
        }
        
        // Create users for restaurants (12 new ones)
        $restaurantUsers = [
            [
                'name' => 'Sushi Express',
                'email' => 'sushi@example.com',
                'password' => Hash::make('password123'),
                'role' => 'restaurant',
            ],
            [
                'name' => 'La Trattoria',
                'email' => 'trattoria@example.com',
                'password' => Hash::make('password123'),
                'role' => 'restaurant',
            ],
            [
                'name' => 'BBQ King',
                'email' => 'bbqking@example.com',
                'password' => Hash::make('password123'),
                'role' => 'restaurant',
            ],
            [
                'name' => 'Vegetarian Paradise',
                'email' => 'veggie@example.com',
                'password' => Hash::make('password123'),
                'role' => 'restaurant',
            ],
            [
                'name' => 'Sea Delight',
                'email' => 'seafood@example.com',
                'password' => Hash::make('password123'),
                'role' => 'restaurant',
            ],
            [
                'name' => 'Spice of India',
                'email' => 'india@example.com',
                'password' => Hash::make('password123'),
                'role' => 'restaurant',
            ],
            [
                'name' => 'Noodle House',
                'email' => 'noodle@example.com',
                'password' => Hash::make('password123'),
                'role' => 'restaurant',
            ],
            [
                'name' => 'Greek Taverna',
                'email' => 'greek@example.com',
                'password' => Hash::make('password123'),
                'role' => 'restaurant',
            ],
            [
                'name' => 'Coffee & Bakery',
                'email' => 'bakery@example.com',
                'password' => Hash::make('password123'),
                'role' => 'restaurant',
            ],
            [
                'name' => 'Steakhouse Prime',
                'email' => 'steak@example.com',
                'password' => Hash::make('password123'),
                'role' => 'restaurant',
            ],
            [
                'name' => 'Pho Saigon',
                'email' => 'pho@example.com',
                'password' => Hash::make('password123'),
                'role' => 'restaurant',
            ],
            [
                'name' => 'Taco Fiesta',
                'email' => 'tacos@example.com',
                'password' => Hash::make('password123'),
                'role' => 'restaurant',
            ],
        ];
        
        // Save the user ID associated with each restaurant
        $createdUserIds = [];
        
        foreach ($restaurantUsers as $userData) {
            // Check if the user already exists
            $existingUser = User::where('email', $userData['email'])->first();
            
            if (!$existingUser) {
                // Create the user only if it doesn't exist
                $user = User::create($userData);
                $createdUserIds[$userData['name']] = $user->id;
            } else {
                $createdUserIds[$userData['name']] = $existingUser->id;
            }
        }
        
        // Save IDs for use in RestaurantSeeder
        $this->command->info('Restaurant users created successfully.');
        
        // Re-enable foreign key constraints
        Schema::enableForeignKeyConstraints();
        
        // Share data with other seeders
        app()->instance('restaurant_user_ids', $createdUserIds);
        app()->instance('seller_id', $sellerId);
    }
} 