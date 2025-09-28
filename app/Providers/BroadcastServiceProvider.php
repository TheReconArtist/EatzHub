<?php

namespace App\Providers;

use Illuminate\Support\Facades\Broadcast;
use Illuminate\Support\ServiceProvider;
use App\Models\Setting;

class BroadcastServiceProvider extends ServiceProvider
{
    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // Solo registrar las rutas de broadcast si tenemos configuración de Pusher
        $pusherAppKey = Setting::where('key', 'pusher_app_key')->first();
        
        if ($pusherAppKey && !empty($pusherAppKey->value)) {
            Broadcast::routes();
            require base_path('routes/channels.php');
        }
    }
} 