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
            // Add service option columns if they don't exist
            if (!Schema::hasColumn('restaurants', 'is_delivery_enabled')) {
                $table->boolean('is_delivery_enabled')->default(true)->after('is_open');
            }
            if (!Schema::hasColumn('restaurants', 'is_pickup_enabled')) {
                $table->boolean('is_pickup_enabled')->default(true)->after('is_delivery_enabled');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('restaurants', function (Blueprint $table) {
            $table->dropColumn(['is_delivery_enabled', 'is_pickup_enabled']);
        });
    }
};
