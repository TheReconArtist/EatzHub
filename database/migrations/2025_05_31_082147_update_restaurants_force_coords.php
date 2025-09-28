<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Actualizar todos los restaurantes para asignar coordenadas predeterminadas
        // si no tienen coordenadas válidas
        DB::table('restaurants')->whereNull('latitude')->orWhere('latitude', 0)
            ->update(['latitude' => 10.9201]);
            
        DB::table('restaurants')->whereNull('longitude')->orWhere('longitude', 0)
            ->update(['longitude' => -74.8129]);
            
        // También asegurar que todos tengan ciudad, estado y código postal
        DB::table('restaurants')->whereNull('city')->orWhere('city', '')
            ->update(['city' => 'West Palm Beach']);
            
        DB::table('restaurants')->whereNull('state')->orWhere('state', '')
            ->update(['state' => 'Florida']);
            
        DB::table('restaurants')->whereNull('zip_code')->orWhere('zip_code', '')
            ->update(['zip_code' => '33415']);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // No necesitamos hacer nada en el down, ya que no podemos saber qué valores
        // tenían antes estos campos
    }
};
