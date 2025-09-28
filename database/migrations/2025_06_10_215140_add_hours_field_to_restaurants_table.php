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
        Schema::table('restaurants', function (Blueprint $table) {
            // Agregar campo JSON para horarios avanzados por día de la semana
            if (!Schema::hasColumn('restaurants', 'hours')) {
                $table->json('hours')->nullable()->after('closing_time')
                      ->comment('Horarios detallados por día de la semana en formato JSON');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('restaurants', function (Blueprint $table) {
            if (Schema::hasColumn('restaurants', 'hours')) {
                $table->dropColumn('hours');
            }
        });
    }
};
