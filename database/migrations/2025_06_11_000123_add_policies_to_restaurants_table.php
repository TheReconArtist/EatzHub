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
            // Políticas y términos del restaurante
            $table->text('privacy_policy')->nullable()->after('contact_settings');
            $table->text('terms_of_service')->nullable()->after('privacy_policy');
            $table->text('restaurant_policies')->nullable()->after('terms_of_service');
            $table->text('cancellation_policy')->nullable()->after('restaurant_policies');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('restaurants', function (Blueprint $table) {
            $table->dropColumn([
                'privacy_policy',
                'terms_of_service',
                'restaurant_policies',
                'cancellation_policy'
            ]);
        });
    }
};
