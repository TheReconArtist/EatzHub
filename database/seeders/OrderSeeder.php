<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Carbon\Carbon;
use App\Models\User;
use App\Models\Restaurant;
use App\Models\Seller;

class OrderSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Desactivar temporalmente las restricciones de clave foránea
        Schema::disableForeignKeyConstraints();
        
        // Limpiar tabla de órdenes
        DB::table('orders')->truncate();
        
        // Obtener usuarios, restaurantes y vendedores para asociar órdenes
        $customers = User::where('role', 'customer')->get();
        if ($customers->isEmpty()) {
            // Crear un usuario cliente si no existe
            $customer = User::create([
                'name' => 'Cliente Demo',
                'email' => 'customer@example.com',
                'password' => bcrypt('password123'),
                'role' => 'customer',
            ]);
            $customers = collect([$customer]);
        }
        
        $restaurants = Restaurant::all();
        if ($restaurants->isEmpty()) {
            $this->command->info('No hay restaurantes disponibles para generar órdenes. Por favor, ejecuta primero el RestaurantSeeder.');
            return;
        }
        
        // Obtener sellers
        $sellers = Seller::all();
        if ($sellers->isEmpty()) {
            $this->command->info('No hay vendedores disponibles para generar órdenes. Por favor, ejecuta primero el SellerSeeder.');
            return;
        }
        
        // Estados posibles para las órdenes (según la migración)
        $statuses = [
            'pending', 'processing', 'preparing', 
            'ready_for_pickup', 'out_for_delivery', 
            'delivered', 'cancelled', 'refunded'
        ];
        
        // Estados para órdenes nuevas/recientes
        $recentStatuses = ['pending', 'processing', 'preparing'];
        
        // Estados para órdenes anteriores/completadas
        $completedStatuses = ['delivered', 'cancelled', 'refunded'];
        
        // Métodos de pago
        $paymentMethods = ['credit_card', 'debit_card', 'paypal', 'cash'];
        
        // Generar órdenes de prueba
        $orders = [];
        $now = Carbon::now();
        
        // Generar órdenes para los últimos 3 meses
        for ($month = 3; $month >= 0; $month--) {
            // Número de órdenes por mes (aumenta con el tiempo para mostrar crecimiento)
            $ordersPerMonth = 10 + ($month * 5);
            
            for ($i = 0; $i < $ordersPerMonth; $i++) {
                $restaurant = $restaurants->random();
                $customer = $customers->random();
                $seller = $sellers->find($restaurant->seller_id);
                
                // Si no hay un seller asociado al restaurante, usar el primero disponible
                if (!$seller && $sellers->isNotEmpty()) {
                    $seller = $sellers->first();
                }
                
                // Calcular fecha (aleatoria dentro del mes)
                $date = $now->copy()->subMonths($month)->subDays(rand(0, 29));
                
                // Calcular importes
                $subtotal = rand(1500, 5000) / 100; // Entre $15 y $50
                $taxRate = 0.19; // 19% de IVA
                $taxAmount = round($subtotal * $taxRate, 2);
                $commissionRate = $restaurant->base_commission_rate ?? 10.0;
                $commissionAmount = round($subtotal * ($commissionRate / 100), 2);
                $deliveryFee = $restaurant->delivery_fee ?? 2.50;
                $platformFee = 1.50;
                $tipAmount = round($subtotal * (rand(0, 15) / 100), 2); // Entre 0% y 15% de propina
                
                // Cálculo del total
                $totalAmount = $subtotal + $taxAmount + $deliveryFee + $platformFee + $tipAmount;
                
                // Comisión para el vendedor (50% de la comisión del restaurante)
                $sellerCommission = round($commissionAmount * 0.5, 2);
                
                // Estado de la orden (mayoría completadas en meses anteriores, más pendientes en el mes actual)
                $status = $month == 0 
                    ? $recentStatuses[array_rand($recentStatuses)] 
                    : $completedStatuses[array_rand($completedStatuses)];
                
                // Generación de fechas según el estado
                $acceptedAt = null;
                $preparedAt = null;
                $deliveredAt = null;
                
                if (in_array($status, ['processing', 'preparing', 'ready_for_pickup', 'out_for_delivery', 'delivered'])) {
                    $acceptedAt = $date->copy()->addMinutes(rand(5, 15));
                }
                
                if (in_array($status, ['ready_for_pickup', 'out_for_delivery', 'delivered'])) {
                    $preparedAt = $date->copy()->addMinutes(rand(20, 40));
                }
                
                if ($status == 'delivered') {
                    $deliveredAt = $date->copy()->addMinutes(rand(45, 75));
                }
                
                // Crear orden
                $orders[] = [
                    'order_number' => 'ORD-' . strtoupper(substr(md5(uniqid()), 0, 8)),
                    'user_id' => $customer->id,
                    'restaurant_id' => $restaurant->id,
                    'status' => $status,
                    'delivery_type' => rand(0, 1) ? 'delivery' : 'pickup',
                    'delivery_address' => 'Calle ' . rand(1, 100) . ' #' . rand(1, 100) . '-' . rand(10, 99) . ', Ciudad Ejemplo',
                    'latitude' => $restaurant->latitude + (rand(-10, 10) / 1000),
                    'longitude' => $restaurant->longitude + (rand(-10, 10) / 1000),
                    'subtotal' => $subtotal,
                    'tax_amount' => $taxAmount,
                    'commission_amount' => $commissionAmount,
                    'discount_amount' => 0,
                    'tip_amount' => $tipAmount,
                    'platform_fee' => $platformFee,
                    'delivery_fee' => $deliveryFee,
                    'total_amount' => $totalAmount,
                    'commission_rate' => $commissionRate,
                    'seller_commission' => $sellerCommission,
                    'seller_id' => $seller ? $seller->id : null,
                    'payment_method' => $paymentMethods[array_rand($paymentMethods)],
                    'payment_status' => in_array($status, ['delivered']) ? 'paid' : 'pending',
                    'notes' => rand(0, 5) > 4 ? 'Por favor, incluir servilletas y utensilios.' : null,
                    'accepted_at' => $acceptedAt,
                    'prepared_at' => $preparedAt,
                    'delivered_at' => $deliveredAt,
                    'created_at' => $date,
                    'updated_at' => $date,
                ];
            }
        }
        
        // Insertar órdenes en la base de datos
        foreach (array_chunk($orders, 50) as $ordersChunk) {
            DB::table('orders')->insert($ordersChunk);
        }
        
        // Crear comisiones para cada orden
        $this->createCommissions();
        
        // Reactivar las restricciones de clave foránea
        Schema::enableForeignKeyConstraints();
    }
    
    /**
     * Crear comisiones para las órdenes existentes
     */
    private function createCommissions()
    {
        // Limpiar tabla de comisiones
        DB::table('commissions')->truncate();
        
        // Obtener todas las órdenes que deberían tener comisión
        $orders = DB::table('orders')
            ->where('status', 'delivered')
            ->where('seller_id', '!=', null)
            ->get();
            
        $commissions = [];
        
        foreach ($orders as $order) {
            // Calcular fecha de comisión (un día después de la entrega)
            $commissionDate = $order->delivered_at ? 
                Carbon::parse($order->delivered_at)->addDay() : 
                Carbon::parse($order->created_at)->addDays(2);
                
            // Calcular estado de la comisión (las más antiguas ya pagadas)
            $status = $commissionDate->diffInDays(now()) > 15 ? 'paid' : 'pending';
            $paidAt = $status === 'paid' ? $commissionDate->addDays(7) : null;
            
            // Tasas de comisión
            $platformCommissionRate = $order->commission_rate;
            $sellerCommissionRate = $order->commission_rate / 2; // 50% para el vendedor
            
            $commissions[] = [
                'order_id' => $order->id,
                'restaurant_id' => $order->restaurant_id,
                'seller_id' => $order->seller_id,
                'order_amount' => $order->subtotal,
                'platform_commission_amount' => $order->commission_amount,
                'seller_commission_amount' => $order->seller_commission,
                'platform_commission_rate' => $platformCommissionRate,
                'seller_commission_rate' => $sellerCommissionRate,
                'status' => $status,
                'paid_at' => $paidAt,
                'payment_reference' => $status === 'paid' ? 'REF-' . strtoupper(substr(md5(uniqid()), 0, 8)) : null,
                'created_at' => $commissionDate,
                'updated_at' => $commissionDate,
            ];
        }
        
        // Insertar comisiones en la base de datos
        if (!empty($commissions)) {
            foreach (array_chunk($commissions, 50) as $commissionsChunk) {
                DB::table('commissions')->insert($commissionsChunk);
            }
        }
        
        // Actualizar los totales de los vendedores
        foreach (Seller::all() as $seller) {
            $totalEarnings = DB::table('commissions')
                ->where('seller_id', $seller->id)
                ->sum('seller_commission_amount');
                
            $availableBalance = DB::table('commissions')
                ->where('seller_id', $seller->id)
                ->where('status', 'pending')
                ->sum('seller_commission_amount');
                
            DB::table('sellers')
                ->where('id', $seller->id)
                ->update([
                    'total_earnings' => $totalEarnings,
                    'available_balance' => $availableBalance,
                ]);
        }
    }
} 