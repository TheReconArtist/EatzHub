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
        Schema::create('restaurant_fee_settings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('restaurant_id')->constrained()->onDelete('cascade');
            $table->foreignId('fee_setting_id')->constrained()->onDelete('cascade');
            $table->decimal('custom_value', 10, 2)->nullable(); // Override value if needed
            $table->boolean('is_active')->default(true);
            $table->text('notes')->nullable(); // Admin notes about why this fee is applied
            $table->foreignId('assigned_by')->constrained('users'); // Which admin assigned this
            $table->timestamp('assigned_at')->useCurrent();
            $table->timestamps();
            
            // Ensure unique combination of restaurant and fee setting
            $table->unique(['restaurant_id', 'fee_setting_id']);
            
            // Indexes for performance
            $table->index(['restaurant_id', 'is_active']);
            $table->index('fee_setting_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('restaurant_fee_settings');
    }
};
