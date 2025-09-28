<?php

// Script para añadir logs de debug al método sendWelcomeNotification

$controllerPath = '/home/user/htdocs/srv840337.hstgr.cloud/app/Http/Controllers/RestaurantRegistrationController.php';

// Leer el archivo
$content = file_get_contents($controllerPath);

// Buscar el método sendWelcomeNotification y añadir logs
$search = 'private function sendWelcomeNotification(User $user, Restaurant $restaurant)
    {
        try {';

$replace = 'private function sendWelcomeNotification(User $user, Restaurant $restaurant)
    {
        \Log::info("DEBUG: sendWelcomeNotification ejecutándose para restaurante: " . $restaurant->name . " (" . $restaurant->id . ")");
        try {';

$content = str_replace($search, $replace, $content);

// Añadir log después del evento
$search2 = 'event(new \App\Events\RestaurantRegistered($user, $restaurant));';
$replace2 = 'event(new \App\Events\RestaurantRegistered($user, $restaurant));
            \Log::info("DEBUG: Evento RestaurantRegistered disparado para restaurante ID: " . $restaurant->id);';

$content = str_replace($search2, $replace2, $content);

// Guardar el archivo
file_put_contents($controllerPath, $content);

echo "Logs de debug añadidos al controlador.\n";
?> 