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
        Schema::create('evaluations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('interview_id')->constrained()->onDelete('cascade');
            $table->foreignId('evaluator_id')->constrained('users')->onDelete('cascade');
            $table->foreignId('candidate_id')->constrained('users')->onDelete('cascade');
            
            // Overall scores (0-100)
            $table->integer('overall_score')->default(0);
            $table->integer('technical_score')->default(0);
            $table->integer('communication_score')->default(0);
            $table->integer('problem_solving_score')->default(0);
            $table->integer('time_management_score')->default(0);
            $table->integer('confidence_score')->default(0);
            
            // Detailed ratings (1-5 scale)
            $table->integer('technical_knowledge')->default(1);
            $table->integer('communication_clarity')->default(1);
            $table->integer('problem_solving_approach')->default(1);
            $table->integer('code_quality')->default(1);
            $table->integer('time_management')->default(1);
            $table->integer('confidence_level')->default(1);
            $table->integer('adaptability')->default(1);
            $table->integer('attention_to_detail')->default(1);
            
            // Evaluation details
            $table->text('strengths')->nullable();
            $table->text('weaknesses')->nullable();
            $table->text('recommendations')->nullable();
            $table->text('overall_feedback')->nullable();
            
            // Recommendation
            $table->enum('recommendation', ['hire', 'no_hire', 'maybe', 'strong_hire'])->default('maybe');
            $table->text('recommendation_reason')->nullable();
            
            // Status and metadata
            $table->enum('status', ['draft', 'completed', 'reviewed'])->default('draft');
            $table->timestamp('evaluated_at')->nullable();
            $table->timestamp('reviewed_at')->nullable();
            $table->json('evaluation_criteria')->nullable(); // Store custom criteria scores
            
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('evaluations');
    }
};
