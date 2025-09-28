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
        Schema::create('menu_template_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('menu_template_id')->constrained()->onDelete('cascade');
            $table->foreignId('category_id')->constrained()->onDelete('cascade');
            $table->string('name')->comment('Product name in template');
            $table->text('description')->nullable()->comment('Product description');
            $table->decimal('suggested_price', 8, 2)->comment('Suggested price for this item');
            $table->decimal('min_price', 8, 2)->nullable()->comment('Minimum recommended price');
            $table->decimal('max_price', 8, 2)->nullable()->comment('Maximum recommended price');
            $table->string('image')->nullable()->comment('Template item image');
            $table->json('suggested_options')->nullable()->comment('Suggested product options (sizes, extras)');
            $table->json('ingredients')->nullable()->comment('Typical ingredients for this item');
            $table->text('preparation_notes')->nullable()->comment('Notes about preparing this item');
            $table->integer('popularity_score')->default(0)->comment('How popular this item typically is');
            $table->boolean('is_signature')->default(false)->comment('If this is a signature/must-have item');
            $table->boolean('is_optional')->default(false)->comment('If restaurants can skip this item');
            $table->integer('sort_order')->default(0)->comment('Display order within category');
            $table->timestamps();
            
            $table->index(['menu_template_id', 'category_id']);
            $table->index(['is_signature', 'popularity_score']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('menu_template_items');
    }
};
