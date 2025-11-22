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
        Schema::create('interview_results', function (Blueprint $table) {
            $table->id();
            $table->foreignId('interview_id')->constrained()->onDelete('cascade');
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->foreignId('interview_field_id')->constrained()->onDelete('cascade');
            
            // Performance metrics
            $table->integer('total_questions')->default(0);
            $table->integer('correct_answers')->default(0);
            $table->integer('incorrect_answers')->default(0);
            $table->integer('timeout_answers')->default(0);
            $table->decimal('score_percentage', 5, 2)->default(0);
            $table->integer('total_time_seconds')->default(0);
            $table->decimal('average_response_time', 8, 2)->default(0);
            
            // Difficulty breakdown
            $table->json('difficulty_breakdown')->nullable(); // {beginner: {correct: 3, total: 5}, intermediate: {...}}
            $table->json('skill_analysis')->nullable(); // Analysis of strengths/weaknesses
            
            // Interview metadata
            $table->timestamp('started_at')->nullable();
            $table->timestamp('completed_at')->nullable();
            $table->integer('duration_minutes')->default(0);
            $table->enum('status', ['in_progress', 'completed', 'abandoned'])->default('in_progress');
            
            // Feedback and notes
            $table->text('interviewer_notes')->nullable();
            $table->text('candidate_feedback')->nullable();
            $table->integer('overall_rating')->nullable(); // 1-5 star rating
            
            $table->timestamps();
            
            // Indexes for performance
            $table->index(['user_id', 'created_at']);
            $table->index(['interview_field_id', 'score_percentage']);
            $table->index(['status', 'completed_at']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('interview_results');
    }
};
