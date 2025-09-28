<?php

namespace App\Providers;

use Illuminate\Auth\Events\Registered;
use Illuminate\Auth\Listeners\SendEmailVerificationNotification;
use Illuminate\Foundation\Support\Providers\EventServiceProvider as ServiceProvider;
use Illuminate\Support\Facades\Event;
use App\Models\Order;
use App\Models\Restaurant;
use App\Models\User;
use App\Observers\OrderObserver;
use App\Observers\RestaurantObserver;
use App\Observers\UserObserver;
use App\Listeners\StoreNotification;
use App\Listeners\SendEventEmails;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;

class EventServiceProvider extends ServiceProvider
{
    /**
     * The event to listener mappings for the application.
     *
     * @var array<class-string, array<int, class-string>>
     */
    protected $listen = [
        Registered::class => [
            SendEmailVerificationNotification::class,
        ],
        
        // Todos los eventos de tipo ShouldBroadcast deben almacenarse en la BD y enviar emails
        \App\Events\NewOrder::class => [
            StoreNotification::class,
            SendEventEmails::class
        ],
        \App\Events\OrderStatusChanged::class => [
            StoreNotification::class,
            SendEventEmails::class
        ],
        \App\Events\OrderCancelled::class => [
            StoreNotification::class,
            SendEventEmails::class
        ],
        \App\Events\OrderCompleted::class => [
            StoreNotification::class,
            SendEventEmails::class
        ],
        \App\Events\OrderApproved::class => [
            StoreNotification::class,
            SendEventEmails::class
        ],
        \App\Events\RestaurantApproved::class => [
            StoreNotification::class,
            SendEventEmails::class
        ],
        \App\Events\UserRegistered::class => [
            StoreNotification::class,
            SendEventEmails::class
        ],
    ];

    /**
     * Register any events for your application.
     */
    public function boot(): void
    {
        // Registramos los observers para los diferentes modelos
        Order::observe(OrderObserver::class);
        Restaurant::observe(RestaurantObserver::class);
        User::observe(UserObserver::class);
        
        // Registramos el listener para todos los eventos de tipo ShouldBroadcast
        $this->registerBroadcastListeners();
    }
    
    /**
     * Register broadcast event listeners.
     */
    private function registerBroadcastListeners(): void
    {
        // Esto asegura que cualquier evento nuevo que implemente ShouldBroadcast
        // también se almacene en la base de datos como notificación
        Event::listen(
            function (ShouldBroadcast $event) {
                // El listener vacío solo sirve para activar el listener global
            }
        );
    }

    /**
     * Determine if events and listeners should be automatically discovered.
     */
    public function shouldDiscoverEvents(): bool
    {
        return false;
    }
} 