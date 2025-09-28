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
            // Nuevos campos para información adicional
            if (!Schema::hasColumn('restaurants', 'cuisine_type')) {
                $table->string('cuisine_type')->nullable()->after('closing_time');
            }
            
            if (!Schema::hasColumn('restaurants', 'delivery_time')) {
                $table->string('delivery_time')->nullable()->after('delivery_radius');
            }
            
            if (!Schema::hasColumn('restaurants', 'delivery_fee')) {
                $table->decimal('delivery_fee', 8, 2)->nullable()->after('delivery_radius');
            }
            
            if (!Schema::hasColumn('restaurants', 'minimum_order')) {
                $table->decimal('minimum_order', 8, 2)->nullable()->default(0.00)->after('delivery_fee');
            }
            
            if (!Schema::hasColumn('restaurants', 'rating')) {
                $table->decimal('rating', 3, 1)->nullable()->default(0.0)->after('minimum_order');
            }
            
            if (!Schema::hasColumn('restaurants', 'user_id')) {
                $table->foreignId('user_id')->nullable()->after('seller_id');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('restaurants', function (Blueprint $table) {
            // Primero eliminar la restricción de clave foránea si existe
            if (Schema::hasColumn('restaurants', 'user_id')) {
                $table->dropForeign(['user_id']);
            }
            
            $table->dropColumn([
                'cuisine_type',
                'delivery_time',
                'delivery_fee',
                'minimum_order',
                'rating',
                'user_id'
            ]);
        });
    }
};
