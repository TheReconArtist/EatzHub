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
        Schema::table('users', function (Blueprint $table) {
            // Primero verificamos si existe la columna role_id para evitar duplicados
            if (!Schema::hasColumn('users', 'role_id')) {
                // Añadir la columna role_id pero permitir NULL para mantener compatibilidad
                $table->foreignId('role_id')->nullable()->constrained()->onDelete('set null');
            }
            
            // Mantener la columna role existente para compatibilidad con código actual
            if (!Schema::hasColumn('users', 'role')) {
                $table->string('role')->nullable();
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            // Eliminar la columna role_id si existe
            if (Schema::hasColumn('users', 'role_id')) {
                $table->dropForeign(['role_id']);
                $table->dropColumn('role_id');
            }
        });
    }
};
