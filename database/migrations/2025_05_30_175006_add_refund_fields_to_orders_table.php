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
            $table->timestamp('refunded_at')->nullable()->after('delivered_at');
            $table->string('refund_reason')->nullable()->after('refunded_at');
            $table->decimal('refund_amount', 10, 2)->nullable()->after('refund_reason');
            $table->text('refund_notes')->nullable()->after('refund_amount');
            $table->foreignId('refunded_by')->nullable()->after('refund_notes')
                  ->references('id')->on('users')->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropForeign(['refunded_by']);
            $table->dropColumn(['refunded_at', 'refund_reason', 'refund_amount', 'refund_notes', 'refunded_by']);
        });
    }
};
