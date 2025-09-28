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
        Schema::create('fee_settings', function (Blueprint $table) {
            $table->id();
            $table->string('key')->unique(); // tax_rate, platform_fee_delivery, platform_fee_pickup, delivery_fee, merchant_fee_rate
            $table->string('name'); // Nombre descriptivo
            $table->text('description')->nullable(); // Descripción del fee
            $table->enum('type', ['percentage', 'fixed']); // Tipo de tarifa
            $table->decimal('value', 8, 4); // Valor de la tarifa (puede ser % o cantidad fija)
            $table->decimal('min_amount', 8, 2)->nullable(); // Monto mínimo (para fees fijos)
            $table->decimal('max_amount', 8, 2)->nullable(); // Monto máximo (para fees fijos)
            $table->boolean('is_active')->default(true); // Si está activo
            $table->boolean('applies_to_delivery')->default(true); // Si aplica a delivery
            $table->boolean('applies_to_pickup')->default(true); // Si aplica a pickup
            $table->json('conditions')->nullable(); // Condiciones adicionales
            $table->integer('sort_order')->default(0); // Orden de aplicación
            $table->timestamps();
        });

        // Insertar configuraciones por defecto
        DB::table('fee_settings')->insert([
            [
                'key' => 'sales_tax_rate',
                'name' => 'Sales Tax Rate',
                'description' => 'Impuesto sobre ventas aplicado a todos los pedidos',
                'type' => 'percentage',
                'value' => 10.00,
                'is_active' => true,
                'applies_to_delivery' => true,
                'applies_to_pickup' => true,
                'sort_order' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'key' => 'platform_fee_delivery',
                'name' => 'Platform Fee (Delivery)',
                'description' => 'Tarifa de plataforma para pedidos de delivery',
                'type' => 'fixed',
                'value' => 1.50,
                'is_active' => true,
                'applies_to_delivery' => true,
                'applies_to_pickup' => false,
                'sort_order' => 2,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'key' => 'platform_fee_pickup',
                'name' => 'Platform Fee (Pickup)',
                'description' => 'Tarifa de plataforma para pedidos de pickup (% del subtotal)',
                'type' => 'percentage',
                'value' => 3.00,
                'is_active' => true,
                'applies_to_delivery' => false,
                'applies_to_pickup' => true,
                'sort_order' => 3,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'key' => 'delivery_fee',
                'name' => 'Delivery Fee',
                'description' => 'Tarifa de entrega para pedidos de delivery',
                'type' => 'fixed',
                'value' => 5.90,
                'is_active' => true,
                'applies_to_delivery' => true,
                'applies_to_pickup' => false,
                'sort_order' => 4,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'key' => 'merchant_fee_rate',
                'name' => 'Merchant Processing Fee',
                'description' => 'Tarifa de procesamiento de pagos (Stripe + procesamiento)',
                'type' => 'percentage',
                'value' => 3.42, // 2.9% Stripe + 0.52% adicional
                'is_active' => true,
                'applies_to_delivery' => true,
                'applies_to_pickup' => true,
                'sort_order' => 5,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('fee_settings');
    }
};
