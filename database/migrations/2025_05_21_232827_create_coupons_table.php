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
        Schema::create('coupons', function (Blueprint $table) {
            $table->id();
            $table->string('code')->unique();
            $table->string('name');
            $table->text('description')->nullable();
            $table->enum('type', ['percentage', 'fixed'])->default('percentage');
            $table->decimal('value', 10, 2); // Porcentaje o valor fijo
            $table->decimal('min_order_amount', 10, 2)->nullable(); // Monto mínimo de pedido
            $table->decimal('max_discount_amount', 10, 2)->nullable(); // Monto máximo de descuento
            $table->integer('usage_limit')->nullable(); // Límite de uso total
            $table->integer('usage_limit_per_user')->nullable(); // Límite de uso por usuario
            $table->foreignId('restaurant_id')->nullable(); // Para cupones específicos de restaurante
            $table->boolean('is_active')->default(true);
            $table->timestamp('starts_at')->nullable();
            $table->timestamp('expires_at')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('coupons');
    }
};
