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
        // Agregar el nuevo estado "awaiting_approval" al ENUM
        DB::statement("ALTER TABLE orders MODIFY COLUMN status ENUM(
            'pending','awaiting_approval','processing','preparing','ready_for_pickup',
            'out_for_delivery','delivered','cancelled','refunded','refund_requested',
            'refund_approved','refund_rejected','refund_partial'
        ) NOT NULL DEFAULT 'pending'");

        // Agregar campos adicionales para el sistema de aprobación
        Schema::table('orders', function (Blueprint $table) {
            $table->foreignId('approved_by')->nullable()->after('accepted_by')
                  ->constrained('users')->onDelete('set null');
            $table->timestamp('approved_at')->nullable()->after('accepted_at');
            $table->text('approval_notes')->nullable()->after('notes');
            $table->string('stripe_payment_intent_id')->nullable()->after('payment_id');
            $table->boolean('payment_authorized')->default(false)->after('payment_status');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Eliminar campos agregados
        Schema::table('orders', function (Blueprint $table) {
            $table->dropForeign(['approved_by']);
            $table->dropColumn('approved_by');
            $table->dropColumn('approved_at');
            $table->dropColumn('approval_notes');
            $table->dropColumn('stripe_payment_intent_id');
            $table->dropColumn('payment_authorized');
        });

        // Revertir el ENUM a su estado anterior
        DB::statement("ALTER TABLE orders MODIFY COLUMN status ENUM(
            'pending','processing','preparing','ready_for_pickup','out_for_delivery',
            'delivered','cancelled','refunded','refund_requested','refund_approved',
            'refund_rejected','refund_partial'
        ) NOT NULL DEFAULT 'pending'");
    }
};
