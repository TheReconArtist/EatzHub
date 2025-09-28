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
        Schema::create('restaurant_banking_info', function (Blueprint $table) {
            $table->id();
            $table->foreignId('restaurant_id')->constrained()->onDelete('cascade');
            
            // Información bancaria principal
            $table->string('bank_name')->nullable();
            $table->string('account_number')->nullable();
            $table->string('routing_number')->nullable();
            $table->string('account_type')->default('checking'); // checking, savings
            $table->string('account_holder_name')->nullable();
            
            // Información fiscal
            $table->string('tax_id')->nullable(); // RFC/EIN
            $table->string('tax_id_type')->default('ein'); // ein, ssn, itin
            
            // Dirección bancaria
            $table->string('bank_address')->nullable();
            $table->string('bank_city')->nullable();
            $table->string('bank_state')->nullable();
            $table->string('bank_zip_code')->nullable();
            $table->string('bank_country')->default('US');
            
            // Información adicional
            $table->string('swift_code')->nullable(); // Para transferencias internacionales
            $table->boolean('is_verified')->default(false);
            $table->timestamp('verified_at')->nullable();
            $table->text('verification_notes')->nullable();
            
            // Status y configuración
            $table->boolean('is_active')->default(true);
            $table->json('additional_info')->nullable();
            
            $table->timestamps();
            
            // Indexes
            $table->index(['restaurant_id', 'is_active']);
            $table->unique(['restaurant_id']); // Un solo registro por restaurante
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('restaurant_banking_info');
    }
};
