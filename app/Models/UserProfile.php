<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class UserProfile extends Model
{
    protected $fillable = [
        'user_id',
        'interviews_joined',
        'questions_answered_correctly',
        'total_questions_answered',
        'success_rate',
        'preferred_interview_fields',
        'bio',
        'experience_level',
    ];

    protected $casts = [
        'preferred_interview_fields' => 'array',
        'success_rate' => 'decimal:2',
    ];

    /**
     * Get the user that owns the profile.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Calculate and update success rate.
     */
    public function updateSuccessRate()
    {
        if ($this->total_questions_answered > 0) {
            $this->success_rate = ($this->questions_answered_correctly / $this->total_questions_answered) * 100;
            $this->save();
        }
    }
}
