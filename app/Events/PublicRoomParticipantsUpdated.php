<?php

namespace App\Events;

use App\Models\PublicInterviewRoom;
use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class PublicRoomParticipantsUpdated implements ShouldBroadcast
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public function __construct(public PublicInterviewRoom $room)
    {
    }

    public function broadcastOn(): Channel
    {
        return new PrivateChannel('public-room.' . $this->room->id);
    }

    public function broadcastAs(): string
    {
        return 'participants-updated';
    }

    public function broadcastWith(): array
    {
        return self::snapshotFor($this->room);
    }

    public static function snapshotFor(PublicInterviewRoom $room): array
    {
        $room->loadMissing(['participants.user']);

        return [
            'room_id' => $room->id,
            'status' => $room->status,
            'current_round' => $room->current_round,
            'total_rounds' => $room->total_rounds,
            'current_participants' => $room->current_participants,
            'max_participants' => $room->max_participants,
            'allow_role_switching' => (bool) $room->allow_role_switching,
            'participants' => $room->participants->map(function ($participant) use ($room) {
                return [
                    'id' => $participant->id,
                    'user_id' => $participant->user_id,
                    'name' => $participant->user ? $participant->user->name : 'Unknown User',
                    'role' => $participant->role,
                    'status' => $participant->status,
                    'is_creator' => $room->created_by === $participant->user_id,
                ];
            })->values(),
        ];
    }
}
