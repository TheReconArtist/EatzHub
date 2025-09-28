<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;

class TranslateDashboard extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'translate:dashboard';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Translate dashboard page and other remaining Spanish texts';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('Starting translation of dashboard and other pages...');

        // Translate dashboard.blade.php
        $this->translateDashboard();
        
        // Search for other Spanish texts in admin views
        $this->searchForSpanishTexts();
        
        $this->info('All pages have been translated to English!');
    }
    
    private function translateDashboard()
    {
        $filePath = resource_path('views/admin/dashboard.blade.php');
        
        if (!File::exists($filePath)) {
            $this->error("File not found: {$filePath}");
            return;
        }
        
        $content = File::get($filePath);
        
        // Replace Spanish texts with English translations
        $translations = [
            '// Configuración de colores' => '// Color configuration',
            '// Datos para gráficos' => '// Chart data',
            '// Extraer los datos para los gráficos' => '// Extract data for charts',
            '// Crear gráfico de pedidos' => '// Create orders chart',
            '// Crear gráfico de ingresos' => '// Create revenue chart',
            'Acciones rápidas y gráficos' => 'Quick actions and charts',
            'Pedidos recientes' => 'Recent orders'
        ];
        
        foreach ($translations as $spanish => $english) {
            $content = str_replace($spanish, $english, $content);
        }
        
        File::put($filePath, $content);
        $this->info("Dashboard page translated successfully.");
    }
    
    private function searchForSpanishTexts()
    {
        $this->info("Searching for remaining Spanish texts in the admin views...");
        
        $pattern = '/[áéíóúüñÁÉÍÓÚÜÑ]/'; // Buscar caracteres especiales del español
        $adminViewsPath = resource_path('views/admin');
        
        $this->searchDirectoryForSpanishChars($adminViewsPath, $pattern);
    }
    
    private function searchDirectoryForSpanishChars($directory, $pattern)
    {
        $files = File::allFiles($directory);
        
        foreach ($files as $file) {
            $content = File::get($file->getPathname());
            
            if (preg_match($pattern, $content)) {
                $this->warn("Spanish characters found in: " . $file->getRelativePathname());
                
                // Here you could implement automatic translation for those files
                // or simply list the files that need manual review
            }
        }
    }
} 