<?php

namespace Database\Factories;

use App\Models\User;
use App\Models\Seller;
use App\Models\Restaurant;
use Illuminate\Database\Eloquent\Factories\Factory;

class RestaurantFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     *
     * @var string
     */
    protected $model = Restaurant::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $restaurantTypes = ['Italiana', 'Mexicana', 'China', 'Japonesa', 'Americana', 'Francesa', 'India', 'Tailandesa'];
        
        return [
            'name' => fake()->company() . ' ' . fake()->randomElement(['Restaurant', 'Bistro', 'Café', 'Grill', 'Kitchen']),
            'description' => fake()->paragraph(),
            'address' => fake()->address(),
            'latitude' => fake()->latitude(25, 26),
            'longitude' => fake()->longitude(-80, -81),
            'phone' => fake()->phoneNumber(),
            'email' => fake()->unique()->companyEmail(),
            'logo' => null, // Se requeriría un sistema de carga de imágenes
            'cover_image' => null, // Se requeriría un sistema de carga de imágenes
            'is_active' => true,
            'base_commission_rate' => fake()->randomFloat(2, 7, 16),
            'seller_id' => null, // Se puede asociar después
            'delivery_radius' => fake()->randomFloat(2, 3, 10),
            'opening_time' => '08:00:00',
            'closing_time' => '22:00:00',
        ];
    }
    
    /**
     * Configurar el restaurante con un vendedor asociado.
     */
    public function withSeller(Seller $seller = null): static
    {
        return $this->state(function (array $attributes) use ($seller) {
            if (!$seller) {
                $seller = Seller::factory()->create();
            }
            
            return [
                'seller_id' => $seller->id,
            ];
        });
    }
    
    /**
     * Configurar el restaurante sin vendedor (directo).
     */
    public function direct(): static
    {
        return $this->state(function (array $attributes) {
            return [
                'seller_id' => null,
            ];
        });
    }
} 