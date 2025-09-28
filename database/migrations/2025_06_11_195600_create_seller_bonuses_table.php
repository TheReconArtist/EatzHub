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
        Schema::create('seller_bonuses', function (Blueprint $table) {
            $table->id();
            $table->foreignId('seller_id')->constrained()->onDelete('cascade');
            $table->foreignId('goal_id')->nullable()->constrained('seller_goals')->onDelete('set null');
            
            // Información del bono
            $table->string('title'); // Título del bono
            $table->text('description')->nullable(); // Descripción
            $table->enum('type', [
                'goal_completion',   // Por completar meta
                'milestone',         // Por alcanzar hito
                'performance',       // Por rendimiento excepcional
                'recruitment',       // Por reclutar restaurantes
                'retention',         // Por retención de clientes
                'seasonal',          // Bono estacional
                'manual'             // Bono manual/administrativo
            ]);
            
            // Monto del bono
            $table->decimal('amount', 10, 2); // Monto en USD
            $table->enum('amount_type', ['fixed', 'percentage'])->default('fixed');
            $table->decimal('base_amount', 10, 2)->nullable(); // Base para cálculo de porcentaje
            
            // Condiciones de obtención
            $table->json('achievement_criteria'); // Criterios para obtener el bono
            $table->decimal('required_value', 10, 2)->nullable(); // Valor requerido
            $table->string('metric_type')->nullable(); // Tipo de métrica (restaurants, revenue, etc.)
            
            // Período de validez
            $table->date('valid_from')->nullable();
            $table->date('valid_until')->nullable();
            $table->boolean('is_recurring')->default(false); // Si se puede obtener múltiples veces
            
            // Estado del bono
            $table->enum('status', [
                'pending',      // Pendiente de lograr
                'achieved',     // Logrado, pendiente de pago
                'paid',         // Pagado
                'expired',      // Expirado sin lograr
                'cancelled'     // Cancelado
            ])->default('pending');
            
            // Fechas importantes
            $table->timestamp('achieved_at')->nullable(); // Cuándo se logró
            $table->timestamp('paid_at')->nullable(); // Cuándo se pagó
            $table->string('payment_reference')->nullable(); // Referencia del pago
            
            // Configuración adicional
            $table->integer('priority')->default(1); // Prioridad del bono
            $table->boolean('auto_calculate')->default(true); // Cálculo automático
            $table->json('notification_config')->nullable(); // Configuración de notificaciones
            $table->text('admin_notes')->nullable(); // Notas administrativas
            
            $table->timestamps();
            
            // Índices
            $table->index(['seller_id', 'status']);
            $table->index(['seller_id', 'type']);
            $table->index(['status', 'achieved_at']);
            $table->index(['valid_from', 'valid_until']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('seller_bonuses');
    }
};
