<?php

use Illuminate\Support\Facades\Broadcast;

/*
|--------------------------------------------------------------------------
| Broadcast Channels
|--------------------------------------------------------------------------
|
| Here you may register all of the event broadcasting channels that your
| application supports. The given channel authorization callbacks are
| used to check if an authenticated user can listen to the channel.
|
*/

Broadcast::channel('App.Models.User.{id}', function ($user, $id) {
    return (int) $user->id === (int) $id;
});

// Canal de prueba para notificaciones
Broadcast::channel('test-channel', function () {
    return true;
});

// Canal para notificaciones de admin
Broadcast::channel('private-admin-notifications', function ($user) {
    return $user->role === 'admin';
});

// Canal para notificaciones de restaurantes
Broadcast::channel('private-restaurant-notifications.{id}', function ($user, $id) {
    return $user->role === 'restaurant' && $user->restaurant->id === (int) $id;
});

// Canal para notificaciones de vendedores
Broadcast::channel('private-seller-notifications.{id}', function ($user, $id) {
    return $user->role === 'seller' && $user->id === (int) $id;
});

// Canal para notificaciones de clientes
Broadcast::channel('private-customer-notifications.{id}', function ($user, $id) {
    return $user->role === 'customer' && $user->id === (int) $id;
}); 