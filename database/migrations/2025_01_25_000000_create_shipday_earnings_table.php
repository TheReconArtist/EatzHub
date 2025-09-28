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
        Schema::create('shipday_earnings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('order_id')->constrained()->onDelete('cascade');
            $table->string('order_number')->index();
            
            // Montos que debe EatzHub a Shipday
            $table->decimal('delivery_fee_fixed', 8, 2)->default(5.90); // $5.90 fijo
            $table->decimal('tip_amount', 8, 2)->default(0.00);          // 100% del tip
            $table->decimal('total_amount', 8, 2);                       // Total a pagar a Shipday
            
            // Control de pagos
            $table->enum('status', ['pending', 'paid', 'cancelled'])->default('pending');
            $table->timestamp('earned_at')->useCurrent(); // Cuándo se generó
            $table->timestamp('paid_at')->nullable();     // Cuándo se pagó
            $table->string('payment_reference')->nullable(); // Referencia del pago
            
            // Metadatos para tracking
            $table->json('payment_details')->nullable(); // Detalles del pago (transfer_id, etc)
            $table->text('notes')->nullable();
            
            $table->timestamps();
            
            // Índices para performance
            $table->index(['status', 'earned_at']);
            $table->index(['paid_at']);
            $table->index('order_number');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('shipday_earnings');
    }
}; 