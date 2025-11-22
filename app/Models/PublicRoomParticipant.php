<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PublicRoomParticipant extends Model
{
    protected $fillable = [
        'room_id',
        'user_id',
        'role',
        'status',
        'joined_at',
        'left_at'
    ];

    protected $casts = [
        'joined_at' => 'datetime',
        'left_at' => 'datetime'
    ];

    /**
     * Get the room this participant belongs to.
     */
    public function room(): BelongsTo
    {
        return $this->belongsTo(PublicInterviewRoom::class, 'room_id');
    }

    /**
     * Get the user this participant represents.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Join the room.
     */
    public function join(): void
    {
        $this->update([
            'status' => 'active',
            'joined_at' => now(),
            'left_at' => null,
        ]);
    }

    /**
     * Leave the room.
     */
    public function leave(): void
    {
        $this->update([
            'status' => 'left',
            'left_at' => now()
        ]);
    }

    /**
     * Check if participant is active.
     */
    public function isActive(): bool
    {
        return $this->status === 'active';
    }
}
