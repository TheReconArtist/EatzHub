<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\RestaurantType;
use App\Models\CuisineOrigin;
use App\Models\CuisineType;
use App\Models\State;
use App\Models\City;

class FilterManagementSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $this->seedRestaurantTypes();
        $this->seedCuisineOrigins();
        $this->seedCuisineTypes();
        $this->seedStates();
        $this->seedCities();
    }

    private function seedRestaurantTypes()
    {
        $types = [
            ['name' => 'Fast Food', 'description' => 'Quick service restaurants with fast preparation times', 'sort_order' => 1],
            ['name' => 'Fine Dining', 'description' => 'Upscale restaurants with high-quality service and cuisine', 'sort_order' => 2],
            ['name' => 'Casual Dining', 'description' => 'Relaxed dining experience with table service', 'sort_order' => 3],
            ['name' => 'Café', 'description' => 'Coffee shops and light meal establishments', 'sort_order' => 4],
            ['name' => 'Buffet', 'description' => 'Self-service style dining with multiple options', 'sort_order' => 5],
            ['name' => 'Food Truck', 'description' => 'Mobile food service vendors', 'sort_order' => 6],
            ['name' => 'Bakery', 'description' => 'Specialized in baked goods and pastries', 'sort_order' => 7],
            ['name' => 'Bar & Grill', 'description' => 'Combination of bar and restaurant services', 'sort_order' => 8],
            ['name' => 'Family Restaurant', 'description' => 'Family-friendly dining establishments', 'sort_order' => 9],
            ['name' => 'Pizzeria', 'description' => 'Specialized pizza restaurants', 'sort_order' => 10],
            ['name' => 'Steakhouse', 'description' => 'Restaurants specializing in steak and grilled meats', 'sort_order' => 11],
            ['name' => 'Seafood Restaurant', 'description' => 'Specialized in seafood and fish dishes', 'sort_order' => 12],
            ['name' => 'Ethnic Restaurant', 'description' => 'Restaurants serving specific cultural cuisines', 'sort_order' => 13],
            ['name' => 'Chain Restaurant', 'description' => 'Part of a restaurant chain or network', 'sort_order' => 14],
        ];

        foreach ($types as $type) {
            RestaurantType::firstOrCreate(['name' => $type['name']], $type);
        }
    }

    private function seedCuisineOrigins()
    {
        $origins = [
            ['name' => 'USA', 'country_code' => 'US', 'flag_emoji' => '🇺🇸', 'sort_order' => 1],
            ['name' => 'Italy', 'country_code' => 'IT', 'flag_emoji' => '🇮🇹', 'sort_order' => 2],
            ['name' => 'Mexico', 'country_code' => 'MX', 'flag_emoji' => '🇲🇽', 'sort_order' => 3],
            ['name' => 'China', 'country_code' => 'CN', 'flag_emoji' => '🇨🇳', 'sort_order' => 4],
            ['name' => 'Japan', 'country_code' => 'JP', 'flag_emoji' => '🇯🇵', 'sort_order' => 5],
            ['name' => 'India', 'country_code' => 'IN', 'flag_emoji' => '🇮🇳', 'sort_order' => 6],
            ['name' => 'France', 'country_code' => 'FR', 'flag_emoji' => '🇫🇷', 'sort_order' => 7],
            ['name' => 'Spain', 'country_code' => 'ES', 'flag_emoji' => '🇪��', 'sort_order' => 8],
            ['name' => 'Thailand', 'country_code' => 'TH', 'flag_emoji' => '🇹🇭', 'sort_order' => 9],
            ['name' => 'Vietnam', 'country_code' => 'VN', 'flag_emoji' => '🇻🇳', 'sort_order' => 10],
            ['name' => 'Greece', 'country_code' => 'GR', 'flag_emoji' => '🇬🇷', 'sort_order' => 11],
            ['name' => 'Turkey', 'country_code' => 'TR', 'flag_emoji' => '🇹🇷', 'sort_order' => 12],
            ['name' => 'Lebanon', 'country_code' => 'LB', 'flag_emoji' => '🇱🇧', 'sort_order' => 13],
            ['name' => 'Korea', 'country_code' => 'KR', 'flag_emoji' => '🇰🇷', 'sort_order' => 14],
            ['name' => 'Germany', 'country_code' => 'DE', 'flag_emoji' => '🇩🇪', 'sort_order' => 15],
            ['name' => 'Brazil', 'country_code' => 'BR', 'flag_emoji' => '🇧🇷', 'sort_order' => 16],
            ['name' => 'Argentina', 'country_code' => 'AR', 'flag_emoji' => '🇦🇷', 'sort_order' => 17],
            ['name' => 'Ethiopia', 'country_code' => 'ET', 'flag_emoji' => '🇪🇹', 'sort_order' => 18],
        ];

        foreach ($origins as $origin) {
            CuisineOrigin::firstOrCreate(['name' => $origin['name']], $origin);
        }
    }

    private function seedCuisineTypes()
    {
        $cuisineTypes = [
            ['name' => 'Pizza', 'color' => '#FF6B6B', 'sort_order' => 1],
            ['name' => 'Burger', 'color' => '#4ECDC4', 'sort_order' => 2],
            ['name' => 'Sushi', 'color' => '#45B7D1', 'sort_order' => 3],
            ['name' => 'Pasta', 'color' => '#96CEB4', 'sort_order' => 4],
            ['name' => 'Tacos', 'color' => '#FECA57', 'sort_order' => 5],
            ['name' => 'BBQ', 'color' => '#FF9FF3', 'sort_order' => 6],
            ['name' => 'Seafood', 'color' => '#54A0FF', 'sort_order' => 7],
            ['name' => 'Vegetarian', 'color' => '#5F27CD', 'sort_order' => 8],
            ['name' => 'Vegan', 'color' => '#00D2D3', 'sort_order' => 9],
            ['name' => 'Steakhouse', 'color' => '#FF6348', 'sort_order' => 10],
            ['name' => 'Asian', 'color' => '#2ED573', 'sort_order' => 11],
            ['name' => 'Mediterranean', 'color' => '#FFA502', 'sort_order' => 12],
            ['name' => 'Indian', 'color' => '#FF7675', 'sort_order' => 13],
            ['name' => 'Thai', 'color' => '#6C5CE7', 'sort_order' => 14],
            ['name' => 'Chinese', 'color' => '#A29BFE', 'sort_order' => 15],
            ['name' => 'Mexican', 'color' => '#FD79A8', 'sort_order' => 16],
            ['name' => 'Italian', 'color' => '#FDCB6E', 'sort_order' => 17],
            ['name' => 'French', 'color' => '#E84393', 'sort_order' => 18],
            ['name' => 'American', 'color' => '#0984E3', 'sort_order' => 19],
            ['name' => 'Breakfast', 'color' => '#E17055', 'sort_order' => 20],
            ['name' => 'Desserts', 'color' => '#F8B500', 'sort_order' => 21],
            ['name' => 'Coffee', 'color' => '#6F4E37', 'sort_order' => 22],
            ['name' => 'Healthy', 'color' => '#00B894', 'sort_order' => 23],
        ];

        foreach ($cuisineTypes as $type) {
            CuisineType::firstOrCreate(['name' => $type['name']], $type);
        }
    }

    private function seedStates()
    {
        $states = [
            ['name' => 'Alabama', 'code' => 'AL', 'sort_order' => 1],
            ['name' => 'Alaska', 'code' => 'AK', 'sort_order' => 2],
            ['name' => 'Arizona', 'code' => 'AZ', 'sort_order' => 3],
            ['name' => 'Arkansas', 'code' => 'AR', 'sort_order' => 4],
            ['name' => 'California', 'code' => 'CA', 'sort_order' => 5],
            ['name' => 'Colorado', 'code' => 'CO', 'sort_order' => 6],
            ['name' => 'Connecticut', 'code' => 'CT', 'sort_order' => 7],
            ['name' => 'Delaware', 'code' => 'DE', 'sort_order' => 8],
            ['name' => 'Florida', 'code' => 'FL', 'sort_order' => 9],
            ['name' => 'Georgia', 'code' => 'GA', 'sort_order' => 10],
            ['name' => 'Hawaii', 'code' => 'HI', 'sort_order' => 11],
            ['name' => 'Idaho', 'code' => 'ID', 'sort_order' => 12],
            ['name' => 'Illinois', 'code' => 'IL', 'sort_order' => 13],
            ['name' => 'Indiana', 'code' => 'IN', 'sort_order' => 14],
            ['name' => 'Iowa', 'code' => 'IA', 'sort_order' => 15],
            ['name' => 'Kansas', 'code' => 'KS', 'sort_order' => 16],
            ['name' => 'Kentucky', 'code' => 'KY', 'sort_order' => 17],
            ['name' => 'Louisiana', 'code' => 'LA', 'sort_order' => 18],
            ['name' => 'Maine', 'code' => 'ME', 'sort_order' => 19],
            ['name' => 'Maryland', 'code' => 'MD', 'sort_order' => 20],
            ['name' => 'Massachusetts', 'code' => 'MA', 'sort_order' => 21],
            ['name' => 'Michigan', 'code' => 'MI', 'sort_order' => 22],
            ['name' => 'Minnesota', 'code' => 'MN', 'sort_order' => 23],
            ['name' => 'Mississippi', 'code' => 'MS', 'sort_order' => 24],
            ['name' => 'Missouri', 'code' => 'MO', 'sort_order' => 25],
            ['name' => 'Montana', 'code' => 'MT', 'sort_order' => 26],
            ['name' => 'Nebraska', 'code' => 'NE', 'sort_order' => 27],
            ['name' => 'Nevada', 'code' => 'NV', 'sort_order' => 28],
            ['name' => 'New Hampshire', 'code' => 'NH', 'sort_order' => 29],
            ['name' => 'New Jersey', 'code' => 'NJ', 'sort_order' => 30],
            ['name' => 'New Mexico', 'code' => 'NM', 'sort_order' => 31],
            ['name' => 'New York', 'code' => 'NY', 'sort_order' => 32],
            ['name' => 'North Carolina', 'code' => 'NC', 'sort_order' => 33],
            ['name' => 'North Dakota', 'code' => 'ND', 'sort_order' => 34],
            ['name' => 'Ohio', 'code' => 'OH', 'sort_order' => 35],
            ['name' => 'Oklahoma', 'code' => 'OK', 'sort_order' => 36],
            ['name' => 'Oregon', 'code' => 'OR', 'sort_order' => 37],
            ['name' => 'Pennsylvania', 'code' => 'PA', 'sort_order' => 38],
            ['name' => 'Rhode Island', 'code' => 'RI', 'sort_order' => 39],
            ['name' => 'South Carolina', 'code' => 'SC', 'sort_order' => 40],
            ['name' => 'South Dakota', 'code' => 'SD', 'sort_order' => 41],
            ['name' => 'Tennessee', 'code' => 'TN', 'sort_order' => 42],
            ['name' => 'Texas', 'code' => 'TX', 'sort_order' => 43],
            ['name' => 'Utah', 'code' => 'UT', 'sort_order' => 44],
            ['name' => 'Vermont', 'code' => 'VT', 'sort_order' => 45],
            ['name' => 'Virginia', 'code' => 'VA', 'sort_order' => 46],
            ['name' => 'Washington', 'code' => 'WA', 'sort_order' => 47],
            ['name' => 'West Virginia', 'code' => 'WV', 'sort_order' => 48],
            ['name' => 'Wisconsin', 'code' => 'WI', 'sort_order' => 49],
            ['name' => 'Wyoming', 'code' => 'WY', 'sort_order' => 50],
        ];

        foreach ($states as $state) {
            State::firstOrCreate(['name' => $state['name']], $state);
        }
    }

    private function seedCities()
    {
        // Get Florida state for our initial cities
        $florida = State::where('name', 'Florida')->first();
        
        if ($florida) {
            $cities = [
                ['name' => 'West Palm Beach', 'state_id' => $florida->id, 'zip_code' => '33415', 'sort_order' => 1],
                ['name' => 'Miami', 'state_id' => $florida->id, 'zip_code' => '33101', 'sort_order' => 2],
                ['name' => 'Orlando', 'state_id' => $florida->id, 'zip_code' => '32801', 'sort_order' => 3],
                ['name' => 'Tampa', 'state_id' => $florida->id, 'zip_code' => '33601', 'sort_order' => 4],
                ['name' => 'Jacksonville', 'state_id' => $florida->id, 'zip_code' => '32201', 'sort_order' => 5],
                ['name' => 'Fort Lauderdale', 'state_id' => $florida->id, 'zip_code' => '33301', 'sort_order' => 6],
                ['name' => 'Tallahassee', 'state_id' => $florida->id, 'zip_code' => '32301', 'sort_order' => 7],
                ['name' => 'St. Petersburg', 'state_id' => $florida->id, 'zip_code' => '33701', 'sort_order' => 8],
                ['name' => 'Gainesville', 'state_id' => $florida->id, 'zip_code' => '32601', 'sort_order' => 9],
                ['name' => 'Key West', 'state_id' => $florida->id, 'zip_code' => '33040', 'sort_order' => 10],
            ];

            foreach ($cities as $city) {
                City::firstOrCreate(
                    ['name' => $city['name'], 'state_id' => $city['state_id']], 
                    $city
                );
            }
        }
    }
}
