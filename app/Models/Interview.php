<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Interview extends Model
{
    protected $fillable = [
        'interviewer_id',
        'interviewee_id',
        'interview_field_id',
        'status',
        'scheduled_at',
        'started_at',
        'completed_at',
        'duration_minutes',
        'settings',
        'notes',
        'last_activity',
    ];

    protected $casts = [
        'scheduled_at' => 'datetime',
        'started_at' => 'datetime',
        'completed_at' => 'datetime',
        'last_activity' => 'datetime',
        'settings' => 'array',
    ];

    /**
     * Get the interviewer.
     */
    public function interviewer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'interviewer_id');
    }

    /**
     * Get the interviewee.
     */
    public function interviewee(): BelongsTo
    {
        return $this->belongsTo(User::class, 'interviewee_id');
    }

    /**
     * Get the interview field.
     */
    public function interviewField(): BelongsTo
    {
        return $this->belongsTo(InterviewField::class);
    }

    /**
     * Get the interview sessions.
     */
    public function interviewSessions(): HasMany
    {
        return $this->hasMany(InterviewSession::class);
    }

    /**
     * Get the interview invitations.
     */
    public function invitations(): HasMany
    {
        return $this->hasMany(InterviewInvitation::class);
    }

    /**
     * Update the last activity timestamp.
     */
    public function updateLastActivity(): void
    {
        $this->update(['last_activity' => now()]);
    }

    /**
     * Check if the given user is the interviewer.
     */
    public function isInterviewer($userId = null): bool
    {
        $userId = $userId ?? auth()->id();
        return $this->interviewer_id === $userId;
    }

    /**
     * Check if the given user is the interviewee.
     */
    public function isInterviewee($userId = null): bool
    {
        $userId = $userId ?? auth()->id();
        return $this->interviewee_id === $userId;
    }

    /**
     * Check if the given user is a participant (either interviewer or interviewee).
     */
    public function isParticipant($userId = null): bool
    {
        $userId = $userId ?? auth()->id();
        return $this->isInterviewer($userId) || $this->isInterviewee($userId);
    }

    /**
     * Get the role of the given user in this interview.
     */
    public function getUserRole($userId = null): string
    {
        $userId = $userId ?? auth()->id();
        
        if ($this->isInterviewer($userId)) {
            return 'interviewer';
        } elseif ($this->isInterviewee($userId)) {
            return 'interviewee';
        } else {
            return 'unauthorized';
        }
    }

    /**
     * Get the other participant (if current user is interviewer, return interviewee and vice versa).
     */
    public function getOtherParticipant($userId = null)
    {
        $userId = $userId ?? auth()->id();
        
        if ($this->isInterviewer($userId)) {
            return $this->interviewee;
        } elseif ($this->isInterviewee($userId)) {
            return $this->interviewer;
        }
        
        return null;
    }
}
