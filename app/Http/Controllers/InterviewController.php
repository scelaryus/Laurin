<?php

namespace App\Http\Controllers;

use App\Models\Interview;
use App\Models\InterviewField;
use App\Models\InterviewInvitation;
use App\Models\Question;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class InterviewController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $user = Auth::user();
        $interviews = $user->interviews()
            ->with(['interviewer', 'interviewee', 'interviewField'])
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return view('interviews.index', compact('interviews'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $interviewFields = InterviewField::where('is_active', true)->get();
        $users = User::where('id', '!=', Auth::id())->get();
        
        return view('interviews.create', compact('interviewFields', 'users'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'interviewee_id' => 'required|exists:users,id',
            'interview_field_id' => 'required|exists:interview_fields,id',
            'scheduled_at' => 'nullable|date|after:now',
            'settings' => 'nullable|array',
        ]);

        $interview = Interview::create([
            'interviewer_id' => Auth::id(),
            'interviewee_id' => $request->interviewee_id,
            'interview_field_id' => $request->interview_field_id,
            'scheduled_at' => $request->scheduled_at,
            'settings' => $request->settings ?? [],
            'status' => 'pending',
        ]);

        // Create invitation for the interviewee
        InterviewInvitation::createInvitation(
            $interview->id,
            Auth::id(),
            $request->interviewee_id
        );

        return redirect()->route('interviews.show', $interview)
            ->with('success', 'Interview created successfully! An invitation has been sent to the candidate.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Interview $interview)
    {
        $interview->load(['interviewer', 'interviewee', 'interviewField', 'interviewSessions.question']);
        
        return view('interviews.show', compact('interview'));
    }

    /**
     * Start an interview session.
     */
    public function start(Interview $interview)
    {
        if ($interview->status !== 'pending') {
            return redirect()->back()->with('error', 'Interview cannot be started.');
        }

        $interview->update([
            'status' => 'active',
            'started_at' => now(),
        ]);

        return redirect()->route('interviews.video-call', $interview)
            ->with('success', 'Video call started!');
    }

    /**
     * Complete an interview.
     */
    public function complete(Interview $interview)
    {
        $interview->update([
            'status' => 'completed',
            'completed_at' => now(),
            'duration_minutes' => $interview->started_at ? 
                $interview->started_at->diffInMinutes(now()) : null,
        ]);

        return redirect()->route('interviews.show', $interview)
            ->with('success', 'Interview completed!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Interview $interview)
    {
        // Only allow deletion by the interviewer
        if ($interview->interviewer_id !== Auth::id()) {
            return redirect()->back()->with('error', 'You are not authorized to delete this interview.');
        }

        if ($interview->status === 'active') {
            return redirect()->back()->with('error', 'Cannot delete active interview. Please end the interview first.');
        }

        $interview->delete();
        return redirect()->route('interviews.index')
            ->with('success', 'Interview deleted successfully.');
    }

    /**
     * Get questions for an interview.
     */
    public function getQuestions(Interview $interview)
    {
        // Verify user is part of this interview
        if (!$interview->isParticipant()) {
            abort(403, 'You are not authorized to view questions for this interview.');
        }

        // Get questions from the interview field
        $questions = Question::where('interview_field_id', $interview->interview_field_id)
            ->where('is_active', true)
            ->inRandomOrder()
            ->limit(5) // Limit to 5 questions for now
            ->get()
            ->map(function ($question) {
                return [
                    'id' => $question->id,
                    'question' => $question->question,
                    'options' => $question->options,
                    'correct_answer' => (int) $question->correct_answer, // Ensure it's an integer
                    'difficulty_level' => $question->difficulty_level,
                    'time_limit_seconds' => $question->time_limit_seconds,
                    'explanation' => $question->explanation,
                ];
            });

        return response()->json($questions);
    }
}
