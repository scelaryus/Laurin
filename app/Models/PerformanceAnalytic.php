<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PerformanceAnalytic extends Model
{
    protected $fillable = [
        'user_id',
        'interview_field_id',
        'analytics_date',
        'period_type',
        'total_interviews',
        'average_score',
        'best_score',
        'improvement_rate',
        'skill_performance',
        'difficulty_trends',
        'time_analytics',
        'rank_percentile',
        'peer_average',
        'strengths',
        'weaknesses',
    ];

    protected $casts = [
        'analytics_date' => 'date',
        'skill_performance' => 'array',
        'difficulty_trends' => 'array',
        'time_analytics' => 'array',
        'strengths' => 'array',
        'weaknesses' => 'array',
        'average_score' => 'decimal:2',
        'best_score' => 'decimal:2',
        'improvement_rate' => 'decimal:2',
        'peer_average' => 'decimal:2',
    ];

    /**
     * Get the user that owns the analytics.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the interview field that owns the analytics.
     */
    public function interviewField(): BelongsTo
    {
        return $this->belongsTo(InterviewField::class);
    }

    /**
     * Get the performance level based on average score.
     */
    public function getPerformanceLevelAttribute(): string
    {
        if ($this->average_score >= 90) return 'excellent';
        if ($this->average_score >= 80) return 'good';
        if ($this->average_score >= 70) return 'average';
        if ($this->average_score >= 60) return 'below_average';
        return 'poor';
    }

    /**
     * Get the improvement trend.
     */
    public function getImprovementTrendAttribute(): string
    {
        if ($this->improvement_rate > 10) return 'significant_improvement';
        if ($this->improvement_rate > 0) return 'improving';
        if ($this->improvement_rate == 0) return 'stable';
        return 'declining';
    }
}
