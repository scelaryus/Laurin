<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Events\ChatMessage as ChatMessageEvent;
use App\Models\Interview;
use App\Models\ChatMessage;

class ChatController extends Controller
{
    public function sendMessage(Request $request, Interview $interview)
    {
        try {
            \Log::info('Chat message attempt:', [
                'interview_id' => $interview->id,
                'user_id' => auth()->id(),
                'user_name' => auth()->user()->name,
                'message' => $request->input('message'),
                'is_participant' => $interview->isParticipant(),
                'user_role' => $interview->getUserRole()
            ]);

            $request->validate([
                'message' => 'required|string|max:1000',
            ]);

            $userId = auth()->id();
            if (!$userId) {
                return response()->json(['status' => 'error', 'message' => 'Not authenticated'], 401);
            }

            // Check if user is a participant in this interview
            if (!$interview->isParticipant($userId)) {
                \Log::warning('Unauthorized chat attempt:', [
                    'user_id' => $userId,
                    'interview_id' => $interview->id,
                    'is_participant' => $interview->isParticipant($userId)
                ]);
                return response()->json(['status' => 'error', 'message' => 'You are not authorized to send messages to this interview'], 403);
            }

            // Update interview last activity
            $interview->updateLastActivity();

            // Store the message in database
            $chatMessage = ChatMessage::create([
                'interview_id' => $interview->id,
                'user_id' => $userId,
                'message' => $request->message
            ]);

            // Broadcast the message to other participants
            broadcast(new ChatMessageEvent(
                $request->message,
                auth()->user()->name,
                $interview->id
            ));

            \Log::info('Message saved and broadcast:', [
                'id' => $chatMessage->id,
                'interview_id' => $interview->id,
                'user_id' => $userId,
                'message' => $request->message,
                'user_name' => auth()->user()->name,
                'is_participant' => $interview->isParticipant($userId),
                'user_role' => $interview->getUserRole($userId)
            ]);

            return response()->json([
                'status' => 'success', 
                'message_id' => $chatMessage->id,
                'sender' => auth()->user()->name,
                'message' => $request->message
            ]);
        } catch (\Exception $e) {
            \Log::error('Chat message error:', ['error' => $e->getMessage()]);
            return response()->json(['status' => 'error', 'message' => $e->getMessage()], 500);
        }
    }

    public function getMessages(Interview $interview)
    {
        try {
            $userId = auth()->id();
            if (!$userId) {
                return response()->json(['error' => 'Not authenticated'], 401);
            }

            // Update interview last activity
            $interview->updateLastActivity();

            // Get messages from database
            $messages = ChatMessage::where('interview_id', $interview->id)
                ->with('user')
                ->orderBy('created_at', 'asc')
                ->get()
                ->map(function ($message) {
                    return [
                        'id' => $message->id,
                        'message' => $message->message,
                        'sender' => $message->user->name,
                        'timestamp' => $message->created_at->toISOString()
                    ];
                });

            \Log::info('Retrieved messages:', [
                'interview_id' => $interview->id,
                'user_id' => $userId,
                'message_count' => $messages->count()
            ]);

            return response()->json($messages);
        } catch (\Exception $e) {
            \Log::error('Get messages error:', ['error' => $e->getMessage()]);
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    /**
     * Clear all chat messages for an interview (for testing purposes)
     */
    public function clearMessages(Interview $interview)
    {
        try {
            $userId = auth()->id();
            if (!$userId) {
                return response()->json(['error' => 'Not authenticated'], 401);
            }

            // Verify user is part of this interview
            if (!$interview->isParticipant()) {
                return response()->json(['error' => 'Not authorized'], 403);
            }

            // Count messages before deletion
            $messageCount = ChatMessage::where('interview_id', $interview->id)->count();
            
            // Delete all chat messages for this interview
            ChatMessage::where('interview_id', $interview->id)->delete();

            \Log::info('Chat messages cleared:', [
                'interview_id' => $interview->id,
                'user_id' => $userId,
                'message_count' => $messageCount
            ]);

            return response()->json([
                'status' => 'success',
                'message' => "Cleared {$messageCount} messages"
            ]);
        } catch (\Exception $e) {
            \Log::error('Clear messages error:', ['error' => $e->getMessage()]);
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }
}
