<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Restaurant;
use App\Models\Product;
use App\Models\User;
use Carbon\Carbon;

class LiveOrdersTestSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $this->command->info('🚀 Creando órdenes de prueba para Live Orders Management...');
        
        // Obtener el restaurante BBQ King (ID 6)
        $restaurant = Restaurant::find(6);
        
        if (!$restaurant) {
            $this->command->error('❌ No se encontró el restaurante BBQ King (ID: 6)');
            return;
        }
        
        $this->command->info("📍 Creando órdenes para: {$restaurant->name}");
        
        // Verificar que tenga productos
        $products = $restaurant->products;
        if ($products->isEmpty()) {
            $this->command->error("❌ El restaurante {$restaurant->name} no tiene productos");
            return;
        }
        
        // Obtener un cliente de prueba
        $customer = User::where('role', 'customer')->first();
        if (!$customer) {
            $customer = User::create([
                'name' => 'Cliente Demo',
                'email' => 'cliente@test.com',
                'password' => bcrypt('password'),
                'role' => 'customer'
            ]);
            $this->command->info('✅ Cliente de prueba creado');
        }
        
        $ordersCreated = 0;
        
        // Limpiar órdenes de prueba anteriores para este restaurante
        Order::where('restaurant_id', $restaurant->id)
            ->where('order_number', 'LIKE', 'TEST-%')
            ->delete();
        
        $this->command->info('🧹 Órdenes de prueba anteriores eliminadas');
        
        // 1. Crear 4 órdenes en estado 'awaiting_approval'
        for ($i = 1; $i <= 4; $i++) {
            $order = $this->createOrder($restaurant, $customer, 'awaiting_approval', [
                'delivery_type' => 'delivery',
                'payment_status' => 'pending',
                'delivery_address' => "Dirección de prueba #{$i}, Ciudad Demo",
                'notes' => "Instrucciones especiales para orden #{$i}",
                'created_at' => Carbon::now()->subMinutes(rand(5, 45)),
            ]);
            
            $this->addRandomProducts($order, $products, rand(2, 4));
            $ordersCreated++;
            
            $this->command->info("  ✅ Orden {$order->order_number} - awaiting_approval - \${$order->total_amount}");
        }
        
        // 2. Crear 3 órdenes en estado 'processing'
        for ($i = 1; $i <= 3; $i++) {
            $order = $this->createOrder($restaurant, $customer, 'processing', [
                'delivery_type' => 'delivery',
                'payment_status' => 'paid',
                'delivery_address' => "Dirección procesando #{$i}, Ciudad Demo",
                'notes' => "Orden aprobada y pagada #{$i}",
                'accepted_at' => Carbon::now()->subMinutes(rand(15, 60)),
                'created_at' => Carbon::now()->subMinutes(rand(20, 90)),
            ]);
            
            $this->addRandomProducts($order, $products, rand(1, 3));
            $ordersCreated++;
            
            $this->command->info("  ✅ Orden {$order->order_number} - processing - \${$order->total_amount}");
        }
        
        // 3. Crear 2 órdenes en estado 'preparing'
        for ($i = 1; $i <= 2; $i++) {
            $order = $this->createOrder($restaurant, $customer, 'preparing', [
                'delivery_type' => $i === 1 ? 'pickup' : 'delivery',
                'payment_status' => 'paid',
                'delivery_address' => $i === 1 ? null : "Dirección preparando #{$i}, Ciudad Demo",
                'notes' => $i === 1 ? 'Para recoger en el restaurante' : "Orden en preparación #{$i}",
                'accepted_at' => Carbon::now()->subMinutes(rand(30, 90)),
                'prepared_at' => Carbon::now()->subMinutes(rand(5, 30)),
                'created_at' => Carbon::now()->subMinutes(rand(40, 120)),
            ]);
            
            $this->addRandomProducts($order, $products, rand(1, 2));
            $ordersCreated++;
            
            $this->command->info("  ✅ Orden {$order->order_number} - preparing - \${$order->total_amount}");
        }
        
        $this->command->info("\n🎉 ¡Proceso completado!");
        $this->command->info("📊 Total de órdenes creadas: {$ordersCreated}");
        $this->command->info("📍 Restaurante: {$restaurant->name}");
        $this->command->info("\n🔗 Puedes ver las órdenes en:");
        $this->command->info("   • Live Orders: http://127.0.0.1:8000/restaurant/live-orders");
        $this->command->info("   • Regular Orders: http://127.0.0.1:8000/restaurant/orders");
        $this->command->info("\n📋 Estados creados:");
        $this->command->info("   • awaiting_approval: 4 órdenes (puedes editarlas y aprobarlas)");
        $this->command->info("   • processing: 3 órdenes (puedes cambiarlas a preparing)");
        $this->command->info("   • preparing: 2 órdenes (puedes cambiarlas a ready)");
    }
    
    /**
     * Crear una orden base
     */
    private function createOrder(Restaurant $restaurant, User $customer, string $status, array $attributes = []): Order
    {
        $defaultAttributes = [
            'order_number' => 'TEST-' . strtoupper(uniqid()),
            'user_id' => $customer->id,
            'restaurant_id' => $restaurant->id,
            'status' => $status,
            'delivery_type' => 'delivery',
            'subtotal' => 0,
            'tax_amount' => 0,
            'platform_fee' => 2.50,
            'delivery_fee' => 3.99,
            'commission_amount' => 0,
            'commission_rate' => 15.00,
            'total_amount' => 0,
            'payment_status' => 'pending',
            'updated_at' => Carbon::now(),
        ];
        
        // Si es pickup, no cobrar delivery fee
        if (($attributes['delivery_type'] ?? 'delivery') === 'pickup') {
            $defaultAttributes['delivery_fee'] = 0;
            $defaultAttributes['platform_fee'] = 1.50;
        }
        
        return Order::create(array_merge($defaultAttributes, $attributes));
    }
    
    /**
     * Agregar productos aleatorios a una orden
     */
    private function addRandomProducts(Order $order, $products, int $maxProducts = 3): void
    {
        $selectedProducts = $products->random(min($maxProducts, $products->count()));
        $subtotal = 0;
        
        foreach ($selectedProducts as $product) {
            $quantity = rand(1, 3);
            $unitPrice = $product->price;
            $totalPrice = $unitPrice * $quantity;
            $subtotal += $totalPrice;
            
            OrderItem::create([
                'order_id' => $order->id,
                'product_id' => $product->id,
                'quantity' => $quantity,
                'unit_price' => $unitPrice,
                'total_price' => $totalPrice,
                'special_instructions' => rand(0, 2) === 0 ? null : collect([
                    'Sin cebolla',
                    'Extra queso',
                    'Punto medio',
                    'Sin salsa',
                    'Extra picante',
                    'Sin lechuga'
                ])->random(),
            ]);
        }
        
        // Calcular totales
        $taxAmount = round($subtotal * 0.08, 2); // 8% tax
        $commissionAmount = round($subtotal * 0.15, 2); // 15% commission
        $totalAmount = $subtotal + $taxAmount + $order->platform_fee + $order->delivery_fee;
        
        $order->update([
            'subtotal' => $subtotal,
            'tax_amount' => $taxAmount,
            'commission_amount' => $commissionAmount,
            'total_amount' => $totalAmount
        ]);
    }
}
