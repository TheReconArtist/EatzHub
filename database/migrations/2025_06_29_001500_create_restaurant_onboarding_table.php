<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('restaurant_onboarding', function (Blueprint $table) {
            $table->id();
            $table->foreignId('restaurant_id')->constrained()->onDelete('cascade');
            $table->json('completed_steps')->nullable(); // Array of completed step IDs
            $table->json('step_data')->nullable(); // Store step-specific data
            $table->integer('current_step')->default(1);
            $table->integer('total_steps')->default(8);
            $table->decimal('progress_percentage', 5, 2)->default(0.00);
            $table->boolean('is_completed')->default(false);
            $table->timestamp('started_at')->nullable();
            $table->timestamp('completed_at')->nullable();
            $table->timestamp('last_activity_at')->nullable();
            $table->timestamps();
            
            $table->index(['restaurant_id', 'is_completed']);
        });
    }

    public function down()
    {
        Schema::dropIfExists('restaurant_onboarding');
    }
}; 