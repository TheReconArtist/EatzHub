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
            // Remove delivery configuration columns that are now centralized
            $table->dropColumn([
                'delivery_fee',
                'delivery_time',
                'delivery_radius',
                'minimum_order'
            ]);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('restaurants', function (Blueprint $table) {
            // Restore the columns in case we need to rollback
            $table->decimal('delivery_fee', 8, 2)->nullable()->after('is_pickup_enabled');
            $table->string('delivery_time', 255)->nullable()->after('delivery_fee');
            $table->decimal('delivery_radius', 8, 2)->default(5.00)->after('delivery_time');
            $table->decimal('minimum_order', 8, 2)->default(0.00)->after('delivery_radius');
        });
    }
};
