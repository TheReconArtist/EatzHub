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
        Schema::create('email_templates', function (Blueprint $table) {
            $table->id();
            $table->string('key')->unique(); // Clave única del template (ej: order.new)
            $table->string('name'); // Nombre descriptivo
            $table->text('description')->nullable(); // Descripción del template
            $table->string('category'); // Categoría (orders, users, restaurants, system)
            $table->string('subject'); // Asunto del email
            $table->longText('html_content'); // Contenido HTML
            $table->longText('text_content')->nullable(); // Contenido texto plano
            $table->json('variables')->nullable(); // Variables disponibles
            $table->json('default_variables')->nullable(); // Valores por defecto de variables
            $table->boolean('is_active')->default(true); // Si está activo
            $table->boolean('is_system')->default(false); // Si es plantilla del sistema (no editable)
            $table->string('language', 5)->default('es'); // Idioma de la plantilla
            $table->integer('sort_order')->default(0); // Orden de visualización
            $table->json('settings')->nullable(); // Configuraciones adicionales
            $table->timestamps();
            
            // Índices
            $table->index(['category', 'is_active']);
            $table->index(['language', 'is_active']);
            $table->index('sort_order');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('email_templates');
    }
};
