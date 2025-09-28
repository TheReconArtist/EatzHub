<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;

class RemoveLanguageSwitcher extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:remove-language-switcher';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Remove language switcher from header and set English as default language';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $headerPath = resource_path('views/partials/header.blade.php');
        
        if (File::exists($headerPath)) {
            $content = File::get($headerPath);
            
            // Remove language switcher section
            $pattern = '/<!-- Language Switcher -->.*?<\/div>/s';
            $newContent = preg_replace($pattern, '', $content);
            
            // Change comments to English
            $newContent = str_replace('<!-- Navegación izquierda', '<!-- Left navigation', $newContent);
            $newContent = str_replace('<!-- Logo Centrado', '<!-- Centered Logo', $newContent);
            $newContent = str_replace('<!-- Navegación derecha', '<!-- Right navigation', $newContent);
            
            // Update comment for cart calculation
            $newContent = str_replace('// Calcular total del carrito', '// Calculate cart total', $newContent);
            
            // Update comment for geolocation
            $newContent = str_replace('// Aquí iría una llamada a un servicio de geolocalización', '// Here would be a call to a geolocation service', $newContent);
            
            // Update input comments
            $newContent = str_replace('// Para el input de escritorio', '// For desktop input', $newContent);
            $newContent = str_replace('// Para el input móvil', '// For mobile input', $newContent);
            
            // Save the modified content
            File::put($headerPath, $newContent);
            
            $this->info('Language switcher has been removed from header.blade.php');
        } else {
            $this->error('Header file not found');
        }
    }
}
