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
        // Primero modificamos el ENUM para añadir los nuevos estados de devolución
        DB::statement("ALTER TABLE orders MODIFY COLUMN status ENUM(
            'pending','processing','preparing','ready_for_pickup','out_for_delivery',
            'delivered','cancelled','refunded','refund_requested','refund_approved',
            'refund_rejected','refund_partial'
        ) NOT NULL DEFAULT 'pending'");

        // Añadimos campos adicionales para la gestión de devoluciones
        Schema::table('orders', function (Blueprint $table) {
            $table->text('refund_admin_notes')->nullable()->after('refund_notes');
            $table->decimal('approved_refund_amount', 10, 2)->nullable()->after('refund_amount');
            $table->dateTime('refund_response_at')->nullable()->after('refunded_at');
            $table->foreignId('refund_responded_by')->nullable()->after('refunded_by')
                  ->constrained('users')->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Eliminar los campos añadidos
        Schema::table('orders', function (Blueprint $table) {
            $table->dropColumn('refund_admin_notes');
            $table->dropColumn('approved_refund_amount');
            $table->dropColumn('refund_response_at');
            $table->dropForeign(['refund_responded_by']);
            $table->dropColumn('refund_responded_by');
        });

        // Revertir el ENUM a su estado anterior
        DB::statement("ALTER TABLE orders MODIFY COLUMN status ENUM(
            'pending','processing','preparing','ready_for_pickup','out_for_delivery',
            'delivered','cancelled','refunded','refund_requested'
        ) NOT NULL DEFAULT 'pending'");
    }
};
