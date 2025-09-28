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
        // Agregar campos a la tabla sellers existente
        Schema::table('sellers', function (Blueprint $table) {
            $table->enum('seller_type', ['local', 'territorial'])->default('local')->after('is_active');
            $table->decimal('territorial_commission_rate', 5, 2)->nullable()->after('seller_type')->comment('Porcentaje de comisión para sellers territoriales');
            $table->json('assigned_zones')->nullable()->after('territorial_commission_rate')->comment('Estados/ciudades asignadas para sellers territoriales');
            $table->boolean('exclusive_territory')->default(false)->after('assigned_zones')->comment('Si tiene exclusividad en su territorio');
        });

        // Crear tabla para gestión de zonas territoriales
        Schema::create('seller_territories', function (Blueprint $table) {
            $table->id();
            $table->foreignId('seller_id')->constrained()->onDelete('cascade');
            $table->string('state')->nullable();
            $table->string('city')->nullable();
            $table->string('zip_code')->nullable();
            $table->boolean('is_exclusive')->default(true);
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            // Índices para optimizar búsquedas
            $table->index(['state', 'city']);
            $table->index(['seller_id', 'is_active']);
        });

        // Agregar seller_id a restaurants para identificar propiedad
        Schema::table('restaurants', function (Blueprint $table) {
            $table->foreignId('affiliated_by_seller_id')->nullable()->after('user_id')->constrained('sellers')->onDelete('set null');
            $table->timestamp('affiliated_at')->nullable()->after('affiliated_by_seller_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('restaurants', function (Blueprint $table) {
            $table->dropForeign(['affiliated_by_seller_id']);
            $table->dropColumn(['affiliated_by_seller_id', 'affiliated_at']);
        });

        Schema::dropIfExists('seller_territories');

        Schema::table('sellers', function (Blueprint $table) {
            $table->dropColumn(['seller_type', 'territorial_commission_rate', 'assigned_zones', 'exclusive_territory']);
        });
    }
}; 