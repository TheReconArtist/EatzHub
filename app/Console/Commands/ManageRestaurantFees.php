<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Restaurant;
use App\Models\FeeSetting;
use App\Models\RestaurantFeeSetting;
use Illuminate\Support\Facades\Auth;

class ManageRestaurantFees extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'fees:manage 
                            {action : Action to perform (list, assign, remove, show, create-fee)}
                            {--restaurant= : Restaurant ID or name}
                            {--fee= : Fee ID or key}
                            {--value= : Custom value for the fee}
                            {--all : Apply to all restaurants}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Manage restaurant fees - assign, remove, list, and create fees';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $action = $this->argument('action');

        switch ($action) {
            case 'list':
                $this->listFees();
                break;
            case 'assign':
                $this->assignFee();
                break;
            case 'remove':
                $this->removeFee();
                break;
            case 'show':
                $this->showRestaurantFees();
                break;
            case 'create-fee':
                $this->createFee();
                break;
            default:
                $this->error("Unknown action: $action");
                $this->info("Available actions: list, assign, remove, show, create-fee");
        }
    }

    /**
     * List all available fees
     */
    private function listFees()
    {
        $fees = FeeSetting::orderBy('sort_order')->get();
        
        $this->info('Available Fees:');
        $this->table(
            ['ID', 'Key', 'Name', 'Type', 'Value', 'Active', 'Delivery', 'Pickup'],
            $fees->map(function ($fee) {
                return [
                    $fee->id,
                    $fee->key,
                    $fee->name,
                    $fee->type,
                    $fee->type === 'percentage' ? $fee->value . '%' : '$' . $fee->value,
                    $fee->is_active ? '✓' : '✗',
                    $fee->applies_to_delivery ? '✓' : '✗',
                    $fee->applies_to_pickup ? '✓' : '✗',
                ];
            })
        );
    }

    /**
     * Assign fee to restaurant
     */
    private function assignFee()
    {
        $restaurant = $this->getRestaurant();
        $fee = $this->getFee();
        
        if (!$restaurant || !$fee) {
            return;
        }

        // Check if already assigned
        $existing = RestaurantFeeSetting::where('restaurant_id', $restaurant->id)
            ->where('fee_setting_id', $fee->id)
            ->first();

        if ($existing) {
            $this->error("Fee '{$fee->name}' is already assigned to restaurant '{$restaurant->name}'");
            return;
        }

        $customValue = $this->option('value');
        
        $assignment = RestaurantFeeSetting::create([
            'restaurant_id' => $restaurant->id,
            'fee_setting_id' => $fee->id,
            'custom_value' => $customValue,
            'assigned_by' => 1, // Admin user
            'assigned_at' => now(),
            'is_active' => true,
        ]);

        $valueText = $customValue ? 
            ($fee->type === 'percentage' ? $customValue . '%' : '$' . $customValue) : 
            'default value';

        $this->info("✓ Fee '{$fee->name}' assigned to restaurant '{$restaurant->name}' with {$valueText}");
    }

    /**
     * Remove fee from restaurant
     */
    private function removeFee()
    {
        $restaurant = $this->getRestaurant();
        $fee = $this->getFee();
        
        if (!$restaurant || !$fee) {
            return;
        }

        $assignment = RestaurantFeeSetting::where('restaurant_id', $restaurant->id)
            ->where('fee_setting_id', $fee->id)
            ->first();

        if (!$assignment) {
            $this->error("Fee '{$fee->name}' is not assigned to restaurant '{$restaurant->name}'");
            return;
        }

        $assignment->delete();
        $this->info("✓ Fee '{$fee->name}' removed from restaurant '{$restaurant->name}'");
    }

    /**
     * Show restaurant fees
     */
    private function showRestaurantFees()
    {
        $restaurant = $this->getRestaurant();
        
        if (!$restaurant) {
            return;
        }

        $assignments = $restaurant->feeSettings()->with('feeSetting')->get();
        
        $this->info("Fees for restaurant: {$restaurant->name}");
        
        if ($assignments->isEmpty()) {
            $this->warn("No custom fees assigned. Using global fee settings.");
            return;
        }

        $this->table(
            ['Fee Name', 'Type', 'Default Value', 'Custom Value', 'Effective Value', 'Active'],
            $assignments->map(function ($assignment) {
                $fee = $assignment->feeSetting;
                return [
                    $fee->name,
                    $fee->type,
                    $fee->type === 'percentage' ? $fee->value . '%' : '$' . $fee->value,
                    $assignment->custom_value ? 
                        ($fee->type === 'percentage' ? $assignment->custom_value . '%' : '$' . $assignment->custom_value) : 
                        'N/A',
                    $fee->type === 'percentage' ? $assignment->effective_value . '%' : '$' . $assignment->effective_value,
                    $assignment->is_active ? '✓' : '✗',
                ];
            })
        );

        // Show preview calculation
        $this->info("\nPreview calculation for $35.00 delivery order:");
        $calculation = $restaurant->calculateOrderFees(35.00, 'delivery');
        
        foreach ($calculation['fees'] as $fee) {
            $this->line("  {$fee['name']}: $" . number_format($fee['amount'], 2));
        }
        $this->line("  Total: $" . number_format($calculation['total'], 2));
    }

    /**
     * Create a new fee setting
     */
    private function createFee()
    {
        $key = $this->ask('Enter fee key (unique identifier)');
        $name = $this->ask('Enter fee name');
        $description = $this->ask('Enter fee description');
        $type = $this->choice('Select fee type', ['percentage', 'fixed'], 'percentage');
        $value = $this->ask('Enter fee value');
        $appliesDelivery = $this->confirm('Applies to delivery orders?', true);
        $appliesPickup = $this->confirm('Applies to pickup orders?', true);
        $isActive = $this->confirm('Activate immediately?', true);

        try {
            $fee = FeeSetting::create([
                'key' => $key,
                'name' => $name,
                'description' => $description,
                'type' => $type,
                'value' => $value,
                'is_active' => $isActive,
                'applies_to_delivery' => $appliesDelivery,
                'applies_to_pickup' => $appliesPickup,
                'sort_order' => FeeSetting::max('sort_order') + 1,
            ]);

            $this->info("✓ Fee '{$fee->name}' created successfully with ID: {$fee->id}");
        } catch (\Exception $e) {
            $this->error("Error creating fee: " . $e->getMessage());
        }
    }

    /**
     * Get restaurant by ID or name
     */
    private function getRestaurant()
    {
        $restaurantInput = $this->option('restaurant');
        
        if (!$restaurantInput) {
            $restaurantInput = $this->ask('Enter restaurant ID or name');
        }

        // Try to find by ID first
        if (is_numeric($restaurantInput)) {
            $restaurant = Restaurant::find($restaurantInput);
            if ($restaurant) {
                return $restaurant;
            }
        }

        // Try to find by name
        $restaurant = Restaurant::where('name', 'LIKE', "%{$restaurantInput}%")->first();
        
        if (!$restaurant) {
            $this->error("Restaurant not found: {$restaurantInput}");
            
            // Show available restaurants
            $restaurants = Restaurant::take(10)->get(['id', 'name']);
            if ($restaurants->count() > 0) {
                $this->info("Available restaurants:");
                foreach ($restaurants as $r) {
                    $this->line("  {$r->id}: {$r->name}");
                }
            }
            return null;
        }

        return $restaurant;
    }

    /**
     * Get fee by ID or key
     */
    private function getFee()
    {
        $feeInput = $this->option('fee');
        
        if (!$feeInput) {
            $feeInput = $this->ask('Enter fee ID or key');
        }

        // Try to find by ID first
        if (is_numeric($feeInput)) {
            $fee = FeeSetting::find($feeInput);
            if ($fee) {
                return $fee;
            }
        }

        // Try to find by key
        $fee = FeeSetting::where('key', $feeInput)->first();
        
        if (!$fee) {
            $this->error("Fee not found: {$feeInput}");
            
            // Show available fees
            $fees = FeeSetting::take(10)->get(['id', 'key', 'name']);
            if ($fees->count() > 0) {
                $this->info("Available fees:");
                foreach ($fees as $f) {
                    $this->line("  {$f->id}: {$f->key} ({$f->name})");
                }
            }
            return null;
        }

        return $fee;
    }
}
