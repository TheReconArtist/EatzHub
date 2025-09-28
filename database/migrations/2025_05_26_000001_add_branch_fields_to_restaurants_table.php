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
            $table->foreignId('parent_restaurant_id')->nullable()->after('id')
                  ->references('id')->on('restaurants')->onDelete('set null');
            $table->boolean('is_branch')->default(false)->after('parent_restaurant_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('restaurants', function (Blueprint $table) {
            $table->dropForeign(['parent_restaurant_id']);
            $table->dropColumn(['parent_restaurant_id', 'is_branch']);
        });
    }
}; 