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
        Schema::create('user_achievements', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->string('achievement_type'); // 'score_milestone', 'interview_count', 'skill_mastery', etc.
            $table->string('achievement_name'); // 'First Interview', 'Perfect Score', 'JavaScript Expert'
            $table->text('description')->nullable();
            $table->string('badge_icon')->nullable(); // Icon class or image path
            $table->string('badge_color')->default('blue'); // Color for the badge
            $table->json('metadata')->nullable(); // Additional data like score, count, etc.
            $table->timestamp('earned_at');
            $table->boolean('is_featured')->default(false); // Show on profile
            $table->timestamps();
            
            // Ensure unique achievements per user
            $table->unique(['user_id', 'achievement_type', 'achievement_name']);
            $table->index(['user_id', 'earned_at']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('user_achievements');
    }
};
