<?php

namespace App\Http\Controllers;

use App\Models\MatchmakingQueue;
use App\Models\InterviewField;
use App\Models\Interview;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class MatchmakingController extends Controller
{
    /**
     * Show the matchmaking form.
     */
    public function showForm()
    {
        $userId = Auth::id();

        // Check if user is already in queue
        $existingQueue = MatchmakingQueue::where('user_id', $userId)
            ->where('status', 'waiting')
            ->with('interviewField')
            ->first();

        $interviewFields = InterviewField::where('is_active', true)
            ->orderBy('sort_order')
            ->orderBy('name')
            ->get();

        $queueStats = [
            'active_fields' => $interviewFields->count(),
            'waiting_partners' => MatchmakingQueue::where('status', 'waiting')->count(),
            'recent_matches' => Interview::whereIn('status', ['active', 'completed'])
                ->where('created_at', '>=', now()->subDays(7))
                ->count(),
        ];

        return view('matchmaking.form', compact('existingQueue', 'interviewFields', 'queueStats'));
    }

    /**
     * Join the matchmaking queue.
     */
    public function join(Request $request)
    {
        $request->validate([
            'interview_field_id' => 'required|exists:interview_fields,id',
            'preferred_role' => 'nullable|in:interviewer,interviewee,any',
        ]);

        $userId = Auth::id();

        // Check if user is already in queue
        $existingQueue = MatchmakingQueue::where('user_id', $userId)
            ->where('status', 'waiting')
            ->first();

        if ($existingQueue) {
            return redirect()->route('matchmaking.waiting-room')
                ->with('info', 'You are already in the matchmaking queue.');
        }

        // Create queue entry
        $queue = MatchmakingQueue::create([
            'user_id' => $userId,
            'interview_field_id' => $request->interview_field_id,
            'preferred_role' => $request->preferred_role ?? 'any',
            'status' => 'waiting',
            'joined_at' => now(),
        ]);

        // Try to find a match immediately
        $match = $this->findAndMatch($queue);

        if ($match) {
            return redirect()->route('interviews.show', $match)
                ->with('success', 'Match found! Your interview has been created.');
        }

        return redirect()->route('matchmaking.waiting-room')
            ->with('success', 'You have been added to the matchmaking queue. Waiting for a match...');
    }

    /**
     * Check matchmaking status.
     */
    public function status()
    {
        $userId = Auth::id();

        $queue = MatchmakingQueue::where('user_id', $userId)
            ->where('status', 'waiting')
            ->with('interviewField')
            ->first();

        if (!$queue) {
            return response()->json([
                'status' => 'not_in_queue',
                'message' => 'You are not in the matchmaking queue.',
            ]);
        }

        // Check for timeout
        if ($queue->hasTimedOut()) {
            $queue->timeout();
            return response()->json([
                'status' => 'timeout',
                'message' => 'Your queue entry has timed out.',
            ]);
        }

        // Try to find a match
        $match = $this->findAndMatch($queue);

        if ($match) {
            return response()->json([
                'status' => 'matched',
                'message' => 'Match found!',
                'interview_id' => $match->id,
                'interview' => $match->load(['interviewer', 'interviewee', 'interviewField']),
            ]);
        }

        return response()->json([
            'status' => 'waiting',
            'queue' => $queue,
            'position' => $queue->getEstimatedPosition(),
            'waiting_time' => $queue->getWaitingTimeSeconds(),
            'estimated_wait' => $this->getEstimatedWaitTime($queue),
        ]);
    }

    /**
     * Leave the matchmaking queue.
     */
    public function leave()
    {
        $userId = Auth::id();

        $queue = MatchmakingQueue::where('user_id', $userId)
            ->where('status', 'waiting')
            ->first();

        if (!$queue) {
            return response()->json([
                'status' => 'error',
                'message' => 'You are not in the matchmaking queue.',
            ], 400);
        }

        $queue->cancel();

        return response()->json([
            'status' => 'success',
            'message' => 'You have left the matchmaking queue.',
        ]);
    }

    /**
     * Show the waiting room view.
     */
    public function waitingRoom()
    {
        $userId = Auth::id();

        $queue = MatchmakingQueue::where('user_id', $userId)
            ->where('status', 'waiting')
            ->with('interviewField')
            ->first();

        if (!$queue) {
            return redirect()->route('matchmaking.form')
                ->with('error', 'You are not in the matchmaking queue.');
        }

        $interviewFields = InterviewField::where('is_active', true)->get();

        return view('matchmaking.waiting-room', compact('queue', 'interviewFields'));
    }

    /**
     * Find and match users in the queue.
     */
    private function findAndMatch(MatchmakingQueue $queue): ?Interview
    {
        return DB::transaction(function () use ($queue) {
            // Reload to get fresh data
            $queue->refresh();

            if ($queue->status !== 'waiting') {
                return null;
            }

            $match = $queue->findMatch();

            if (!$match) {
                return null;
            }

            // Double-check both are still waiting
            $queue->refresh();
            $match->refresh();

            if ($queue->status !== 'waiting' || $match->status !== 'waiting') {
                return null;
            }

            // Create interview
            return $queue->matchUsers($match);
        });
    }

    /**
     * Get estimated wait time based on queue length.
     */
    private function getEstimatedWaitTime(MatchmakingQueue $queue): int
    {
        $queueLength = MatchmakingQueue::where('status', 'waiting')
            ->where('interview_field_id', $queue->interview_field_id)
            ->where('joined_at', '<=', $queue->joined_at)
            ->count();

        // Estimate 2-5 minutes per person ahead (rough estimate)
        return max(60, ($queueLength - 1) * 180); // At least 1 minute, 3 minutes per person
    }
}
