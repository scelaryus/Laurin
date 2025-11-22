<?php

namespace App\Http\Controllers;

use App\Events\PublicRoomChatMessageSent;
use App\Models\PublicInterviewRoom;
use App\Models\PublicRoomChatMessage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PublicRoomChatController extends Controller
{
    public function index(PublicInterviewRoom $room)
    {
        $this->authorizeParticipant($room);

        $messages = PublicRoomChatMessage::where('public_interview_room_id', $room->id)
            ->with('user')
            ->orderBy('created_at')
            ->get()
            ->map(fn ($message) => [
                'id' => $message->id,
                'message' => $message->message,
                'sender' => $message->user?->name,
                'user_id' => $message->user_id,
                'timestamp' => $message->created_at?->toIso8601String(),
            ]);

        return response()->json($messages);
    }

    public function store(Request $request, PublicInterviewRoom $room)
    {
        \Log::info('Chat message attempt', [
            'room_id' => $room->id,
            'user_id' => Auth::id(),
            'user_name' => Auth::user()?->name,
            'has_participant' => $room->hasParticipant(Auth::id()),
        ]);

        $this->authorizeParticipant($room);

        $validated = $request->validate([
            'message' => 'required|string|max:1000',
        ]);

        $message = PublicRoomChatMessage::create([
            'public_interview_room_id' => $room->id,
            'user_id' => Auth::id(),
            'message' => $validated['message'],
        ]);

        $message->load('user');

        \Log::info('Chat message created', [
            'message_id' => $message->id,
            'room_id' => $room->id,
            'user_id' => Auth::id(),
        ]);

        PublicRoomChatMessageSent::dispatch($message);

        return response()->json([
            'status' => 'success',
            'id' => $message->id,
            'sender' => $message->user?->name,
            'user_id' => $message->user_id,
            'message' => $message->message,
            'timestamp' => $message->created_at?->toIso8601String(),
        ]);
    }

    protected function authorizeParticipant(PublicInterviewRoom $room): void
    {
        if (! $room->hasParticipant(Auth::id())) {
            abort(403, 'You are not authorized to access this room.');
        }
    }
}
