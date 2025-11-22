<?php

namespace App\Events;

use App\Models\PublicRoomChatMessage;
use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class PublicRoomChatMessageSent implements ShouldBroadcast
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public function __construct(public PublicRoomChatMessage $message)
    {
        $this->message->loadMissing('user');
    }

    public function broadcastOn(): Channel
    {
        return new PrivateChannel('public-room.' . $this->message->public_interview_room_id);
    }

    public function broadcastAs(): string
    {
        return 'chat-message';
    }

    public function broadcastWith(): array
    {
        return [
            'id' => $this->message->id,
            'room_id' => $this->message->public_interview_room_id,
            'user_id' => $this->message->user_id,
            'sender' => $this->message->user?->name,
            'message' => $this->message->message,
            'timestamp' => $this->message->created_at?->toIso8601String(),
        ];
    }
}
