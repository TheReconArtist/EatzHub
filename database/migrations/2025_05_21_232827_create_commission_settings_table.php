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
        Schema::create('commission_settings', function (Blueprint $table) {
            $table->id();
            $table->string('type'); // 'global', 'restaurant', 'special_event', 'time_based', 'weather_based', 'demand_based'
            $table->decimal('rate', 5, 2); // Tasa de comisión en porcentaje
            $table->foreignId('restaurant_id')->nullable();
            $table->string('name'); // Nombre de la regla (ej. 'Evento especial', 'Horario nocturno')
            $table->text('description')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamp('start_time')->nullable(); // Para comisiones basadas en tiempo
            $table->timestamp('end_time')->nullable(); // Para comisiones basadas en tiempo
            $table->json('conditions')->nullable(); // Condiciones específicas en formato JSON
            $table->integer('priority')->default(0); // Prioridad para resolución de conflictos
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('commission_settings');
    }
};
