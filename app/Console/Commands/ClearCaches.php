<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;

class ClearCaches extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'cache:clear-all';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Limpiar todas las cachés del sistema';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->call('cache:clear');
        $this->info('✓ Cache cleared');
        
        $this->call('config:clear');
        $this->info('✓ Config cache cleared');
        
        $this->call('route:clear');
        $this->info('✓ Route cache cleared');
        
        $this->call('view:clear');
        $this->info('✓ View cache cleared');
        
        $this->call('optimize:clear');
        $this->info('✓ Optimized classes cleared');
        
        $this->info('All caches cleared successfully!');
        
        return Command::SUCCESS;
    }
}
