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
        Schema::table('answers', function (Blueprint $table) {
            $table->integer('confidence_level')->nullable()->after('time_taken_seconds')->comment('1-5 scale confidence rating');
            $table->integer('difficulty_rating')->nullable()->after('confidence_level')->comment('1-5 scale difficulty rating');
            $table->text('notes')->nullable()->after('difficulty_rating')->comment('Additional notes about the answer');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('answers', function (Blueprint $table) {
            $table->dropColumn(['confidence_level', 'difficulty_rating', 'notes']);
        });
    }
};
