<?php

namespace App\Http\Controllers;

use App\Models\InterviewInvitation;
use Illuminate\Http\Request;

class InterviewInvitationController extends Controller
{
    public function show($token)
    {
        try {
            $invitation = InterviewInvitation::where('token', $token)
                ->with(['interview.interviewField', 'inviter'])
                ->first();
                
            if (!$invitation) {
                abort(404, 'Invitation not found');
            }

            if ($invitation->isExpired()) {
                return view('interviews.invitation-expired');
            }

            if ($invitation->status !== 'pending') {
                return view('interviews.invitation-processed', compact('invitation'));
            }

            // If user is authenticated, check if they are the intended recipient or the interviewer
            if (auth()->check() && auth()->id() !== $invitation->invitee_id && auth()->id() !== $invitation->inviter_id) {
                return redirect()->route('dashboard')->with('error', 'This invitation is not for you.');
            }

            return view('interviews.invitation-simple', compact('invitation'));
        } catch (\Exception $e) {
            return 'Error: ' . $e->getMessage();
        }
    }

    public function accept($token)
    {
        $invitation = InterviewInvitation::where('token', $token)->firstOrFail();
        
        if ($invitation->isExpired()) {
            return redirect()->back()->with('error', 'This invitation has expired.');
        }

        if ($invitation->status !== 'pending') {
            return redirect()->back()->with('error', 'This invitation has already been processed.');
        }

        // Check if user is authenticated
        if (!auth()->check()) {
            // Store invitation token in session for after login
            session(['pending_invitation' => $token]);
            return redirect()->route('login')->with('info', 'Please login to accept the interview invitation.');
        }

        // Verify the authenticated user is the intended invitee (not the interviewer)
        if (auth()->id() !== $invitation->invitee_id) {
            return redirect()->back()->with('error', 'Only the invited candidate can accept this invitation.');
        }

        $invitation->accept();

        return redirect()->route('interviews.video-call', $invitation->interview)
            ->with('success', 'You have accepted the interview invitation!');
    }

    public function decline($token)
    {
        $invitation = InterviewInvitation::where('token', $token)->firstOrFail();
        
        if ($invitation->isExpired()) {
            return redirect()->back()->with('error', 'This invitation has expired.');
        }

        if ($invitation->status !== 'pending') {
            return redirect()->back()->with('error', 'This invitation has already been processed.');
        }

        // Check if user is authenticated
        if (!auth()->check()) {
            // Store invitation token in session for after login
            session(['pending_invitation' => $token]);
            return redirect()->route('login')->with('info', 'Please login to decline the interview invitation.');
        }

        // Verify the authenticated user is the intended invitee (not the interviewer)
        if (auth()->id() !== $invitation->invitee_id) {
            return redirect()->back()->with('error', 'Only the invited candidate can decline this invitation.');
        }

        $invitation->decline();

        return redirect()->route('dashboard')
            ->with('success', 'You have declined the interview invitation.');
    }
}
