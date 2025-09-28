<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Events\NewOrder;
use App\Models\Order;
use App\Models\User;
use App\Models\Restaurant;
use Illuminate\Support\Facades\Log;

class TestNotificationCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'notification:test {type=default}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Enviar una notificación de prueba';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $type = $this->argument('type');
        
        switch ($type) {
            case 'order':
                $this->sendOrderNotification();
                break;
            default:
                $this->sendDefaultNotification();
                break;
        }
        
        $this->info('Notificación enviada correctamente.');
        
        return Command::SUCCESS;
    }
    
    /**
     * Enviar una notificación de pedido de prueba.
     */
    protected function sendOrderNotification()
    {
        // Obtener un usuario aleatorio para la notificación
        $user = User::where('role', 'customer')->inRandomOrder()->first();
        
        if (!$user) {
            $this->error('No se encontraron usuarios para enviar la notificación.');
            return;
        }
        
        // Obtener un restaurante aleatorio
        $restaurant = Restaurant::where('is_approved', true)->inRandomOrder()->first();
        
        if (!$restaurant) {
            $this->error('No se encontraron restaurantes para enviar la notificación.');
            return;
        }
        
        // Crear un pedido ficticio
        $orderNumber = 'TEST-' . now()->format('YmdHis');
        
        // Datos para la notificación
        $data = [
            'title' => '¡Nuevo pedido de prueba!',
            'body' => "Pedido de prueba #$orderNumber para $restaurant->name",
            'time' => now()->format('H:i:s'),
            'sound' => 'ding.mp3',
            'type' => 'order_new',
            'order_id' => 999999,
            'restaurant_id' => $restaurant->id,
            'user_id' => $user->id,
            'order_number' => $orderNumber
        ];
        
        // Emitir el evento directamente con los datos
        event(new \Illuminate\Broadcasting\BroadcastEvent(new \stdClass()));
        
        // Loguear la prueba
        Log::info('Notificación de prueba de pedido enviada', [
            'user_id' => $user->id,
            'restaurant_id' => $restaurant->id,
            'order_number' => $orderNumber
        ]);
        
        $this->info("Notificación de pedido enviada para el usuario $user->name y restaurante $restaurant->name");
    }
    
    /**
     * Enviar una notificación por defecto.
     */
    protected function sendDefaultNotification()
    {
        // Obtener un usuario aleatorio para la notificación
        $user = User::inRandomOrder()->first();
        
        if (!$user) {
            $this->error('No se encontraron usuarios para enviar la notificación.');
            return;
        }
        
        // Datos para la notificación
        $data = [
            'title' => 'Notificación de prueba',
            'body' => 'Esta es una notificación de prueba enviada desde la consola.',
            'time' => now()->format('H:i:s'),
            'sound' => 'notification.mp3',
            'type' => 'test_notification',
            'user_id' => $user->id
        ];
        
        // Emitir evento a través del canal de prueba
        broadcast(new \App\Events\TestNotification($data))->toOthers();
        
        // Loguear la prueba
        Log::info('Notificación de prueba enviada', [
            'user_id' => $user->id
        ]);
        
        $this->info("Notificación enviada para el usuario $user->name");
    }
}
