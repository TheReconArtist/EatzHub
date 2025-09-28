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
        Schema::create('seller_invitation_links', function (Blueprint $table) {
            $table->id();
            $table->foreignId('seller_id')->constrained()->onDelete('cascade');
            
            // Información del enlace
            $table->string('name'); // Nombre identificativo del enlace
            $table->text('description')->nullable(); // Descripción o propósito
            $table->string('unique_code', 32)->unique(); // Código único para el enlace
            $table->string('full_url')->nullable(); // URL completa generada
            
            // Configuración del enlace
            $table->enum('link_type', [
                'registration', // Para registro de restaurantes
                'landing',      // Para página de aterrizaje
                'promotion'     // Para promociones específicas
            ])->default('registration');
            
            // Tracking y estadísticas
            $table->integer('total_clicks')->default(0); // Total de clicks
            $table->integer('unique_clicks')->default(0); // Clicks únicos (por IP/usuario)
            $table->integer('conversions')->default(0); // Conversiones exitosas
            $table->decimal('conversion_rate', 5, 2)->default(0); // Tasa de conversión %
            
            // Configuración de caducidad
            $table->datetime('expires_at')->nullable(); // Fecha de caducidad
            $table->integer('max_uses')->nullable(); // Máximo número de usos
            $table->integer('current_uses')->default(0); // Usos actuales
            
            // Estado y configuración
            $table->boolean('is_active')->default(true);
            $table->json('utm_parameters')->nullable(); // Parámetros UTM para tracking
            $table->json('custom_data')->nullable(); // Datos personalizados
            
            // Metadatos de seguimiento
            $table->timestamp('last_clicked_at')->nullable(); // Último click
            $table->string('last_clicked_ip')->nullable(); // IP del último click
            $table->text('user_agent')->nullable(); // User agent del último click
            
            $table->timestamps();
            
            // Índices
            $table->index(['seller_id', 'is_active']);
            $table->index(['unique_code']);
            $table->index(['link_type']);
            $table->index(['expires_at']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('seller_invitation_links');
    }
};
