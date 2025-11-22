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
        Schema::create('matchmaking_queues', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->foreignId('interview_field_id')->constrained()->onDelete('cascade');
            $table->enum('preferred_role', ['interviewer', 'interviewee', 'any'])->default('any');
            $table->enum('status', ['waiting', 'matched', 'cancelled'])->default('waiting');
            $table->timestamp('joined_at');
            $table->timestamp('matched_at')->nullable();
            $table->timestamp('timeout_at')->nullable();
            $table->timestamps();
            
            $table->index(['status', 'interview_field_id', 'joined_at']);
            $table->index(['user_id', 'status']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('matchmaking_queues');
    }
};
