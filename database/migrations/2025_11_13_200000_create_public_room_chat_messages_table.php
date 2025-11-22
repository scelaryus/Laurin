<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('public_room_chat_messages', function (Blueprint $table) {
            $table->id();
            $table->foreignId('public_interview_room_id')->constrained()->onDelete('cascade');
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->text('message');
            $table->timestamps();

            $table->index(['public_interview_room_id', 'created_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('public_room_chat_messages');
    }
};
