<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Carbon\Carbon;

class MatchmakingQueue extends Model
{
    protected $fillable = [
        'user_id',
        'interview_field_id',
        'preferred_role',
        'status',
        'joined_at',
        'matched_at',
        'timeout_at',
    ];

    protected $casts = [
        'joined_at' => 'datetime',
        'matched_at' => 'datetime',
        'timeout_at' => 'datetime',
    ];

    /**
     * Get the user in the queue.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the interview field.
     */
    public function interviewField(): BelongsTo
    {
        return $this->belongsTo(InterviewField::class);
    }

    /**
     * Find a match for this queue entry.
     */
    public function findMatch(): ?self
    {
        $query = self::where('status', 'waiting')
            ->where('interview_field_id', $this->interview_field_id)
            ->where('id', '!=', $this->id)
            ->where('user_id', '!=', $this->user_id);

        // Match based on preferred roles
        if ($this->preferred_role === 'interviewer') {
            $query->whereIn('preferred_role', ['interviewee', 'any']);
        } elseif ($this->preferred_role === 'interviewee') {
            $query->whereIn('preferred_role', ['interviewer', 'any']);
        }

        return $query->orderBy('joined_at', 'asc')->first();
    }

    /**
     * Match two users and create an interview.
     */
    public function matchUsers(self $other): Interview
    {
        // Determine roles
        $interviewerId = null;
        $intervieweeId = null;

        if ($this->preferred_role === 'interviewer' || ($this->preferred_role === 'any' && $other->preferred_role === 'interviewee')) {
            $interviewerId = $this->user_id;
            $intervieweeId = $other->user_id;
        } elseif ($this->preferred_role === 'interviewee' || ($this->preferred_role === 'any' && $other->preferred_role === 'interviewer')) {
            $interviewerId = $other->user_id;
            $intervieweeId = $this->user_id;
        } else {
            // Both are 'any', assign randomly
            $interviewerId = $this->user_id;
            $intervieweeId = $other->user_id;
        }

        // Create interview
        $interview = Interview::create([
            'interviewer_id' => $interviewerId,
            'interviewee_id' => $intervieweeId,
            'interview_field_id' => $this->interview_field_id,
            'status' => 'pending',
            'settings' => [
                'matchmaking' => true,
                'matched_at' => now(),
            ],
        ]);

        // Update queue status
        $this->update([
            'status' => 'matched',
            'matched_at' => now(),
        ]);

        $other->update([
            'status' => 'matched',
            'matched_at' => now(),
        ]);

        return $interview;
    }

    /**
     * Cancel the queue entry.
     */
    public function cancel(): void
    {
        $this->update(['status' => 'cancelled']);
    }

    /**
     * Check if the queue entry has timed out.
     */
    public function hasTimedOut(int $timeoutMinutes = 30): bool
    {
        if (!$this->timeout_at) {
            $this->update([
                'timeout_at' => $this->joined_at->copy()->addMinutes($timeoutMinutes),
            ]);
            return false;
        }

        return now()->greaterThan($this->timeout_at);
    }

    /**
     * Timeout the queue entry.
     */
    public function timeout(): void
    {
        $this->update(['status' => 'cancelled']);
    }

    /**
     * Get waiting time in seconds.
     */
    public function getWaitingTimeSeconds(): int
    {
        return $this->joined_at->diffInSeconds(now());
    }

    /**
     * Get estimated position in queue.
     */
    public function getEstimatedPosition(): int
    {
        return self::where('status', 'waiting')
            ->where('interview_field_id', $this->interview_field_id)
            ->where('joined_at', '<=', $this->joined_at)
            ->count();
    }

    /**
     * Scope: Get active waiting entries.
     */
    public function scopeWaiting($query)
    {
        return $query->where('status', 'waiting');
    }

    /**
     * Scope: Get entries for a specific field.
     */
    public function scopeForField($query, int $fieldId)
    {
        return $query->where('interview_field_id', $fieldId);
    }
}
