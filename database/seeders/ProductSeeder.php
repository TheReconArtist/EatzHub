<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Desactivar restricciones de clave foránea temporalmente
        Schema::disableForeignKeyConstraints();
        
        // Limpiar la tabla de productos primero
        DB::table('products')->truncate();
        
        // Obtener los IDs de restaurantes existentes
        $restaurants = DB::table('restaurants')->pluck('id', 'name')->toArray();
        
        // Obtener los IDs de categorías existentes
        $categories = DB::table('categories')->pluck('id', 'name')->toArray();
        
        // Si no hay restaurantes o categorías, no continuamos
        if (empty($restaurants) || empty($categories)) {
            echo "No hay restaurantes o categorías para agregar productos.\n";
            Schema::enableForeignKeyConstraints();
            return;
        }
        
        // Productos para Burger Palace
        $burgerProducts = [
            [
                'name' => 'Hamburguesa Clásica',
                'description' => 'Carne de res, queso cheddar, lechuga, tomate y salsa especial',
                'price' => 8.99,
                'image' => 'products/burger-classic.jpg',
                'is_available' => true,
                'preparation_time' => 15,
                'restaurant_id' => $restaurants['Burger Palace'] ?? null,
                'category_id' => $categories['Hamburguesas'] ?? null,
            ],
            [
                'name' => 'Hamburguesa Doble Queso',
                'description' => 'Doble carne, doble queso, tocino, cebolla caramelizada y salsa BBQ',
                'price' => 12.99,
                'image' => 'products/burger-double.jpg',
                'is_available' => true,
                'is_featured' => true,
                'preparation_time' => 20,
                'restaurant_id' => $restaurants['Burger Palace'] ?? null,
                'category_id' => $categories['Hamburguesas'] ?? null,
            ],
            [
                'name' => 'Papas Fritas',
                'description' => 'Crujientes papas fritas con sal marina',
                'price' => 3.99,
                'image' => 'products/fries.jpg',
                'is_available' => true,
                'preparation_time' => 8,
                'restaurant_id' => $restaurants['Burger Palace'] ?? null,
                'category_id' => $categories['Bebidas'] ?? null,
            ],
            [
                'name' => 'Refresco',
                'description' => 'Refresco de cola, limón o naranja',
                'price' => 2.49,
                'image' => 'products/soda.jpg',
                'is_available' => true,
                'preparation_time' => 2,
                'restaurant_id' => $restaurants['Burger Palace'] ?? null,
                'category_id' => $categories['Bebidas'] ?? null,
            ],
            [
                'name' => 'Helado de Vainilla',
                'description' => 'Delicioso helado de vainilla con salsa de chocolate',
                'price' => 4.99,
                'image' => 'products/ice-cream.jpg',
                'is_available' => true,
                'preparation_time' => 5,
                'restaurant_id' => $restaurants['Burger Palace'] ?? null,
                'category_id' => $categories['Postres'] ?? null,
            ],
        ];

        // Productos para Pizza Heaven
        $pizzaProducts = [
            [
                'name' => 'Pizza Margarita',
                'description' => 'Salsa de tomate, queso mozzarella y albahaca fresca',
                'price' => 10.99,
                'image' => 'products/pizza-margherita.jpg',
                'is_available' => true,
                'preparation_time' => 20,
                'restaurant_id' => $restaurants['Pizza Heaven'] ?? null,
                'category_id' => $categories['Pizzas'] ?? null,
            ],
            [
                'name' => 'Pizza Pepperoni',
                'description' => 'Salsa de tomate, queso mozzarella y pepperoni',
                'price' => 12.99,
                'image' => 'products/pizza-pepperoni.jpg',
                'is_available' => true,
                'is_featured' => true,
                'preparation_time' => 20,
                'restaurant_id' => $restaurants['Pizza Heaven'] ?? null,
                'category_id' => $categories['Pizzas'] ?? null,
            ],
            [
                'name' => 'Ensalada César',
                'description' => 'Lechuga romana, crutones, queso parmesano y aderezo césar',
                'price' => 7.99,
                'image' => 'products/caesar-salad.jpg',
                'is_available' => true,
                'preparation_time' => 10,
                'restaurant_id' => $restaurants['Pizza Heaven'] ?? null,
                'category_id' => $categories['Ensaladas'] ?? null,
            ],
            [
                'name' => 'Agua Mineral',
                'description' => 'Agua mineral con o sin gas',
                'price' => 1.99,
                'image' => 'products/mineral-water.jpg',
                'is_available' => true,
                'preparation_time' => 1,
                'restaurant_id' => $restaurants['Pizza Heaven'] ?? null,
                'category_id' => $categories['Bebidas'] ?? null,
            ],
            [
                'name' => 'Tiramisú',
                'description' => 'Postre italiano con café, queso mascarpone y cacao',
                'price' => 6.99,
                'image' => 'products/tiramisu.jpg',
                'is_available' => true,
                'preparation_time' => 5,
                'restaurant_id' => $restaurants['Pizza Heaven'] ?? null,
                'category_id' => $categories['Postres'] ?? null,
            ],
        ];
        
        // Productos para Taquería El Mariachi
        $tacoProducts = [
            [
                'name' => 'Tacos al Pastor',
                'description' => 'Carne de cerdo marinada con especias, piña, cebolla y cilantro',
                'price' => 9.99,
                'image' => 'products/tacos-pastor.jpg',
                'is_available' => true,
                'is_featured' => true,
                'preparation_time' => 15,
                'restaurant_id' => $restaurants['Taquería El Mariachi'] ?? null,
                'category_id' => $categories['Tacos'] ?? null,
            ],
            [
                'name' => 'Quesadillas de Queso',
                'description' => 'Tortilla de maíz con queso derretido, servida con salsa y crema',
                'price' => 7.99,
                'image' => 'products/quesadillas.jpg',
                'is_available' => true,
                'preparation_time' => 12,
                'restaurant_id' => $restaurants['Taquería El Mariachi'] ?? null,
                'category_id' => $categories['Tacos'] ?? null,
            ],
            [
                'name' => 'Guacamole con Totopos',
                'description' => 'Guacamole fresco con totopos crujientes',
                'price' => 5.99,
                'image' => 'products/guacamole.jpg',
                'is_available' => true,
                'preparation_time' => 8,
                'restaurant_id' => $restaurants['Taquería El Mariachi'] ?? null,
                'category_id' => $categories['Tacos'] ?? null,
            ],
            [
                'name' => 'Agua de Horchata',
                'description' => 'Bebida refrescante a base de arroz con canela y vainilla',
                'price' => 2.99,
                'image' => 'products/horchata.jpg',
                'is_available' => true,
                'preparation_time' => 3,
                'restaurant_id' => $restaurants['Taquería El Mariachi'] ?? null,
                'category_id' => $categories['Bebidas'] ?? null,
            ],
            [
                'name' => 'Flan Casero',
                'description' => 'Delicioso flan con caramelo y canela',
                'price' => 4.99,
                'image' => 'products/flan.jpg',
                'is_available' => true,
                'preparation_time' => 5,
                'restaurant_id' => $restaurants['Taquería El Mariachi'] ?? null,
                'category_id' => $categories['Postres'] ?? null,
            ],
        ];

        // Insertar productos
        foreach ([$burgerProducts, $pizzaProducts, $tacoProducts] as $productGroup) {
            foreach ($productGroup as $product) {
                // Solo insertar si tenemos un restaurante y categoría válidos
                if ($product['restaurant_id'] && $product['category_id']) {
                    DB::table('products')->insert(array_merge($product, [
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]));
                }
            }
        }
        
        // Reactivar restricciones de clave foránea
        Schema::enableForeignKeyConstraints();
    }
}
