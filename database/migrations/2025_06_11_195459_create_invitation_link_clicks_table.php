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
        Schema::create('invitation_link_clicks', function (Blueprint $table) {
            $table->id();
            $table->foreignId('invitation_link_id')->constrained('seller_invitation_links')->onDelete('cascade');
            $table->foreignId('seller_id')->constrained()->onDelete('cascade');
            
            // Información del click
            $table->string('ip_address', 45); // Soporte para IPv6
            $table->text('user_agent')->nullable();
            $table->string('referer_url')->nullable(); // De dónde viene el usuario
            $table->string('landing_page')->nullable(); // Página donde llegó
            
            // Información geográfica (opcional)
            $table->string('country', 2)->nullable(); // Código de país
            $table->string('city')->nullable();
            $table->string('region')->nullable();
            
            // Información del dispositivo
            $table->string('device_type')->nullable(); // mobile, desktop, tablet
            $table->string('browser')->nullable();
            $table->string('operating_system')->nullable();
            
            // Tracking de conversión
            $table->boolean('converted')->default(false); // Si resultó en conversión
            $table->foreignId('restaurant_id')->nullable()->constrained()->onDelete('set null'); // Restaurante registrado
            $table->timestamp('converted_at')->nullable(); // Cuando se convirtió
            
            // Identificación de usuario único
            $table->string('session_id')->nullable(); // ID de sesión
            $table->string('fingerprint_hash')->nullable(); // Hash único del dispositivo
            $table->boolean('is_unique_visitor')->default(true); // Si es visitante único
            
            $table->timestamps();
            
            // Índices
            $table->index(['invitation_link_id', 'created_at']);
            $table->index(['seller_id', 'created_at']);
            $table->index(['ip_address', 'created_at']);
            $table->index(['converted', 'created_at']);
            $table->index(['fingerprint_hash']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('invitation_link_clicks');
    }
};
