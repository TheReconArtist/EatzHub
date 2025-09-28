<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\MenuTemplate;
use App\Models\MenuTemplateItem;
use App\Models\Category;

class AdditionalMenuTemplatesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Get categories
        $categories = Category::all()->keyBy('name');
        
        // 1. Asian Fusion Restaurant Template
        $asianTemplate = MenuTemplate::create([
            'name' => 'Modern Asian Fusion',
            'description' => 'Contemporary Asian dishes blending traditional flavors with modern techniques',
            'cuisine_type' => 'asian',
            'restaurant_type' => 'fine_dining',
            'tags' => ['sushi', 'noodles', 'fresh', 'modern', 'healthy'],
            'is_active' => true,
            'is_featured' => true,
            'estimated_setup_cost' => 3000.00,
            'setup_notes' => 'Requires specialized wok station and sushi prep area. Fresh fish supplier essential.',
        ]);

        $asianItems = [
            [
                'category' => 'Ensaladas',
                'name' => 'Asian Chicken Salad',
                'description' => 'Mixed greens with grilled chicken, mandarin oranges, and sesame dressing',
                'suggested_price' => 14.99,
                'ingredients' => ['mixed greens', 'chicken', 'mandarin oranges', 'sesame dressing', 'almonds'],
                'popularity_score' => 85,
                'is_signature' => true,
            ],
            [
                'category' => 'Ensaladas',
                'name' => 'Spring Rolls',
                'description' => 'Fresh vegetables wrapped in rice paper with peanut dipping sauce',
                'suggested_price' => 8.99,
                'ingredients' => ['rice paper', 'lettuce', 'carrots', 'cucumber', 'peanut sauce'],
                'popularity_score' => 80,
            ],
            [
                'category' => 'Pizzas',
                'name' => 'Pad Thai Noodles',
                'description' => 'Traditional Thai stir-fried noodles with shrimp and peanuts',
                'suggested_price' => 16.99,
                'ingredients' => ['rice noodles', 'shrimp', 'bean sprouts', 'peanuts', 'tamarind sauce'],
                'popularity_score' => 95,
                'is_signature' => true,
            ],
            [
                'category' => 'Pizzas',
                'name' => 'Teriyaki Chicken Bowl',
                'description' => 'Grilled chicken with teriyaki glaze over steamed rice and vegetables',
                'suggested_price' => 15.99,
                'ingredients' => ['chicken', 'teriyaki sauce', 'rice', 'broccoli', 'carrots'],
                'popularity_score' => 90,
                'is_signature' => true,
            ],
            [
                'category' => 'Postres',
                'name' => 'Mango Sticky Rice',
                'description' => 'Sweet coconut sticky rice topped with fresh mango slices',
                'suggested_price' => 7.99,
                'ingredients' => ['sticky rice', 'coconut milk', 'mango', 'sesame seeds'],
                'popularity_score' => 75,
            ],
            [
                'category' => 'Bebidas',
                'name' => 'Thai Iced Tea',
                'description' => 'Traditional spiced tea with condensed milk served over ice',
                'suggested_price' => 4.99,
                'ingredients' => ['black tea', 'spices', 'condensed milk', 'ice'],
                'popularity_score' => 80,
            ],
        ];

        $this->createTemplateItems($asianTemplate->id, $asianItems, $categories);

        // 2. Café & Breakfast Template
        $cafeTemplate = MenuTemplate::create([
            'name' => 'Artisan Café & Brunch',
            'description' => 'Cozy café specializing in breakfast, brunch, and artisan coffee',
            'cuisine_type' => 'american',
            'restaurant_type' => 'cafe',
            'tags' => ['coffee', 'breakfast', 'brunch', 'pastries', 'cozy'],
            'is_active' => true,
            'is_featured' => false,
            'estimated_setup_cost' => 1800.00,
            'setup_notes' => 'Requires professional espresso machine and pastry display case.',
        ]);

        $cafeItems = [
            [
                'category' => 'Hamburguesas',
                'name' => 'Avocado Toast',
                'description' => 'Multigrain toast topped with smashed avocado, tomatoes, and feta',
                'suggested_price' => 12.99,
                'ingredients' => ['multigrain bread', 'avocado', 'tomatoes', 'feta cheese', 'olive oil'],
                'popularity_score' => 90,
                'is_signature' => true,
            ],
            [
                'category' => 'Hamburguesas',
                'name' => 'Classic Eggs Benedict',
                'description' => 'Poached eggs on English muffin with ham and hollandaise sauce',
                'suggested_price' => 14.99,
                'ingredients' => ['english muffin', 'eggs', 'ham', 'hollandaise sauce', 'paprika'],
                'popularity_score' => 85,
                'is_signature' => true,
            ],
            [
                'category' => 'Ensaladas',
                'name' => 'Greek Yogurt Parfait',
                'description' => 'Layered Greek yogurt with granola, berries, and honey',
                'suggested_price' => 8.99,
                'ingredients' => ['greek yogurt', 'granola', 'berries', 'honey', 'mint'],
                'popularity_score' => 80,
            ],
            [
                'category' => 'Postres',
                'name' => 'Chocolate Croissant',
                'description' => 'Buttery croissant filled with rich dark chocolate',
                'suggested_price' => 4.99,
                'ingredients' => ['croissant', 'dark chocolate', 'butter'],
                'popularity_score' => 85,
            ],
            [
                'category' => 'Bebidas',
                'name' => 'Artisan Cappuccino',
                'description' => 'Perfectly crafted cappuccino with latte art',
                'suggested_price' => 4.50,
                'ingredients' => ['espresso', 'steamed milk', 'milk foam'],
                'popularity_score' => 95,
                'is_signature' => true,
            ],
            [
                'category' => 'Bebidas',
                'name' => 'Fresh Orange Juice',
                'description' => 'Freshly squeezed orange juice served chilled',
                'suggested_price' => 5.99,
                'ingredients' => ['fresh oranges'],
                'popularity_score' => 70,
            ],
        ];

        $this->createTemplateItems($cafeTemplate->id, $cafeItems, $categories);

        // 3. Seafood Restaurant Template
        $seafoodTemplate = MenuTemplate::create([
            'name' => 'Ocean Fresh Seafood',
            'description' => 'Premium seafood restaurant featuring fresh daily catches',
            'cuisine_type' => 'seafood',
            'restaurant_type' => 'fine_dining',
            'tags' => ['fresh', 'premium', 'ocean', 'sustainable', 'grilled'],
            'is_active' => true,
            'is_featured' => true,
            'estimated_setup_cost' => 4000.00,
            'setup_notes' => 'Requires specialized seafood storage and preparation areas. Daily fresh fish delivery essential.',
        ]);

        $seafoodItems = [
            [
                'category' => 'Ensaladas',
                'name' => 'Shrimp Cocktail',
                'description' => 'Chilled jumbo shrimp served with cocktail sauce and lemon',
                'suggested_price' => 16.99,
                'ingredients' => ['jumbo shrimp', 'cocktail sauce', 'lemon', 'lettuce'],
                'popularity_score' => 85,
                'is_signature' => true,
            ],
            [
                'category' => 'Pizzas',
                'name' => 'Grilled Salmon',
                'description' => 'Atlantic salmon grilled to perfection with herb butter',
                'suggested_price' => 28.99,
                'ingredients' => ['atlantic salmon', 'herb butter', 'asparagus', 'lemon'],
                'popularity_score' => 95,
                'is_signature' => true,
            ],
            [
                'category' => 'Pizzas',
                'name' => 'Lobster Tail',
                'description' => 'Butter-poached lobster tail with garlic and herbs',
                'suggested_price' => 39.99,
                'ingredients' => ['lobster tail', 'butter', 'garlic', 'herbs', 'lemon'],
                'popularity_score' => 90,
                'is_signature' => true,
            ],
            [
                'category' => 'Pizzas',
                'name' => 'Fish & Chips',
                'description' => 'Beer-battered cod with crispy fries and tartar sauce',
                'suggested_price' => 18.99,
                'ingredients' => ['cod', 'beer batter', 'fries', 'tartar sauce', 'malt vinegar'],
                'popularity_score' => 80,
            ],
            [
                'category' => 'Ensaladas',
                'name' => 'Clam Chowder',
                'description' => 'Creamy New England style clam chowder with fresh herbs',
                'suggested_price' => 8.99,
                'ingredients' => ['clams', 'cream', 'potatoes', 'celery', 'herbs'],
                'popularity_score' => 85,
            ],
            [
                'category' => 'Postres',
                'name' => 'Key Lime Pie',
                'description' => 'Tangy key lime pie with graham cracker crust',
                'suggested_price' => 7.99,
                'ingredients' => ['key lime', 'graham crackers', 'cream', 'sugar'],
                'popularity_score' => 75,
            ],
        ];

        $this->createTemplateItems($seafoodTemplate->id, $seafoodItems, $categories);

        // 4. Indian Restaurant Template
        $indianTemplate = MenuTemplate::create([
            'name' => 'Authentic Indian Spice',
            'description' => 'Traditional Indian cuisine with authentic spices and flavors',
            'cuisine_type' => 'indian',
            'restaurant_type' => 'casual_dining',
            'tags' => ['spicy', 'authentic', 'curry', 'tandoor', 'vegetarian'],
            'is_active' => true,
            'is_featured' => false,
            'estimated_setup_cost' => 2800.00,
            'setup_notes' => 'Requires tandoor oven and extensive spice storage. Vegetarian preparation area recommended.',
        ]);

        $indianItems = [
            [
                'category' => 'Ensaladas',
                'name' => 'Samosas',
                'description' => 'Crispy pastries filled with spiced potatoes and peas',
                'suggested_price' => 6.99,
                'ingredients' => ['pastry', 'potatoes', 'peas', 'spices', 'chutney'],
                'popularity_score' => 90,
                'is_signature' => true,
            ],
            [
                'category' => 'Pizzas',
                'name' => 'Chicken Tikka Masala',
                'description' => 'Tender chicken in creamy tomato curry sauce',
                'suggested_price' => 17.99,
                'ingredients' => ['chicken', 'tomato sauce', 'cream', 'spices', 'rice'],
                'popularity_score' => 95,
                'is_signature' => true,
            ],
            [
                'category' => 'Pizzas',
                'name' => 'Palak Paneer',
                'description' => 'Fresh spinach curry with homemade cottage cheese',
                'suggested_price' => 15.99,
                'ingredients' => ['spinach', 'paneer', 'onions', 'spices', 'cream'],
                'popularity_score' => 85,
            ],
            [
                'category' => 'Hamburguesas',
                'name' => 'Garlic Naan',
                'description' => 'Fresh baked bread with garlic and herbs',
                'suggested_price' => 4.99,
                'ingredients' => ['flour', 'garlic', 'herbs', 'butter'],
                'popularity_score' => 90,
            ],
            [
                'category' => 'Pizzas',
                'name' => 'Biryani',
                'description' => 'Fragrant basmati rice with spiced chicken and saffron',
                'suggested_price' => 19.99,
                'ingredients' => ['basmati rice', 'chicken', 'saffron', 'spices', 'yogurt'],
                'popularity_score' => 85,
                'is_signature' => true,
            ],
            [
                'category' => 'Postres',
                'name' => 'Gulab Jamun',
                'description' => 'Sweet milk dumplings in cardamom syrup',
                'suggested_price' => 5.99,
                'ingredients' => ['milk powder', 'cardamom', 'sugar syrup', 'rosewater'],
                'popularity_score' => 80,
            ],
        ];

        $this->createTemplateItems($indianTemplate->id, $indianItems, $categories);

        // 5. Vegetarian/Vegan Template
        $veganTemplate = MenuTemplate::create([
            'name' => 'Green Garden Vegan',
            'description' => 'Plant-based restaurant focusing on healthy and sustainable cuisine',
            'cuisine_type' => 'vegetarian',
            'restaurant_type' => 'casual_dining',
            'tags' => ['vegan', 'healthy', 'organic', 'sustainable', 'fresh'],
            'is_active' => true,
            'is_featured' => false,
            'estimated_setup_cost' => 2200.00,
            'setup_notes' => 'Requires dedicated prep areas to ensure no cross-contamination. Organic supplier relationships important.',
        ]);

        $veganItems = [
            [
                'category' => 'Ensaladas',
                'name' => 'Rainbow Buddha Bowl',
                'description' => 'Colorful mix of quinoa, roasted vegetables, and tahini dressing',
                'suggested_price' => 14.99,
                'ingredients' => ['quinoa', 'roasted vegetables', 'tahini', 'seeds', 'greens'],
                'popularity_score' => 90,
                'is_signature' => true,
            ],
            [
                'category' => 'Hamburguesas',
                'name' => 'Beyond Burger',
                'description' => 'Plant-based burger with vegan cheese and avocado',
                'suggested_price' => 16.99,
                'ingredients' => ['plant patty', 'vegan cheese', 'avocado', 'lettuce', 'vegan mayo'],
                'popularity_score' => 85,
                'is_signature' => true,
            ],
            [
                'category' => 'Pizzas',
                'name' => 'Mushroom Risotto',
                'description' => 'Creamy cashew-based risotto with wild mushrooms',
                'suggested_price' => 18.99,
                'ingredients' => ['arborio rice', 'cashew cream', 'wild mushrooms', 'nutritional yeast'],
                'popularity_score' => 80,
            ],
            [
                'category' => 'Ensaladas',
                'name' => 'Kale Caesar Salad',
                'description' => 'Massaged kale with cashew caesar dressing and hemp hearts',
                'suggested_price' => 12.99,
                'ingredients' => ['kale', 'cashew dressing', 'hemp hearts', 'nutritional yeast'],
                'popularity_score' => 85,
            ],
            [
                'category' => 'Postres',
                'name' => 'Chocolate Avocado Mousse',
                'description' => 'Rich chocolate mousse made with avocado and dates',
                'suggested_price' => 7.99,
                'ingredients' => ['avocado', 'cacao', 'dates', 'coconut cream', 'vanilla'],
                'popularity_score' => 75,
            ],
            [
                'category' => 'Bebidas',
                'name' => 'Green Smoothie',
                'description' => 'Spinach, banana, mango and coconut water blend',
                'suggested_price' => 7.99,
                'ingredients' => ['spinach', 'banana', 'mango', 'coconut water', 'chia seeds'],
                'popularity_score' => 80,
            ],
        ];

        $this->createTemplateItems($veganTemplate->id, $veganItems, $categories);

        // 6. Mediterranean Template
        $mediterraneanTemplate = MenuTemplate::create([
            'name' => 'Mediterranean Coast',
            'description' => 'Fresh Mediterranean cuisine with olive oils, herbs, and grilled specialties',
            'cuisine_type' => 'mediterranean',
            'restaurant_type' => 'casual_dining',
            'tags' => ['olive oil', 'herbs', 'grilled', 'healthy', 'fresh'],
            'is_active' => true,
            'is_featured' => true,
            'estimated_setup_cost' => 2600.00,
            'setup_notes' => 'Requires quality olive oil suppliers and herb garden. Grill station essential.',
        ]);

        $mediterraneanItems = [
            [
                'category' => 'Ensaladas',
                'name' => 'Hummus Trio',
                'description' => 'Three varieties of hummus with warm pita bread',
                'suggested_price' => 11.99,
                'ingredients' => ['chickpeas', 'tahini', 'olive oil', 'pita bread', 'spices'],
                'popularity_score' => 85,
                'is_signature' => true,
            ],
            [
                'category' => 'Ensaladas',
                'name' => 'Greek Village Salad',
                'description' => 'Traditional Greek salad with feta, olives, and olive oil',
                'suggested_price' => 13.99,
                'ingredients' => ['tomatoes', 'cucumber', 'feta', 'olives', 'olive oil'],
                'popularity_score' => 90,
                'is_signature' => true,
            ],
            [
                'category' => 'Pizzas',
                'name' => 'Grilled Lamb Souvlaki',
                'description' => 'Marinated lamb skewers with tzatziki and rice',
                'suggested_price' => 22.99,
                'ingredients' => ['lamb', 'tzatziki', 'rice', 'vegetables', 'herbs'],
                'popularity_score' => 85,
                'is_signature' => true,
            ],
            [
                'category' => 'Pizzas',
                'name' => 'Stuffed Grape Leaves',
                'description' => 'Rice and herb stuffed grape leaves with lemon',
                'suggested_price' => 14.99,
                'ingredients' => ['grape leaves', 'rice', 'herbs', 'pine nuts', 'lemon'],
                'popularity_score' => 75,
            ],
            [
                'category' => 'Postres',
                'name' => 'Baklava',
                'description' => 'Layers of phyllo pastry with nuts and honey',
                'suggested_price' => 6.99,
                'ingredients' => ['phyllo pastry', 'nuts', 'honey', 'cinnamon'],
                'popularity_score' => 80,
            ],
            [
                'category' => 'Bebidas',
                'name' => 'Greek Coffee',
                'description' => 'Traditional strong coffee served with Turkish delight',
                'suggested_price' => 4.99,
                'ingredients' => ['coffee', 'sugar'],
                'popularity_score' => 70,
            ],
        ];

        $this->createTemplateItems($mediterraneanTemplate->id, $mediterraneanItems, $categories);
    }

    private function createTemplateItems($templateId, $items, $categories)
    {
        foreach ($items as $item) {
            $categoryName = $item['category'];
            $category = $categories->get($categoryName);
            
            if ($category) {
                MenuTemplateItem::create([
                    'menu_template_id' => $templateId,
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
    }
}
