<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Carbon\Carbon;

class InterviewResult extends Model
{
    protected $fillable = [
        'interview_id',
        'user_id',
        'interview_field_id',
        'total_questions',
        'correct_answers',
        'incorrect_answers',
        'timeout_answers',
        'score_percentage',
        'total_time_seconds',
        'average_response_time',
        'difficulty_breakdown',
        'skill_analysis',
        'started_at',
        'completed_at',
        'duration_minutes',
        'status',
        'interviewer_notes',
        'candidate_feedback',
        'overall_rating',
    ];

    protected $casts = [
        'difficulty_breakdown' => 'array',
        'skill_analysis' => 'array',
        'started_at' => 'datetime',
        'completed_at' => 'datetime',
        'score_percentage' => 'decimal:2',
        'average_response_time' => 'decimal:2',
    ];

    /**
     * Get the interview that owns the result.
     */
    public function interview(): BelongsTo
    {
        return $this->belongsTo(Interview::class);
    }

    /**
     * Get the user that owns the result.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the interview field that owns the result.
     */
    public function interviewField(): BelongsTo
    {
        return $this->belongsTo(InterviewField::class);
    }

    /**
     * Get the answers associated with this result.
     */
    public function answers(): HasMany
    {
        return $this->hasMany(Answer::class);
    }

    /**
     * Get the performance level based on score.
     */
    public function getPerformanceLevelAttribute(): string
    {
        if ($this->score_percentage >= 90) return 'excellent';
        if ($this->score_percentage >= 80) return 'good';
        if ($this->score_percentage >= 70) return 'average';
        if ($this->score_percentage >= 60) return 'below_average';
        return 'poor';
    }

    /**
     * Get the performance color for UI.
     */
    public function getPerformanceColorAttribute(): string
    {
        return match($this->performance_level) {
            'excellent' => 'green',
            'good' => 'blue',
            'average' => 'yellow',
            'below_average' => 'orange',
            'poor' => 'red',
            default => 'gray'
        };
    }

    /**
     * Check if the result is recent (within last 7 days).
     */
    public function isRecent(): bool
    {
        return $this->completed_at && $this->completed_at->isAfter(Carbon::now()->subDays(7));
    }

    /**
     * Get formatted duration.
     */
    public function getFormattedDurationAttribute(): string
    {
        $hours = floor($this->duration_minutes / 60);
        $minutes = $this->duration_minutes % 60;
        
        if ($hours > 0) {
            return "{$hours}h {$minutes}m";
        }
        return "{$minutes}m";
    }
}
