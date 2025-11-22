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
        Schema::create('user_profiles', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->integer('interviews_joined')->default(0);
            $table->integer('questions_answered_correctly')->default(0);
            $table->integer('total_questions_answered')->default(0);
            $table->decimal('success_rate', 5, 2)->default(0.00);
            $table->text('preferred_interview_fields')->nullable(); // JSON field for user's preferred topics
            $table->text('bio')->nullable();
            $table->string('experience_level')->default('beginner'); // beginner, intermediate, advanced
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('user_profiles');
    }
};
