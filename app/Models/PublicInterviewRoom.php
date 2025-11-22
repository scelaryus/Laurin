<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class PublicInterviewRoom extends Model
{
    protected $fillable = [
        'room_code',
        'name',
        'description',
        'created_by',
        'interview_field_id',
        'status',
        'max_participants',
        'current_participants',
        'is_public',
        'settings',
        'started_at',
        'ended_at',
        'current_round',
        'total_rounds',
        'round_results',
        'allow_role_switching'
    ];

    protected $casts = [
        'settings' => 'array',
        'started_at' => 'datetime',
        'ended_at' => 'datetime',
        'is_public' => 'boolean',
        'round_results' => 'array',
        'allow_role_switching' => 'boolean'
    ];

    protected $attributes = [
        'current_round' => 1,
        'total_rounds' => 2,
        'allow_role_switching' => true,
    ];

    /**
     * Get the user who created this room.
     */
    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    /**
     * Get the interview field for this room.
     */
    public function interviewField(): BelongsTo
    {
        return $this->belongsTo(InterviewField::class);
    }

    /**
     * Get the participants in this room.
     */
    public function participants(): HasMany
    {
        return $this->hasMany(PublicRoomParticipant::class, 'room_id');
    }

    /**
     * Get active participants in this room.
     */
    public function activeParticipants(): HasMany
    {
        return $this->hasMany(PublicRoomParticipant::class, 'room_id')
            ->where('status', 'active');
    }

    /**
     * Generate a unique room code.
     */
    public static function generateRoomCode(): string
    {
        do {
            $code = strtoupper(substr(str_shuffle('ABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789'), 0, 6));
        } while (self::where('room_code', $code)->exists());

        return $code;
    }

    /**
     * Check if room is full.
     */
    public function isFull(): bool
    {
        return $this->current_participants >= $this->max_participants;
    }

    /**
     * Check if user is a participant in this room.
     */
    public function hasParticipant($userId): bool
    {
        return $this->participants()
            ->where('user_id', $userId)
            ->where('status', 'active')
            ->exists();
    }

    /**
     * Get user's role in this room.
     */
    public function getUserRole($userId): ?string
    {
        $participant = $this->participants()->where('user_id', $userId)->first();
        return $participant ? $participant->role : null;
    }

    /**
     * Start the room.
     */
    public function start(): void
    {
        $this->update([
            'status' => 'active',
            'started_at' => now()
        ]);
    }

    /**
     * End the room.
     */
    public function end(): void
    {
        $this->update([
            'status' => 'completed',
            'ended_at' => now()
        ]);
    }

    /**
     * Switch roles between participants.
     */
    public function switchRoles(): void
    {
        if (!$this->allow_role_switching) {
            return;
        }

        $participants = $this->participants()->where('status', 'active')->get();
        
        foreach ($participants as $participant) {
            $newRole = $participant->role === 'interviewer' ? 'interviewee' : 'interviewer';
            $participant->update(['role' => $newRole]);
        }

        if ($this->current_round < $this->total_rounds) {
            $this->update(['current_round' => $this->current_round + 1]);
        }
    }

    /**
     * Get current interviewer.
     */
    public function getCurrentInterviewer()
    {
        return $this->participants()
            ->where('role', 'interviewer')
            ->where('status', 'active')
            ->with('user')
            ->first();
    }

    /**
     * Get current interviewee.
     */
    public function getCurrentInterviewee()
    {
        return $this->participants()
            ->where('role', 'interviewee')
            ->where('status', 'active')
            ->with('user')
            ->first();
    }

    /**
     * Check if all rounds are completed.
     */
    public function isAllRoundsCompleted(): bool
    {
        return $this->current_round > $this->total_rounds;
    }

    /**
     * Save round results.
     */
    public function saveRoundResults($results): void
    {
        $roundResults = $this->round_results ?? [];
        $roundResults[$this->current_round] = $results;
        
        $this->update(['round_results' => $roundResults]);
    }

    /**
     * Get overall results for all rounds.
     */
    public function getOverallResults()
    {
        $roundResults = $this->round_results ?? [];
        $overallStats = [
            'total_rounds' => count($roundResults),
            'participants' => []
        ];

        foreach ($roundResults as $round => $results) {
            foreach ($results as $userId => $userResults) {
                if (!isset($overallStats['participants'][$userId])) {
                    $overallStats['participants'][$userId] = [
                        'user_id' => $userId,
                        'total_score' => 0,
                        'total_questions' => 0,
                        'rounds_completed' => 0
                    ];
                }
                
                $overallStats['participants'][$userId]['total_score'] += $userResults['score'] ?? 0;
                $overallStats['participants'][$userId]['total_questions'] += $userResults['total_questions'] ?? 0;
                $overallStats['participants'][$userId]['rounds_completed']++;
            }
        }

        return $overallStats;
    }
}
