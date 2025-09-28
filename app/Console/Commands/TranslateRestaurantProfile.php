<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;

class TranslateRestaurantProfile extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'translate:restaurant-profile';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Translate restaurant profile page from Spanish to English';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('Starting translation of restaurant profile page...');

        $filePath = resource_path('views/restaurant/profile.blade.php');
        
        if (!File::exists($filePath)) {
            $this->error("File not found: {$filePath}");
            return;
        }
        
        $content = File::get($filePath);
        
        // Replace Spanish texts with English translations
        $translations = [
            'Mi Perfil' => 'My Profile',
            'Información de Usuario' => 'User Information',
            'Aquí puede actualizar su información personal y contraseña:' => 'Here you can update your personal information and password:',
            'Su nombre y correo electrónico se utilizan para iniciar sesión' => 'Your name and email are used to log in',
            'Puede cambiar su contraseña si lo desea' => 'You can change your password if you wish',
            'La información del restaurante se configura en la sección de Configuración General' => 'Restaurant information is configured in the General Settings section',
            'Información Básica' => 'Basic Information',
            'Nombre' => 'Name',
            'Correo Electrónico' => 'Email',
            'Cambiar Contraseña' => 'Change Password',
            'Contraseña Actual' => 'Current Password',
            'Déjelo en blanco si no desea cambiar su contraseña.' => 'Leave blank if you don\'t want to change your password.',
            'Nueva Contraseña' => 'New Password',
            'Confirmar Nueva Contraseña' => 'Confirm New Password',
            'Para cambiar la información de su restaurante (nombre, dirección, logo, etc.), vaya a la sección de' => 'To change your restaurant information (name, address, logo, etc.), go to the',
            'Configuración General' => 'General Settings',
            'Guardar Cambios' => 'Save Changes',
        ];
        
        foreach ($translations as $spanish => $english) {
            $content = str_replace($spanish, $english, $content);
        }
        
        File::put($filePath, $content);
        $this->info("Restaurant profile page translated successfully.");
    }
} 