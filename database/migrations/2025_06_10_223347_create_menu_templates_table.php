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
        Schema::create('menu_templates', function (Blueprint $table) {
            $table->id();
            $table->string('name')->comment('Template name (e.g., "Italian Restaurant", "Mexican Cantina")');
            $table->text('description')->nullable()->comment('Template description');
            $table->string('cuisine_type')->nullable()->comment('Type of cuisine (italian, mexican, asian, etc.)');
            $table->string('restaurant_type')->nullable()->comment('Type of restaurant (fast_food, fine_dining, cafe, etc.)');
            $table->string('image')->nullable()->comment('Template preview image');
            $table->json('tags')->nullable()->comment('Tags for filtering templates');
            $table->boolean('is_active')->default(true)->comment('If template is available for use');
            $table->boolean('is_featured')->default(false)->comment('Featured templates appear first');
            $table->integer('usage_count')->default(0)->comment('How many times template was used');
            $table->decimal('estimated_setup_cost', 10, 2)->nullable()->comment('Estimated cost to setup this menu');
            $table->text('setup_notes')->nullable()->comment('Notes about setting up this template');
            $table->timestamps();
            
            $table->index(['cuisine_type', 'restaurant_type']);
            $table->index(['is_active', 'is_featured']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('menu_templates');
    }
};
