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
        Schema::create('commissions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('order_id');
            $table->foreignId('restaurant_id');
            $table->foreignId('seller_id')->nullable();
            
            // Montos
            $table->decimal('order_amount', 10, 2); // Monto total del pedido
            $table->decimal('platform_commission_amount', 10, 2); // Comisión para EatzHub
            $table->decimal('seller_commission_amount', 10, 2)->default(0.00); // Comisión para el vendedor
            
            // Tasas
            $table->decimal('platform_commission_rate', 5, 2); // Tasa de comisión para EatzHub
            $table->decimal('seller_commission_rate', 5, 2)->default(0.00); // Tasa de comisión para el vendedor
            
            // Estado
            $table->enum('status', ['pending', 'paid', 'cancelled'])->default('pending');
            $table->timestamp('paid_at')->nullable();
            $table->string('payment_reference')->nullable();
            $table->text('notes')->nullable();
            
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('commissions');
    }
};
