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
        Schema::create('transfers', function (Blueprint $table) {
            $table->id();
            $table->string('stripe_transfer_id')->unique(); // ID de Stripe
            $table->foreignId('order_id')->constrained()->onDelete('cascade');
            $table->foreignId('restaurant_id')->constrained()->onDelete('cascade');
            $table->string('payment_intent_id'); // ID del PaymentIntent
            $table->decimal('amount', 10, 2); // Monto transferido
            $table->string('currency', 3)->default('usd');
            $table->enum('status', ['pending', 'paid', 'failed', 'canceled'])->default('pending');
            $table->text('description')->nullable();
            $table->json('metadata')->nullable(); // Metadata adicional
            $table->timestamp('processed_at')->nullable(); // Cuando se procesó
            $table->timestamp('failed_at')->nullable(); // Cuando falló
            $table->text('failure_reason')->nullable(); // Razón del fallo
            $table->timestamps();
            
            // Índices para optimizar consultas
            $table->index(['restaurant_id', 'status']);
            $table->index(['order_id']);
            $table->index(['payment_intent_id']);
            $table->index(['processed_at']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('transfers');
    }
};
