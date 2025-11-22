<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class InterviewSession extends Model
{
    protected $fillable = [
        'interview_id',
        'question_id',
        'question_order',
        'started_at',
        'answered_at',
        'time_taken_seconds',
        'is_correct',
        'user_answer',
    ];

    protected $casts = [
        'started_at' => 'datetime',
        'answered_at' => 'datetime',
        'is_correct' => 'boolean',
    ];

    /**
     * Get the interview.
     */
    public function interview(): BelongsTo
    {
        return $this->belongsTo(Interview::class);
    }

    /**
     * Get the question.
     */
    public function question(): BelongsTo
    {
        return $this->belongsTo(Question::class);
    }

    /**
     * Get the answers for this session.
     */
    public function answers(): HasMany
    {
        return $this->hasMany(Answer::class);
    }
}
