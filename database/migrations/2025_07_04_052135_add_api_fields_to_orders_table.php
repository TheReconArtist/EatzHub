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
        Schema::table('orders', function (Blueprint $table) {
            // Campos para coordenadas de entrega
            $table->decimal('delivery_latitude', 10, 8)->nullable()->after('delivery_address');
            $table->decimal('delivery_longitude', 11, 8)->nullable()->after('delivery_latitude');
            
            // Campo para el Payment Intent de Stripe
            $table->string('stripe_payment_intent_id')->nullable()->after('payment_status');
            
            // Campos para timestamps de estado de la orden
            $table->timestamp('confirmed_at')->nullable()->after('updated_at');
            $table->timestamp('preparing_at')->nullable()->after('confirmed_at');
            $table->timestamp('ready_at')->nullable()->after('preparing_at');
            $table->timestamp('out_for_delivery_at')->nullable()->after('ready_at');
            $table->timestamp('delivered_at')->nullable()->after('out_for_delivery_at');
            $table->timestamp('cancelled_at')->nullable()->after('delivered_at');
            
            // Campo para razón de cancelación
            $table->text('cancellation_reason')->nullable()->after('cancelled_at');
            
            // Campo para tiempo estimado de entrega
            $table->timestamp('estimated_delivery_time')->nullable()->after('cancellation_reason');
            
            // Índices para mejorar performance
            $table->index('stripe_payment_intent_id');
            $table->index(['delivery_latitude', 'delivery_longitude']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropIndex(['stripe_payment_intent_id']);
            $table->dropIndex(['delivery_latitude', 'delivery_longitude']);
            
            $table->dropColumn([
                'delivery_latitude',
                'delivery_longitude',
                'stripe_payment_intent_id',
                'confirmed_at',
                'preparing_at',
                'ready_at',
                'out_for_delivery_at',
                'delivered_at',
                'cancelled_at',
                'cancellation_reason',
                'estimated_delivery_time'
            ]);
        });
    }
};
