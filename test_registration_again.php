<?php

require_once 'vendor/autoload.php';

// Cargar variables de entorno
$app = require_once 'bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\User;
use App\Models\Restaurant;
use App\Events\RestaurantRegistered;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;

echo "=== PRUEBA DE REGISTRO DE RESTAURANTE DESPUÉS DE 4+ HORAS ===\n";
echo "Fecha/Hora: " . now() . "\n\n";

// Generar email único con timestamp
$timestamp = now()->format('YmdHis');
$testEmail = "test.restaurant.{$timestamp}@gmail.com";

echo "📧 Email de prueba: {$testEmail}\n\n";

try {
    echo "1️⃣ Creando usuario...\n";
    
    $user = User::create([
        'name' => "Test Restaurant {$timestamp}",
        'email' => $testEmail,
        'password' => Hash::make('password123'),
        'role' => 'restaurant_owner',
        'email_verified_at' => now(),
    ]);
    
    echo "✅ Usuario creado - ID: {$user->id}\n";
    
    echo "2️⃣ Creando restaurante...\n";
    
    $restaurant = Restaurant::create([
        'user_id' => $user->id,
        'name' => "Restaurante Test {$timestamp}",
        'email' => $testEmail,
        'phone' => '+1234567890',
        'address' => '123 Test Street',
        'city_id' => 1,
        'description' => 'Restaurante de prueba para verificar emails',
        'cuisine_type_id' => 1,
        'restaurant_type_id' => 1,
        'is_active' => true,
        'status' => 'pending'
    ]);
    
    echo "✅ Restaurante creado - ID: {$restaurant->id}\n";
    
    echo "3️⃣ Disparando evento RestaurantRegistered...\n";
    
    // Disparar el evento manualmente
    event(new RestaurantRegistered($user, $restaurant));
    
    echo "✅ Evento disparado\n\n";
    
    echo "📋 RESUMEN:\n";
    echo "- Usuario ID: {$user->id}\n";
    echo "- Email: {$testEmail}\n";
    echo "- Restaurante: {$restaurant->name}\n";
    echo "- Restaurante ID: {$restaurant->id}\n";
    echo "- Hora del registro: " . now() . "\n\n";
    
    echo "💡 INSTRUCCIONES:\n";
    echo "1. Revisa tu email {$testEmail} en los próximos 5-10 minutos\n";
    echo "2. Verifica también la carpeta de spam\n";
    echo "3. Si no llega, revisa el log de Laravel para errores\n";
    echo "4. El email debería tener el asunto 'Bienvenido a EatzHub'\n\n";
    
} catch (Exception $e) {
    echo "❌ ERROR: " . $e->getMessage() . "\n";
    echo "📍 Archivo: " . $e->getFile() . "\n";
    echo "📍 Línea: " . $e->getLine() . "\n";
}

echo "=== FIN DE LA PRUEBA ===\n";
