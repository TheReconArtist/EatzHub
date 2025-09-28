<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Broadcast;
use App\Events\NewOrder;
use App\Events\OrderStatusChanged;
use App\Models\Order;
use App\Models\Restaurant;
use App\Models\User;

class TestNotificationSystem extends Command
{
    protected $signature = 'test:notifications {type?} {--restaurant=} {--user=}';
    protected $description = 'Test the notification system with sample data';

    public function handle()
    {
        $type = $this->argument('type') ?? 'all';
        $restaurantId = $this->option('restaurant');
        $userId = $this->option('user');

        $this->info('🔔 Probando Sistema de Notificaciones');
        $this->info('=====================================');

        switch ($type) {
            case 'new_order':
                $this->testNewOrder($restaurantId);
                break;
            case 'status_change':
                $this->testStatusChange($restaurantId);
                break;
            case 'pusher':
                $this->testPusher();
                break;
            case 'all':
            default:
                $this->testNewOrder($restaurantId);
                $this->testStatusChange($restaurantId);
                $this->testPusher();
                break;
        }

        $this->info('✅ Pruebas completadas');
    }

    private function testNewOrder($restaurantId = null)
    {
        $this->info("\n📦 Probando notificación de nuevo pedido...");

        // Obtener un restaurante
        $restaurant = $restaurantId 
            ? Restaurant::find($restaurantId)
            : Restaurant::first();

        if (!$restaurant) {
            $this->error('No se encontró ningún restaurante');
            return;
        }

        // Crear datos de prueba
        $orderData = [
            'id' => 9999,
            'total' => 25.99,
            'customer_name' => 'Cliente de Prueba',
            'restaurant_id' => $restaurant->id,
            'status' => 'pending'
        ];

        // Crear notificación de prueba
        $notificationData = [
            'type' => 'new_order',
            'title' => 'Nuevo Pedido Recibido',
            'body' => "Pedido #{$orderData['id']} - $" . number_format($orderData['total'], 2) . " - Cliente: {$orderData['customer_name']}",
            'time' => now()->format('H:i:s'),
            'order_id' => $orderData['id'],
            'sound' => 'new_order.wav'
        ];

        try {
            // Enviar a canal específico del restaurante
            Broadcast::channel('private-restaurant-notifications.' . $restaurant->id, function () {
                return true;
            });

            broadcast(new \Illuminate\Broadcasting\PrivateChannel('private-restaurant-notifications.' . $restaurant->id))
                ->with([
                    'message' => $notificationData
                ]);

            $this->info("✅ Notificación enviada al restaurante: {$restaurant->name} (ID: {$restaurant->id})");
            $this->info("   Canal: private-restaurant-notifications.{$restaurant->id}");
            $this->info("   Datos: " . json_encode($notificationData, JSON_PRETTY_PRINT));

        } catch (\Exception $e) {
            $this->error("❌ Error enviando notificación: " . $e->getMessage());
        }
    }

    private function testStatusChange($restaurantId = null)
    {
        $this->info("\n📋 Probando notificación de cambio de estado...");

        // Obtener un restaurante
        $restaurant = $restaurantId 
            ? Restaurant::find($restaurantId)
            : Restaurant::first();

        if (!$restaurant) {
            $this->error('No se encontró ningún restaurante');
            return;
        }

        // Crear datos de prueba
        $orderData = [
            'id' => 9998,
            'status' => 'completed',
            'restaurant_id' => $restaurant->id
        ];

        // Crear notificación de prueba
        $notificationData = [
            'type' => 'order_status',
            'title' => 'Estado de Pedido Actualizado',
            'body' => "Pedido #{$orderData['id']} ha sido completado",
            'time' => now()->format('H:i:s'),
            'order_id' => $orderData['id'],
            'sound' => 'order_status.wav'
        ];

        try {
            broadcast(new \Illuminate\Broadcasting\PrivateChannel('private-restaurant-notifications.' . $restaurant->id))
                ->with([
                    'message' => $notificationData
                ]);

            $this->info("✅ Notificación de cambio de estado enviada al restaurante: {$restaurant->name}");
            $this->info("   Datos: " . json_encode($notificationData, JSON_PRETTY_PRINT));

        } catch (\Exception $e) {
            $this->error("❌ Error enviando notificación: " . $e->getMessage());
        }
    }

    private function testPusher()
    {
        $this->info("\n🔗 Probando conexión directa con Pusher...");

        $pusherKey = config('broadcasting.connections.pusher.key');
        $pusherSecret = config('broadcasting.connections.pusher.secret');
        $pusherAppId = config('broadcasting.connections.pusher.app_id');
        $pusherCluster = config('broadcasting.connections.pusher.options.cluster');

        if (!$pusherKey || !$pusherSecret || !$pusherAppId) {
            $this->error('❌ Configuración de Pusher incompleta');
            $this->info('Verifica las variables de entorno:');
            $this->info('- PUSHER_APP_ID');
            $this->info('- PUSHER_APP_KEY');
            $this->info('- PUSHER_APP_SECRET');
            $this->info('- PUSHER_APP_CLUSTER');
            return;
        }

        $this->info("✅ Configuración de Pusher:");
        $this->info("   App ID: {$pusherAppId}");
        $this->info("   Key: {$pusherKey}");
        $this->info("   Cluster: {$pusherCluster}");

        // Probar canal de prueba
        try {
            $testData = [
                'message' => [
                    'type' => 'test',
                    'title' => 'Prueba del Sistema',
                    'body' => 'Esta es una notificación de prueba desde el servidor',
                    'time' => now()->format('H:i:s'),
                    'sound' => 'notification.wav'
                ]
            ];

            // Usar el método correcto para broadcasting
            broadcast(new \App\Events\TestNotification($testData));

            $this->info("✅ Notificación de prueba enviada al canal 'test-channel'");
            $this->info("   Datos: " . json_encode($testData, JSON_PRETTY_PRINT));

        } catch (\Exception $e) {
            $this->error("❌ Error enviando notificación de prueba: " . $e->getMessage());
            
            // Método alternativo usando Pusher directamente
            try {
                $pusher = new \Pusher\Pusher(
                    config('broadcasting.connections.pusher.key'),
                    config('broadcasting.connections.pusher.secret'),
                    config('broadcasting.connections.pusher.app_id'),
                    config('broadcasting.connections.pusher.options')
                );
                
                $pusher->trigger('test-channel', 'test.notification', $testData);
                $this->info("✅ Notificación enviada usando Pusher directo");
                
            } catch (\Exception $e2) {
                $this->error("❌ Error con Pusher directo: " . $e2->getMessage());
            }
        }
    }
} 