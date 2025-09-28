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
        Schema::table('orders', function (Blueprint $table) {
            $table->string('shipday_order_id')->nullable()->after('refund_photos');
            $table->string('shipday_reference')->nullable()->after('shipday_order_id');
            $table->string('shipday_tracking_url')->nullable()->after('shipday_reference');
            $table->string('shipday_status')->nullable()->after('shipday_tracking_url');
            $table->json('shipday_details')->nullable()->after('shipday_status');
            $table->string('shipday_carrier_id')->nullable()->after('shipday_details');
            $table->string('shipday_carrier_name')->nullable()->after('shipday_carrier_id');
            $table->timestamp('shipday_pickup_time')->nullable()->after('shipday_carrier_name');
            $table->timestamp('shipday_delivery_time')->nullable()->after('shipday_pickup_time');
            $table->decimal('shipday_fee', 8, 2)->nullable()->after('shipday_delivery_time');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropColumn([
                'shipday_order_id',
                'shipday_reference',
                'shipday_tracking_url',
                'shipday_status',
                'shipday_details',
                'shipday_carrier_id',
                'shipday_carrier_name',
                'shipday_pickup_time',
                'shipday_delivery_time',
                'shipday_fee'
            ]);
        });
    }
};
