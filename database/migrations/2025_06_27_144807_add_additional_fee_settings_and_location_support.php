<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Agregar columnas adicionales a fee_settings para soporte geográfico
        Schema::table('fee_settings', function (Blueprint $table) {
            $table->string('applies_to_state')->nullable()->after('applies_to_pickup'); // Estado específico
            $table->string('applies_to_city')->nullable()->after('applies_to_state'); // Ciudad específica
            $table->json('geographic_conditions')->nullable()->after('applies_to_city'); // Condiciones geográficas complejas
            $table->boolean('is_default_for_location')->default(false)->after('geographic_conditions'); // Si es por defecto para una ubicación
        });

        // Insertar configuraciones adicionales de tarifas flexibles
        DB::table('fee_settings')->insert([
            // Tarifas de servicio adicionales
            [
                'key' => 'service_fee',
                'name' => 'Service Fee',
                'description' => 'Tarifa de servicio general aplicable a todos los pedidos',
                'type' => 'percentage',
                'value' => 2.50,
                'min_amount' => 0.50,
                'max_amount' => 10.00,
                'is_active' => false, // Inactiva por defecto
                'applies_to_delivery' => true,
                'applies_to_pickup' => true,
                'sort_order' => 6,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            
            // Tarifa de empaque
            [
                'key' => 'packaging_fee',
                'name' => 'Packaging Fee',
                'description' => 'Tarifa por empaque y materiales de entrega',
                'type' => 'fixed',
                'value' => 0.75,
                'min_amount' => 0.25,
                'max_amount' => 2.00,
                'is_active' => false,
                'applies_to_delivery' => true,
                'applies_to_pickup' => false,
                'sort_order' => 7,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            
            // Tarifa de procesamiento de pedidos pequeños
            [
                'key' => 'small_order_fee',
                'name' => 'Small Order Fee',
                'description' => 'Tarifa adicional para pedidos menores a cierto monto',
                'type' => 'fixed',
                'value' => 2.00,
                'is_active' => false,
                'applies_to_delivery' => true,
                'applies_to_pickup' => true,
                'conditions' => json_encode(['min_subtotal_to_waive' => 15.00]),
                'sort_order' => 8,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            
            // Tarifa de entrega express
            [
                'key' => 'express_delivery_fee',
                'name' => 'Express Delivery Fee',
                'description' => 'Tarifa adicional para entrega express (menos de 30 min)',
                'type' => 'fixed',
                'value' => 3.50,
                'is_active' => false,
                'applies_to_delivery' => true,
                'applies_to_pickup' => false,
                'sort_order' => 9,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            
            // Tarifa de entrega nocturna
            [
                'key' => 'night_delivery_fee',
                'name' => 'Night Delivery Fee',
                'description' => 'Tarifa adicional para entregas nocturnas (después de 10 PM)',
                'type' => 'fixed',
                'value' => 2.50,
                'is_active' => false,
                'applies_to_delivery' => true,
                'applies_to_pickup' => false,
                'conditions' => json_encode(['applies_after_hour' => 22, 'applies_before_hour' => 6]),
                'sort_order' => 10,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            
            // Tarifa de fin de semana
            [
                'key' => 'weekend_surcharge',
                'name' => 'Weekend Surcharge',
                'description' => 'Recargo para pedidos de fin de semana',
                'type' => 'percentage',
                'value' => 5.00,
                'max_amount' => 5.00,
                'is_active' => false,
                'applies_to_delivery' => true,
                'applies_to_pickup' => true,
                'conditions' => json_encode(['applies_on_days' => ['Saturday', 'Sunday']]),
                'sort_order' => 11,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            
            // Tarifa de zona de entrega lejana
            [
                'key' => 'long_distance_fee',
                'name' => 'Long Distance Delivery Fee',
                'description' => 'Tarifa adicional para entregas a zonas lejanas',
                'type' => 'fixed',
                'value' => 4.00,
                'is_active' => false,
                'applies_to_delivery' => true,
                'applies_to_pickup' => false,
                'conditions' => json_encode(['min_distance_km' => 10]),
                'sort_order' => 12,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            
            // Ejemplos de tarifas por estado (USA)
            [
                'key' => 'california_tax',
                'name' => 'California State Tax',
                'description' => 'Impuesto estatal de California',
                'type' => 'percentage',
                'value' => 8.75,
                'is_active' => false,
                'applies_to_delivery' => true,
                'applies_to_pickup' => true,
                'applies_to_state' => 'California',
                'is_default_for_location' => true,
                'sort_order' => 20,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            
            [
                'key' => 'texas_tax',
                'name' => 'Texas State Tax',
                'description' => 'Impuesto estatal de Texas',
                'type' => 'percentage',
                'value' => 6.25,
                'is_active' => false,
                'applies_to_delivery' => true,
                'applies_to_pickup' => true,
                'applies_to_state' => 'Texas',
                'is_default_for_location' => true,
                'sort_order' => 21,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            
            [
                'key' => 'new_york_tax',
                'name' => 'New York State Tax',
                'description' => 'Impuesto estatal de Nueva York',
                'type' => 'percentage',
                'value' => 8.00,
                'is_active' => false,
                'applies_to_delivery' => true,
                'applies_to_pickup' => true,
                'applies_to_state' => 'New York',
                'is_default_for_location' => true,
                'sort_order' => 22,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            
            // Ejemplos para Estados Unidos
            [
                'key' => 'florida_sales_tax',
                'name' => 'Florida Sales Tax',
                'description' => 'Florida state sales tax rate',
                'type' => 'percentage',
                'value' => 6.00,
                'is_active' => false,
                'applies_to_delivery' => true,
                'applies_to_pickup' => true,
                'applies_to_state' => 'Florida',
                'is_default_for_location' => true,
                'sort_order' => 30,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            
            [
                'key' => 'miami_delivery_fee',
                'name' => 'Miami Delivery Surcharge',
                'description' => 'Additional delivery fee for Miami area',
                'type' => 'fixed',
                'value' => 1.50,
                'is_active' => false,
                'applies_to_delivery' => true,
                'applies_to_pickup' => false,
                'applies_to_city' => 'Miami',
                'sort_order' => 31,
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
        // Eliminar las configuraciones agregadas
        DB::table('fee_settings')->whereIn('key', [
            'service_fee', 'packaging_fee', 'small_order_fee', 'express_delivery_fee',
            'night_delivery_fee', 'weekend_surcharge', 'long_distance_fee',
            'california_tax', 'texas_tax', 'new_york_tax', 'florida_sales_tax', 'miami_delivery_fee'
        ])->delete();
        
        // Eliminar las columnas agregadas
        Schema::table('fee_settings', function (Blueprint $table) {
            $table->dropColumn(['applies_to_state', 'applies_to_city', 'geographic_conditions', 'is_default_for_location']);
        });
    }
};
