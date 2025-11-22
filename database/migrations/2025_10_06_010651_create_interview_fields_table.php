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
        Schema::create('interview_fields', function (Blueprint $table) {
            $table->id();
            $table->string('name'); // e.g., "JavaScript", "Python", "System Design"
            $table->string('slug')->unique();
            $table->text('description')->nullable();
            $table->string('category')->default('technical'); // technical, behavioral, system_design
            $table->string('difficulty_level')->default('beginner'); // beginner, intermediate, advanced
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('interview_fields');
    }
};
