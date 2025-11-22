<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Events\VideoCallEvent;
use App\Models\Interview;

class VideoCallController extends Controller
{
    public function join(Request $request, Interview $interview)
    {
        // Check if user is authenticated
        if (!auth()->check()) {
            return redirect()->route('login')->with('error', 'Please login to join the interview.');
        }

        // Verify user is part of this interview
        if (!$interview->isParticipant()) {
            abort(403, 'You are not authorized to join this interview.');
        }

        // Check if there's a pending invitation for this user and interview
        $invitation = $interview->invitations()
            ->where('invitee_id', auth()->id())
            ->where('status', 'pending')
            ->first();

        if ($invitation && $invitation->isExpired()) {
            return redirect()->route('dashboard')->with('error', 'Your invitation has expired.');
        }

        // Update interview last activity when user joins
        $interview->updateLastActivity();

        return view('interviews.video-call', compact('interview'));
    }

    public function signal(Request $request, Interview $interview)
    {
        // Verify user is part of this interview
        if (!$interview->isParticipant()) {
            abort(403, 'You are not authorized to send signals for this interview.');
        }

        $type = $request->input('type');
        $data = $request->input('data');

        // Update interview last activity when signals are sent
        $interview->updateLastActivity();

        // Broadcast the WebRTC signal to other participants
        broadcast(new VideoCallEvent($type, $data, $interview->id, auth()->id()));

        return response()->json(['status' => 'success']);
    }

    public function getParticipants(Interview $interview)
    {
        // Verify user is part of this interview
        if (!$interview->isParticipant()) {
            abort(403, 'You are not authorized to view participants for this interview.');
        }

        $participants = [
            'interviewer' => [
                'id' => $interview->interviewer->id,
                'name' => $interview->interviewer->name,
                'is_online' => true // In a real app, you'd check actual online status
            ],
            'interviewee' => [
                'id' => $interview->interviewee->id,
                'name' => $interview->interviewee->name,
                'is_online' => true
            ]
        ];

        return response()->json($participants);
    }
}
