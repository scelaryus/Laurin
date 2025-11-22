<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Question extends Model
{
    protected $fillable = [
        'interview_field_id',
        'question',
        'options',
        'correct_answer',
        'explanation',
        'difficulty_level',
        'time_limit_seconds',
        'is_active',
    ];

    protected $casts = [
        'options' => 'array',
        'is_active' => 'boolean',
    ];

    /**
     * Get the options attribute, ensuring it's always an array.
     */
    public function getOptionsAttribute($value)
    {
        if (is_string($value)) {
            $decoded = json_decode($value, true);
            return is_array($decoded) ? $decoded : [];
        }
        return is_array($value) ? $value : [];
    }

    /**
     * Get the interview field that owns the question.
     */
    public function interviewField(): BelongsTo
    {
        return $this->belongsTo(InterviewField::class);
    }

    /**
     * Get the interview sessions for this question.
     */
    public function interviewSessions()
    {
        return $this->hasMany(InterviewSession::class);
    }
}
