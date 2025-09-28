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
        // Fix Platform Fee (Delivery) type from 'fixed' to 'percentage'
        // and update descriptions to English
        DB::table('fee_settings')->where('key', 'platform_fee_delivery')->update([
            'type' => 'percentage',
            'value' => 3.50, // 3.5% instead of $1.50 fixed
            'name' => 'Platform Fee (Delivery)',
            'description' => 'Platform commission for delivery orders (percentage of subtotal)',
            'updated_at' => now(),
        ]);

        // Update Sales Tax Rate description to English
        DB::table('fee_settings')->where('key', 'sales_tax_rate')->update([
            'name' => 'Sales Tax Rate',
            'description' => 'Sales tax applied to all orders (varies by location)',
            'updated_at' => now(),
        ]);

        // Update Platform Fee (Pickup) description to English
        DB::table('fee_settings')->where('key', 'platform_fee_pickup')->update([
            'name' => 'Platform Fee (Pickup)',
            'description' => 'Platform commission for pickup orders (percentage of subtotal)',
            'updated_at' => now(),
        ]);

        // Update Delivery Fee description to English
        DB::table('fee_settings')->where('key', 'delivery_fee')->update([
            'name' => 'Delivery Fee',
            'description' => 'Fixed base delivery fee charged to customers',
            'updated_at' => now(),
        ]);

        // Update Merchant Processing Fee description to be clearer
        DB::table('fee_settings')->where('key', 'merchant_fee_rate')->update([
            'name' => 'Merchant Processing Fee',
            'description' => 'Payment processing fee (2.9% Stripe + 0.3¢ per transaction + platform markup)',
            'value' => 3.42, // 2.9% + 0.52% markup to cover per-transaction costs
            'updated_at' => now(),
        ]);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Revert Platform Fee (Delivery) back to fixed
        DB::table('fee_settings')->where('key', 'platform_fee_delivery')->update([
            'type' => 'fixed',
            'value' => 1.50,
            'name' => 'Platform Fee (Delivery)',
            'description' => 'Tarifa de plataforma para pedidos de delivery',
            'updated_at' => now(),
        ]);

        // Revert other descriptions back to Spanish
        DB::table('fee_settings')->where('key', 'sales_tax_rate')->update([
            'description' => 'Impuesto sobre ventas aplicado a todos los pedidos',
            'updated_at' => now(),
        ]);

        DB::table('fee_settings')->where('key', 'platform_fee_pickup')->update([
            'description' => 'Tarifa de plataforma para pedidos de pickup (% del subtotal)',
            'updated_at' => now(),
        ]);

        DB::table('fee_settings')->where('key', 'delivery_fee')->update([
            'description' => 'Tarifa de entrega para pedidos de delivery',
            'updated_at' => now(),
        ]);

        DB::table('fee_settings')->where('key', 'merchant_fee_rate')->update([
            'description' => 'Tarifa de procesamiento de pagos (Stripe + procesamiento)',
            'value' => 3.42,
            'updated_at' => now(),
        ]);
    }
};