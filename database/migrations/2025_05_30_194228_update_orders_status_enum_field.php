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
        // Modificar el ENUM para añadir el valor 'refund_requested'
        DB::statement("ALTER TABLE orders MODIFY COLUMN status ENUM('pending','processing','preparing','ready_for_pickup','out_for_delivery','delivered','cancelled','refunded','refund_requested') NOT NULL DEFAULT 'pending'");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Revertir a los valores originales
        DB::statement("ALTER TABLE orders MODIFY COLUMN status ENUM('pending','processing','preparing','ready_for_pickup','out_for_delivery','delivered','cancelled','refunded') NOT NULL DEFAULT 'pending'");
    }
};
