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
        Schema::create('public_interview_rooms', function (Blueprint $table) {
            $table->id();
            $table->string('room_code', 8)->unique(); // Short code like "ABC123"
            $table->string('name'); // Room name/title
            $table->text('description')->nullable();
            $table->foreignId('created_by')->constrained('users')->onDelete('cascade');
            $table->foreignId('interview_field_id')->constrained('interview_fields')->onDelete('cascade');
            $table->enum('status', ['waiting', 'active', 'completed', 'cancelled'])->default('waiting');
            $table->integer('max_participants')->default(2);
            $table->integer('current_participants')->default(0);
            $table->boolean('is_public')->default(true);
            $table->json('settings')->nullable(); // Room settings
            $table->timestamp('started_at')->nullable();
            $table->timestamp('ended_at')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('public_interview_rooms');
    }
};
