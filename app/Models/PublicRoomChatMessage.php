<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PublicRoomChatMessage extends Model
{
    protected $fillable = [
        'public_interview_room_id',
        'user_id',
        'message',
    ];

    public function room(): BelongsTo
    {
        return $this->belongsTo(PublicInterviewRoom::class, 'public_interview_room_id');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
