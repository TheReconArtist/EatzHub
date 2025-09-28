<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\MenuTemplate;
use App\Models\MenuTemplateItem;
use App\Models\Category;

class MenuTemplateSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Check if templates already exist to avoid duplicates
        if (MenuTemplate::count() > 0) {
            $this->command->info('Menu templates already exist. Skipping seeder.');
            return;
        }
        
        // Get categories
        $categories = Category::all()->keyBy('name');
        
        // Create Italian Restaurant Template
        $italianTemplate = MenuTemplate::create([
            'name' => 'Classic Italian Restaurant',
            'description' => 'Traditional Italian menu featuring authentic pasta, pizza, and classic dishes',
            'cuisine_type' => 'italian',
            'restaurant_type' => 'casual_dining',
            'tags' => ['pasta', 'pizza', 'authentic', 'family-friendly'],
            'is_active' => true,
            'is_featured' => true,
            'estimated_setup_cost' => 2500.00,
            'setup_notes' => 'Requires wood-fired oven for pizza. Wine selection recommended.',
        ]);

        // Add items to Italian template
        $italianItems = [
            // Appetizers -> Ensaladas
            [
                'category' => 'Ensaladas',
                'name' => 'Bruschetta Classica',
                'description' => 'Grilled bread topped with fresh tomatoes, basil, and garlic',
                'suggested_price' => 8.99,
                'ingredients' => ['bread', 'tomatoes', 'basil', 'garlic', 'olive oil'],
                'popularity_score' => 85,
                'is_signature' => true,
            ],
            [
                'category' => 'Ensaladas',
                'name' => 'Antipasto Platter',
                'description' => 'Selection of cured meats, cheeses, and marinated vegetables',
                'suggested_price' => 16.99,
                'ingredients' => ['prosciutto', 'salami', 'mozzarella', 'olives', 'roasted peppers'],
                'popularity_score' => 75,
            ],
            // Main Courses -> Pizzas
            [
                'category' => 'Pizzas',
                'name' => 'Spaghetti Carbonara',
                'description' => 'Classic pasta with eggs, pancetta, parmesan, and black pepper',
                'suggested_price' => 18.99,
                'ingredients' => ['spaghetti', 'eggs', 'pancetta', 'parmesan', 'black pepper'],
                'popularity_score' => 90,
                'is_signature' => true,
            ],
            [
                'category' => 'Pizzas',
                'name' => 'Margherita Pizza',
                'description' => 'Traditional pizza with tomato sauce, mozzarella, and fresh basil',
                'suggested_price' => 16.99,
                'ingredients' => ['pizza dough', 'tomato sauce', 'mozzarella', 'basil'],
                'popularity_score' => 95,
                'is_signature' => true,
            ],
            [
                'category' => 'Pizzas',
                'name' => 'Chicken Parmigiana',
                'description' => 'Breaded chicken breast with marinara sauce and melted cheese',
                'suggested_price' => 22.99,
                'ingredients' => ['chicken breast', 'marinara sauce', 'mozzarella', 'parmesan'],
                'popularity_score' => 80,
            ],
            // Desserts -> Postres
            [
                'category' => 'Postres',
                'name' => 'Tiramisu',
                'description' => 'Traditional Italian dessert with coffee-soaked ladyfingers and mascarpone',
                'suggested_price' => 7.99,
                'ingredients' => ['ladyfingers', 'espresso', 'mascarpone', 'cocoa powder'],
                'popularity_score' => 85,
                'is_signature' => true,
            ],
        ];

        foreach ($italianItems as $item) {
            $categoryName = $item['category'];
            $category = $categories->get($categoryName);
            
            if ($category) {
                MenuTemplateItem::create([
                    'menu_template_id' => $italianTemplate->id,
                    'category_id' => $category->id,
                    'name' => $item['name'],
                    'description' => $item['description'],
                    'suggested_price' => $item['suggested_price'],
                    'min_price' => $item['suggested_price'] * 0.8,
                    'max_price' => $item['suggested_price'] * 1.5,
                    'ingredients' => $item['ingredients'],
                    'popularity_score' => $item['popularity_score'],
                    'is_signature' => $item['is_signature'] ?? false,
                    'is_optional' => false,
                ]);
            }
        }

        // Create Mexican Restaurant Template
        $mexicanTemplate = MenuTemplate::create([
            'name' => 'Authentic Mexican Cantina',
            'description' => 'Vibrant Mexican menu with tacos, burritos, and traditional dishes',
            'cuisine_type' => 'mexican',
            'restaurant_type' => 'casual_dining',
            'tags' => ['tacos', 'spicy', 'fresh', 'authentic'],
            'is_active' => true,
            'is_featured' => true,
            'estimated_setup_cost' => 2000.00,
            'setup_notes' => 'Requires preparation station for fresh salsas and guacamole.',
        ]);

        // Add items to Mexican template
        $mexicanItems = [
            // Appetizers -> Ensaladas
            [
                'category' => 'Ensaladas',
                'name' => 'Fresh Guacamole',
                'description' => 'Made-to-order guacamole with tortilla chips',
                'suggested_price' => 9.99,
                'ingredients' => ['avocados', 'lime', 'onion', 'cilantro', 'jalapeños'],
                'popularity_score' => 90,
                'is_signature' => true,
            ],
            [
                'category' => 'Ensaladas',
                'name' => 'Queso Fundido',
                'description' => 'Melted cheese with chorizo and warm tortillas',
                'suggested_price' => 11.99,
                'ingredients' => ['cheese', 'chorizo', 'tortillas', 'jalapeños'],
                'popularity_score' => 80,
            ],
            // Main Courses -> Tacos
            [
                'category' => 'Tacos',
                'name' => 'Street Tacos',
                'description' => 'Three soft tacos with your choice of meat, onions, and cilantro',
                'suggested_price' => 12.99,
                'ingredients' => ['corn tortillas', 'meat', 'onions', 'cilantro', 'lime'],
                'popularity_score' => 95,
                'is_signature' => true,
            ],
            [
                'category' => 'Tacos',
                'name' => 'Chicken Burrito Bowl',
                'description' => 'Grilled chicken with rice, beans, salsa, and toppings',
                'suggested_price' => 14.99,
                'ingredients' => ['chicken', 'rice', 'beans', 'salsa', 'cheese', 'lettuce'],
                'popularity_score' => 85,
            ],
            [
                'category' => 'Tacos',
                'name' => 'Carne Asada',
                'description' => 'Grilled steak with rice, beans, and warm tortillas',
                'suggested_price' => 19.99,
                'ingredients' => ['beef steak', 'rice', 'beans', 'tortillas', 'pico de gallo'],
                'popularity_score' => 75,
            ],
            // Desserts -> Postres
            [
                'category' => 'Postres',
                'name' => 'Churros',
                'description' => 'Fried pastry dusted with cinnamon sugar, served with chocolate sauce',
                'suggested_price' => 6.99,
                'ingredients' => ['flour', 'cinnamon', 'sugar', 'chocolate sauce'],
                'popularity_score' => 80,
            ],
        ];

        foreach ($mexicanItems as $item) {
            $categoryName = $item['category'];
            $category = $categories->get($categoryName);
            
            if ($category) {
                MenuTemplateItem::create([
                    'menu_template_id' => $mexicanTemplate->id,
                    'category_id' => $category->id,
                    'name' => $item['name'],
                    'description' => $item['description'],
                    'suggested_price' => $item['suggested_price'],
                    'min_price' => $item['suggested_price'] * 0.8,
                    'max_price' => $item['suggested_price'] * 1.5,
                    'ingredients' => $item['ingredients'],
                    'popularity_score' => $item['popularity_score'],
                    'is_signature' => $item['is_signature'] ?? false,
                    'is_optional' => false,
                ]);
            }
        }

        // Create Fast Food Template
        $fastFoodTemplate = MenuTemplate::create([
            'name' => 'Quick Serve Burger Joint',
            'description' => 'Fast food menu focused on burgers, fries, and quick service',
            'cuisine_type' => 'american',
            'restaurant_type' => 'fast_food',
            'tags' => ['burgers', 'fries', 'quick', 'casual'],
            'is_active' => true,
            'is_featured' => false,
            'estimated_setup_cost' => 1500.00,
            'setup_notes' => 'Requires high-volume fryer and grill setup.',
        ]);

        // Add items to Fast Food template
        $fastFoodItems = [
            // Main Courses -> Hamburguesas
            [
                'category' => 'Hamburguesas',
                'name' => 'Classic Cheeseburger',
                'description' => 'Beef patty with cheese, lettuce, tomato, and special sauce',
                'suggested_price' => 8.99,
                'ingredients' => ['beef patty', 'cheese', 'lettuce', 'tomato', 'bun'],
                'popularity_score' => 95,
                'is_signature' => true,
            ],
            [
                'category' => 'Hamburguesas',
                'name' => 'Chicken Sandwich',
                'description' => 'Crispy chicken breast with mayo and pickles',
                'suggested_price' => 7.99,
                'ingredients' => ['chicken breast', 'mayo', 'pickles', 'bun'],
                'popularity_score' => 80,
            ],
            [
                'category' => 'Ensaladas',
                'name' => 'French Fries',
                'description' => 'Crispy golden fries with sea salt',
                'suggested_price' => 3.99,
                'ingredients' => ['potatoes', 'oil', 'salt'],
                'popularity_score' => 90,
            ],
            [
                'category' => 'Ensaladas',
                'name' => 'Onion Rings',
                'description' => 'Beer-battered onion rings served with ranch',
                'suggested_price' => 4.99,
                'ingredients' => ['onions', 'batter', 'ranch dressing'],
                'popularity_score' => 70,
            ],
            // Beverages -> Bebidas
            [
                'category' => 'Bebidas',
                'name' => 'Soft Drinks',
                'description' => 'Choice of cola, lemon-lime, or orange soda',
                'suggested_price' => 2.99,
                'ingredients' => ['soda'],
                'popularity_score' => 85,
            ],
            [
                'category' => 'Bebidas',
                'name' => 'Milkshake',
                'description' => 'Thick vanilla, chocolate, or strawberry milkshake',
                'suggested_price' => 4.99,
                'ingredients' => ['ice cream', 'milk', 'flavoring'],
                'popularity_score' => 75,
            ],
        ];

        foreach ($fastFoodItems as $item) {
            $categoryName = $item['category'];
            $category = $categories->get($categoryName);
            
            if ($category) {
                MenuTemplateItem::create([
                    'menu_template_id' => $fastFoodTemplate->id,
                    'category_id' => $category->id,
                    'name' => $item['name'],
                    'description' => $item['description'],
                    'suggested_price' => $item['suggested_price'],
                    'min_price' => $item['suggested_price'] * 0.9,
                    'max_price' => $item['suggested_price'] * 1.3,
                    'ingredients' => $item['ingredients'],
                    'popularity_score' => $item['popularity_score'],
                    'is_signature' => $item['is_signature'] ?? false,
                    'is_optional' => false,
                ]);
            }
        }
    }
}
