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
        Schema::create('performance_analytics', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->foreignId('interview_field_id')->constrained()->onDelete('cascade');
            
            // Time-based analytics
            $table->date('analytics_date');
            $table->string('period_type'); // 'daily', 'weekly', 'monthly'
            
            // Performance metrics
            $table->integer('total_interviews')->default(0);
            $table->decimal('average_score', 5, 2)->default(0);
            $table->decimal('best_score', 5, 2)->default(0);
            $table->decimal('improvement_rate', 5, 2)->default(0); // % improvement over time
            
            // Skill-specific analytics
            $table->json('skill_performance')->nullable(); // Performance by skill area
            $table->json('difficulty_trends')->nullable(); // Performance by difficulty over time
            $table->json('time_analytics')->nullable(); // Response time analysis
            
            // Comparative analytics
            $table->integer('rank_percentile')->nullable(); // User's rank compared to others
            $table->decimal('peer_average', 5, 2)->nullable(); // Average score of peers
            $table->json('strengths')->nullable(); // Array of strong areas
            $table->json('weaknesses')->nullable(); // Array of areas needing improvement
            
            $table->timestamps();
            
            // Indexes for analytics queries
            $table->index(['user_id', 'analytics_date']);
            $table->index(['interview_field_id', 'analytics_date']);
            $table->index(['period_type', 'analytics_date']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('performance_analytics');
    }
};
