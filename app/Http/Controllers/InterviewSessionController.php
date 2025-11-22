<?php

namespace App\Http\Controllers;

use App\Models\Interview;
use App\Models\InterviewSession;
use App\Models\Question;
use App\Models\Answer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class InterviewSessionController extends Controller
{
    /**
     * Display the interview session interface.
     */
    public function show(Interview $interview)
    {
        // Verify user is part of this interview
        if ($interview->interviewer_id !== auth()->id() && $interview->interviewee_id !== auth()->id()) {
            abort(403, 'You are not authorized to access this interview session.');
        }

        // Check if interview is active
        if ($interview->status !== 'active') {
            return redirect()->route('interviews.show', $interview)
                ->with('error', 'Interview session is not active.');
        }

        // Get or create interview session
        $session = $this->getOrCreateSession($interview);
        
        // Get current question
        $currentQuestion = $this->getCurrentQuestion($session);
        
        // Get session statistics
        $stats = $this->getSessionStats($session);

        return view('interviews.session', compact('interview', 'session', 'currentQuestion', 'stats'));
    }

    /**
     * Get the next question in the session.
     */
    public function nextQuestion(Request $request, Interview $interview)
    {
        $session = $this->getOrCreateSession($interview);
        
        // Get questions for this interview field
        $questions = Question::where('interview_field_id', $interview->interview_field_id)
            ->where('is_active', true)
            ->inRandomOrder()
            ->get();

        if ($questions->isEmpty()) {
            return response()->json(['error' => 'No questions available for this interview field.'], 400);
        }

        // Find next question that hasn't been asked
        $askedQuestionIds = InterviewSession::where('interview_id', $interview->id)->pluck('question_id')->toArray();
        $availableQuestions = $questions->whereNotIn('id', $askedQuestionIds);

        if ($availableQuestions->isEmpty()) {
            // All questions have been asked, end the session
            $this->endSessionInternal($session);
            return response()->json([
                'status' => 'completed',
                'message' => 'All questions have been answered. Interview session completed.',
                'stats' => $this->getSessionStats($session)
            ]);
        }

        $nextQuestion = $availableQuestions->first();
        
        // Create new session entry for this question
        $questionSession = InterviewSession::create([
            'interview_id' => $interview->id,
            'question_id' => $nextQuestion->id,
            'question_order' => InterviewSession::where('interview_id', $interview->id)->count() + 1,
            'started_at' => now(),
        ]);

        return response()->json([
            'status' => 'success',
            'question' => [
                'id' => $nextQuestion->id,
                'question' => $nextQuestion->question,
                'options' => $nextQuestion->options,
                'time_limit' => $nextQuestion->time_limit_seconds,
                'difficulty' => $nextQuestion->difficulty_level,
                'session_id' => $questionSession->id
            ],
            'progress' => [
                'current' => $questionSession->question_order,
                'total' => $questions->count(),
                'answered' => InterviewSession::where('interview_id', $interview->id)->whereNotNull('answered_at')->count()
            ]
        ]);
    }

    /**
     * Submit an answer for the current question.
     */
    public function submitAnswer(Request $request, Interview $interview)
    {
        $request->validate([
            'session_id' => 'required|exists:interview_sessions,id',
            'answer' => 'required|string',
            'time_taken' => 'required|integer|min:0',
            'confidence_level' => 'nullable|integer|min:1|max:5',
            'difficulty_rating' => 'nullable|integer|min:1|max:5',
            'notes' => 'nullable|string|max:2000',
        ]);

        $questionSession = InterviewSession::findOrFail($request->session_id);
        
        // Verify this session belongs to the current interview
        if ($questionSession->interview_id !== $interview->id) {
            return response()->json(['error' => 'Invalid session.'], 400);
        }

        // Get the question
        $question = $questionSession->question;
        
        // Check if answer is correct
        $isCorrect = $question->correct_answer === $request->answer;
        
        // Calculate time taken
        $timeTaken = $request->time_taken;
        if ($questionSession->started_at) {
            $timeTaken = $questionSession->started_at->diffInSeconds(now());
        }

        // Update the session
        $questionSession->update([
            'answered_at' => now(),
            'time_taken_seconds' => $timeTaken,
            'is_correct' => $isCorrect,
            'user_answer' => $request->answer,
        ]);

        // Create answer record
        Answer::create([
            'interview_session_id' => $questionSession->id,
            'user_id' => auth()->id(),
            'answer_text' => $request->answer,
            'is_correct' => $isCorrect,
            'time_taken_seconds' => $timeTaken,
            'answered_at' => now(),
            'confidence_level' => $request->input('confidence_level'),
            'difficulty_rating' => $request->input('difficulty_rating'),
            'notes' => $request->input('notes'),
        ]);

        // Get updated stats
        $stats = $this->getSessionStats($questionSession->interview);

        return response()->json([
            'status' => 'success',
            'result' => [
                'is_correct' => $isCorrect,
                'correct_answer' => $question->correct_answer,
                'explanation' => $question->explanation,
                'time_taken' => $timeTaken,
                'time_limit' => $question->time_limit_seconds
            ],
            'stats' => $stats
        ]);
    }

    /**
     * Get session statistics.
     */
    public function getStats(Interview $interview)
    {
        $session = $this->getOrCreateSession($interview);
        $stats = $this->getSessionStats($session);
        
        return response()->json($stats);
    }

    /**
     * End the interview session.
     */
    public function endSession(Interview $interview)
    {
        $session = $this->getOrCreateSession($interview);
        $this->endSessionInternal($session);
        
        // Update interview status
        $interview->update([
            'status' => 'completed',
            'completed_at' => now(),
        ]);

        return response()->json([
            'status' => 'success',
            'message' => 'Interview session ended successfully.',
            'stats' => $this->getSessionStats($session)
        ]);
    }

    /**
     * Get or create interview session.
     */
    private function getOrCreateSession(Interview $interview)
    {
        // For now, we'll just return the interview itself as the session
        // In a real implementation, you might want a separate InterviewSession table
        return $interview;
    }

    /**
     * Get current question for the session.
     */
    private function getCurrentQuestion($session)
    {
        return InterviewSession::where('interview_id', $session->id)
            ->whereNull('answered_at')
            ->with('question')
            ->first();
    }

    /**
     * Get session statistics.
     */
    private function getSessionStats($session)
    {
        $totalQuestions = InterviewSession::where('interview_id', $session->id)->count();
        $answeredQuestions = InterviewSession::where('interview_id', $session->id)->whereNotNull('answered_at')->count();
        $correctAnswers = InterviewSession::where('interview_id', $session->id)->where('is_correct', true)->count();
        $totalTime = InterviewSession::where('interview_id', $session->id)->sum('time_taken_seconds');
        
        $accuracy = $answeredQuestions > 0 ? round(($correctAnswers / $answeredQuestions) * 100, 2) : 0;
        $averageTime = $answeredQuestions > 0 ? round($totalTime / $answeredQuestions, 2) : 0;

        return [
            'total_questions' => $totalQuestions,
            'answered_questions' => $answeredQuestions,
            'correct_answers' => $correctAnswers,
            'accuracy' => $accuracy,
            'total_time' => $totalTime,
            'average_time' => $averageTime,
            'progress_percentage' => $totalQuestions > 0 ? round(($answeredQuestions / $totalQuestions) * 100, 2) : 0
        ];
    }

    /**
     * End the session.
     */
    private function endSessionInternal($session)
    {
        $session->update([
            'completed_at' => now(),
        ]);
    }
}
