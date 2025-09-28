<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->string('order_number')->unique();
            $table->foreignId('user_id');
            $table->foreignId('restaurant_id');
            $table->enum('status', [
                'pending', 'processing', 'preparing', 
                'ready_for_pickup', 'out_for_delivery', 
                'delivered', 'cancelled', 'refunded'
            ])->default('pending');
            $table->enum('delivery_type', ['delivery', 'pickup'])->default('delivery');
            $table->string('delivery_address')->nullable();
            $table->decimal('latitude', 10, 7)->nullable();
            $table->decimal('longitude', 10, 7)->nullable();
            
            // Valores monetarios del pedido
            $table->decimal('subtotal', 10, 2); // Precio base de productos
            $table->decimal('tax_amount', 10, 2); // Impuestos (7%)
            $table->decimal('commission_amount', 10, 2); // Comisión de EatzHub
            $table->decimal('discount_amount', 10, 2)->default(0.00); // Descuentos por cupones
            $table->decimal('tip_amount', 10, 2)->default(0.00); // Propina
            $table->decimal('platform_fee', 10, 2); // Cargo de plataforma
            $table->decimal('delivery_fee', 10, 2)->default(0.00); // Cargo de delivery
            $table->decimal('total_amount', 10, 2); // Total a pagar
            
            // Información de comisiones y pagos
            $table->decimal('commission_rate', 5, 2); // Tasa de comisión aplicada
            $table->decimal('seller_commission', 10, 2)->default(0.00); // Comisión para el vendedor
            $table->foreignId('seller_id')->nullable();
            $table->foreignId('coupon_id')->nullable();
            
            // Información de pago
            $table->string('payment_method')->default('stripe');
            $table->string('payment_status')->default('pending');
            $table->string('payment_id')->nullable(); // ID de transacción externa
            
            $table->text('notes')->nullable();
            $table->timestamp('accepted_at')->nullable();
            $table->timestamp('prepared_at')->nullable();
            $table->timestamp('delivered_at')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
