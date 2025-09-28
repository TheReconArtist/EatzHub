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
        Schema::create('settings', function (Blueprint $table) {
            $table->id();
            $table->string('key')->unique();
            $table->text('value')->nullable();
            $table->string('group')->default('general');
            $table->string('type')->default('text'); // text, boolean, select, textarea, file, color, etc.
            $table->text('options')->nullable(); // Para tipos select, se guardan las opciones en JSON
            $table->string('name')->nullable(); // Nombre amigable para mostrar en la interfaz
            $table->text('description')->nullable(); // Descripción o ayuda
            $table->integer('order')->default(0); // Para ordenar en la interfaz
            $table->boolean('is_public')->default(false); // Si es accesible públicamente o solo admin
            $table->boolean('encrypted')->default(false); // Si el valor debe estar encriptado
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('settings');
    }
}; 