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
            $table->foreignId('interview_result_id')->nullable()->after('user_id')->constrained()->nullOnDelete();
            $table->text('interviewer_feedback')->nullable()->after('notes');
            $table->tinyInteger('interviewer_rating')->nullable()->after('interviewer_feedback');
            $table->timestamp('feedback_given_at')->nullable()->after('interviewer_rating');

            $table->index('interview_result_id');
            $table->index('interviewer_rating');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('answers', function (Blueprint $table) {
            $table->dropIndex('answers_interview_result_id_index');
            $table->dropIndex('answers_interviewer_rating_index');
            $table->dropColumn(['interview_result_id', 'interviewer_feedback', 'interviewer_rating', 'feedback_given_at']);
        });
    }
};
