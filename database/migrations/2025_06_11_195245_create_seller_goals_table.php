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
        Schema::create('seller_goals', function (Blueprint $table) {
            $table->id();
            $table->foreignId('seller_id')->constrained()->onDelete('cascade');
            
            // Información de la meta
            $table->string('title'); // Nombre de la meta
            $table->text('description')->nullable(); // Descripción detallada
            $table->enum('type', [
                'restaurants', // Meta de número de restaurantes
                'revenue',     // Meta de ingresos
                'orders',      // Meta de órdenes procesadas
                'custom'       // Meta personalizada
            ]);
            
            // Objetivo y progreso
            $table->decimal('target_value', 10, 2); // Valor objetivo
            $table->decimal('current_value', 10, 2)->default(0); // Progreso actual
            $table->string('unit')->default('count'); // Unidad (count, usd, percentage, etc.)
            
            // Período de tiempo
            $table->enum('period_type', ['monthly', 'quarterly', 'annual', 'custom']);
            $table->date('start_date');
            $table->date('end_date');
            
            // Bonificación asociada (opcional)
            $table->decimal('bonus_amount', 8, 2)->nullable(); // Monto del bono por cumplir
            $table->enum('bonus_type', ['fixed', 'percentage'])->default('fixed');
            
            // Estado de la meta
            $table->enum('status', ['active', 'completed', 'failed', 'paused'])->default('active');
            $table->timestamp('completed_at')->nullable();
            $table->decimal('completion_percentage', 5, 2)->default(0); // 0-100%
            
            // Configuración de seguimiento
            $table->boolean('auto_track')->default(true); // Seguimiento automático
            $table->json('tracking_config')->nullable(); // Configuración de tracking
            
            // Metadatos
            $table->boolean('is_active')->default(true);
            $table->integer('priority')->default(1); // 1-5, 1=alta prioridad
            $table->json('notifications_config')->nullable(); // Configuración de notificaciones
            
            $table->timestamps();
            
            // Índices
            $table->index(['seller_id', 'status']);
            $table->index(['seller_id', 'period_type']);
            $table->index(['start_date', 'end_date']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('seller_goals');
    }
};
