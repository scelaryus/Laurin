<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Answer extends Model
{
    protected $fillable = [
        'interview_session_id',
        'user_id',
        'interview_result_id',
        'answer_text',
        'is_correct',
        'time_taken_seconds',
        'answered_at',
        'confidence_level',
        'difficulty_rating',
        'notes',
        'interviewer_feedback',
        'interviewer_rating',
        'feedback_given_at',
    ];

    protected $casts = [
        'is_correct' => 'boolean',
        'answered_at' => 'datetime',
        'feedback_given_at' => 'datetime',
        'interviewer_rating' => 'integer',
    ];

    /**
     * Get the interview session that owns the answer.
     */
    public function interviewSession(): BelongsTo
    {
        return $this->belongsTo(InterviewSession::class);
    }

    /**
     * Get the user who provided the answer.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the interview result associated with this answer.
     */
    public function interviewResult(): BelongsTo
    {
        return $this->belongsTo(InterviewResult::class);
    }
}

