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
        Schema::table('products', function (Blueprint $table) {
            // Campos para horarios específicos del producto
            $table->boolean('has_specific_hours')->default(false)->after('is_available')
                  ->comment('Si el producto tiene horarios específicos de disponibilidad');
            
            $table->json('availability_hours')->nullable()->after('has_specific_hours')
                  ->comment('Horarios específicos de disponibilidad del producto por día');
            
            $table->time('default_start_time')->nullable()->after('availability_hours')
                  ->comment('Hora de inicio por defecto para todos los días');
            
            $table->time('default_end_time')->nullable()->after('default_start_time')
                  ->comment('Hora de fin por defecto para todos los días');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->dropColumn([
                'has_specific_hours',
                'availability_hours', 
                'default_start_time',
                'default_end_time'
            ]);
        });
    }
};
