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
            // Google Places integration fields
            $table->string('google_place_id')->nullable()->after('longitude');
            $table->text('formatted_address')->nullable()->after('google_place_id');
            $table->string('floor_suite')->nullable()->after('address');
            $table->string('brand_name')->nullable()->after('name');
            $table->string('country')->default('United States')->after('state');
            $table->json('google_data')->nullable()->after('formatted_address');
            $table->string('timezone')->nullable()->after('google_data');
            $table->string('business_status')->nullable()->after('timezone');
            $table->boolean('marketing_consent')->default(false)->after('business_status');
            
            // Index for better performance
            $table->index('google_place_id');
            $table->index(['city', 'state']);
            $table->index(['latitude', 'longitude']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('restaurants', function (Blueprint $table) {
            $table->dropIndex(['google_place_id']);
            $table->dropIndex(['city', 'state']);
            $table->dropIndex(['latitude', 'longitude']);
            
            $table->dropColumn([
                'google_place_id',
                'formatted_address',
                'floor_suite',
                'brand_name',
                'country',
                'google_data',
                'timezone',
                'business_status',
                'marketing_consent'
            ]);
        });
    }
}; 