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
        Schema::table('public_interview_rooms', function (Blueprint $table) {
            $table->integer('current_round')->default(1);
            $table->integer('total_rounds')->default(2);
            $table->json('round_results')->nullable(); // Store results for each round
            $table->boolean('allow_role_switching')->default(true);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('public_interview_rooms', function (Blueprint $table) {
            $table->dropColumn(['current_round', 'total_rounds', 'round_results', 'allow_role_switching']);
        });
    }
};
