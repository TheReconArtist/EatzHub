<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Artisan;

class SeedRestaurants extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'seed:restaurants';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Run seeders to create additional restaurants and their users';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('Starting the process of creating additional restaurants...');
        
        // Execute seeders in the correct order
        $this->info('Copying restaurant images...');
        Artisan::call('db:seed', ['--class' => 'RestaurantImagesSeeder']);
        $this->info(Artisan::output());
        
        $this->info('Creating users for restaurants...');
        Artisan::call('db:seed', ['--class' => 'RestaurantUserSeeder']);
        $this->info(Artisan::output());
        
        $this->info('Creating additional restaurants...');
        Artisan::call('db:seed', ['--class' => 'NewRestaurantSeeder']);
        $this->info(Artisan::output());
        
        $this->info('Marking some restaurants as featured...');
        Artisan::call('db:seed', ['--class' => 'FeaturedRestaurantSeeder']);
        $this->info(Artisan::output());
        
        $this->info('Process completed! 12 additional restaurants with their respective users have been created and some have been marked as featured.');
        
        return Command::SUCCESS;
    }
} 