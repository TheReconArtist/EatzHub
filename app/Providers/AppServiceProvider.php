<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Blade;
use App\Models\Setting;
use App\View\Components\RestaurantLayout;
use Carbon\Carbon;
use Illuminate\Support\Facades\Queue;
use Illuminate\Queue\Events\JobProcessed;
use Illuminate\Queue\Events\JobProcessing;
use Illuminate\Support\Facades\Log;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Support\Facades\Event;
use App\Models\Order;
use App\Observers\CommissionObserver;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // Registrar observers
        Order::observe(CommissionObserver::class);
        
        // Configure language path to use lang/ directory instead of resources/lang/
        $this->app->setBasePath(base_path());
        $this->app->instance('path.lang', base_path('lang'));
        
        // Registrar componentes personalizados
        Blade::component('restaurant-layout', RestaurantLayout::class);
        
        // Force English as the default language
        App::setLocale('en');
        Config::set('app.locale', 'en');
        Config::set('app.fallback_locale', 'en');

        // Cargar las configuraciones desde la base de datos si la tabla existe
        if (Schema::hasTable('settings')) {
            try {
                // Configurar el mail basado en la base de datos dinámicamente
                
                // Cargamos las configuraciones de Pusher para notificaciones
                Config::set('broadcasting.connections.pusher.key', Setting::getValue('pusher_app_key'));
                Config::set('broadcasting.connections.pusher.secret', Setting::getValue('pusher_app_secret'));
                Config::set('broadcasting.connections.pusher.app_id', Setting::getValue('pusher_app_id'));
                Config::set('broadcasting.connections.pusher.options.cluster', Setting::getValue('pusher_app_cluster', 'mt1'));

                // Configuración de zona horaria
                $timezone = Setting::getValue('timezone', 'UTC');
                // Verificamos que la zona horaria sea válida
                try {
                    new \DateTimeZone($timezone);
                    Config::set('app.timezone', $timezone);
                    date_default_timezone_set($timezone);
                } catch (\Exception $e) {
                    // Si la zona horaria no es válida, usamos America/New_York
                    Config::set('app.timezone', 'America/New_York');
                    date_default_timezone_set('America/New_York');
                }
                
                // Configuración del nombre del sitio
                $siteName = Setting::getValue('site_name', 'EatzHub');
                Config::set('app.name', $siteName);
            } catch (\Exception $e) {
                // Si hay algún error al cargar las configuraciones, usamos los valores por defecto
                logger()->error('Error al cargar configuraciones: ' . $e->getMessage());
            }
        }

        // Quitamos el seteo de zona horaria duplicado para evitar conflictos
        // date_default_timezone_set('America/New_York');
        Carbon::setTestNow();

        // Establecer longitud máxima de cadena para MariaDB/MySQL
        Schema::defaultStringLength(191);

        // Procesar eventos ShouldBroadcast inmediatamente sin encolarlos
        Event::listen(function (ShouldBroadcast $event) {
            // Si estamos en consola, no hacer nada especial (deja que se encole normalmente)
            if (app()->runningInConsole()) {
                return;
            }
            
            // En entorno web, transmitir inmediatamente si el evento lo soporta
            try {
                // Verificar si el evento implementa nuestra interfaz ShouldBroadcastNow
                if ($event instanceof \App\Contracts\ShouldBroadcastNow) {
                    // Usar nuestro método personalizado broadcastNow()
                    $event->broadcastNow();
                    Log::info('Evento transmitido inmediatamente (método personalizado)', [
                        'event' => get_class($event),
                        'message' => $event->message ?? null
                    ]);
                } else {
                    // Evento estándar, lo saltamos y dejamos que se encole normalmente
                    Log::info('Evento no soporta transmisión inmediata, encolando', [
                        'event' => get_class($event)
                    ]);
                }
            } catch (\Exception $e) {
                Log::error('Error al transmitir evento inmediatamente', [
                    'event' => get_class($event),
                    'error' => $e->getMessage(),
                    'trace' => $e->getTraceAsString()
                ]);
            }
        });
        
        // Monitorear procesamiento de trabajos en cola
        Queue::before(function (JobProcessing $event) {
            Log::info('Procesando trabajo en cola', [
                'id' => $event->job->getJobId(),
                'name' => $event->job->getName(),
                'payload' => $event->job->payload()
            ]);
        });
        
        Queue::after(function (JobProcessed $event) {
            Log::info('Trabajo en cola completado', [
                'id' => $event->job->getJobId(),
                'name' => $event->job->getName()
            ]);
        });
    }
}
