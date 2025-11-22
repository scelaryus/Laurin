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
        Schema::create('public_room_participants', function (Blueprint $table) {
            $table->id();
            $table->foreignId('room_id')->constrained('public_interview_rooms')->onDelete('cascade');
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->enum('role', ['interviewer', 'interviewee'])->default('interviewee');
            $table->enum('status', ['waiting', 'active', 'left'])->default('waiting');
            $table->timestamp('joined_at')->nullable();
            $table->timestamp('left_at')->nullable();
            $table->timestamps();
            
            $table->unique(['room_id', 'user_id']); // Prevent duplicate participants
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('public_room_participants');
    }
};
