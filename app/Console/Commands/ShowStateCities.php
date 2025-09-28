<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\State;
use App\Models\City;

class ShowStateCities extends Command
{
    protected $signature = 'show:cities {state? : State name or ID}';
    protected $description = 'Show cities for a specific state or all states';

    public function handle()
    {
        $stateInput = $this->argument('state');
        
        if ($stateInput) {
            // Show cities for specific state
            $state = is_numeric($stateInput) 
                ? State::find($stateInput)
                : State::where('name', 'like', '%' . $stateInput . '%')->first();
                
            if (!$state) {
                $this->error("State not found: {$stateInput}");
                return 1;
            }
            
            $cities = $state->cities()->orderBy('name')->get();
            
            $this->info("Cities in {$state->name} (ID: {$state->id}):");
            $this->line(str_repeat('=', 50));
            
            if ($cities->count() > 0) {
                foreach ($cities as $city) {
                    $this->line("• {$city->name} (ID: {$city->id})");
                }
                $this->info("\nTotal: {$cities->count()} cities");
            } else {
                $this->warn("No cities found for {$state->name}");
            }
        } else {
            // Show summary for all states
            $states = State::withCount('cities')->orderBy('name')->get();
            
            $this->info("All States with City Counts:");
            $this->line(str_repeat('=', 60));
            
            $totalCities = 0;
            foreach ($states as $state) {
                $this->line(sprintf("%-20s (ID: %2d): %2d cities", 
                    $state->name, $state->id, $state->cities_count));
                $totalCities += $state->cities_count;
            }
            
            $this->info("\nSummary:");
            $this->line("Total States: {$states->count()}");
            $this->line("Total Cities: {$totalCities}");
            $this->line("Average Cities per State: " . round($totalCities / $states->count(), 2));
        }
        
        return 0;
    }
} 